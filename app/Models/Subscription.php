<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Course\Course;

class Subscription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'user_type',
        'package_id',
        'package_name',
        'package_price',
        'subscription_number',
        'billing_cycle',
        'status',
        'duration_id',
        'duration_name',
        'starts_at',
        'expires_at',
        'trial_ends_at',
        'cancelled_at',
        'amount_paid',
        'discount_amount',
        'currency',
        'payment_method',
        'transaction_id',
        'auto_renew',
        'next_billing_date',
        'access_details',
        'usage_stats',
        'metadata',
        'logs'
    ];

    protected $casts = [
        'access_details' => 'array',
        'usage_stats' => 'array',
        'metadata' => 'array',
        'logs' => 'array',
        'duration_id' => 'integer',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'next_billing_date' => 'datetime',
        'auto_renew' => 'boolean',
        'amount_paid' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'package_price' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($subscription) {
            // Generate unique subscription number
            $subscription->subscription_number = 'SUB-' . strtoupper(uniqid());
            
            // Set start date if not provided
            if (empty($subscription->starts_at)) {
                $subscription->starts_at = now();
            }
            
            // Calculate expiry date based on billing cycle
            if (empty($subscription->expires_at)) {
                $subscription->expires_at = $subscription->calculateExpiryDate();
            }
        });

        static::created(function ($subscription) {
            // Grant access only when subscription is active/trial.
            // Pending subscriptions are created before payment gateway confirmation.
            if (in_array($subscription->status, ['active', 'trial'], true)) {
                $subscription->grantAccess();
            }
        });
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function accessItems(): HasMany
    {
        return $this->hasMany(UserPackageAccess::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'trial']);
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereBetween('expires_at', [now(), now()->addDays($days)]);
    }

    // Accessors
    public function getIsActiveAttribute()
    {
        return in_array($this->status, ['active', 'trial']);
    }

    public function getIsTrialAttribute()
    {
        return $this->status === 'trial';
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->expires_at) {
            return null;
        }
        
        return now()->diffInDays($this->expires_at, false);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'badge-warning',
            'active' => 'badge-success',
            'expired' => 'badge-danger',
            'cancelled' => 'badge-secondary',
            'suspended' => 'badge-dark',
            'trial' => 'badge-info'
        ];
        
        $class = $badges[$this->status] ?? 'badge-secondary';
        
        return '<span class="badge ' . $class . '">' . ucfirst($this->status) . '</span>';
    }

    // Methods
    public function calculateExpiryDate()
    {
        $package = $this->package;
        
        if ($package->billing_type === 'one_time') {
            $days = $package->validity_days ?? 365;
            return now()->addDays($days);
        }
        
        // Recurring billing
        if ($this->billing_cycle === 'monthly') {
            return now()->addMonth();
        } elseif ($this->billing_cycle === 'yearly') {
            return now()->addYear();
        }
        
        return null;
    }

    public function grantAccess()
    {
        $package = $this->package;
        $items = $package->included_items ?? [];
        
        foreach ($items as $itemId) {
            UserPackageAccess::firstOrCreate(
                [
                    'user_id' => $this->user_id,
                    'subscription_id' => $this->id,
                    'package_id' => $this->package_id,
                    'item_type' => $package->package_type,
                    'item_id' => $itemId,
                ],
                [
                    'granted_at' => now(),
                    'expires_at' => $this->expires_at,
                    'is_active' => true,
                ]
            );
        }
    }

    public function revokeAccess()
    {
        $this->accessItems()->update(['is_active' => false]);
    }

    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'auto_renew' => false,
            'metadata' => array_merge($this->metadata ?? [], [
                'cancellation_reason' => $reason,
                'cancelled_by' => auth()->id()
            ])
        ]);
        
        $this->revokeAccess();
    }

    public function renew()
    {
        if (!$this->auto_renew || $this->status !== 'active') {
            return false;
        }
        
        $newSubscription = $this->replicate();
        $newSubscription->starts_at = now();
        $newSubscription->expires_at = $this->calculateExpiryDate();
        $newSubscription->status = 'pending';
        $newSubscription->subscription_number = 'SUB-' . strtoupper(uniqid());
        $newSubscription->save();
        
        return $newSubscription;
    }

    public function hasAccessTo($itemType, $itemId)
    {
        return $this->accessItems()
            ->where('item_type', $itemType)
            ->where('item_id', $itemId)
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }
}