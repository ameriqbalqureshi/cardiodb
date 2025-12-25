<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Core seeders for initial lookup data and sample users
        $this->call([
            // First, create permissions and roles
            PermissionSeeder::class,
            
            // Then seed lookup data
            CountriesTableSeeder::class,
            SpecialtiesTableSeeder::class,
            ServicesSeeder::class,
            DiagnosticAndRehabServicesSeeder::class,
            SubscriptionPlansSeeder::class,
            ClinicsTableSeeder::class,
            HealthcareServicesSeeder::class,
            
            // Finally, create users (which need roles to exist)
            UsersAndProfilesSeeder::class,
            SurgeonDataSeeder::class, // Add comprehensive surgeon data
        ]);
    }
}
