<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ImageUploadController extends Controller
{
    private ImageUploadService $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    public function initiateUpload(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'filename' => 'required|string|max:255',
            'mime_type' => 'required|string|in:image/jpeg,image/png,image/gif,image/webp',
            'file_size' => 'required|integer|min:1|max:52428800', // 50MB max
            'checksum' => 'required|string|size:64' // SHA256
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->imageUploadService->initiateUpload(
                $request->filename,
                $request->mime_type,
                $request->file_size,
                $request->checksum
            );

            return response()->json([
                'success' => true,
                'message' => 'Upload initiated',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate upload: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadChunk(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'upload_id' => 'required|string|uuid',
            'chunk_number' => 'required|integer|min:0',
            'chunk_data' => 'required|string',
            'chunk_checksum' => 'required|string|size:64'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->imageUploadService->uploadChunk(
                $request->upload_id,
                $request->chunk_number,
                base64_decode($request->chunk_data),
                $request->chunk_checksum
            );

            return response()->json([
                'success' => true,
                'message' => 'Chunk uploaded successfully',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload chunk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getUploadStatus(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'upload_id' => 'required|string|uuid'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->imageUploadService->getUploadStatus($request->upload_id);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get upload status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function linkToProduct(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'upload_id' => 'required|string|uuid',
            'product_sku' => 'required|string',
            'is_primary' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->imageUploadService->linkImageToProduct(
                $request->upload_id,
                $request->product_sku,
                $request->boolean('is_primary', false)
            );

            return response()->json([
                'success' => true,
                'message' => 'Image linked to product successfully',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to link image: ' . $e->getMessage()
            ], 500);
        }
    }
}
