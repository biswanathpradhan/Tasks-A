<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Upload;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ImageManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Image::with(['upload', 'product'])
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->get('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('file_name', 'like', "%{$searchTerm}%")
                  ->orWhere('variant', 'like', "%{$searchTerm}%")
                  ->orWhereHas('upload', function ($uploadQuery) use ($searchTerm) {
                      $uploadQuery->where('original_filename', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('product', function ($productQuery) use ($searchTerm) {
                      $productQuery->where('name', 'like', "%{$searchTerm}%")
                                  ->orWhere('sku', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Filter by variant
        if ($request->filled('variant')) {
            $query->where('variant', $request->get('variant'));
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->get('product_id'));
        }

        // Filter by size range
        if ($request->filled('min_size')) {
            $query->where('file_size', '>=', $request->get('min_size') * 1024); // Convert KB to bytes
        }
        if ($request->filled('max_size')) {
            $query->where('file_size', '<=', $request->get('max_size') * 1024); // Convert KB to bytes
        }

        // Get page size from request or default to 20
        $pageSize = $request->get('per_page', 20);
        $pageSize = min(max($pageSize, 5), 100); // Limit between 5 and 100
        
        $images = $query->paginate($pageSize);
        
        // Get filter options
        $variants = Image::distinct()->pluck('variant')->sort();
        $products = Product::select('id', 'name', 'sku')->orderBy('name')->get();
        
        // Get size statistics
        $sizeStats = [
            'total_images' => Image::count(),
            'total_size' => Image::sum('file_size'),
            'avg_size' => Image::avg('file_size'),
            'largest_image' => Image::orderBy('file_size', 'desc')->first(),
            'variants_count' => Image::select('variant', DB::raw('count(*) as count'))
                ->groupBy('variant')
                ->pluck('count', 'variant')
        ];

        return view('image-management.index', compact(
            'images', 
            'variants', 
            'products', 
            'sizeStats'
        ));
    }

    public function show(Image $image)
    {
        $image->load(['upload', 'product']);
        
        // Get all variants of the same upload
        $allVariants = Image::where('upload_id', $image->upload_id)
            ->orderBy('file_size', 'desc')
            ->get();

        return view('image-management.show', compact('image', 'allVariants'));
    }

    public function destroy(Image $image)
    {
        try {
            // Delete the physical file
            if (Storage::exists($image->file_path)) {
                Storage::delete($image->file_path);
            }

            // Delete the database record
            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'image_ids' => 'required|array',
            'image_ids.*' => 'exists:images,id'
        ]);

        try {
            $deletedCount = 0;
            $errors = [];

            foreach ($request->image_ids as $imageId) {
                $image = Image::find($imageId);
                if ($image) {
                    // Delete the physical file
                    if (Storage::exists($image->file_path)) {
                        Storage::delete($image->file_path);
                    }
                    $image->delete();
                    $deletedCount++;
                } else {
                    $errors[] = "Image with ID {$imageId} not found";
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully deleted {$deletedCount} images",
                'deleted_count' => $deletedCount,
                'errors' => $errors
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting images: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyUpload(Request $request)
    {
        $request->validate([
            'upload_id' => 'required|exists:uploads,id'
        ]);

        try {
            $upload = Upload::find($request->upload_id);
            $images = Image::where('upload_id', $upload->id)->get();
            
            $deletedCount = 0;
            foreach ($images as $image) {
                // Delete the physical file
                if (Storage::exists($image->file_path)) {
                    Storage::delete($image->file_path);
                }
                $image->delete();
                $deletedCount++;
            }

            // Delete the upload record
            $upload->delete();

            return response()->json([
                'success' => true,
                'message' => "Successfully deleted upload and {$deletedCount} images",
                'deleted_count' => $deletedCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting upload: ' . $e->getMessage()
            ], 500);
        }
    }

    public function download(Image $image)
    {
        if (!Storage::exists($image->file_path)) {
            abort(404, 'File not found');
        }

        return Storage::download($image->file_path, $image->file_name);
    }

    public function getImageInfo(Image $image)
    {
        $image->load(['upload', 'product']);
        
        return response()->json([
            'id' => $image->id,
            'file_name' => $image->file_name,
            'variant' => $image->variant,
            'file_size' => $image->file_size,
            'file_size_formatted' => $this->formatFileSize($image->file_size),
            'width' => $image->width,
            'height' => $image->height,
            'dimensions' => "{$image->width}x{$image->height}",
            'url' => $image->url,
            'upload' => $image->upload,
            'product' => $image->product,
            'created_at' => $image->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $image->updated_at->format('Y-m-d H:i:s')
        ]);
    }

    public function getStatistics()
    {
        $stats = [
            'total_images' => Image::count(),
            'total_size' => Image::sum('file_size'),
            'total_size_formatted' => $this->formatFileSize(Image::sum('file_size')),
            'variants' => Image::select('variant', DB::raw('count(*) as count'))
                ->groupBy('variant')
                ->orderBy('count', 'desc')
                ->get(),
            'size_distribution' => [
                'small' => Image::where('file_size', '<', 100 * 1024)->count(), // < 100KB
                'medium' => Image::whereBetween('file_size', [100 * 1024, 1024 * 1024])->count(), // 100KB - 1MB
                'large' => Image::where('file_size', '>', 1024 * 1024)->count() // > 1MB
            ],
            'recent_uploads' => Image::with('upload')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
        ];

        return response()->json($stats);
    }

    private function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= (1 << (10 * $pow));
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
