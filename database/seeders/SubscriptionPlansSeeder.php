<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            // FREE TIER - 3 months visibility
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Get started with basic listing visibility for 3 months. Perfect for new healthcare facilities to test the platform.',
                'entity_type' => 'clinic',
                'price' => 0.00,
                'annual_price' => 0.00,
                'currency' => 'USD',
                'billing_cycle_days' => 90, // 3 months
                'features' => [
                    'Basic listing visibility for 3 months',
                    'Up to 2 staff members',
                    'Up to 3 services',
                    'Basic contact information',
                    '1 facility photo',
                    'Standard search placement',
                ],
                'max_staff' => 2,
                'max_services' => 3,
                'max_photos' => 1,
                'max_documents' => 0,
                'max_document_size_mb' => 0,
                'featured_listing' => false,
                'priority_placement' => false,
                'analytics_access' => false,
                'social_media_links' => false,
                'contact_form' => true,
                'appointment_booking' => false,
                'verified_badge' => false,
                'custom_branding' => false,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 1,
            ],

            // BASIC TIER
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'description' => 'Essential features for small clinics and healthcare providers looking to establish online presence.',
                'entity_type' => 'clinic',
                'price' => 29.99,
                'annual_price' => 299.90, // ~17% discount (2 months free)
                'currency' => 'USD',
                'billing_cycle_days' => 30,
                'features' => [
                    'Unlimited listing visibility',
                    'Up to 5 staff members',
                    'Up to 8 services',
                    'Full contact information',
                    'Up to 5 facility photos',
                    'Upload 5 documents (brochures, certificates)',
                    'Social media links',
                    'Standard contact form',
                    'Basic analytics',
                ],
                'max_staff' => 5,
                'max_services' => 8,
                'max_photos' => 5,
                'max_documents' => 5,
                'max_document_size_mb' => 10,
                'featured_listing' => false,
                'priority_placement' => false,
                'analytics_access' => true,
                'social_media_links' => true,
                'contact_form' => true,
                'appointment_booking' => false,
                'verified_badge' => false,
                'custom_branding' => false,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 2,
            ],

            // PREMIUM TIER - Most Popular
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'description' => 'Advanced features for growing healthcare facilities with enhanced visibility and professional tools.',
                'entity_type' => 'clinic',
                'price' => 79.99,
                'annual_price' => 799.90, // ~17% discount
                'currency' => 'USD',
                'billing_cycle_days' => 30,
                'features' => [
                    'Priority listing placement',
                    'Up to 15 staff members',
                    'Up to 15 services',
                    'Featured listing badge',
                    'Up to 20 facility photos',
                    'Upload 20 documents',
                    'Advanced analytics dashboard',
                    'Social media integration',
                    'Custom contact form',
                    'Appointment booking system',
                    'Verified facility badge',
                    'Priority customer support',
                    'Email notifications',
                ],
                'max_staff' => 15,
                'max_services' => 15,
                'max_photos' => 20,
                'max_documents' => 20,
                'max_document_size_mb' => 25,
                'featured_listing' => true,
                'priority_placement' => true,
                'analytics_access' => true,
                'social_media_links' => true,
                'contact_form' => true,
                'appointment_booking' => true,
                'verified_badge' => true,
                'custom_branding' => false,
                'is_active' => true,
                'is_popular' => true, // Most popular
                'sort_order' => 3,
            ],

            // ENTERPRISE TIER - Unlimited
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Complete solution for large hospitals and healthcare networks with unlimited resources and premium support.',
                'entity_type' => 'clinic',
                'price' => 199.99,
                'annual_price' => 1999.90, // ~17% discount
                'currency' => 'USD',
                'billing_cycle_days' => 30,
                'features' => [
                    'Premium placement & visibility',
                    'Unlimited staff members',
                    'Unlimited services',
                    'Featured listing with premium badge',
                    'Unlimited facility photos',
                    'Unlimited documents',
                    'Photo gallery with categories',
                    'Comprehensive analytics & reports',
                    'Social media integration',
                    'Custom contact & appointment forms',
                    'Online booking & scheduling',
                    'Verified & trusted facility badge',
                    'Custom branding (colors & logo)',
                    'Dedicated account manager',
                    '24/7 priority support',
                    'API access for integrations',
                    'Custom domain support',
                    'Marketing campaign support',
                ],
                'max_staff' => null, // Unlimited
                'max_services' => null, // Unlimited
                'max_photos' => null, // Unlimited
                'max_documents' => null, // Unlimited
                'max_document_size_mb' => 50,
                'featured_listing' => true,
                'priority_placement' => true,
                'analytics_access' => true,
                'social_media_links' => true,
                'contact_form' => true,
                'appointment_booking' => true,
                'verified_badge' => true,
                'custom_branding' => true,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }

        $this->command->info('Subscription plans seeded successfully!');
        $this->command->info('Plans created: Free (3 months), Basic, Premium, Enterprise (Unlimited)');
    }
}
