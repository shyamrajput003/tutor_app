<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id', 'title', 'description', 'sort_order', 'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class)->orderBy('sort_order');
    }

    public function quizzes()
    {
        return $this->hasMany(CourseQuiz::class)->orderBy('sort_order');
    }

    // Accessors
    public function getTotalLessonsAttribute()
    {
        return $this->lessons()->count();
    }

    public function getTotalQuizzesAttribute()
    {
        return $this->quizzes()->count();
    }

    public function getTotalDurationAttribute()
    {
        return $this->lessons()->sum('video_duration');
    }

    // Scope
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}