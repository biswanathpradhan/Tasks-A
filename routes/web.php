<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Api\CsvImportController;
use App\Http\Controllers\Api\ImageUploadController;
use App\Http\Controllers\ImageManagementController;

Route::get('/', [HomeController::class, 'import']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/import', [HomeController::class, 'import']);
Route::get('/debug', function () {
    return view('debug');
});
Route::get('/test-upload', function () {
    return view('test-upload');
});

// API Routes
Route::prefix('api')->group(function () {
    // Test route
    Route::get('/test', function () {
        return response()->json(['status' => 'API working', 'timestamp' => now()]);
    });
    
    // Test CSV service
    Route::get('/test-csv', function () {
        try {
            $csvService = new \App\Services\CsvImportService();
            return response()->json(['status' => 'CSV service loaded successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
    
    // Test database connection
    Route::get('/test-db', function () {
        try {
            $productCount = \App\Models\Product::count();
            return response()->json(['status' => 'Database connected', 'product_count' => $productCount]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
    
    // Test CSV import with existing file
    Route::get('/test-csv-import', function () {
        try {
            $csvService = new \App\Services\CsvImportService();
            $testFile = storage_path('app/simple_test.csv');
            $result = $csvService->importFromFile($testFile);
            return response()->json(['status' => 'CSV import test successful', 'result' => $result]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
    
    // CSV Import routes
    Route::post('/csv/import', [CsvImportController::class, 'import']);
    Route::get('/csv/status', [CsvImportController::class, 'getImportStatus']);
    
        // Image Upload routes
        Route::post('/images/initiate', [ImageUploadController::class, 'initiateUpload']);
        Route::post('/images/chunk', [ImageUploadController::class, 'uploadChunk']);
        Route::get('/images/status', [ImageUploadController::class, 'getUploadStatus']);
        Route::post('/images/link', [ImageUploadController::class, 'linkToProduct']);
    });

// Discount Package Test Routes
Route::prefix('discount-test')->group(function () {
    Route::get('/test', [App\Http\Controllers\DiscountTestController::class, 'testDiscounts']);
    Route::get('/stats', [App\Http\Controllers\DiscountTestController::class, 'stats']);
    Route::get('/cleanup', [App\Http\Controllers\DiscountTestController::class, 'cleanup']);
    Route::post('/cleanup', [App\Http\Controllers\DiscountTestController::class, 'cleanup']);
});

// Discount Package Web Interface
Route::get('/discounts', function () {
    return view('discount-test');
});

// Test cleanup endpoint
Route::get('/test-cleanup', function () {
    return file_get_contents(public_path('test_cleanup_browser.html'));
});

// Debug cleanup endpoint
Route::get('/debug-cleanup', function () {
    return file_get_contents(public_path('debug_cleanup.html'));
});

// Debug cleanup endpoint (alternative)
Route::get('/debug-cleanup-alt', function () {
    return file_get_contents(public_path('debug_cleanup.html'));
});

// Discount Dashboard
Route::get('/discount-dashboard', function () {
    return view('discount-dashboard');
});

// Discount API Routes
Route::prefix('api')->group(function () {
    Route::get('/discounts', [App\Http\Controllers\DiscountController::class, 'index']);
    Route::post('/discounts', [App\Http\Controllers\DiscountController::class, 'store']);
    Route::get('/discounts/{id}', [App\Http\Controllers\DiscountController::class, 'show']);
    Route::put('/discounts/{id}', [App\Http\Controllers\DiscountController::class, 'update']);
    Route::delete('/discounts/{id}', [App\Http\Controllers\DiscountController::class, 'destroy']);
    Route::get('/discounts/activity', [App\Http\Controllers\DiscountController::class, 'activity']);
    Route::post('/discounts/test-apply', [App\Http\Controllers\DiscountController::class, 'testApply']);
});

// Image Management Routes
Route::prefix('image-management')->name('image-management.')->group(function () {
    Route::get('/', [ImageManagementController::class, 'index'])->name('index');
    Route::get('/{image}', [ImageManagementController::class, 'show'])->name('show');
    Route::delete('/{image}', [ImageManagementController::class, 'destroy'])->name('destroy');
    Route::get('/{image}/download', [ImageManagementController::class, 'download'])->name('download');
    Route::get('/{image}/info', [ImageManagementController::class, 'getImageInfo'])->name('info');
    Route::post('/bulk-delete', [ImageManagementController::class, 'destroyMultiple'])->name('bulk-delete');
    Route::post('/delete-upload', [ImageManagementController::class, 'destroyUpload'])->name('delete-upload');
    Route::get('/api/statistics', [ImageManagementController::class, 'getStatistics'])->name('statistics');
});

// Image serving route for private storage
Route::get('/images/{path}', function ($path) {
    // The path comes as 'upload_id/filename.jpg'
    // Since local disk root is storage/app/private, we need 'uploads/images/' + path
    $fullPath = 'uploads/images/' . $path;
    if (Storage::exists($fullPath)) {
        return Storage::response($fullPath);
    }
    abort(404);
})->where('path', '.*')->name('image.serve');
