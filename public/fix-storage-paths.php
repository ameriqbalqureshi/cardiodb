<?php
/**
 * Database Path Migration Script
 * ONLY run this if clearing cache doesn't fix the issue
 * This updates database paths from old storage references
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

echo "<h2>Database Path Migration</h2>";
echo "<p>This script updates any hardcoded /storage/ paths in the database</p>";
echo "<pre>";

try {
    $updated = 0;
    
    // Check if any records have /storage/ in paths
    echo "Checking database for /storage/ paths...\n\n";
    
    // Note: Most likely your database has relative paths (clinics/file.jpg)
    // not full paths (/storage/clinics/file.jpg)
    // So this script probably won't find anything to update
    
    // Check clinics table
    $clinics = DB::table('clinics')->whereNotNull('picture')->get();
    echo "Clinics with pictures: " . $clinics->count() . "\n";
    foreach ($clinics as $clinic) {
        echo "  - {$clinic->picture}\n";
        if (str_contains($clinic->picture, '/storage/')) {
            DB::table('clinics')->where('id', $clinic->id)
                ->update(['picture' => str_replace('/storage/', '', $clinic->picture)]);
            $updated++;
        }
    }
    
    // Check clinic_photos table
    $photos = DB::table('clinic_photos')->get();
    echo "\nClinic photos: " . $photos->count() . "\n";
    foreach ($photos as $photo) {
        echo "  - {$photo->photo_path}\n";
        if (str_contains($photo->photo_path, '/storage/')) {
            DB::table('clinic_photos')->where('id', $photo->id)
                ->update(['photo_path' => str_replace('/storage/', '', $photo->photo_path)]);
            $updated++;
        }
    }
    
    // Check profiles table
    $profiles = DB::table('profiles')->whereNotNull('profile_picture')->get();
    echo "\nProfiles with pictures: " . $profiles->count() . "\n";
    foreach ($profiles as $profile) {
        echo "  - {$profile->profile_picture}\n";
        if (str_contains($profile->profile_picture, '/storage/')) {
            DB::table('profiles')->where('id', $profile->id)
                ->update([
                    'profile_picture' => str_replace('/storage/', '', $profile->profile_picture),
                    'profile_picture_thumb' => $profile->profile_picture_thumb ? str_replace('/storage/', '', $profile->profile_picture_thumb) : null
                ]);
            $updated++;
        }
    }
    
    echo "\n<strong>Migration completed!</strong>\n";
    echo "Records updated: {$updated}\n";
    
    if ($updated === 0) {
        echo "\n<strong style='color: green;'>Good news! No hardcoded /storage/ paths found.</strong>\n";
        echo "Your database already has relative paths (e.g., 'clinics/file.jpg')\n";
        echo "The issue is likely cached config. Make sure to:\n";
        echo "1. Visit clear-all.php to clear all caches\n";
        echo "2. Hard refresh your browser (Ctrl+F5)\n";
    }
    
    echo "\n<strong style='color: red;'>DELETE THIS FILE NOW!</strong>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "</pre>";
