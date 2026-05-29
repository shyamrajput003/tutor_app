<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'description', 'short_description', 'category_id', 'subcategory_id',
        'teacher_id', 'role_id', 'price', 'discount_price', 'is_free', 'is_featured', 'is_popular',
        'is_public',
        'status', 'level', 'duration', 'total_lessons', 'total_quizzes', 'total_students',
        'rating', 'total_reviews', 'thumbnail', 'cover_image', 'video_preview_url',
        'requirements', 'learning_outcomes', 'meta_title', 'meta_description', 'meta_keywords',
        'sort_order', 'certificate_available', 'lifetime_access', 'access_duration_days',
        'whatsapp_group_link', 'telegram_group_link','course_pdf',
        'course_pdf_name',
        'course_pdf_size',
        'course_pdf_access',
        'has_course_pdf',
        'pdf_description'
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
        'is_public' => 'boolean',
        'status' => 'boolean',
        'certificate_available' => 'boolean',
        'lifetime_access' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'total_lessons' => 'integer',
        'total_quizzes' => 'integer',
        'total_students' => 'integer',
        'total_reviews' => 'integer',
        'access_duration_days' => 'integer',
        'sort_order' => 'integer',
        'has_course_pdf' => 'boolean',
        'course_pdf_size' => 'integer'
    ];

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = \Str::slug($course->title);
            }
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(\App\Models\Admin\Test_Series\TestCategory::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(\App\Models\Admin\Test_Series\TestSubcategory::class, 'subcategory_id');
    }

    public function teacher()
    {
        return $this->belongsTo(\App\Models\User::class, 'teacher_id');
    }

    /**
     * Alias for backward compatibility
     */
    public function instructor()
    {
        return $this->teacher();
    }

    public function role()
    {
        return $this->belongsTo(\App\Models\Role::class, 'role_id');
    }

    public function sections()
    {
        return $this->hasMany(CourseSection::class)->orderBy('sort_order');
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class, 'course_id');
    }

    public function getTotalLessonsCountAttribute()
    {
        return $this->lessons()->count();
    }

    public function quizzes()
    {
        return $this->hasMany(CourseQuiz::class);
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function reviews()
    {
        return $this->hasMany(CourseReview::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_free', false);
    }

    public function scopeFilter($query, array $filters)
    {
        return $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%");
            });
        })
        ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->when($filters['teacher_id'] ?? $filters['instructor_id'] ?? null, function ($query, $teacherId) {
            $query->where('teacher_id', $teacherId);
        })
        ->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status', $status === 'active');
        })
        ->when($filters['type'] ?? null, function ($query, $type) {
            if ($type === 'free') {
                $query->where('is_free', true);
            } elseif ($type === 'paid') {
                $query->where('is_free', false);
            }
        })
        ->when($filters['featured'] ?? null, function ($query, $featured) {
            if ($featured === 'yes') {
                $query->where('is_featured', true);
            }
        })
        ->when($filters['level'] ?? null, function ($query, $level) {
            $query->where('level', $level);
        })
        ->when($filters['has_materials'] ?? null, function ($query, $hasMaterials) {
            if ($hasMaterials === 'yes') {
                $query->whereHas('materials', function ($q) {
                    $q->where('is_active', true);
                });
            }
        });
    }

    // Accessors
    public function getFinalPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->discount_price && $this->price > 0) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }

    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail && Storage::disk('uploads')->exists($this->thumbnail)) {
            return asset('uploads/' . $this->thumbnail);
        }
        return asset('assets/admin/images/default-course-thumbnail.jpg');
    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image && Storage::disk('uploads')->exists($this->cover_image)) {
            return asset('uploads/' . $this->cover_image);
        }
        return asset('assets/admin/images/default-course-cover.jpg');
    }

    public function getVideoPreviewEmbedUrlAttribute()
    {
        if (!$this->video_preview_url) {
            return null;
        }

        $url = trim($this->video_preview_url);
        $youtubeId = $this->extractYoutubeVideoId($url);

        if ($youtubeId) {
            return 'https://www.youtube.com/embed/' . $youtubeId;
        }

        if (str_contains($url, 'vimeo.com')) {
            preg_match('/vimeo\.com\/(\d+)/', $url, $matches);

            if (isset($matches[1])) {
                return 'https://player.vimeo.com/video/' . $matches[1];
            }
        }

        return $url;
    }

    public function getIsVideoPreviewEmbeddableAttribute()
    {
        if (!$this->video_preview_url) {
            return false;
        }

        $url = $this->video_preview_url;

        return $this->extractYoutubeVideoId($url) !== null
            || str_contains($url, 'vimeo.com');
    }

    public function getIsYoutubeShortPreviewAttribute()
    {
        if (!$this->video_preview_url) {
            return false;
        }

        return (bool) preg_match('/youtube\.com\/shorts\//i', $this->video_preview_url);
    }

    protected function extractYoutubeVideoId(string $url): ?string
    {
        if (preg_match('/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/i', $url, $matches)) {
            return $matches[1];
        }

        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status 
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';
    }

    public function getTypeBadgeAttribute()
    {
        return $this->is_free 
            ? '<span class="badge bg-info">Free</span>'
            : '<span class="badge bg-warning">Paid</span>';
    }

    public function getFeaturedBadgeAttribute()
    {
        return $this->is_featured 
            ? '<span class="badge bg-primary">Featured</span>'
            : '';
    }

    public function getPopularBadgeAttribute()
    {
        return $this->is_popular 
            ? '<span class="badge bg-warning">Popular</span>'
            : '';
    }

    // Calculate course progress for a user
    public function getUserProgress($userId)
    {
        $totalLessons = $this->lessons()->count();
        $completedLessons = 0; // You need to implement lesson completion tracking
        
        if ($totalLessons > 0) {
            return round(($completedLessons / $totalLessons) * 100, 2);
        }
        
        return 0;
    }

    // Check if user is enrolled
    public function isEnrolled($userId)
    {
        return $this->enrollments()
            ->where('user_id', $userId)
            ->where('enrollment_status', 'active')
            ->exists();
    }
    
    public function getCoursePdfUrlAttribute()
    {
        if ($this->course_pdf && Storage::disk('uploads')->exists($this->course_pdf)) {
            return asset('uploads/' . $this->course_pdf);
        }
        return null;
    }

    public function getCoursePdfSizeFormattedAttribute()
    {
        if (!$this->course_pdf_size) return 'N/A';
        
        $bytes = $this->course_pdf_size;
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

    public function getPdfAccessTextAttribute()
    {
        $accessTexts = [
            'free' => 'Free for everyone',
            'paid' => 'Paid students only',
            'enrolled' => 'Enrolled students only'
        ];
        
        return $accessTexts[$this->course_pdf_access] ?? 'Enrolled students only';
    }

    public function getPdfAccessBadgeAttribute()
    {
        $badgeClasses = [
            'free' => 'success',
            'paid' => 'warning',
            'enrolled' => 'info'
        ];
        
        $class = $badgeClasses[$this->course_pdf_access] ?? 'info';
        $text = ucfirst($this->course_pdf_access);
        
        return '<span class="badge bg-' . $class . '">' . $text . '</span>';
    }

    // Check if user can access PDF
    public function canAccessPdf($user = null)
    {
        if (!$this->has_course_pdf || !$this->course_pdf) {
            return false;
        }

        switch ($this->course_pdf_access) {
            case 'free':
                return true;
                
            case 'paid':
                if (!$user) return false;
                // Check if user has paid for this course
                return $this->enrollments()
                    ->where('user_id', $user->id)
                    ->where('payment_status', 'completed')
                    ->exists();
                    
            case 'enrolled':
                if (!$user) return false;
                // Check if user is enrolled
                return $this->isEnrolled($user->id);
                
            default:
                return false;
        }
    }

    // Delete PDF file
    public function deletePdfFile()
    {
        if ($this->course_pdf && Storage::disk('uploads')->exists($this->course_pdf)) {
            Storage::disk('uploads')->delete($this->course_pdf);
        }
        
        $this->update([
            'course_pdf' => null,
            'course_pdf_name' => null,
            'course_pdf_size' => null,
            'has_course_pdf' => false
        ]);
    }

    public function materials()
    {
        return $this->hasMany(CourseMaterial::class)->orderBy('sort_order');
    }

    public function activeMaterials()
    {
        return $this->hasMany(CourseMaterial::class)
            ->where('is_active', true)
            ->orderBy('sort_order');
    }
    
    // Add this accessor:
    public function getHasMaterialsAttribute()
    {
        return $this->materials()->where('is_active', true)->exists();
    }

    public function getMaterialsCountAttribute()
    {
        return $this->materials()->where('is_active', true)->count();
    }
}