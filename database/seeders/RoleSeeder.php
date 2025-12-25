<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder attempts to create roles using Spatie's package if available.
     * If the package isn't installed yet, it will gracefully skip role creation
     * so running seeders won't fail during the integration steps.
     *
     * @return void
     */
    public function run()
    {
        // Create roles if Spatie's Role model exists
        if (class_exists('\\Spatie\\Permission\\Models\\Role')) {
            $roleModel = '\\Spatie\\Permission\\Models\\Role';

            // Create basic roles
            $roleModel::firstOrCreate(['name' => 'admin']);
            $roleModel::firstOrCreate(['name' => 'user']);
            $roleModel::firstOrCreate(['name' => 'surgeon']);
            $roleModel::firstOrCreate(['name' => 'auditor']);

            // Assign seeded admin (if present) to admin role
            $admin = User::where('email', 'admin@cardiodb.test')->first();
            if ($admin) {
                if (! method_exists($admin, 'assignRole')) {
                    // In case the model doesn't use the trait yet, skip
                    return;
                }
                $admin->assignRole('admin');
            }
        }
    }
}
