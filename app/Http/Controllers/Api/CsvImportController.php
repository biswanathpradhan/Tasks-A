<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CsvImportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CsvImportController extends Controller
{
    private CsvImportService $csvImportService;

    public function __construct(CsvImportService $csvImportService)
    {
        $this->csvImportService = $csvImportService;
    }

    public function import(Request $request): JsonResponse
    {
        \Log::info('CSV Import Request Debug', [
            'has_file' => $request->hasFile('csv_file'),
            'all_files' => $request->allFiles(),
            'all_input' => $request->all()
        ]);
        
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|max:10240' // 10MB max, removed mimes restriction
        ]);

        if ($validator->fails()) {
            \Log::error('CSV Import Validation Failed', [
                'errors' => $validator->errors()->toArray()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('csv_file');
            
            if (!$file) {
                return response()->json([
                    'success' => false,
                    'message' => 'No file uploaded'
                ], 400);
            }
            
            $filePath = $file->store('temp/csv');
            
            // Get the full path to the stored file
            $fullPath = Storage::path($filePath);
            
            \Log::info('CSV Import Debug', [
                'file_path' => $filePath,
                'full_path' => $fullPath,
                'file_exists' => file_exists($fullPath)
            ]);

            $result = $this->csvImportService->importFromFile($fullPath);

            // Clean up temp file
            Storage::delete($filePath);

            return response()->json([
                'success' => true,
                'message' => 'CSV import completed',
                'result' => $result
            ]);

        } catch (\Exception $e) {
            \Log::error('CSV Import Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getImportStatus(): JsonResponse
    {
        return response()->json([
            'message' => 'Import status endpoint - implement as needed'
        ]);
    }
}
