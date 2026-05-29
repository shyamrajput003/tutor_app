<?php

namespace App\Models\Admin\Test_Series;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User; // Add this line

class TestSeries extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'subcategory_id',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'duration',
        'total_questions',
        'total_marks',
        'passing_marks',
        'is_paid',
        'price',
        'status',
        'is_featured',
        'is_public',
        'sort_order',
        'role',
        'role_id'
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_paid' => 'boolean',
        'is_featured' => 'boolean',
        'is_public' => 'boolean',
        'price' => 'decimal:2',
        'total_marks' => 'decimal:2',
        'passing_marks' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($testSeries) {
            if (empty($testSeries->slug)) {
                $testSeries->slug = \Str::slug($testSeries->title);
            }
        });

        static::updating(function ($testSeries) {
            if ($testSeries->isDirty('title') && empty($testSeries->slug)) {
                $testSeries->slug = \Str::slug($testSeries->title);
            }
        });
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(TestCategory::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(TestSubcategory::class, 'subcategory_id');
    }

    // ✅ ADD THIS TEACHER RELATIONSHIP
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'role_id')->where('type', 'teacher');
    }

    public function scopePopular($query, $direction = 'desc')
    {
        return $query->withCount('testAttempts')
                    ->orderBy('test_attempts_count', $direction);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(TestQuestion::class, 'test_series_id')->orderBy('sort_order');
    }

    public function activeQuestions(): HasMany
    {
        return $this->hasMany(TestQuestion::class, 'test_series_id')
                    ->where('status', true)
                    ->orderBy('sort_order');
    }

    // ✅ Add test attempts relationship
    public function testAttempts(): HasMany
    {
        return $this->hasMany(\App\Models\Student\TestAttempt::class, 'test_series_id');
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

    public function scopeFree($query)
    {
        return $query->where('is_paid', false);
    }

    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }

    // ✅ Add scope for teacher
    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('role_id', $teacherId);
    }

    /**
     * Frontend test-series listing: Team = admin panel (role not teacher), Tutor = teacher-created.
     */
    public function scopeForCreatorFilter($query, ?string $creator)
    {
        if ($creator === 'team') {
            return $query->where(function ($q) {
                $q->whereNull('role')->orWhere('role', '<>', 'teacher');
            });
        }
        if ($creator === 'tutor') {
            return $query->where('role', 'teacher');
        }

        return $query;
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        })
        ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->when($filters['subcategory_id'] ?? null, function ($query, $subcategoryId) {
            $query->where('subcategory_id', $subcategoryId);
        })
        ->when($filters['title_id'] ?? null, function ($query, $titleId) {
            $query->where('id', $titleId);
        })
        ->when(in_array($filters['creator'] ?? null, ['team', 'tutor'], true), function ($query) use ($filters) {
            $query->forCreatorFilter($filters['creator']);
        })
        ->when($filters['role_id'] ?? null, function ($query, $teacherId) { // ADD THIS
            $query->where('role_id', $teacherId);
        })
        ->when($filters['status'] ?? null, function ($query, $status) {
            if ($status === 'active') {
                $query->active();
            } elseif ($status === 'inactive') {
                $query->where('status', false);
            }
        })
        ->when($filters['type'] ?? null, function ($query, $type) {
            if ($type === 'free') {
                $query->free();
            } elseif ($type === 'paid') {
                $query->paid();
            }
        })
        ->when($filters['featured'] ?? null, function ($query, $featured) {
            if ($featured === 'yes') {
                $query->featured();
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
        });
    }

    // Accessors
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'N/A';
    }

    public function getSubcategoryNameAttribute()
    {
        return $this->subcategory ? $this->subcategory->name : 'N/A';
    }

    // ✅ Add teacher name accessor
    public function getTeacherNameAttribute()
    {
        return $this->teacher ? $this->teacher->name : 'N/A';
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status 
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-danger">Inactive</span>';
    }

    public function getTypeBadgeAttribute()
    {
        return $this->is_paid 
            ? '<span class="badge badge-warning">Paid</span>'
            : '<span class="badge badge-info">Free</span>';
    }

    public function getFeaturedBadgeAttribute()
    {
        return $this->is_featured 
            ? '<span class="badge badge-primary">Featured</span>'
            : '';
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at->format('d M, Y h:i A');
    }

    /**
     * Recalculate total_questions, total_marks and passing_marks from added questions.
     * Passing marks = 35% of total marks.
     */
    public function recalculateTotals(): void
    {
        $questions = $this->questions()->get();
        $totalQuestions = $questions->count();
        $totalMarks = $questions->sum('marks');
        $passingMarks = $totalMarks > 0 ? round($totalMarks * 0.35, 2) : 0;

        $this->updateQuietly([
            'total_questions' => $totalQuestions,
            'total_marks' => $totalMarks,
            'passing_marks' => $passingMarks,
        ]);
    }
}