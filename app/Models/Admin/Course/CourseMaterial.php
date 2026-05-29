<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class CourseMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'file_type',
        'access_type',
        'download_count',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'download_count' => 'integer',
        'sort_order' => 'integer',
        'file_size' => 'integer'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getFileUrlAttribute()
    {
        if ($this->file_path && Storage::disk('uploads')->exists($this->file_path)) {
            return asset('uploads/' . $this->file_path);
        }
        return null;
    }

    public function getFileSizeFormattedAttribute()
    {
        if (!$this->file_size) return 'N/A';
        
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } else {
            $bytes = $bytes . ' bytes';
        }
        
        return $bytes;
    }

    public function getAccessTypeBadgeAttribute()
    {
        $badgeClasses = [
            'free' => 'success',
            'paid' => 'warning',
            'enrolled' => 'info'
        ];
        
        $class = $badgeClasses[$this->access_type] ?? 'info';
        $text = ucfirst($this->access_type);
        
        return '<span class="badge bg-' . $class . '">' . $text . '</span>';
    }

    public function getAccessTypeTextAttribute()
    {
        $accessTexts = [
            'free' => 'Free for everyone',
            'paid' => 'Paid students only',
            'enrolled' => 'Enrolled students only'
        ];
        
        return $accessTexts[$this->access_type] ?? 'Enrolled students only';
    }

    // Check if user can access this material
    public function canAccess($user = null)
    {
        if (!$this->is_active) {
            return false;
        }

        switch ($this->access_type) {
            case 'free':
                return true;
                
            case 'paid':
                if (!$user) return false;
                // Check if user has paid for this course
                return $this->course->enrollments()
                    ->where('user_id', $user->id)
                    ->where('payment_status', 'completed')
                    ->exists();
                    
            case 'enrolled':
                if (!$user) return false;
                // Check if user is enrolled
                return $this->course->isEnrolled($user->id);
                
            default:
                return false;
        }
    }

    // Increment download count
    public function incrementDownloadCount()
    {
        $this->download_count++;
        $this->save();
    }

    // Delete file
    public function deleteFile()
    {
        if ($this->file_path && Storage::disk('uploads')->exists($this->file_path)) {
            Storage::disk('uploads')->delete($this->file_path);
        }
    }
}