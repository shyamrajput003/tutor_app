<?php

namespace App\Models\Admin\Test_Series;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestSubcategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'test_subcategories';

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'description',
        'status'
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

        static::creating(function ($subcategory) {
            if (empty($subcategory->slug)) {
                $baseSlug = \Str::slug($subcategory->name);
                $slug = $baseSlug;
                $counter = 1;
                
                // Check if slug exists and append number if needed
                while (self::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $subcategory->slug = $slug;
            }
        });

        static::updating(function ($subcategory) {
            if ($subcategory->isDirty('name')) {
                $baseSlug = \Str::slug($subcategory->name);
                $slug = $baseSlug;
                $counter = 1;
                
                // Check if slug exists (excluding current record) and append number if needed
                while (self::where('slug', $slug)->where('id', '!=', $subcategory->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $subcategory->slug = $slug;
            }
        });
    }

    // Relationship with Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(TestCategory::class, 'category_id');
    }

    public function testSeries()
    {
        return $this->hasMany(TestSeries::class, 'subcategory_id');
    }

    public function courses()
    {
        return $this->hasMany(\App\Models\Admin\Course\Course::class, 'subcategory_id');
    }

    // Scopes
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
        ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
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
        ->when($filters['category_type'] ?? null, function ($query, $type) {
            $query->whereHas('category', fn ($q) => $q->ofType($type));
        });
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return $this->status 
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-danger">Inactive</span>';
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'N/A';
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at->format('d M, Y h:i A');
    }
}