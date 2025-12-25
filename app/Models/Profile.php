<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'display_name',
        'designation',
        'experience_years',
        'certifications_text',
        'about',
        'city',
        'state',
        'country_id',
        // ...existing code...
        'personal_phone',
        'business_phone',
        'linkedin_url',
        'facebook_url',
        'instagram_url',
        'youtube_channel',
        'intro_video_url',
        'package_type',
        'is_verified',
        'profile_picture',
        'profile_picture_thumb',
        'visibility_settings',
        'verification_requested_at',
        'verification_evidence',
        'verification_status',
        'verification_notes',
        'view_count',
        'profile_score',
    ];

    protected $casts = [
        'visibility_settings' => 'array',
        'is_verified' => 'boolean',
        'verification_requested_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    // Access clinic through user's clinics (many-to-many)
    public function getClinicAttribute()
    {
        return $this->user ? $this->user->clinics->first() : null;
    }

    // Access specialties through user's specialties (many-to-many)
    public function getSpecialtiesAttribute()
    {
        return $this->user ? $this->user->specialties : collect();
    }

    /**
     * Increment profile view count
     */
    public function incrementViews()
    {
        $this->increment('view_count');
        $this->updateProfileScore();
    }

    /**
     * Calculate and update profile completeness score
     */
    public function updateProfileScore()
    {
        $score = 0;
        $maxScore = 100;
        
        // Basic fields (40 points)
        if ($this->display_name) $score += 5;
        if ($this->designation) $score += 5;
        if ($this->about) $score += 10;
        if ($this->profile_picture) $score += 10;
        if ($this->experience_years) $score += 5;
        if ($this->certifications_text) $score += 5;
        
        // Location (15 points)
        if ($this->city) $score += 5;
        if ($this->state) $score += 5;
        if ($this->country_id) $score += 5;
        
        // Contact (15 points)
        if ($this->personal_phone || $this->business_phone) $score += 10;
        if ($this->user && $this->user->email) $score += 5;
        
        // Social media (10 points)
        $socialCount = 0;
        if ($this->linkedin_url) $socialCount++;
        if ($this->facebook_url) $socialCount++;
        if ($this->instagram_url) $socialCount++;
        if ($this->youtube_channel) $socialCount++;
        $score += min($socialCount * 2.5, 10);
        
        // User data (20 points)
        if ($this->user) {
            if ($this->user->specialties && $this->user->specialties->count() > 0) $score += 10;
            if ($this->user->professional_role_id) $score += 5;
            if ($this->user->clinics && $this->user->clinics->count() > 0) $score += 5;
        }
        
        // Verification bonus
        if ($this->is_verified) $score = min($score + 10, 100);
        
        $this->update(['profile_score' => round($score, 2)]);
        
        return $score;
    }

    /**
     * Get profile ranking score (for sorting)
     */
    public function getRankingScoreAttribute()
    {
        $score = 0;
        
        // Profile completeness (30%)
        $score += $this->profile_score * 0.3;
        
        // View count (20%)
        $score += min($this->view_count / 10, 20);
        
        // Verification (20%)
        if ($this->is_verified) $score += 20;
        
        // User engagement (30%)
        if ($this->user) {
            // Connections
            $connectionCount = $this->user->connections()->count() + $this->user->followers()->count();
            $score += min($connectionCount / 5, 15);
            
            // Posts
            $postCount = $this->user->posts()->count();
            $score += min($postCount / 2, 10);
            
            // Specialties
            $score += min($this->user->specialties->count() * 2, 5);
        }
        
        return round($score, 2);
    }
}
