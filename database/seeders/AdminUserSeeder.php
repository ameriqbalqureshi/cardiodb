<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@cardiodb.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $user->assignRole('admin');

        $user->profile()->create([
            'display_name' => 'Admin User',
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@cardiodb.test');
        $this->command->info('Password: password');
    }
}
