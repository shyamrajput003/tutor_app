<?php
// app/Models/Package.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Course\Course;

class Package extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'package_type',
        'target_type',
        'subcategory_id',
        'durations',
        'billing_type',
        'billing_cycle',
        'price',
        'discounted_price',
        'discount_type',
        'discount_value',
        'validity_days',
        'trial_days',
        'features',
        'limitations',
        'included_items',
        'is_active',
        'is_popular',
        'is_featured',
        'sort_order',
        'metadata',
        'settings'
    ];

    protected $casts = [
        'features' => 'array',
        'limitations' => 'array',
        'included_items' => 'array',
        'durations' => 'array',
        'metadata' => 'array',
        'settings' => 'array',
        'price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'is_featured' => 'boolean',
        'trial_days' => 'integer',
        'validity_days' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($package) {
            if (empty($package->slug)) {
                $package->slug = \Str::slug($package->name);
            }
            
            // Calculate discounted price if discount exists
            if ($package->discount_type && $package->discount_value) {
                $package->discounted_price = $package->calculateDiscountedPrice();
            }
        });

        static::updating(function ($package) {
            if ($package->isDirty('name') && empty($package->slug)) {
                $package->slug = \Str::slug($package->name);
            }
            
            // Recalculate discounted price if discount changes
            if ($package->isDirty(['discount_type', 'discount_value', 'price'])) {
                $package->discounted_price = $package->calculateDiscountedPrice();
            }
        });
    }

    // Relationships
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class)->where('status', 'active');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('package_type', $type);
    }

    public function scopeRecurring($query)
    {
        return $query->where('billing_type', 'recurring');
    }

    public function scopeOneTime($query)
    {
        return $query->where('billing_type', 'one_time');
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    // Accessors
    public function getFinalPriceAttribute()
    {
        return $this->discounted_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->discounted_price || $this->price <= 0) {
            return 0;
        }
        
        return round((($this->price - $this->discounted_price) / $this->price) * 100);
    }

    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->final_price, 2);
    }

    public function getBillingCycleLabelAttribute()
    {
        $labels = [
            'monthly' => 'Per Month',
            'yearly' => 'Per Year',
            'one_time' => 'One Time'
        ];
        
        return $labels[$this->billing_cycle] ?? $this->billing_cycle;
    }

    public function getIncludedTestSeriesAttribute()
    {
        if ($this->package_type !== 'test_series' || empty($this->included_items)) {
            return collect();
        }
        
        return TestSeries::whereIn('id', $this->included_items)->get();
    }

    public function getIncludedCoursesAttribute()
    {
        if ($this->package_type !== 'course' || empty($this->included_items)) {
            return collect();
        }
        
        return Course::whereIn('id', $this->included_items)->get();
    }

    public function getIncludedItemsCountAttribute()
    {
        return count($this->included_items ?? []);
    }

    // Methods
    public function calculateDiscountedPrice()
    {
        if (!$this->discount_type || !$this->discount_value) {
            return null;
        }
        
        if ($this->discount_type === 'percentage') {
            return round($this->price - ($this->price * $this->discount_value / 100), 2);
        } else {
            return round(max(0, $this->price - $this->discount_value), 2);
        }
    }

    public function getValidityInDays()
    {
        if ($this->billing_type === 'recurring') {
            return $this->billing_cycle === 'monthly' ? 30 : 365;
        }
        
        return $this->validity_days ?? 365; // Default 1 year for one-time
    }

    public function canUserPurchase($user)
    {
        // Check if user already has active subscription
        $activeSubscription = $this->subscriptions()
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'trial'])
            ->first();
            
        if ($activeSubscription) {
            return false;
        }
        
        return true;
    }
    
    public function getFeaturesListAttribute()
    {
        $features = $this->features ?? [];
        
        if (!is_array($features)) {
            $features = [];
        }
        
        // Dynamic features add karo
        $dynamicFeatures = [];
        
        // Package type based features
        if ($this->package_type === 'test_series') {
            $dynamicFeatures[] = $this->included_items_count . ' Test Series Included';
        } elseif ($this->package_type === 'course') {
            $dynamicFeatures[] = $this->included_items_count . ' Courses Included';
        }
        
        // Validity feature
        if ($this->billing_type === 'recurring') {
            $dynamicFeatures[] = ucfirst($this->billing_cycle) . ' Billing';
        } else {
            $dynamicFeatures[] = 'Lifetime Access';
        }
        
        // Trial feature
        if ($this->trial_days > 0) {
            $dynamicFeatures[] = $this->trial_days . ' Days Free Trial';
        }
        
        // Merge features
        $allFeatures = array_merge($features, $dynamicFeatures);
        
        // Return as collection for blade compatibility
        return collect($allFeatures);
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['package_type'] ?? null, function ($q, $type) {
                $q->where('package_type', $type);
            })
            ->when($filters['billing_type'] ?? null, function ($q, $type) {
                $q->where('billing_type', $type);
            })
            ->when($filters['billing_cycle'] ?? null, function ($q, $cycle) {
                $q->where('billing_cycle', $cycle);
            })
            ->when($filters['status'] ?? null, function ($q, $status) {
                if ($status === 'active') {
                    $q->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->when($filters['popular'] ?? null, function ($q) {
                $q->where('is_popular', true);
            })
            ->when($filters['featured'] ?? null, function ($q) {
                $q->where('is_featured', true);
            })
            ->when($filters['min_price'] ?? null, function ($q, $price) {
                $q->where('price', '>=', $price);
            })
            ->when($filters['max_price'] ?? null, function ($q, $price) {
                $q->where('price', '<=', $price);
            })
            ->when($filters['trashed'] ?? null, function ($q, $trashed) {
                if ($trashed === 'with') {
                    $q->withTrashed();
                } elseif ($trashed === 'only') {
                    $q->onlyTrashed();
                }
            });
    }

    public function subcategory()
    {
        return $this->belongsTo(\App\Models\Admin\Test_Series\TestSubcategory::class, 'subcategory_id');
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\Admin\Test_Series\TestCategory::class, 'category_id');
    }
    
    /**
     * Get durations as collection
     */
    public function getDurationsListAttribute()
    {
        $durations = $this->durations ?? [];
        
        if (empty($durations) || !is_array($durations)) {
            return collect([]);
        }
        
        $durationIds = array_keys($durations);
        
        if (empty($durationIds)) {
            return collect([]);
        }
        
        $durationsData = PackageDuration::whereIn('id', $durationIds)
            ->orderBy('months')
            ->get();
        
        if ($durationsData->isEmpty()) {
            return collect([]);
        }
        
        return $durationsData->map(function($duration) use ($durations) {
            $durationData = $durations[$duration->id] ?? [];
            $duration->pivot_actual_price = $durationData['actual_price'] ?? $duration->actual_price;
            $duration->pivot_discount_price = $durationData['discount_price'] ?? $duration->discount_price;
            return $duration;
        });
    }

    /**
     * Get min price from durations
     */
    public function getMinPriceAttribute()
    {
        $durations = $this->durations ?? [];
        if (empty($durations)) {
            return $this->final_price;
        }
        
        $prices = [];
        foreach ($durations as $duration) {
            $prices[] = $duration['discount_price'] ?? $duration['actual_price'] ?? 0;
        }
        
        return !empty($prices) ? min($prices) : $this->final_price;
    }

    /**
     * Get max price from durations
     */
    public function getMaxPriceAttribute()
    {
        $durations = $this->durations ?? [];
        if (empty($durations)) {
            return $this->final_price;
        }
        
        $prices = [];
        foreach ($durations as $duration) {
            $prices[] = $duration['actual_price'] ?? 0;
        }
        
        return !empty($prices) ? max($prices) : $this->final_price;
    }

    /**
     * Check if package has durations
     */
    public function getHasDurationsAttribute()
    {
        return !empty($this->durations) && is_array($this->durations) && count($this->durations) > 0;
    }
}