<?php

namespace App\Services;

use App\Models\Upload;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageUploadService
{
    private const CHUNK_SIZE = 1024 * 1024; // 1MB chunks
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const VARIANTS = [
        '256px' => 256,
        '512px' => 512,
        '1024px' => 1024
    ];

    public function initiateUpload(string $filename, string $mimeType, int $fileSize, string $checksum): array
    {
        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES)) {
            throw new \InvalidArgumentException('Unsupported file type');
        }

        $uploadId = Str::uuid()->toString();
        
        $upload = Upload::create([
            'upload_id' => $uploadId,
            'original_filename' => $filename,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'checksum' => $checksum,
            'total_chunks' => ceil($fileSize / self::CHUNK_SIZE),
            'status' => 'pending'
        ]);

        return [
            'upload_id' => $uploadId,
            'total_chunks' => $upload->total_chunks,
            'chunk_size' => self::CHUNK_SIZE
        ];
    }

    public function uploadChunk(string $uploadId, int $chunkNumber, string $chunkData, string $chunkChecksum): array
    {
        $upload = Upload::where('upload_id', $uploadId)->firstOrFail();
        
        if ($upload->status === 'completed') {
            return ['status' => 'already_completed'];
        }

        if ($upload->status === 'failed') {
            throw new \Exception('Upload has failed and cannot be resumed');
        }

        // Validate chunk checksum
        $calculatedChecksum = hash('sha256', $chunkData);
        if ($calculatedChecksum !== $chunkChecksum) {
            $upload->update([
                'status' => 'failed',
                'error_message' => 'Chunk checksum mismatch'
            ]);
            throw new \Exception('Chunk checksum mismatch');
        }

        // Store chunk
        $chunkPath = "uploads/chunks/{$uploadId}/chunk_{$chunkNumber}";
        Storage::put($chunkPath, $chunkData);

        // Update upload progress
        $chunkChecksums = $upload->chunk_checksums ?? [];
        $chunkChecksums[$chunkNumber] = $chunkChecksum;
        
        $upload->update([
            'uploaded_chunks' => $upload->uploaded_chunks + 1,
            'chunk_checksums' => $chunkChecksums,
            'status' => 'uploading'
        ]);

        // Check if all chunks are uploaded
        if ($upload->uploaded_chunks >= $upload->total_chunks) {
            return $this->completeUpload($upload);
        }

        return [
            'status' => 'chunk_uploaded',
            'uploaded_chunks' => $upload->uploaded_chunks,
            'total_chunks' => $upload->total_chunks
        ];
    }

    private function completeUpload(Upload $upload): array
    {
        try {
            // Reassemble file from chunks
            $reassembledPath = $this->reassembleFile($upload);
            
            // Validate final file checksum
            $finalChecksum = hash_file('sha256', Storage::path($reassembledPath));
            if ($finalChecksum !== $upload->checksum) {
                throw new \Exception('Final file checksum mismatch');
            }

            // Generate image variants
            $this->generateImageVariants($upload, $reassembledPath);
            
            $upload->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);

            return [
                'status' => 'completed',
                'upload_id' => $upload->upload_id,
                'images' => $upload->images()->get()->toArray()
            ];

        } catch (\Exception $e) {
            $upload->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    private function reassembleFile(Upload $upload): string
    {
        $finalPath = "uploads/images/{$upload->upload_id}/{$upload->original_filename}";
        $finalFullPath = Storage::path($finalPath);
        
        // Ensure directory exists
        Storage::makeDirectory(dirname($finalPath));
        
        $finalFile = fopen($finalFullPath, 'wb');
        
        for ($i = 0; $i < $upload->total_chunks; $i++) {
            $chunkPath = "uploads/chunks/{$upload->upload_id}/chunk_{$i}";
            $chunkData = Storage::get($chunkPath);
            fwrite($finalFile, $chunkData);
            
            // Clean up chunk
            Storage::delete($chunkPath);
        }
        
        fclose($finalFile);
        
        return $finalPath;
    }

    private function generateImageVariants(Upload $upload, string $originalPath): void
    {
        $manager = new ImageManager(new Driver());
        
        // Create original image record
        $originalImage = Image::create([
            'upload_id' => $upload->id,
            'variant' => 'original',
            'file_path' => $originalPath,
            'file_name' => $upload->original_filename,
            'file_size' => $upload->file_size
        ]);

        // Get original image dimensions
        $originalImageFile = $manager->read(Storage::path($originalPath));
        $originalWidth = $originalImageFile->width();
        $originalHeight = $originalImageFile->height();
        
        $originalImage->update([
            'width' => $originalWidth,
            'height' => $originalHeight
        ]);

        // Generate variants
        foreach (self::VARIANTS as $variantName => $maxSize) {
            $variantPath = $this->generateVariant($upload, $originalPath, $variantName, $maxSize, $originalWidth, $originalHeight);
            
            if ($variantPath) {
                Image::create([
                    'upload_id' => $upload->id,
                    'variant' => $variantName,
                    'file_path' => $variantPath,
                    'file_name' => $this->getVariantFileName($upload->original_filename, $variantName),
                    'file_size' => Storage::size($variantPath),
                    'width' => $this->calculateVariantDimensions($originalWidth, $originalHeight, $maxSize)['width'],
                    'height' => $this->calculateVariantDimensions($originalWidth, $originalHeight, $maxSize)['height']
                ]);
            }
        }
    }

    private function generateVariant(Upload $upload, string $originalPath, string $variantName, int $maxSize, int $originalWidth, int $originalHeight): ?string
    {
        $dimensions = $this->calculateVariantDimensions($originalWidth, $originalHeight, $maxSize);
        
        if ($dimensions['width'] >= $originalWidth && $dimensions['height'] >= $originalHeight) {
            return null; // Don't upscale
        }

        $variantPath = "uploads/images/{$upload->upload_id}/{$variantName}_{$upload->original_filename}";
        $variantFullPath = Storage::path($variantPath);
        
        $manager = new ImageManager(new Driver());
        $image = $manager->read(Storage::path($originalPath));
        
        $image->scale($dimensions['width'], $dimensions['height']);
        $image->save($variantFullPath);
        
        return $variantPath;
    }

    private function calculateVariantDimensions(int $originalWidth, int $originalHeight, int $maxSize): array
    {
        $aspectRatio = $originalWidth / $originalHeight;
        
        if ($originalWidth > $originalHeight) {
            $width = min($maxSize, $originalWidth);
            $height = round($width / $aspectRatio);
        } else {
            $height = min($maxSize, $originalHeight);
            $width = round($height * $aspectRatio);
        }
        
        return ['width' => $width, 'height' => $height];
    }

    private function getVariantFileName(string $originalFilename, string $variantName): string
    {
        $pathInfo = pathinfo($originalFilename);
        return $pathInfo['filename'] . '_' . $variantName . '.' . $pathInfo['extension'];
    }

    public function linkImageToProduct(string $uploadId, string $productSku, bool $isPrimary = false): array
    {
        $upload = Upload::where('upload_id', $uploadId)->firstOrFail();
        
        if (!$upload->isCompleted()) {
            throw new \Exception('Upload is not completed');
        }

        $product = Product::where('sku', $productSku)->firstOrFail();
        
        // Check if this upload is already linked to this product
        $existingImage = Image::where('upload_id', $upload->id)
            ->where('product_id', $product->id)
            ->first();
            
        if ($existingImage) {
            return ['status' => 'already_linked', 'message' => 'Image already linked to this product'];
        }

        // Link all variants to the product
        $images = $upload->images;
        foreach ($images as $image) {
            $image->update([
                'product_id' => $product->id,
                'is_primary' => $isPrimary && $image->variant === 'original'
            ]);
        }

        // If this is set as primary, unset other primary images for this product
        if ($isPrimary) {
            Image::where('product_id', $product->id)
                ->where('id', '!=', $images->where('variant', 'original')->first()->id)
                ->update(['is_primary' => false]);
        }

        return [
            'status' => 'linked',
            'product_sku' => $product->sku,
            'images_count' => $images->count()
        ];
    }

    public function getUploadStatus(string $uploadId): array
    {
        $upload = Upload::where('upload_id', $uploadId)->firstOrFail();
        
        return [
            'upload_id' => $upload->upload_id,
            'status' => $upload->status,
            'uploaded_chunks' => $upload->uploaded_chunks,
            'total_chunks' => $upload->total_chunks,
            'progress' => $upload->total_chunks > 0 ? round(($upload->uploaded_chunks / $upload->total_chunks) * 100, 2) : 0,
            'error_message' => $upload->error_message
        ];
    }
}
