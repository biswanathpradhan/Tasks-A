<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Faker\Factory as Faker;

$faker = Faker::create();

// Configuration
$numRows = 100; // Generate 100 rows for quick testing
$outputFile = __DIR__ . '/../storage/app/test_products_100.csv';

// Categories and brands for realistic data
$categories = [
    'Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports', 
    'Toys', 'Beauty', 'Automotive', 'Health', 'Kitchen'
];

$brands = [
    'Nike', 'Apple', 'Samsung', 'Sony', 'Adidas', 'Puma', 'Canon', 'Dell',
    'HP', 'Microsoft', 'Google', 'Amazon', 'Netflix', 'Spotify', 'Tesla'
];

$productTypes = [
    'Smartphone', 'Laptop', 'Headphones', 'Camera', 'Tablet', 'Watch',
    'T-Shirt', 'Jeans', 'Sneakers', 'Jacket', 'Dress', 'Sweater',
    'Book', 'Magazine', 'E-reader', 'Notebook', 'Pen', 'Pencil',
    'Chair', 'Table', 'Lamp', 'Couch', 'Bed', 'Desk', 'Shelf'
];

echo "Generating {$numRows} test product records...\n";
echo "Output file: {$outputFile}\n\n";

// Create CSV file
$file = fopen($outputFile, 'w');

// Write header
fputcsv($file, [
    'sku', 'name', 'price', 'description', 'stock_quantity', 'category', 'brand'
]);

// Generate data
for ($i = 1; $i <= $numRows; $i++) {
    $sku = 'TEST-' . str_pad($i, 3, '0', STR_PAD_LEFT);
    
    $productType = $faker->randomElement($productTypes);
    $brand = $faker->randomElement($brands);
    $name = $brand . ' ' . $productType;
    
    $price = $faker->randomFloat(2, 1.99, 999.99);
    $description = $faker->sentence(rand(5, 15));
    $stock = $faker->numberBetween(0, 100);
    $category = $faker->randomElement($categories);
    
    fputcsv($file, [
        $sku,
        $name,
        $price,
        $description,
        $stock,
        $category,
        $brand
    ]);
}

fclose($file);

$fileSize = filesize($outputFile);
echo "✅ Test CSV generation complete!\n";
echo "📊 Records generated: {$numRows}\n";
echo "📁 File: {$outputFile}\n";
echo "💾 File size: " . formatBytes($fileSize) . "\n";

function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, $precision) . ' ' . $units[$i];
}

echo "\n🚀 Ready for quick testing!\n";
