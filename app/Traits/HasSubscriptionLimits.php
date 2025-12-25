<?php

namespace App\Traits;

trait HasSubscriptionLimits
{
    /**
     * Check if clinic can add more staff members
     */
    public function canAddStaff(): bool
    {
        $subscription = $this->activeSubscription;
        
        if (!$subscription) {
            return false; // No subscription, can't add staff
        }

        $plan = $subscription->plan;
        
        // Unlimited staff
        if ($plan->max_staff === null) {
            return true;
        }

        // Check current count against limit
        return $this->users()->count() < $plan->max_staff;
    }

    /**
     * Check if clinic can add more services
     */
    public function canAddServices(): bool
    {
        $subscription = $this->activeSubscription;
        
        if (!$subscription) {
            return false; // No subscription, can't add services
        }

        $plan = $subscription->plan;
        
        // Unlimited services
        if ($plan->max_services === null) {
            return true;
        }

        // Check current count against limit
        return $this->services()->count() < $plan->max_services;
    }

    /**
     * Check if clinic can add more photos
     */
    public function canAddPhotos(): bool
    {
        $subscription = $this->activeSubscription;
        
        if (!$subscription) {
            return false; // No subscription, can't add photos
        }

        $plan = $subscription->plan;
        
        // Unlimited photos
        if ($plan->max_photos === null) {
            return true;
        }

        // For now, we only have 1 picture field, but this can be extended
        return true; // Will be useful when we add gallery feature
    }

    /**
     * Get remaining staff slots
     */
    public function getRemainingStaffSlots(): ?int
    {
        $subscription = $this->activeSubscription;
        
        if (!$subscription) {
            return 0;
        }

        $plan = $subscription->plan;
        
        if ($plan->max_staff === null) {
            return null; // Unlimited
        }

        return max(0, $plan->max_staff - $this->users()->count());
    }

    /**
     * Get remaining service slots
     */
    public function getRemainingServiceSlots(): ?int
    {
        $subscription = $this->activeSubscription;
        
        if (!$subscription) {
            return 0;
        }

        $plan = $subscription->plan;
        
        if ($plan->max_services === null) {
            return null; // Unlimited
        }

        return max(0, $plan->max_services - $this->services()->count());
    }

    /**
     * Check if subscription is expired or inactive
     */
    public function hasExpiredSubscription(): bool
    {
        $subscription = $this->activeSubscription;
        
        if (!$subscription) {
            return true; // No subscription = expired
        }

        // Check if subscription is expired
        if ($subscription->status === 'expired' || $subscription->status === 'cancelled') {
            return true;
        }

        // Check if trial has ended
        if ($subscription->status === 'trial' && $subscription->trial_ends_at && $subscription->trial_ends_at->isPast()) {
            return true;
        }

        // Check if subscription end date has passed
        if ($subscription->ends_at && $subscription->ends_at->isPast()) {
            return true;
        }

        return false;
    }

    /**
     * Check if clinic is visible in public listings
     */
    public function isVisibleInListings(): bool
    {
        // Don't show clinics with expired subscriptions
        if ($this->hasExpiredSubscription()) {
            return false;
        }

        return true;
    }
}
