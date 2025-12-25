<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminFlagSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@cardiodb.test')->first();
        if ($admin) {
            // Assign admin role when available. We no longer set the
            // legacy `is_admin` boolean — roles are authoritative.
            if (method_exists($admin, 'assignRole')) {
                try {
                    $admin->assignRole('admin');
                } catch (\Throwable $e) {
                    // Ignore role assignment failures to keep seeder idempotent
                }
            }
        }
    }
}
