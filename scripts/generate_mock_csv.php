<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Faker\Factory as Faker;

$faker = Faker::create();

// Configuration
$numRows = 15000; // Generate 15,000 rows
$outputFile = __DIR__ . '/../storage/app/mock_products.csv';

// Categories and brands for realistic data
$categories = [
    'Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports', 
    'Toys', 'Beauty', 'Automotive', 'Health', 'Kitchen', 'Office', 'Outdoor'
];

$brands = [
    'Nike', 'Apple', 'Samsung', 'Sony', 'Adidas', 'Puma', 'Canon', 'Dell',
    'HP', 'Microsoft', 'Google', 'Amazon', 'Netflix', 'Spotify', 'Tesla'
];

// Create CSV file
$file = fopen($outputFile, 'w');

// Write header
fputcsv($file, [
    'sku', 'name', 'price', 'description', 'stock_quantity', 'category', 'brand'
]);

// Generate data
for ($i = 1; $i <= $numRows; $i++) {
    $sku = 'SKU-' . str_pad($i, 6, '0', STR_PAD_LEFT);
    $name = $faker->words(rand(2, 4), true);
    $price = $faker->randomFloat(2, 1, 2000);
    $description = $faker->sentence(rand(5, 15));
    $stock = $faker->numberBetween(0, 1000);
    $category = $faker->randomElement($categories);
    $brand = $faker->randomElement($brands);
    
    fputcsv($file, [
        $sku,
        $name,
        $price,
        $description,
        $stock,
        $category,
        $brand
    ]);
    
    // Progress indicator
    if ($i % 1000 === 0) {
        echo "Generated $i rows...\n";
    }
}

fclose($file);

echo "Generated $numRows products in $outputFile\n";
echo "File size: " . formatBytes(filesize($outputFile)) . "\n";

function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, $precision) . ' ' . $units[$i];
}
