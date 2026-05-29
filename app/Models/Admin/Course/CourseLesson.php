<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseLesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id', 'section_id', 'title', 'slug', 'description', 'content',
        'lesson_type', 'video_url', 'video_duration', 'attachment', 'is_preview',
        'sort_order', 'status'
    ];

    protected $casts = [
        'is_preview' => 'boolean',
        'status' => 'boolean',
        'video_duration' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($lesson) {
            if (empty($lesson->slug)) {
                $lesson->slug = \Str::slug($lesson->title);
            }
        });
    }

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
    public function getFormattedDurationAttribute()
    {
        if (!$this->video_duration) return 'N/A';
        
        $hours = floor($this->video_duration / 3600);
        $minutes = floor(($this->video_duration % 3600) / 60);
        $seconds = $this->video_duration % 60;
        
        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }
        
        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getVideoEmbedUrlAttribute()
    {
        if (!$this->video_url) return null;
        
        // Handle YouTube URLs
        if (str_contains($this->video_url, 'youtube.com') || str_contains($this->video_url, 'youtu.be')) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->video_url, $matches);
            
            if (isset($matches[1])) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
        }
        
        // Handle Vimeo URLs
        if (str_contains($this->video_url, 'vimeo.com')) {
            preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches);
            
            if (isset($matches[1])) {
                return 'https://player.vimeo.com/video/' . $matches[1];
            }
        }
        
        return $this->video_url;
    }

    // Scope
    public function scopePreview($query)
    {
        return $query->where('is_preview', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}