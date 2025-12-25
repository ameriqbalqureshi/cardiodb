<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'file_path',
        'file_name',
        'thumbnail_path',
        'file_type',
        'mime_type',
        'file_size',
        'download_count',
        'is_approved',
        'is_public',
        'published_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'download_count' => 'integer',
        'is_approved' => 'boolean',
        'is_public' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug when creating
        static::creating(function ($document) {
            if (empty($document->slug)) {
                $baseSlug = Str::slug($document->title);
                $slug = $baseSlug;
                
                // Only check for active (non-deleted) documents
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $count;
                    $count++;
                }
                
                $document->slug = $slug;
            }

            // Set published_at if is_public
            if ($document->is_public && !$document->published_at) {
                $document->published_at = now();
            }
        });

        // Clean up files and free up slug when soft deleting
        static::deleting(function ($document) {
            // Delete physical files (both soft delete and force delete)
            if ($document->file_path) {
                Storage::disk('library')->delete($document->file_path);
            }
            if ($document->thumbnail_path) {
                Storage::disk('library')->delete($document->thumbnail_path);
            }
            
            // Free up slug if it's a soft delete (not force delete)
            if (!$document->isForceDeleting() && $document->slug) {
                $document->slug = $document->slug . '-deleted-' . time();
                $document->saveQuietly(); // Save without triggering events
            }
        });
    }

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    /**
     * Scopes
     */
    public function scopePublished($query)
    {
        return $query->where('is_public', true)
                     ->where('is_approved', true)
                     ->whereNotNull('published_at');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('file_type', $type);
    }

    public function scopePopular($query, $limit = 10)
    {
        return $query->orderBy('download_count', 'desc')->limit($limit);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('published_at', 'desc')->limit($limit);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Helper Methods
     */
    public function incrementDownloads()
    {
        $this->increment('download_count');
    }

    public function getFileUrl()
    {
        return route('library.download', $this->id);
    }

    public function getThumbnailUrl()
    {
        if ($this->thumbnail_path && Storage::disk('library')->exists($this->thumbnail_path)) {
            return route('library.thumbnail', $this->id);
        }

        // Return default thumbnail based on file type
        return $this->getDefaultThumbnail();
    }

    public function getDefaultThumbnail()
    {
        // Using placeholder image service with custom colors for each type
        $colors = [
            'article' => '4F46E5', // Indigo
            'book' => '10B981', // Green
            'poster' => 'F59E0B', // Amber
            'presentation' => 'EC4899', // Pink
            'video' => 'EF4444', // Red
            'other' => '6B7280', // Gray
        ];
        
        $labels = [
            'article' => 'Article',
            'book' => 'Book',
            'poster' => 'Poster',
            'presentation' => 'Slides',
            'video' => 'Video',
            'other' => 'File',
        ];
        
        $color = $colors[$this->file_type] ?? $colors['other'];
        $label = $labels[$this->file_type] ?? $labels['other'];
        
        return "https://ui-avatars.com/api/?name=" . urlencode($label) . "&size=400&background=" . $color . "&color=fff&bold=true&font-size=0.4";
    }

    public function getFullPath()
    {
        return Storage::disk('library')->path($this->file_path);
    }

    public function getFormattedSize()
    {
        $bytes = $this->file_size;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    public function canEdit($user)
    {
        if (!$user) {
            return false;
        }

        // Document owner can edit
        if ($this->user_id === $user->id) {
            return true;
        }

        // Admin can edit any document
        return $user->hasRole('admin');
    }

    public function canDelete($user)
    {
        return $this->canEdit($user);
    }

    public function isPdf()
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isImage()
    {
        return in_array($this->mime_type, [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp'
        ]);
    }

    public function isVideo()
    {
        return Str::startsWith($this->mime_type, 'video/');
    }
}
