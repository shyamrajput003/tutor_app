<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseQuiz extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id', 'section_id', 'title', 'description', 'instructions',
        'duration', 'total_questions', 'passing_percentage', 'max_attempts',
        'is_published', 'published_at', 'starts_at', 'ends_at', 'sort_order', 'status'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'status' => 'boolean',
        'duration' => 'integer',
        'total_questions' => 'integer',
        'max_attempts' => 'integer',
        'passing_percentage' => 'decimal:2',
        'published_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime'
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function section()
    {
        return $this->belongsTo(CourseSection::class);
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        if (!$this->is_published) {
            return 'Draft';
        }
        
        $now = now();
        
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return 'Scheduled';
        }
        
        if ($this->ends_at && $now->gt($this->ends_at)) {
            return 'Ended';
        }
        
        return 'Active';
    }

    public function getStatusBadgeAttribute()
    {
        $status = $this->status_text;
        $badgeClass = 'secondary';
        
        switch ($status) {
            case 'Active':
                $badgeClass = 'success';
                break;
            case 'Draft':
                $badgeClass = 'warning';
                break;
            case 'Scheduled':
                $badgeClass = 'info';
                break;
            case 'Ended':
                $badgeClass = 'danger';
                break;
        }
        
        return '<span class="badge bg-' . $badgeClass . '">' . $status . '</span>';
    }

    // Check if quiz is available
    public function isAvailable()
    {
        if (!$this->is_published || !$this->status) {
            return false;
        }
        
        $now = now();
        
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }
        
        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }
        
        return true;
    }
}