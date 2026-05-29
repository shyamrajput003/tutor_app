<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPackageAccess extends Model
{
    protected $table = 'user_package_access';

    protected $fillable = [
        'user_id',
        'subscription_id',
        'package_id',
        'item_type',
        'item_id',
        'granted_at',
        'expires_at',
        'remaining_attempts',
        'total_attempts',
        'is_active',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'granted_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'remaining_attempts' => 'integer',
        'total_attempts' => 'integer'
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('item_type', $type);
    }

    // Accessors
    public function getIsValidAttribute()
    {
        return $this->is_active && 
            (!$this->expires_at || $this->expires_at > now()) &&
            ($this->remaining_attempts === null || $this->remaining_attempts > 0);
    }

    public function getItemAttribute()
    {
        if ($this->item_type === 'test_series') {
            return \App\Models\Admin\Test_Series\TestSeries::find($this->item_id);
        } elseif ($this->item_type === 'course') {
            return \App\Models\Admin\Course\Course::find($this->item_id);
        }
        
        return null;
    }

    // Methods
    public function decrementAttempts()
    {
        if ($this->remaining_attempts !== null) {
            $this->decrement('remaining_attempts');
        }
    }

    public function incrementAttempts()
    {
        if ($this->remaining_attempts !== null && 
            ($this->total_attempts === null || $this->remaining_attempts < $this->total_attempts)) {
            $this->increment('remaining_attempts');
        }
    }
}