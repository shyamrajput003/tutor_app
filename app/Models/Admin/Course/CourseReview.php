<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseReview extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'course_id', 'rating', 'review', 'is_approved', 'is_featured'
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean'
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
    public function getRatingStarsAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $stars .= '<i class="fas fa-star text-warning"></i>';
            } else {
                $stars .= '<i class="far fa-star text-warning"></i>';
            }
        }
        return $stars;
    }

    public function getStatusBadgeAttribute()
    {
        if (!$this->is_approved) {
            return '<span class="badge bg-warning">Pending</span>';
        }
        
        if ($this->is_featured) {
            return '<span class="badge bg-primary">Featured</span>';
        }
        
        return '<span class="badge bg-success">Approved</span>';
    }

    // Scope
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}