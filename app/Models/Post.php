<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'content',
        'post_type',
        'visibility',
        'attachments',
        'event_date',
        'event_location',
        'video_url',
    ];

    protected $casts = [
        'attachments' => 'array',
        'event_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Delete attachments when post is permanently deleted (force deleted)
        static::forceDeleting(function ($post) {
            if ($post->attachments) {
                foreach ($post->attachments as $attachment) {
                    if (isset($attachment['path'])) {
                        Storage::disk('public')->delete($attachment['path']);
                    }
                }
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(PostReaction::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PostComment::class)->whereNull('parent_id');
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(PostComment::class);
    }

    // Helper methods
    public function reactionsCount(): int
    {
        return $this->reactions()->count();
    }

    public function commentsCount(): int
    {
        return $this->allComments()->count();
    }

    public function hasReactedBy(User $user): bool
    {
        return $this->reactions()->where('user_id', $user->id)->exists();
    }
}
