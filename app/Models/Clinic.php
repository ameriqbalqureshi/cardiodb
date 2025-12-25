<?php

namespace App\Models;

use App\Traits\HasSubscriptionLimits;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    use HasFactory, HasSubscriptionLimits;

    protected $fillable = [
        'name',
        'facility_type',
        'address',
        'city',
        'state',
        'country_id',
        'phone',
        'about',
        'specialization_focus',
        'equipment_list',
        'operating_hours',
        'accreditation',
        'home_service_available',
        'online_reports',
        'emergency_services',
        'picture',
        'latitude',
        'longitude',
        'view_count',
        'ranking_score',
    ];

    protected $casts = [
        'equipment_list' => 'array',
        'operating_hours' => 'array',
        'home_service_available' => 'boolean',
        'online_reports' => 'boolean',
        'emergency_services' => 'boolean',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function services()
    {
        return $this->belongsToMany(Service::class)->withTimestamps();
    }

    public function photos()
    {
        return $this->hasMany(ClinicPhoto::class)->orderBy('order')->orderBy('created_at');
    }

    public function primaryPhoto()
    {
        return $this->hasOne(ClinicPhoto::class)->where('is_primary', true);
    }

    public function subscriptions()
    {
        return $this->morphMany(Subscription::class, 'subscribable');
    }

    public function subscription()
    {
        return $this->morphOne(Subscription::class, 'subscribable')
            ->where(function($query) {
                $query->where('status', 'active')
                    ->orWhere('status', 'trial');
            })
            ->where(function($query) {
                $query->where(function($q) {
                    $q->whereNull('ends_at')
                      ->orWhere('ends_at', '>', now());
                })
                ->orWhere(function($q) {
                    $q->whereNotNull('trial_ends_at')
                      ->where('trial_ends_at', '>', now());
                });
            })
            ->latest();
    }

    public function activeSubscription()
    {
        return $this->morphOne(Subscription::class, 'subscribable')
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->latest();
    }

    public function hasActiveSubscription()
    {
        return $this->activeSubscription()->exists();
    }

    public function hasExpiredSubscription()
    {
        return $this->subscriptions()
            ->where(function($query) {
                $query->where('ends_at', '<=', now())
                    ->orWhere(function($q) {
                        $q->where('status', 'trial')
                          ->where('trial_ends_at', '<=', now());
                    });
            })
            ->where('status', '!=', 'canceled')
            ->exists();
    }

    public function isOnFreePlan()
    {
        $subscription = $this->activeSubscription;
        return !$subscription || ($subscription && $subscription->plan && $subscription->plan->isFree());
    }

    /**
     * Increment clinic view count
     */
    public function incrementViews()
    {
        $this->increment('view_count');
        $this->updateRankingScore();
    }

    /**
     * Calculate and update ranking score
     */
    public function updateRankingScore()
    {
        $score = 0;
        
        // View count (20%)
        $score += min($this->view_count / 10, 20);
        
        // Staff size (20%)
        $staffCount = $this->users()->count();
        $score += min($staffCount * 2, 20);
        
        // Services diversity (15%)
        $serviceCount = $this->services()->count();
        $score += min($serviceCount * 1.5, 15);
        
        // Photo gallery (10%)
        $photoCount = $this->photos()->count();
        $score += min($photoCount * 2, 10);
        
        // Profile completeness (15%)
        $completeness = 0;
        if ($this->name) $completeness += 3;
        if ($this->about) $completeness += 3;
        if ($this->address) $completeness += 2;
        if ($this->phone) $completeness += 2;
        if ($this->city && $this->country_id) $completeness += 2;
        if ($this->latitude && $this->longitude) $completeness += 2;
        if ($this->photos()->count() > 0 || $this->picture) $completeness += 1;
        $score += $completeness;
        
        // Subscription tier (20%)
        $subscription = $this->activeSubscription;
        if ($subscription && $subscription->plan) {
            $plan = $subscription->plan;
            if ($plan->slug === 'enterprise') {
                $score += 20;
            } elseif ($plan->slug === 'premium') {
                $score += 15;
            } elseif ($plan->slug === 'professional') {
                $score += 10;
            } elseif ($plan->slug === 'basic') {
                $score += 5;
            }
        }
        
        // Facility type bonus (10%)
        if ($this->facility_type) {
            // Premium facility types get bonus
            if (in_array($this->facility_type, ['hospital', 'diagnostic_center', 'imaging_center'])) {
                $score += 5;
            }
        }
        
        // Equipment/Specialization (10%)
        if ($this->equipment_list && is_array($this->equipment_list) && count($this->equipment_list) > 0) {
            $score += min(count($this->equipment_list) * 2, 10);
        } elseif ($this->specialization_focus) {
            $score += 5;
        }
        
        // Accreditation bonus (10%)
        if ($this->accreditation) {
            $score += 10;
        }
        
        // Additional services bonus (5%)
        $bonusServices = 0;
        if ($this->home_service_available) $bonusServices += 2;
        if ($this->online_reports) $bonusServices += 2;
        if ($this->emergency_services) $bonusServices += 1;
        $score += $bonusServices;
        
        $this->update(['ranking_score' => round($score, 2)]);
        
        return $score;
    }

    /**
     * Get facility type label
     */
    public function getFacilityTypeLabel()
    {
        return match($this->facility_type) {
            'hospital' => 'Hospital',
            'clinic' => 'Clinic',
            'diagnostic_center' => 'Diagnostic Center',
            'imaging_center' => 'Imaging Center',
            'laboratory' => 'Medical Laboratory',
            'rehabilitation_center' => 'Rehabilitation Center',
            'physiotherapy_center' => 'Physiotherapy Center',
            'biomedical_engineering' => 'Biomedical Engineering Services',
            'biomedical_sales' => 'Biomedical Sales & Distribution',
            'medical_supplies' => 'Medical Supplies & Disposables',
            'other' => 'Healthcare Facility',
            default => 'Healthcare Facility',
        };
    }

    /**
     * Check if facility is diagnostic/imaging type
     */
    public function isDiagnosticFacility()
    {
        return in_array($this->facility_type, ['diagnostic_center', 'imaging_center', 'laboratory']);
    }

    /**
     * Check if facility is rehabilitation type
     */
    public function isRehabilitationFacility()
    {
        return in_array($this->facility_type, ['rehabilitation_center', 'physiotherapy_center']);
    }

    /**
     * Scope for filtering by facility type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('facility_type', $type);
    }

    /**
     * Scope for diagnostic facilities
     */
    public function scopeDiagnostic($query)
    {
        return $query->whereIn('facility_type', ['diagnostic_center', 'imaging_center', 'laboratory']);
    }

    /**
     * Scope for rehabilitation facilities
     */
    public function scopeRehabilitation($query)
    {
        return $query->whereIn('facility_type', ['rehabilitation_center', 'physiotherapy_center']);
    }

    /**
     * Scope for hospitals and clinics
     */
    public function scopeHospitalsAndClinics($query)
    {
        return $query->whereIn('facility_type', ['hospital', 'clinic']);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // When deleting a clinic, also delete all photos and files
        static::deleting(function ($clinic) {
            // Delete all gallery photos (this will trigger ClinicPhoto's deleting event)
            $clinic->photos()->each(function ($photo) {
                $photo->delete();
            });

            // Delete main picture if exists
            if ($clinic->picture && \Storage::disk('public')->exists($clinic->picture)) {
                \Storage::disk('public')->delete($clinic->picture);
            }
        });
    }
}
