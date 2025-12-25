<?php
/**
 * File Migration Script
 * Use this ONCE on production to move files from storage/app/public to public/uploads
 * DELETE THIS FILE after use!
 */

define('MIGRATION_PASSWORD', 'change-this-secret-password');

if (!isset($_GET['password']) || $_GET['password'] !== MIGRATION_PASSWORD) {
    die('Unauthorized');
}

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "<h2>File Migration from storage to public/uploads</h2>";

$oldPath = storage_path('app/public');
$newPath = public_path('uploads');

if (!file_exists($oldPath)) {
    echo "<p style='color: orange;'>No storage/app/public folder found. Nothing to migrate.</p>";
    exit;
}

if (!file_exists($newPath)) {
    mkdir($newPath, 0755, true);
    echo "<p>Created uploads directory</p>";
}

function copyDirectory($source, $dest) {
    $copied = 0;
    $errors = 0;
    
    if (!is_dir($dest)) {
        mkdir($dest, 0755, true);
    }
    
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($files as $file) {
        $targetPath = $dest . DIRECTORY_SEPARATOR . $files->getSubPathName();
        
        if ($file->isDir()) {
            if (!is_dir($targetPath)) {
                mkdir($targetPath, 0755, true);
            }
        } else {
            if (!file_exists($targetPath)) {
                if (copy($file->getPathname(), $targetPath)) {
                    $copied++;
                } else {
                    $errors++;
                    echo "<p style='color: red;'>Failed to copy: {$file->getPathname()}</p>";
                }
            }
        }
    }
    
    return ['copied' => $copied, 'errors' => $errors];
}

try {
    echo "<p>Starting migration...</p>";
    $result = copyDirectory($oldPath, $newPath);
    
    echo "<p style='color: green;'><strong>Migration completed!</strong></p>";
    echo "<p>Files copied: {$result['copied']}</p>";
    echo "<p>Errors: {$result['errors']}</p>";
    echo "<br>";
    echo "<p><strong style='color: red;'>IMPORTANT:</strong></p>";
    echo "<ol>";
    echo "<li>DELETE THIS FILE NOW!</li>";
    echo "<li>Update your .env file to ensure APP_URL is correct</li>";
    echo "<li>Clear Laravel caches (visit clear-all.php)</li>";
    echo "<li>Test image uploads</li>";
    echo "</ol>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
