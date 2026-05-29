<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AboutUs extends Model
{
    protected $fillable = [
        // Left side images
        'left_image_1',
        'left_image_2',
        'shape_1',
        'shape_2',
        'left_shape_1',
        'img_shape_1',
        'experience_box_shape',
        'experience_icon',
        'experience_years',
        'experience_years_text',
        'experience_text',
        'awards_count',
        'awards_text',
        
        // Right side content
        'tagline',
        'title',
        'title_shape_image',
        'description',
        'mission_title',
        'mission_text',
        'mission_icon',
        'vision_title',
        'vision_text',
        'vision_icon',
        'button_text',
        'button_link',
        'live_class_text',
        'live_class_shape',
        'is_active'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saved(function () {
            Cache::forget('about_us_data');
        });
    }

    public static function getData()
    {
        return Cache::remember('about_us_data', 3600, function () {
            return self::where('is_active', true)->first();
        });
    }
    
    // ========== IMAGE URL ACCESSORS ==========
    
    // Left side main images
    public function getLeftImage1UrlAttribute()
    {
        return $this->left_image_1 ? asset('uploads/' . $this->left_image_1) : asset('assets/frontend/images/resources/abou-one-img-1.jpg');
    }
    
    public function getLeftImage2UrlAttribute()
    {
        return $this->left_image_2 ? asset('uploads/' . $this->left_image_2) : asset('assets/frontend/images/resources/abou-one-img-2.jpg');
    }
    
    // Shape images
    public function getShape1UrlAttribute()
    {
        return $this->shape_1 ? asset('uploads/' . $this->shape_1) : asset('assets/frontend/images/shapes/about-one-shape-1.png');
    }
    
    public function getShape2UrlAttribute()
    {
        return $this->shape_2 ? asset('uploads/' . $this->shape_2) : asset('assets/frontend/images/shapes/about-one-shape-2.png');
    }
    
    public function getLeftShape1UrlAttribute()
    {
        return $this->left_shape_1 ? asset('uploads/' . $this->left_shape_1) : asset('assets/frontend/images/shapes/about-one-left-shape-1.png');
    }
    
    public function getImgShape1UrlAttribute()
    {
        return $this->img_shape_1 ? asset('uploads/' . $this->img_shape_1) : asset('assets/frontend/images/shapes/about-one-img-shape-1.png');
    }
    
    public function getExperienceBoxShapeUrlAttribute()
    {
        return $this->experience_box_shape ? asset('uploads/' . $this->experience_box_shape) : asset('assets/frontend/images/shapes/about-one-experience-box-shape.png');
    }
    
    // Experience box
    public function getExperienceIconUrlAttribute()
    {
        return $this->experience_icon ? asset('uploads/' . $this->experience_icon) : asset('assets/frontend/images/icon/about-one-experience-icon.png');
    }
    
    // Right side images
    public function getTitleShapeImageUrlAttribute()
    {
        return $this->title_shape_image ? asset('uploads/' . $this->title_shape_image) : asset('assets/frontend/images/shapes/section-title-shape-1.png');
    }
    
    public function getMissionIconUrlAttribute()
    {
        return $this->mission_icon ? asset('uploads/' . $this->mission_icon) : asset('assets/frontend/images/icon/mission-icon.png');
    }
    
    public function getVisionIconUrlAttribute()
    {
        return $this->vision_icon ? asset('uploads/' . $this->vision_icon) : asset('assets/frontend/images/icon/vision-icon.png');
    }
    
    public function getLiveClassShapeUrlAttribute()
    {
        return $this->live_class_shape ? asset('uploads/' . $this->live_class_shape) : asset('assets/frontend/images/shapes/live-class-shape-1.png');
    }
}