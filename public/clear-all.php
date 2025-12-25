<?php
/**
 * Clear All Laravel Caches
 * Visit this file to clear config, route, view, and application caches
 */

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "<h2>Clearing All Caches...</h2>";
echo "<pre>";

try {
    Artisan::call('config:clear');
    echo "✓ Config cache cleared\n";
    
    Artisan::call('cache:clear');
    echo "✓ Application cache cleared\n";
    
    Artisan::call('route:clear');
    echo "✓ Route cache cleared\n";
    
    Artisan::call('view:clear');
    echo "✓ View cache cleared\n";
    
    echo "\n<strong style='color: green;'>All caches cleared successfully!</strong>\n";
    echo "\nNow refresh your site with Ctrl+F5 (hard refresh)\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "</pre>";
