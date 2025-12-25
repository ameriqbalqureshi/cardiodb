<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Admin User Verification\n";
echo "======================\n\n";

$admin = \App\Models\User::where('email', 'admin@cardiodb.test')->first();

if ($admin) {
    echo "✅ Admin user found!\n\n";
    echo "Email: " . $admin->email . "\n";
    echo "Name: " . $admin->name . "\n";
    echo "Active: " . ($admin->is_active ? 'Yes' : 'No') . "\n";
    echo "Email Verified: " . ($admin->email_verified_at ? 'Yes' : 'No') . "\n";
    echo "Roles: " . $admin->getRoleNames()->implode(', ') . "\n";
    echo "Has admin role: " . ($admin->hasRole('admin') ? 'Yes' : 'No') . "\n";
    echo "Profile exists: " . ($admin->profile ? 'Yes' : 'No') . "\n";
    if ($admin->profile) {
        echo "Profile display_name: " . ($admin->profile->display_name ?? 'None') . "\n";
    }
    echo "\n✅ Ready to login!\n";
} else {
    echo "❌ Admin user not found\n";
}
