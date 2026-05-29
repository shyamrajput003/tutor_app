<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SlidingText extends Model
{
    protected $fillable = [
        'text',
        'hover_text',
        'image',
        'link',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saved(function () {
            Cache::forget('sliding_texts');
        });
        
        static::deleted(function () {
            Cache::forget('sliding_texts');
        });
    }

    public function getImageUrlAttribute()
    {
        if ($this->image && Storage::disk('uploads')->exists($this->image)) {
            return asset('uploads/' . $this->image);
        }
        return asset('assets/frontend/images/shapes/sliding-text-three-shape.png');
    }

    public static function getActiveSlidingTexts()
    {
        return Cache::remember('sliding_texts', 3600, function () {
            return self::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });
    }
}