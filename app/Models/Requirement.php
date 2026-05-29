<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Requirement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'user_id',
        'name',
        'mobile_no',
        'email',
        'class_grade_course',
        'subject',
        'required_experience_slots',
        'timings_slot',
        'fee_range_min',
        'fee_range_max',
        'daily_hours',
        'days_in_week',
        'gender_preference',
        'mode',
        'locality_name',
        'pincode',
        'city',
        'state',
        'message',
        'status',
        'is_featured',
        'payment_required',
        'unlock_amount',
        'views',
        'admin_notes',
        'reviewed_by',
        'reviewed_at'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'fee_range_min' => 'decimal:2',
        'fee_range_max' => 'decimal:2',
        'days_in_week' => 'integer',
        'views' => 'integer',
        'reviewed_at' => 'datetime'
    ];

    /**
     * Unlock payment amount: 10% of the average of min/max fee, minimum ₹99 (student panel rule).
     */
    public static function computeUnlockAmount($feeMin, $feeMax): int
    {
        $min = ($feeMin !== null && $feeMin !== '') ? (float) $feeMin : 0.0;
        $max = ($feeMax !== null && $feeMax !== '') ? (float) $feeMax : 0.0;

        if ($min && $max) {
            $average = ($min + $max) / 2;

            return (int) max(99, round($average * 0.10));
        }

        return 99;
    }

    protected static function booted(): void
    {
        static::saving(function (Requirement $requirement) {
            if ($requirement->shouldRegenerateSlug()) {
                $requirement->slug = static::makeUniqueSlug($requirement);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return static::query()
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }

    public function shouldRegenerateSlug(): bool
    {
        if (empty($this->slug)) {
            return true;
        }

        return $this->isDirty([
            'mode',
            'class_grade_course',
            'subject',
            'locality_name',
            'city',
            'state',
            'pincode',
        ]);
    }

    public static function assignUniqueSlug(self $requirement): string
    {
        $slug = static::makeUniqueSlug($requirement);

        if ($requirement->exists && $requirement->slug !== $slug) {
            $requirement->forceFill(['slug' => $slug])->saveQuietly();
        }

        return $slug;
    }

    public static function makeUniqueSlug(self $requirement): string
    {
        $base = generateRequirementUrl($requirement);
        $slug = $base;
        $counter = 1;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($requirement->exists, fn ($query) => $query->where('id', '!=', $requirement->id))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function publicSlug(): string
    {
        return $this->slug ?: static::assignUniqueSlug($this);
    }

    // Relationships
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Increment views count
     */
    public function incrementViews()
    {
        $this->increment('views');
        return $this;
    }
    // ============================================

    // ============= ADD THESE SCOPES =============
    
    /**
     * Scope for approved requirements
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for pending requirements
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for rejected requirements
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope for online requirements
     */
    public function scopeOnline($query)
    {
        return $query->where('mode', 'online');
    }

    /**
     * Scope for offline requirements
     */
    public function scopeOffline($query)
    {
        return $query->where('mode', 'offline');
    }

    /**
     * Scope for featured requirements
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for requirements in a specific city
     */
    public function scopeInCity($query, $city)
    {
        return $query->where('city', 'like', '%' . $city . '%');
    }

    // ============================================

    // Scopes for filtering
    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('mobile_no', 'like', '%' . $search . '%')
                        ->orWhere('subject', 'like', '%' . $search . '%')
                        ->orWhere('message', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('locality_name', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['status'] ?? null, function ($q, $status) {
                if ($status === 'pending') {
                    $q->where('status', 'pending');
                } elseif ($status === 'approved') {
                    $q->where('status', 'approved');
                } elseif ($status === 'rejected') {
                    $q->where('status', 'rejected');
                }
            })
            ->when($filters['mode'] ?? null, function ($q, $mode) {
                $q->where('mode', $mode);
            })
            ->when($filters['gender'] ?? null, function ($q, $gender) {
                $q->where('gender_preference', $gender);
            })
            ->when($filters['city'] ?? null, function ($q, $city) {
                $q->where('city', 'like', '%' . $city . '%');
            })
            ->when($filters['featured'] ?? null, function ($q) {
                $q->where('is_featured', true);
            })
            ->when($filters['min_fee'] ?? null, function ($q, $fee) {
                $q->where('fee_range_min', '>=', $fee);
            })
            ->when($filters['max_fee'] ?? null, function ($q, $fee) {
                $q->where('fee_range_max', '<=', $fee);
            })
            ->when($filters['date_from'] ?? null, function ($q, $date) {
                $q->whereDate('created_at', '>=', Carbon::parse($date));
            })
            ->when($filters['date_to'] ?? null, function ($q, $date) {
                $q->whereDate('created_at', '<=', Carbon::parse($date));
            })
            ->when($filters['trashed'] ?? null, function ($q, $trashed) {
                if ($trashed === 'with') {
                    $q->withTrashed();
                } elseif ($trashed === 'only') {
                    $q->onlyTrashed();
                }
            });
    }

    // Accessors
    public function getFormattedFeeRangeAttribute()
    {
        if ($this->fee_range_min && $this->fee_range_max) {
            return '₹' . number_format($this->fee_range_min) . ' - ₹' . number_format($this->fee_range_max);
        } elseif ($this->fee_range_min) {
            return 'From ₹' . number_format($this->fee_range_min);
        } elseif ($this->fee_range_max) {
            return 'Upto ₹' . number_format($this->fee_range_max);
        }
        return 'Negotiable';
    }

    public function getLocationAttribute()
    {
        $parts = [];
        if ($this->locality_name) $parts[] = $this->locality_name;
        if ($this->city) $parts[] = $this->city;
        if ($this->state) $parts[] = $this->state;
        
        return implode(', ', $parts) ?: 'Location not specified';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'approved' => '<span class="badge bg-success">Approved</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>'
        ];
        
        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger'
        ];
        
        return $colors[$this->status] ?? 'secondary';
    }

    public function getModeBadgeAttribute()
    {
        if ($this->mode === 'online') {
            return '<span class="badge bg-info"><i class="fas fa-video"></i> Online</span>';
        } else {
            return '<span class="badge bg-primary"><i class="fas fa-map-marker-alt"></i> Offline</span>';
        }
    }

    /**
     * Get payments for this requirement
     */
    public function payments()
    {
        return $this->hasMany(RequirementPayment::class, 'requirement_id');
    }

    /**
     * Get completed payments
     */
    public function completedPayments()
    {
        return $this->hasMany(RequirementPayment::class, 'requirement_id')->where('status', 'completed');
    }
    
    /**
     * Count interested teachers (unique teachers who showed interest)
     * Note: This is different from payments - this is for teacher interest before payment
     */
    public function interestedTeachers()
    {
        return $this->belongsToMany(User::class, 'teacher_requirement_interests', 'requirement_id', 'teacher_id')
                    ->withTimestamps();
    }

    /**
     * Check if a specific teacher is interested
     */
    public function isTeacherInterested($teacherId)
    {
        return $this->interestedTeachers()->where('teacher_id', $teacherId)->exists();
    }
    
    /**
     * Count total earnings from this requirement
     */
    public function getTotalEarningsAttribute()
    {
        return $this->completedPayments()->sum('amount') ?? 0;
    }
    
    /**
     * Get admin commission from this requirement
     */
    public function getAdminCommissionAttribute()
    {
        return $this->completedPayments()->sum('admin_commission') ?? 0;
    }
    
    /**
     * Get teacher payouts from this requirement
     */
    public function getTeacherPayoutAttribute()
    {
        return $this->completedPayments()->sum('teacher_amount') ?? 0;
    }
    
}