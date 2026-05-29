<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'content',
        'featured_image',
        'author_name',
        'author_image',
        'author_designation',
        'views',
        'comments_count',
        'published_date',
        'is_featured',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'published_date' => 'date',
        'views' => 'integer',
        'comments_count' => 'integer',
        'sort_order' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
            if (empty($blog->published_date)) {
                $blog->published_date = now();
            }
        });
        
        static::updating(function ($blog) {
            if ($blog->isDirty('title')) {
                $blog->slug = Str::slug($blog->title);
            }
        });
        
        static::saved(function () {
            Cache::forget('latest_blogs');
            Cache::forget('featured_blogs');
        });
        
        static::deleted(function ($blog) {
            Cache::forget('latest_blogs');
            Cache::forget('featured_blogs');
        });
    }

    // Accessors
    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image && Storage::disk('uploads')->exists($this->featured_image)) {
            return asset('uploads/' . $this->featured_image);
        }
        return asset('assets/frontend/images/blog/blog-1-1.jpg');
    }

    public function getAuthorImageUrlAttribute()
    {
        if ($this->author_image && Storage::disk('uploads')->exists($this->author_image)) {
            return asset('uploads/' . $this->author_image);
        }
        return asset('assets/frontend/images/blog/blog-one-user-img-1.jpg');
    }

    public function getFormattedDateAttribute()
    {
        return $this->published_date ? $this->published_date->format('F d, Y') : '';
    }

    public function getExcerptAttribute()
    {
        return Str::limit($this->short_description ?? strip_tags($this->content), 120);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePublished($query)
    {
        return $query->where('published_date', '<=', now());
    }

    // Static Methods
    public static function getLatestBlogs($limit = 6)
    {
        return Cache::remember('latest_blogs', 3600, function () use ($limit) {
            return self::active()
                ->published()
                ->orderBy('published_date', 'desc')
                ->orderBy('sort_order', 'asc')
                ->limit($limit)
                ->get();
        });
    }

    public static function getFeaturedBlogs($limit = 3)
    {
        return Cache::remember('featured_blogs', 3600, function () use ($limit) {
            return self::active()
                ->published()
                ->featured()
                ->orderBy('sort_order', 'asc')
                ->limit($limit)
                ->get();
        });
    }

    // Increment views
    public function incrementViews()
    {
        $this->increment('views');
    }
}