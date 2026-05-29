<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageDuration extends Model
{

    protected $fillable = [
        'name',
        'slug',
        'months',
        'days',
        'type',
        'actual_price',
        'discount_price',
        'is_active',
        'sort_order',
        'metadata'
    ];

    protected $casts = [
        'actual_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
        'metadata' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($duration) {
            if (empty($duration->slug)) {
                $duration->slug = \Str::slug($duration->name);
            }
            
            // Set days based on months if not provided
            if (empty($duration->days) && !empty($duration->months)) {
                $duration->days = $duration->months * 30;
            }
        });
    }

    // Accessors
    public function getFinalPriceAttribute()
    {
        return $this->discount_price ?? $this->actual_price;
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->discount_price || $this->actual_price <= 0) {
            return 0;
        }
        
        return round((($this->actual_price - $this->discount_price) / $this->actual_price) * 100);
    }

    public function getFormattedActualPriceAttribute()
    {
        return '₹' . number_format($this->actual_price, 2);
    }

    public function getFormattedDiscountPriceAttribute()
    {
        return $this->discount_price ? '₹' . number_format($this->discount_price, 2) : null;
    }

    public function getFormattedFinalPriceAttribute()
    {
        return '₹' . number_format($this->final_price, 2);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeTestSeries($query)
    {
        return $query->where('type', 'test_series');
    }

    public function scopeTeacher($query)
    {
        return $query->where('type', 'teacher');
    }
}