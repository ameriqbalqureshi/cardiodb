<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\Country;
use App\Models\Service;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class ClinicsTableSeeder extends Seeder
{
    public function run(): void
    {
        $usa = Country::where('code', 'USA')->first();
        $uk = Country::where('code', 'GBR')->first();
        $india = Country::where('code', 'IND')->first();

        $clinics = [
            [
                'name' => 'City Cardiac Center',
                'city' => 'New York',
                'state' => 'NY',
                'address' => '123 Heart Street, Manhattan',
                'country_id' => $usa?->id,
                'latitude' => 40.7128,
                'longitude' => -74.0060,
                'plan' => 'premium', // Premium plan
                'services' => ['Cardiac Surgery', 'Angiography', 'CCU', 'CT Scan'],
            ],
            [
                'name' => 'Regional Heart Hospital',
                'city' => 'London',
                'state' => 'England',
                'address' => '12 Harley Street',
                'country_id' => $uk?->id,
                'latitude' => 51.5074,
                'longitude' => -0.1278,
                'plan' => 'enterprise', // Enterprise plan
                'services' => ['Cardiac Surgery', 'Angiography', 'CCU', 'Emergency Department', 'MRI', 'CT Scan', 'Echocardiography', 'Catheterization Lab'],
            ],
            [
                'name' => 'University Cardiac Institute',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'address' => '1 Medical Campus Road',
                'country_id' => $india?->id,
                'latitude' => 19.0760,
                'longitude' => 72.8777,
                'plan' => 'basic', // Basic plan
                'services' => ['CCU', 'Emergency Department', 'Echocardiography'],
            ],
        ];

        foreach ($clinics as $clinicData) {
            // Extract plan and services
            $planSlug = $clinicData['plan'];
            $serviceNames = $clinicData['services'];
            unset($clinicData['plan'], $clinicData['services']);

            // Create or update clinic
            $clinic = Clinic::updateOrCreate(['name' => $clinicData['name']], $clinicData);

            // Attach services
            $services = Service::whereIn('name', $serviceNames)->pluck('id');
            $clinic->services()->sync($services);

            // Create subscription
            $plan = SubscriptionPlan::where('slug', $planSlug)->first();
            if ($plan) {
                Subscription::updateOrCreate(
                    [
                        'subscribable_type' => Clinic::class,
                        'subscribable_id' => $clinic->id,
                    ],
                    [
                        'subscription_plan_id' => $plan->id,
                        'status' => 'active',
                        'starts_at' => now(),
                        'ends_at' => now()->addDays($plan->billing_cycle_days),
                        'next_billing_date' => now()->addDays($plan->billing_cycle_days),
                        'amount_paid' => $plan->price,
                        'auto_renew' => true,
                    ]
                );
            }
        }
    }
}
