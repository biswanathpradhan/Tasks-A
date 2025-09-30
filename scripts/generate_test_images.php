<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

$manager = new ImageManager(new Driver());

// Configuration
$numImages = 50; // Generate 50 test images
$outputDir = __DIR__ . '/../storage/app/test_images/';

// Create output directory
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

$colors = [
    ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7'],
    ['#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9'],
    ['#F8C471', '#82E0AA', '#F1948A', '#85C1E9', '#D7BDE2']
];

$shapes = ['circle', 'rectangle', 'triangle', 'star', 'heart'];

echo "Generating {$numImages} test images...\n";
echo "Output directory: {$outputDir}\n\n";

for ($i = 1; $i <= $numImages; $i++) {
    // Random dimensions between 800x600 and 2000x1500
    $width = rand(800, 2000);
    $height = rand(600, 1500);
    
    // Create a new image
    $image = $manager->create($width, $height);
    
    // Fill with random background color
    $bgColor = $colors[rand(0, count($colors) - 1)][rand(0, 4)];
    $image->fill($bgColor);
    
    // Add some random shapes
    for ($j = 0; $j < rand(3, 8); $j++) {
        $shapeColor = $colors[rand(0, count($colors) - 1)][rand(0, 4)];
        $shapeX = rand(0, $width - 100);
        $shapeY = rand(0, $height - 100);
        $shapeSize = rand(50, 200);
        
        $shape = $shapes[rand(0, count($shapes) - 1)];
        
        switch ($shape) {
            case 'circle':
                $image->drawCircle($shapeX + $shapeSize/2, $shapeY + $shapeSize/2, $shapeSize/2, function ($draw) use ($shapeColor) {
                    $draw->background($shapeColor);
                });
                break;
            case 'rectangle':
                $image->drawRectangle($shapeX, $shapeY, $shapeX + $shapeSize, $shapeY + $shapeSize, function ($draw) use ($shapeColor) {
                    $draw->background($shapeColor);
                });
                break;
        }
    }
    
    // Add some text (simple version without font file)
    $text = "Test Image {$i}";
    $image->text($text, $width/2, $height/2, function ($font) {
        $font->size(48);
        $font->color('#FFFFFF');
        $font->align('center');
        $font->valign('middle');
    });
    
    // Save the image
    $filename = "test_image_{$i}.jpg";
    $filepath = $outputDir . $filename;
    $image->save($filepath, 85); // 85% quality
    
    if ($i % 10 === 0) {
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
