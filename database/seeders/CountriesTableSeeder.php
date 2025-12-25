<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            // Primary Target Region - South Asia
            ['name' => 'Pakistan', 'code' => 'PAK', 'iso2' => 'PK', 'phone_code' => '+92', 'is_active' => true],
            ['name' => 'India', 'code' => 'IND', 'iso2' => 'IN', 'phone_code' => '+91', 'is_active' => true],
            ['name' => 'Bangladesh', 'code' => 'BGD', 'iso2' => 'BD', 'phone_code' => '+880', 'is_active' => true],
            ['name' => 'Sri Lanka', 'code' => 'LKA', 'iso2' => 'LK', 'phone_code' => '+94', 'is_active' => true],
            ['name' => 'Nepal', 'code' => 'NPL', 'iso2' => 'NP', 'phone_code' => '+977', 'is_active' => true],
            ['name' => 'Afghanistan', 'code' => 'AFG', 'iso2' => 'AF', 'phone_code' => '+93', 'is_active' => true],
            
            // Middle East - Major Healthcare Markets
            ['name' => 'United Arab Emirates', 'code' => 'ARE', 'iso2' => 'AE', 'phone_code' => '+971', 'is_active' => true],
            ['name' => 'Saudi Arabia', 'code' => 'SAU', 'iso2' => 'SA', 'phone_code' => '+966', 'is_active' => true],
            ['name' => 'Qatar', 'code' => 'QAT', 'iso2' => 'QA', 'phone_code' => '+974', 'is_active' => true],
            ['name' => 'Kuwait', 'code' => 'KWT', 'iso2' => 'KW', 'phone_code' => '+965', 'is_active' => true],
            ['name' => 'Bahrain', 'code' => 'BHR', 'iso2' => 'BH', 'phone_code' => '+973', 'is_active' => true],
            ['name' => 'Oman', 'code' => 'OMN', 'iso2' => 'OM', 'phone_code' => '+968', 'is_active' => true],
            ['name' => 'Jordan', 'code' => 'JOR', 'iso2' => 'JO', 'phone_code' => '+962', 'is_active' => true],
            ['name' => 'Lebanon', 'code' => 'LBN', 'iso2' => 'LB', 'phone_code' => '+961', 'is_active' => true],
            ['name' => 'Turkey', 'code' => 'TUR', 'iso2' => 'TR', 'phone_code' => '+90', 'is_active' => true],
            ['name' => 'Iran', 'code' => 'IRN', 'iso2' => 'IR', 'phone_code' => '+98', 'is_active' => true],
            ['name' => 'Iraq', 'code' => 'IRQ', 'iso2' => 'IQ', 'phone_code' => '+964', 'is_active' => true],
            ['name' => 'Egypt', 'code' => 'EGY', 'iso2' => 'EG', 'phone_code' => '+20', 'is_active' => true],
            
            // Southeast Asia
            ['name' => 'Malaysia', 'code' => 'MYS', 'iso2' => 'MY', 'phone_code' => '+60', 'is_active' => true],
            ['name' => 'Singapore', 'code' => 'SGP', 'iso2' => 'SG', 'phone_code' => '+65', 'is_active' => true],
            ['name' => 'Thailand', 'code' => 'THA', 'iso2' => 'TH', 'phone_code' => '+66', 'is_active' => true],
            ['name' => 'Indonesia', 'code' => 'IDN', 'iso2' => 'ID', 'phone_code' => '+62', 'is_active' => true],
            ['name' => 'Philippines', 'code' => 'PHL', 'iso2' => 'PH', 'phone_code' => '+63', 'is_active' => true],
            
            // Western Countries - Advanced Healthcare
            ['name' => 'United States', 'code' => 'USA', 'iso2' => 'US', 'phone_code' => '+1', 'is_active' => true],
            ['name' => 'United Kingdom', 'code' => 'GBR', 'iso2' => 'GB', 'phone_code' => '+44', 'is_active' => true],
            ['name' => 'Canada', 'code' => 'CAN', 'iso2' => 'CA', 'phone_code' => '+1', 'is_active' => true],
            ['name' => 'Australia', 'code' => 'AUS', 'iso2' => 'AU', 'phone_code' => '+61', 'is_active' => true],
            ['name' => 'Germany', 'code' => 'DEU', 'iso2' => 'DE', 'phone_code' => '+49', 'is_active' => true],
            ['name' => 'France', 'code' => 'FRA', 'iso2' => 'FR', 'phone_code' => '+33', 'is_active' => true],
            ['name' => 'Switzerland', 'code' => 'CHE', 'iso2' => 'CH', 'phone_code' => '+41', 'is_active' => true],
            ['name' => 'Netherlands', 'code' => 'NLD', 'iso2' => 'NL', 'phone_code' => '+31', 'is_active' => true],
            
            // Other Relevant Countries
            ['name' => 'South Africa', 'code' => 'ZAF', 'iso2' => 'ZA', 'phone_code' => '+27', 'is_active' => true],
            ['name' => 'Kenya', 'code' => 'KEN', 'iso2' => 'KE', 'phone_code' => '+254', 'is_active' => true],
            ['name' => 'Nigeria', 'code' => 'NGA', 'iso2' => 'NG', 'phone_code' => '+234', 'is_active' => true],
            ['name' => 'New Zealand', 'code' => 'NZL', 'iso2' => 'NZ', 'phone_code' => '+64', 'is_active' => true],
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate(
                ['code' => $country['code']],
                $country
            );
        }

        $this->command->info('Countries seeded successfully!');
    }
}
