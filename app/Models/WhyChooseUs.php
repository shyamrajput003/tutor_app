<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class WhyChooseUs extends Model
{
    protected $fillable = [
        // Left side images
        'main_image',
        'second_image',
        'shape_1',
        'shape_2',
        'shape_3',
        'shape_4',
        'shape_5',
        'shape_6',
        'shape_7',
        
        // Right side content
        'tagline',
        'title',
        'title_shape_image',
        'description',
        
        // Button & Client
        'button_text',
        'button_link',
        'client_image_1',
        'client_image_2',
        'client_image_3',
        'instructor_count',
        'instructor_text',
        
        'is_active'
    ];
    
    protected static function boot()
    {
        parent::boot();
        
        static::saved(function () {
            Cache::forget('why_choose_us_data');
        });
    }
    
    public static function getData()
    {
        return Cache::remember('why_choose_us_data', 3600, function () {
            return self::with(['features' => function($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])->where('is_active', true)->first();
        });
    }
    
    public function features()
    {
        return $this->hasMany(WhyChooseFeature::class);
    }
    
    // Image URL Accessors
    public function getMainImageUrlAttribute()
    {
        return $this->main_image ? asset('uploads/' . $this->main_image) : asset('assets/frontend/images/resources/why-choose-one-img-1.jpg');
    }
    
    public function getSecondImageUrlAttribute()
    {
        return $this->second_image ? asset('uploads/' . $this->second_image) : asset('assets/frontend/images/resources/why-choose-one-img-2.jpg');
    }
    
    public function getShape1UrlAttribute()
    {
        return $this->shape_1 ? asset('uploads/' . $this->shape_1) : asset('assets/frontend/images/shapes/why-choose-one-shape-1.png');
    }
    
    public function getShape2UrlAttribute()
    {
        return $this->shape_2 ? asset('uploads/' . $this->shape_2) : asset('assets/frontend/images/shapes/why-choose-one-shape-2.png');
    }
    
    public function getShape3UrlAttribute()
    {
        return $this->shape_3 ? asset('uploads/' . $this->shape_3) : asset('assets/frontend/images/shapes/why-choose-one-shape-3.png');
    }
    
    public function getShape4UrlAttribute()
    {
        return $this->shape_4 ? asset('uploads/' . $this->shape_4) : asset('assets/frontend/images/shapes/why-choose-one-shape-4.png');
    }
    
    public function getShape5UrlAttribute()
    {
        return $this->shape_5 ? asset('uploads/' . $this->shape_5) : asset('assets/frontend/images/shapes/why-choose-one-shape-5.png');
    }
    
    public function getShape6UrlAttribute()
    {
        return $this->shape_6 ? asset('uploads/' . $this->shape_6) : asset('assets/frontend/images/shapes/why-choose-one-shape-6.png');
    }
    
    public function getShape7UrlAttribute()
    {
        return $this->shape_7 ? asset('uploads/' . $this->shape_7) : asset('assets/frontend/images/shapes/why-choose-one-shape-7.png');
    }
    
    public function getTitleShapeImageUrlAttribute()
    {
        return $this->title_shape_image ? asset('uploads/' . $this->title_shape_image) : asset('assets/frontend/images/shapes/section-title-shape-1.png');
    }
    
    public function getClientImage1UrlAttribute()
    {
        return $this->client_image_1 ? asset('uploads/' . $this->client_image_1) : asset('assets/frontend/images/resources/why-choose-one-client-img-1.jpg');
    }
    
    public function getClientImage2UrlAttribute()
    {
        return $this->client_image_2 ? asset('uploads/' . $this->client_image_2) : asset('assets/frontend/images/resources/why-choose-one-client-img-2.jpg');
    }
    
    public function getClientImage3UrlAttribute()
    {
        return $this->client_image_3 ? asset('uploads/' . $this->client_image_3) : asset('assets/frontend/images/resources/why-choose-one-client-img-3.jpg');
    }
}