<?php

namespace App\Models\Admin\Test_Series;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestCategory extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_TEST_SERIES = 'test_series';
    public const TYPE_COURSES = 'courses';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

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

    // Image URL Accessor
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('uploads/categories/' . $this->image);
        }
        return asset('admin/images/no-image.png'); // Default image
    }

    public static function typeOptions(): array
    {
        return [
            self::TYPE_TEST_SERIES => 'Test Series',
            self::TYPE_COURSES => 'Courses',
        ];
    }

    public function scopeOfType($query, ?string $type)
    {
        return $query->where('type', category_type_normalize($type));
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        })
        ->when($filters['status'] ?? null, function ($query, $status) {
            if ($status === 'active') {
                $query->active();
            } elseif ($status === 'inactive') {
                $query->inactive();
            }
        })
        ->when($filters['date_from'] ?? null, function ($query, $dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        })
        ->when($filters['date_to'] ?? null, function ($query, $dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        })
        ->when($filters['trashed'] ?? null, function ($query, $trashed) {
            if ($trashed === 'with') {
                $query->withTrashed();
            } elseif ($trashed === 'only') {
                $query->onlyTrashed();
            }
        })
        ->when($filters['type'] ?? null, function ($query, $type) {
            $query->ofType($type);
        });
    }

    public function getTypeLabelAttribute(): string
    {
        return self::typeOptions()[$this->type] ?? ucfirst((string) $this->type);
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status 
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-danger">Inactive</span>';
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at->format('d M, Y h:i A');
    }

    // Relationships
    public function subcategories()
    {
        return $this->hasMany(TestSubcategory::class, 'category_id');
    }

    public function testSeries()
    {
        return $this->hasMany(TestSeries::class, 'category_id');
    }

    public function courses()
    {
        return $this->hasMany(\App\Models\Admin\Course\Course::class, 'category_id');
    }
}