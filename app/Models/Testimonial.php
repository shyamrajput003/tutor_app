<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'feedback',
        'rating',
        'image',
        'icon_class',
        'linkedin',
        'facebook',
        'twitter',
        'instagram',
        'is_active',
        'is_featured',
        'sort_order'
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saved(function () {
            Cache::forget('testimonials_all');
            Cache::forget('testimonials_active');
            Cache::forget('testimonials_featured');
        });
        
        static::deleted(function () {
            Cache::forget('testimonials_all');
            Cache::forget('testimonials_active');
            Cache::forget('testimonials_featured');
        });
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->image && Storage::disk('uploads')->exists($this->image)) {
            return asset('uploads/' . $this->image);
        }
        return asset('assets/frontend/images/testimonial/testimonial-1-1.jpg');
    }

    public function getRatingStarsAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $stars .= '<li><span class="icon-star"></span></li>';
            } else {
                $stars .= '<li><span class="icon-star" style="opacity: 0.3;"></span></li>';
            }
        }
        return $stars;
    }

    public function getExcerptAttribute($length = 150)
    {
        return \Illuminate\Support\Str::limit($this->feedback, $length);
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

    // Static Methods
    public static function getActiveTestimonials($limit = null)
    {
        return Cache::remember('testimonials_active', 3600, function () use ($limit) {
            $query = self::active()->orderBy('sort_order')->orderBy('id', 'desc');
            if ($limit) {
                $query->limit($limit);
            }
            return $query->get();
        });
    }

    public static function getFeaturedTestimonials($limit = 3)
    {
        return Cache::remember('testimonials_featured', 3600, function () use ($limit) {
            return self::active()
                ->featured()
                ->orderBy('sort_order')
                ->limit($limit)
                ->get();
        });
    }
}