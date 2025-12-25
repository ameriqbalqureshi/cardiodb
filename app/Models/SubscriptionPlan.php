<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'entity_type',
        'price',
        'annual_price',
        'currency',
        'billing_cycle_days',
        'features',
        'max_staff',
        'max_services',
        'max_photos',
        'featured_listing',
        'priority_placement',
        'analytics_access',
        'social_media_links',
        'contact_form',
        'appointment_booking',
        'verified_badge',
        'custom_branding',
        'is_active',
        'is_popular',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'annual_price' => 'decimal:2',
        'max_staff' => 'integer',
        'max_services' => 'integer',
        'max_photos' => 'integer',
        'billing_cycle_days' => 'integer',
        'featured_listing' => 'boolean',
        'priority_placement' => 'boolean',
        'analytics_access' => 'boolean',
        'social_media_links' => 'boolean',
        'contact_form' => 'boolean',
        'appointment_booking' => 'boolean',
        'verified_badge' => 'boolean',
        'custom_branding' => 'boolean',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForClinics($query)
    {
        return $query->where('entity_type', 'clinic');
    }

    public function scopeForBusinesses($query)
    {
        return $query->where('entity_type', 'business');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Helper Methods
    public function isFree(): bool
    {
        return $this->price == 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->isFree()) {
            return 'Free';
        }
        
        return $this->currency . ' ' . number_format($this->price, 2);
    }

    public function getFormattedAnnualPriceAttribute(): string
    {
        if ($this->isFree()) {
            return 'Free';
        }
        
        return $this->currency . ' ' . number_format($this->annual_price, 2);
    }

    public function getFeatureListAttribute(): array
    {
        $features = [];

        // Add limits
        if ($this->max_staff) {
            $features[] = ($this->max_staff >= 999999 ? 'Unlimited' : $this->max_staff) . ' staff members';
        }
        if ($this->max_services) {
            $features[] = ($this->max_services >= 999999 ? 'Unlimited' : $this->max_services) . ' services';
        }
        if ($this->max_photos) {
            $features[] = ($this->max_photos >= 999999 ? 'Unlimited' : $this->max_photos) . ' gallery photos';
        }

        // Add feature flags
        if ($this->featured_listing) {
            $features[] = 'Featured listing in directory';
        }
        if ($this->priority_placement) {
            $features[] = 'Priority search placement';
        }
        if ($this->analytics_access) {
            $features[] = 'Analytics dashboard';
        }
        if ($this->social_media_links) {
            $features[] = 'Social media links';
        }
        if ($this->contact_form) {
            $features[] = 'Contact form';
        }
        if ($this->appointment_booking) {
            $features[] = 'Appointment booking system';
        }
        if ($this->verified_badge) {
            $features[] = 'Verified badge';
        }
        if ($this->custom_branding) {
            $features[] = 'Custom branding options';
        }

        return $features;
    }
}
