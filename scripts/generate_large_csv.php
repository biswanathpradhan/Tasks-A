<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Faker\Factory as Faker;

$faker = Faker::create();

// Configuration
$numRows = 25000; // Generate 25,000 rows
$outputFile = __DIR__ . '/../storage/app/sample_products_25k.csv';

// Categories and brands for realistic data
$categories = [
    'Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports', 
    'Toys', 'Beauty', 'Automotive', 'Health', 'Kitchen', 'Office', 
    'Outdoor', 'Furniture', 'Jewelry', 'Tools', 'Pet Supplies',
    'Baby & Kids', 'Garden', 'Music', 'Movies', 'Software', 'Gaming'
];

$brands = [
    'Nike', 'Apple', 'Samsung', 'Sony', 'Adidas', 'Puma', 'Canon', 'Dell',
    'HP', 'Microsoft', 'Google', 'Amazon', 'Netflix', 'Spotify', 'Tesla',
    'BMW', 'Mercedes', 'Toyota', 'Honda', 'Ford', 'Chevrolet', 'Audi',
    'LG', 'Panasonic', 'Philips', 'Bosch', 'Whirlpool', 'GE', 'KitchenAid',
    'Dyson', 'Dyson', 'Shark', 'iRobot', 'Roomba', 'Echo', 'Alexa'
];

$productTypes = [
    'Smartphone', 'Laptop', 'Headphones', 'Camera', 'Tablet', 'Watch',
    'T-Shirt', 'Jeans', 'Sneakers', 'Jacket', 'Dress', 'Sweater',
    'Book', 'Magazine', 'E-reader', 'Notebook', 'Pen', 'Pencil',
    'Chair', 'Table', 'Lamp', 'Couch', 'Bed', 'Desk', 'Shelf',
    'Tennis Racket', 'Basketball', 'Soccer Ball', 'Gym Equipment', 'Yoga Mat',
    'Action Figure', 'Doll', 'Board Game', 'Puzzle', 'LEGO Set', 'Video Game',
    'Shampoo', 'Soap', 'Lotion', 'Perfume', 'Makeup', 'Skincare',
    'Car Parts', 'Tire', 'Battery', 'Oil', 'Filter', 'Brake Pad',
    'Vitamins', 'Supplements', 'Medicine', 'First Aid', 'Thermometer',
    'Blender', 'Microwave', 'Toaster', 'Coffee Maker', 'Dishwasher',
    'Printer', 'Scanner', 'Monitor', 'Keyboard', 'Mouse', 'Webcam',
    'Tent', 'Sleeping Bag', 'Backpack', 'Hiking Boots', 'Camping Gear',
    'Ring', 'Necklace', 'Earrings', 'Bracelet', 'Watch', 'Pendant',
    'Drill', 'Hammer', 'Screwdriver', 'Wrench', 'Saw', 'Level',
    'Dog Food', 'Cat Food', 'Pet Toys', 'Leash', 'Collar', 'Bed',
    'Diapers', 'Baby Food', 'Stroller', 'Car Seat', 'Toys', 'Clothes',
    'Seeds', 'Fertilizer', 'Tools', 'Pots', 'Soil', 'Plants',
    'Guitar', 'Piano', 'Drums', 'Microphone', 'Speaker', 'Amplifier',
    'Movie', 'TV Show', 'Documentary', 'Comedy', 'Drama', 'Action',
    'Software', 'App', 'Game', 'Utility', 'Productivity', 'Security'
];

echo "Generating {$numRows} product records...\n";
echo "Output file: {$outputFile}\n\n";

// Create CSV file
$file = fopen($outputFile, 'w');

// Write header
fputcsv($file, [
    'sku', 'name', 'price', 'description', 'stock_quantity', 'category', 'brand'
]);

// Generate data
for ($i = 1; $i <= $numRows; $i++) {
    $sku = 'SKU-' . str_pad($i, 6, '0', STR_PAD_LEFT);
    
    // Generate realistic product names
    $productType = $faker->randomElement($productTypes);
    $brand = $faker->randomElement($brands);
    $name = $brand . ' ' . $productType . ' ' . $faker->word();
    
    // Add model numbers for some products
    if ($faker->boolean(30)) {
        $name .= ' ' . $faker->bothify('Model ##??');
    }
    
    // Add color/size variants
    if ($faker->boolean(40)) {
        $variants = ['Red', 'Blue', 'Black', 'White', 'Green', 'Large', 'Medium', 'Small', 'XL', 'XXL'];
        $name .= ' ' . $faker->randomElement($variants);
    }
    
    $price = $faker->randomFloat(2, 0.99, 9999.99);
    $description = $faker->sentence(rand(8, 20));
    $stock = $faker->numberBetween(0, 1000);
    $category = $faker->randomElement($categories);
    
    // Make some products out of stock
    if ($faker->boolean(5)) {
        $stock = 0;
    }
    
    // Add some high-value products
    if ($faker->boolean(10)) {
        $price = $faker->randomFloat(2, 1000, 50000);
        $stock = $faker->numberBetween(1, 50);
    }
    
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
        $progress = round(($i / $numRows) * 100, 1);
        echo "Generated {$i} rows... ({$progress}%)\n";
    }
}

fclose($file);

$fileSize = filesize($outputFile);
echo "\n✅ Generation complete!\n";
echo "📊 Records generated: {$numRows}\n";
echo "📁 File: {$outputFile}\n";
echo "💾 File size: " . formatBytes($fileSize) . "\n";
echo "📈 Average record size: " . formatBytes($fileSize / $numRows) . "\n";

// Generate some sample data preview
echo "\n📋 Sample records:\n";
$previewFile = fopen($outputFile, 'r');
$header = fgetcsv($previewFile);
for ($i = 0; $i < 5; $i++) {
    $row = fgetcsv($previewFile);
    if ($row) {
        echo "SKU: {$row[0]}, Name: {$row[1]}, Price: \${$row[2]}, Stock: {$row[4]}\n";
    }
}
fclose($previewFile);

function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, $precision) . ' ' . $units[$i];
}

echo "\n🚀 Ready for testing! Upload this file to test the import system.\n";
