<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;

echo "Testing Intervention Image with GD driver...\n\n";

try {
    // Test if we can create ImageManager
    if (extension_loaded('imagick')) {
        echo "✓ Imagick extension is loaded\n";
        $manager = new ImageManager(new ImagickDriver());
        echo "✓ ImageManager created with Imagick driver\n";
    } elseif (extension_loaded('gd')) {
        echo "✓ GD extension is loaded\n";
        $manager = new ImageManager(new GdDriver());
        echo "✓ ImageManager created with GD driver\n";
    } else {
        echo "✗ Neither GD nor Imagick extension is available\n";
        exit(1);
    }
    
    // Create a test image
    echo "\nCreating test image...\n";
    $image = $manager->create(800, 600);
    $image->fill('steelblue');
    
    // Save test image
    $testPath = 'public/test_image.jpg';
    $image->toJpeg(85)->save($testPath);
    echo "✓ Test image created: $testPath\n";
    
    // Read and resize
    echo "\nReading and resizing test image...\n";
    $image2 = $manager->read($testPath);
    $image2->cover(300, 400);
    $thumbnailPath = 'public/test_thumbnail.jpg';
    $image2->toJpeg(85)->save($thumbnailPath);
    echo "✓ Thumbnail created: $thumbnailPath\n";
    
    // Check file sizes
    echo "\nFile sizes:\n";
    echo "  Original: " . filesize($testPath) . " bytes\n";
    echo "  Thumbnail: " . filesize($thumbnailPath) . " bytes\n";
    
    echo "\n✓ All tests passed! Thumbnail generation should work.\n";
    
    // Cleanup
    @unlink($testPath);
    @unlink($thumbnailPath);
    
} catch (\Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}
