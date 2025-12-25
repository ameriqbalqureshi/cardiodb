<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug when creating
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
                
                // Ensure uniqueness
                $count = 1;
                while (static::where('slug', $category->slug)->exists()) {
                    $category->slug = Str::slug($category->name) . '-' . $count;
                    $count++;
                }
            }
        });
    }

    /**
     * Relationships
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function documents()
    {
        return $this->belongsToMany(Document::class)->withTimestamps();
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRootCategories($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Tree Helper Methods
     */
    public function isRoot()
    {
        return is_null($this->parent_id);
    }

    public function hasChildren()
    {
        return $this->children()->exists();
    }

    public function getAncestors()
    {
        $ancestors = collect();
        $category = $this;

        while ($category->parent) {
            $category = $category->parent;
            $ancestors->prepend($category);
        }

        return $ancestors;
    }

    public function getDescendants()
    {
        $descendants = collect();

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getDescendants());
        }

        return $descendants;
    }

    public function getAllDocuments()
    {
        // Get documents from this category
        $documents = $this->documents;

        // Get documents from all descendant categories
        foreach ($this->getDescendants() as $descendant) {
            $documents = $documents->merge($descendant->documents);
        }

        return $documents->unique('id');
    }

    public function getDocumentCount()
    {
        return $this->documents()->count();
    }

    public function getTotalDocumentCount()
    {
        return $this->getAllDocuments()->count();
    }

    public function getBreadcrumb()
    {
        $breadcrumb = $this->getAncestors();
        $breadcrumb->push($this);
        
        return $breadcrumb;
    }

    public function getDepth()
    {
        return $this->getAncestors()->count();
    }

    public function hasParent($category)
    {
        if ($this->parent_id === $category->id) {
            return true;
        }

        if ($this->parent) {
            return $this->parent->hasParent($category);
        }

        return false;
    }

    /**
     * Get full path (e.g., "Cardiology > Interventional > TAVR")
     */
    public function getFullPath($separator = ' > ')
    {
        return $this->getBreadcrumb()->pluck('name')->implode($separator);
    }

    /**
     * Get all categories as a flat list with proper indentation for display
     */
    public static function getAllWithIndentation($excludeId = null)
    {
        $categories = collect();
        
        $rootCategories = static::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        
        foreach ($rootCategories as $category) {
            if ($excludeId && $category->id == $excludeId) {
                continue;
            }
            static::addCategoryWithChildren($categories, $category, 0, $excludeId);
        }
        
        return $categories;
    }

    /**
     * Recursively add category and its children to collection with indentation
     */
    private static function addCategoryWithChildren($collection, $category, $depth = 0, $excludeId = null)
    {
        $category->indent = str_repeat('—', $depth);
        $category->depth = $depth;
        $collection->push($category);
        
        $children = $category->children()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        
        foreach ($children as $child) {
            if ($excludeId && $child->id == $excludeId) {
                continue;
            }
            static::addCategoryWithChildren($collection, $child, $depth + 1, $excludeId);
        }
    }
}
