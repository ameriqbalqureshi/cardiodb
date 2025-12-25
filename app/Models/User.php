<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use App\Models\Profile;
use App\Models\Clinic;
use App\Models\Specialty;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'professional_role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function clinics()
    {
        return $this->belongsToMany(Clinic::class)->withTimestamps();
    }

    public function specialties()
    {
        return $this->belongsToMany(Specialty::class)->withTimestamps();
    }

    public function professionalRole()
    {
        return $this->belongsTo(ProfessionalRole::class);
    }

    // Social network relationships
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Connections where this user is the requester
    public function sentConnections()
    {
        return $this->hasMany(Connection::class, 'requester_id');
    }

    // Connections where this user is the recipient
    public function receivedConnections()
    {
        return $this->hasMany(Connection::class, 'recipient_id');
    }

    // Get all accepted connections (network)
    public function connections()
    {
        $sentAccepted = $this->sentConnections()->accepted()->pluck('recipient_id');
        $receivedAccepted = $this->receivedConnections()->accepted()->pluck('requester_id');
        
        return User::whereIn('id', $sentAccepted->merge($receivedAccepted))->get();
    }

    // Library documents relationship
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Messages relationships
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function unreadMessagesCount()
    {
        return $this->receivedMessages()->whereNull('read_at')->count();
    }

    // Check if connected with another user
    public function isConnectedWith(User $user): bool
    {
        return Connection::where(function ($query) use ($user) {
            $query->where('requester_id', $this->id)
                  ->where('recipient_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                  ->where('recipient_id', $this->id);
        })->where('status', 'accepted')->exists();
    }

    // Check if connection request is pending
    public function hasPendingConnectionWith(User $user): bool
    {
        return Connection::where(function ($query) use ($user) {
            $query->where('requester_id', $this->id)
                  ->where('recipient_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                  ->where('recipient_id', $this->id);
        })->where('status', 'pending')->exists();
    }

    /**
     * Boot the model and add event listeners.
     */
    protected static function boot()
    {
        parent::boot();

        // Clean up related files when user is deleted
        static::deleting(function ($user) {
            // Delete profile picture files if they exist
            if ($user->profile) {
                if ($user->profile->profile_picture) {
                    Storage::disk('public')->delete($user->profile->profile_picture);
                }
                if ($user->profile->profile_picture_thumb) {
                    Storage::disk('public')->delete($user->profile->profile_picture_thumb);
                }
                if ($user->profile->verification_evidence_path) {
                    Storage::disk('public')->delete($user->profile->verification_evidence_path);
                }
            }
            
            // Note: The profile and pivot table records will be automatically
            // deleted by database CASCADE constraints
        });
    }

    /**
     * Get formatted user role name
     */
    public function getUserRoleName(): string
    {
        return $this->professionalRole?->name ?? 'Unknown Role';
    }

    /**
     * Get all available user roles (deprecated - use ProfessionalRole model)
     * Kept for backward compatibility during migration
     */
    public static function getUserRoles(): array
    {
        return ProfessionalRole::active()->ordered()->pluck('name', 'slug')->toArray();
    }
}
