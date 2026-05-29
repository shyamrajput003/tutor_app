<?php

namespace App\Models\Admin\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'icon',
        'sort_order',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords'
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Appends mein image_url add karo
    protected $appends = ['image_url'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = \Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && empty($category->slug)) {
                $category->slug = \Str::slug($category->name);
            }
        });
    }

    // Relationships
    public function courses()
    {
        return $this->hasMany(Course::class, 'category_id');
    }

    public function subcategories()
    {
        return $this->hasMany(CourseSubcategory::class, 'category_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFilter($query, array $filters)
    {
        return $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        })
        ->when($filters['status'] ?? null, function ($query, $status) {
            if ($status === 'active') {
                $query->where('status', true);
            } elseif ($status === 'inactive') {
                $query->where('status', false);
            }
        });
    }

    // Accessors - Yeh wala fix karo
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            // Check if image path exists
            $imagePath = public_path($this->image);
            
            // Debug ke liye
            \Log::info('Image path: ' . $this->image);
            \Log::info('Full path: ' . $imagePath);
            \Log::info('File exists: ' . (file_exists($imagePath) ? 'Yes' : 'No'));
            
            if (file_exists($imagePath)) {
                return asset($this->image);
            }
        }
        return asset('assets/admin/images/2.jpg');
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status 
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';
    }

    public function getTotalCoursesAttribute()
    {
        return $this->courses()->count();
    }

    public function getTotalSubcategoriesAttribute()
    {
        return $this->subcategories()->count();
    }
}