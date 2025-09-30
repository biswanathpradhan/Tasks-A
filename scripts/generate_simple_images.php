<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

$manager = new ImageManager(new Driver());

// Configuration
$numImages = 20; // Generate 20 test images
$outputDir = __DIR__ . '/../storage/app/test_images/';

// Create output directory
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

$colors = [
    '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7',
    '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9',
    '#F8C471', '#82E0AA', '#F1948A', '#85C1E9', '#D7BDE2'
];

echo "Generating {$numImages} test images...\n";
echo "Output directory: {$outputDir}\n\n";

for ($i = 1; $i <= $numImages; $i++) {
    // Random dimensions between 800x600 and 2000x1500
    $width = rand(800, 2000);
    $height = rand(600, 1500);
    
    // Create a new image with random background color
    $bgColor = $colors[rand(0, count($colors) - 1)];
    $image = $manager->create($width, $height);
    $image->fill($bgColor);
    
    // Add some random colored rectangles
    for ($j = 0; $j < rand(2, 5); $j++) {
        $rectColor = $colors[rand(0, count($colors) - 1)];
        $rectX = rand(0, $width - 100);
        $rectY = rand(0, $height - 100);
        $rectWidth = rand(50, 200);
        $rectHeight = rand(50, 200);
        
        // Create a simple colored rectangle by filling a portion
        $rectImage = $manager->create($rectWidth, $rectHeight);
        $rectImage->fill($rectColor);
        
        // Place the rectangle on the main image
        $image->place($rectImage, 'top-left', $rectX, $rectY);
    }
    
    // Save the image
    $filename = "test_image_{$i}.jpg";
    $filepath = $outputDir . $filename;
    $image->save($filepath, 85); // 85% quality
    
    if ($i % 5 === 0) {
        echo "Generated {$i} images...\n";
    }
}

$totalSize = 0;
$files = glob($outputDir . '*.jpg');
foreach ($files as $file) {
    $totalSize += filesize($file);
}

echo "\n✅ Test image generation complete!\n";
echo "📊 Images generated: {$numImages}\n";
echo "📁 Directory: {$outputDir}\n";
echo "💾 Total size: " . formatBytes($totalSize) . "\n";
echo "📈 Average size: " . formatBytes($totalSize / $numImages) . "\n";

// List some sample files
echo "\n📋 Sample files:\n";
for ($i = 1; $i <= min(5, $numImages); $i++) {
    $filename = "test_image_{$i}.jpg";
    $filepath = $outputDir . $filename;
    if (file_exists($filepath)) {
        $size = filesize($filepath);
        echo "📷 {$filename} - " . formatBytes($size) . "\n";
    }
}

function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, $precision) . ' ' . $units[$i];
}

echo "\n🚀 Ready for image upload testing!\n";
