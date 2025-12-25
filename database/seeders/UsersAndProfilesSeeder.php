<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\Profile;
use App\Models\Specialty;
use App\Models\User;
use App\Models\ProfessionalRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersAndProfilesSeeder extends Seeder
{
    public function run(): void
    {
        // Get default surgeon role
        $surgeonRole = ProfessionalRole::where('slug', 'surgeon')->first();
        
        // Admin user - uses environment variables or defaults
        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@cardiodb.test')],
            [
                'name' => env('ADMIN_NAME', 'System Administrator'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'is_active' => true,
                'email_verified_at' => now(),
                'professional_role_id' => $surgeonRole?->id,
            ]
        );

        // Create admin profile if doesn't exist
        if (!$admin->profile) {
            $admin->profile()->create([
                'display_name' => env('ADMIN_NAME', 'System Administrator'),
            ]);
        }

        // Assign admin role if not already assigned
        if (class_exists('\\Spatie\\Permission\\Models\\Role') && !$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Sample surgeon (only in non-production)
        if (app()->environment(['local', 'development'])) {
            $surgeon = User::firstOrCreate(
                ['email' => 'surgeon1@cardiodb.test'],
                [
                    'name' => 'Dr. Alice Surgeon',
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'professional_role_id' => $surgeonRole?->id,
                ]
            );

            // Ensure profile
            $profile = $surgeon->profile()->firstOrCreate([], [
                'display_name' => 'Dr. Alice Surgeon',
                'designation' => 'Consultant',
                'experience_years' => 12,
                'certifications_text' => 'MBBS, MS (Cardiothoracic Surgery), Fellowship in Valve Surgery',
                'package_type' => 'free',
                'is_verified' => false,
            ]);

            // Attach clinics
            $clinic = Clinic::first();
            if ($clinic) {
                $surgeon->clinics()->syncWithoutDetaching([$clinic->id]);
            }

            // Attach specialties
            $specialty = Specialty::first();
            if ($specialty) {
                $surgeon->specialties()->syncWithoutDetaching([$specialty->id]);
            }

            // Assign user role if not already assigned
            if (class_exists('\\Spatie\\Permission\\Models\\Role') && !$surgeon->hasRole('user')) {
                $surgeon->assignRole('user');
            }
        }
    }
}
