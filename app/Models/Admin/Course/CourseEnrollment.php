<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'course_id', 'amount_paid', 'payment_method', 'transaction_id',
        'payment_status', 'enrollment_status', 'enrolled_at', 'completed_at',
        'expires_at', 'progress_percentage', 'notes'
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'progress_percentage' => 'decimal:2',
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Accessors
    public function getPaymentStatusBadgeAttribute()
    {
        $badgeClasses = [
            'pending' => 'warning',
            'completed' => 'success',
            'failed' => 'danger',
            'refunded' => 'info'
        ];
        
        $class = $badgeClasses[$this->payment_status] ?? 'secondary';
        
        return '<span class="badge bg-' . $class . '">' . ucfirst($this->payment_status) . '</span>';
    }

    public function getEnrollmentStatusBadgeAttribute()
    {
        $badgeClasses = [
            'pending' => 'warning',
            'active' => 'success',
            'completed' => 'primary',
            'cancelled' => 'danger',
            'expired' => 'warning'
        ];
        
        $class = $badgeClasses[$this->enrollment_status] ?? 'secondary';
        
        return '<span class="badge bg-' . $class . '">' . ucfirst($this->enrollment_status) . '</span>';
    }

    // Check if enrollment is expired
    public function isExpired()
    {
        if ($this->enrollment_status === 'expired') {
            return true;
        }
        
        if ($this->expires_at && now()->gt($this->expires_at)) {
            return true;
        }
        
        return false;
    }

    // Update progress
    public function updateProgress($progress)
    {
        $this->progress_percentage = min(100, max(0, $progress));
        
        if ($this->progress_percentage >= 100) {
            $this->enrollment_status = 'completed';
            $this->completed_at = now();
        }
        
        $this->save();
    }
}