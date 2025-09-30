<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\CsvImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CsvImportServiceTest extends TestCase
{
    use RefreshDatabase;

    private CsvImportService $csvImportService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->csvImportService = new CsvImportService();
    }

    public function test_csv_import_creates_new_products(): void
    {
        // Create a test CSV file
        $csvContent = "sku,name,price,description,stock_quantity,category,brand\n";
        $csvContent .= "TEST-001,Test Product 1,29.99,Test Description,100,Electronics,Brand A\n";
        $csvContent .= "TEST-002,Test Product 2,39.99,Another Description,50,Clothing,Brand B\n";
        
        $filePath = storage_path('app/test_products.csv');
        file_put_contents($filePath, $csvContent);

        // Import the CSV
        $result = $this->csvImportService->importFromFile($filePath);

        // Assertions
        $this->assertEquals(2, $result['total']);
        $this->assertEquals(2, $result['imported']);
        $this->assertEquals(0, $result['updated']);
        $this->assertEquals(0, $result['invalid']);
        $this->assertEquals(0, $result['duplicates']);

        // Check products were created
        $this->assertDatabaseHas('products', [
            'sku' => 'TEST-001',
            'name' => 'Test Product 1',
            'price' => 29.99
        ]);

        $this->assertDatabaseHas('products', [
            'sku' => 'TEST-002',
            'name' => 'Test Product 2',
            'price' => 39.99
        ]);

        // Clean up
        unlink($filePath);
    }

    public function test_csv_import_upserts_existing_products(): void
    {
        // Create an existing product
        Product::create([
            'sku' => 'EXISTING-001',
            'name' => 'Original Name',
            'price' => 19.99,
            'description' => 'Original Description',
            'stock_quantity' => 10,
            'category' => 'Original Category',
            'brand' => 'Original Brand'
        ]);

        // Create a test CSV file with updated data
        $csvContent = "sku,name,price,description,stock_quantity,category,brand\n";
        $csvContent .= "EXISTING-001,Updated Name,25.99,Updated Description,200,Updated Category,Updated Brand\n";
        $csvContent .= "NEW-001,New Product,15.99,New Description,50,New Category,New Brand\n";
        
        $filePath = storage_path('app/test_upsert.csv');
        file_put_contents($filePath, $csvContent);

        // Import the CSV
        $result = $this->csvImportService->importFromFile($filePath);

        // Assertions
        $this->assertEquals(2, $result['total']);
        $this->assertEquals(1, $result['imported']); // New product
        $this->assertEquals(1, $result['updated']);  // Updated product
        $this->assertEquals(0, $result['invalid']);
        $this->assertEquals(0, $result['duplicates']);

        // Check the existing product was updated
        $updatedProduct = Product::where('sku', 'EXISTING-001')->first();
        $this->assertEquals('Updated Name', $updatedProduct->name);
        $this->assertEquals(25.99, $updatedProduct->price);
        $this->assertEquals('Updated Description', $updatedProduct->description);
        $this->assertEquals(200, $updatedProduct->stock_quantity);
        $this->assertEquals('Updated Category', $updatedProduct->category);
        $this->assertEquals('Updated Brand', $updatedProduct->brand);

        // Check the new product was created
        $this->assertDatabaseHas('products', [
            'sku' => 'NEW-001',
            'name' => 'New Product',
            'price' => 15.99
        ]);

        // Clean up
        unlink($filePath);
    }

    public function test_csv_import_handles_invalid_data(): void
    {
        // Create a test CSV file with invalid data
        $csvContent = "sku,name,price,description,stock_quantity,category,brand\n";
        $csvContent .= "VALID-001,Valid Product,29.99,Valid Description,100,Electronics,Brand A\n";
        $csvContent .= ",Invalid Product 1,29.99,Invalid Description,100,Electronics,Brand A\n"; // Missing SKU
        $csvContent .= "VALID-002,,29.99,Invalid Description,100,Electronics,Brand A\n"; // Missing name
        $csvContent .= "VALID-003,Invalid Product 3,invalid_price,Invalid Description,100,Electronics,Brand A\n"; // Invalid price
        
        $filePath = storage_path('app/test_invalid.csv');
        file_put_contents($filePath, $csvContent);

        // Import the CSV
        $result = $this->csvImportService->importFromFile($filePath);

        // Assertions
        $this->assertEquals(4, $result['total']);
        $this->assertEquals(1, $result['imported']); // Only valid product
        $this->assertEquals(0, $result['updated']);
        $this->assertEquals(3, $result['invalid']); // Three invalid rows
        $this->assertEquals(0, $result['duplicates']);

        // Check only valid product was created
        $this->assertDatabaseHas('products', [
            'sku' => 'VALID-001',
            'name' => 'Valid Product'
        ]);

        $this->assertDatabaseMissing('products', [
            'sku' => 'VALID-002'
        ]);

        // Clean up
        unlink($filePath);
    }

    public function test_csv_import_handles_duplicates(): void
    {
        // Create a test CSV file with duplicate SKUs
        $csvContent = "sku,name,price,description,stock_quantity,category,brand\n";
        $csvContent .= "DUPLICATE-001,First Product,29.99,First Description,100,Electronics,Brand A\n";
        $csvContent .= "DUPLICATE-001,Second Product,39.99,Second Description,200,Clothing,Brand B\n";
        $csvContent .= "UNIQUE-001,Unique Product,19.99,Unique Description,50,Books,Brand C\n";
        
        $filePath = storage_path('app/test_duplicates.csv');
        file_put_contents($filePath, $csvContent);

        // Import the CSV
        $result = $this->csvImportService->importFromFile($filePath);

        // Assertions
        $this->assertEquals(3, $result['total']);
        $this->assertEquals(2, $result['imported']); // First occurrence of duplicate + unique product
        $this->assertEquals(0, $result['updated']);
        $this->assertEquals(0, $result['invalid']);
        $this->assertEquals(1, $result['duplicates']); // One duplicate entry (second occurrence)

        // Check only unique product was created
        $this->assertDatabaseHas('products', [
            'sku' => 'UNIQUE-001',
            'name' => 'Unique Product'
        ]);

        // Check that only one product with DUPLICATE-001 exists (the first one)
        $duplicateProducts = Product::where('sku', 'DUPLICATE-001')->get();
        $this->assertEquals(1, $duplicateProducts->count());
        $this->assertEquals('First Product', $duplicateProducts->first()->name);

        // Clean up
        unlink($filePath);
    }

    public function test_csv_import_requires_required_columns(): void
    {
        // Create a test CSV file missing required columns
        $csvContent = "name,price,description\n"; // Missing 'sku' column
        $csvContent .= "Test Product,29.99,Test Description\n";
        
        $filePath = storage_path('app/test_missing_columns.csv');
        file_put_contents($filePath, $csvContent);

        // Expect an exception
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Missing required columns: sku');

        $this->csvImportService->importFromFile($filePath);

        // Clean up
        unlink($filePath);
    }
}
