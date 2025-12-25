<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view users',
            'edit users',
            'delete users',
            'view verifications',
            'manage verifications',
            'view clinics',
            'manage clinics',
            'view specialties',
            'manage specialties',
            'view posts',
            'create posts',
            'edit own posts',
            'delete own posts',
            'react to posts',
            'comment on posts',
            'manage posts',
            'view connections',
            'send connection requests',
            'manage own connections',
            'manage connections',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
        }

        // Create basic roles
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['guard_name' => 'web']
        );
        
        $userRole = Role::firstOrCreate(
            ['name' => 'user'],
            ['guard_name' => 'web']
        );

        // Assign all permissions to admin role
        $adminRole->syncPermissions($permissions);

        // Assign basic permissions to user role
        $userRole->syncPermissions([
            'view posts',
            'create posts',
            'edit own posts',
            'delete own posts',
            'react to posts',
            'comment on posts',
            'view connections',
            'send connection requests',
            'manage own connections',
        ]);

        $this->command->info('Roles and permissions created successfully!');
    }
}
