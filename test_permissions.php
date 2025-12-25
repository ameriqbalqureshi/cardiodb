<?php

// Quick test script for permission system
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing Permission System\n";
echo "=========================\n\n";

// Test surgeon user
$surgeon = \App\Models\User::where('email', 'surgeon1@cardiodb.test')->first();
if ($surgeon) {
    echo "SURGEON USER:\n";
    echo "Name: " . $surgeon->name . "\n";
    echo "Roles: " . $surgeon->getRoleNames()->implode(', ') . "\n";
    echo "Has surgeon role: " . ($surgeon->hasRole('surgeon') ? 'Yes' : 'No') . "\n";
    echo "Can edit own profile: " . ($surgeon->can('edit own profile') ? 'Yes' : 'No') . "\n";
    echo "Can view users: " . ($surgeon->can('view users') ? 'Yes' : 'No') . "\n";
    echo "Can request verification: " . ($surgeon->can('request verification') ? 'Yes' : 'No') . "\n";
    echo "Profile exists: " . ($surgeon->profile ? 'Yes' : 'No') . "\n";
    echo "\n";
}

// Test admin user
$admin = \App\Models\User::where('email', 'admin@cardiodb.test')->first();
if ($admin) {
    echo "ADMIN USER:\n";
    echo "Name: " . $admin->name . "\n";
    echo "Roles: " . $admin->getRoleNames()->implode(', ') . "\n";
    echo "Has admin role: " . ($admin->hasRole('admin') ? 'Yes' : 'No') . "\n";
    echo "Can view users: " . ($admin->can('view users') ? 'Yes' : 'No') . "\n";
    echo "Can approve verifications: " . ($admin->can('approve verifications') ? 'Yes' : 'No') . "\n";
    echo "Can create clinics: " . ($admin->can('create clinics') ? 'Yes' : 'No') . "\n";
    echo "\n";
}

echo "Total permissions: " . \Spatie\Permission\Models\Permission::count() . "\n";
echo "Total roles: " . \Spatie\Permission\Models\Role::count() . "\n";
