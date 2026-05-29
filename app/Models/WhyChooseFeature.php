<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WhyChooseFeature extends Model
{
    protected $fillable = [
        'why_choose_us_id',
        'icon',
        'title',
        'description',
        'sort_order',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];
    
    public function whyChooseUs()
    {
        return $this->belongsTo(WhyChooseUs::class);
    }
    
    public function getIconUrlAttribute()
    {
        return $this->icon ? asset('uploads/' . $this->icon) : null;
    }
}