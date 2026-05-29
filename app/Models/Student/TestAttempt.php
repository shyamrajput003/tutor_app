<?php

namespace App\Models\Student;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Student\QuestionAttempt;
use App\Models\User;

class TestAttempt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'test_series_id',
        'selected_duration',
        'started_at',
        'ended_at',
        'time_spent',
        'total_questions_attempted',
        'total_correct_answers',
        'total_wrong_answers',
        'total_skipped_questions',
        'total_marks_obtained',
        'percentage',
        'is_completed',
        'is_passed',
        'selected_answers',
        'remarks'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'is_completed' => 'boolean',
        'is_passed' => 'boolean',
        'selected_answers' => 'array',
        'total_marks_obtained' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function testSeries(): BelongsTo
    {
        return $this->belongsTo(TestSeries::class, 'test_series_id');
    }

    public function questionAttempts(): HasMany
    {
        return $this->hasMany(QuestionAttempt::class, 'test_attempt_id');
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    public function scopePassed($query)
    {
        return $query->where('is_passed', true);
    }

    public function scopeFailed($query)
    {
        return $query->where('is_passed', false);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public function getFormattedTimeSpentAttribute()
    {
        $hours = floor($this->time_spent / 3600);
        $minutes = floor(($this->time_spent % 3600) / 60);
        $seconds = $this->time_spent % 60;
        
        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }
        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getAccuracyAttribute()
    {
        if ($this->total_questions_attempted == 0) {
            return 0;
        }
        return round(($this->total_correct_answers / $this->total_questions_attempted) * 100, 2);
    }

    public function getStatusBadgeAttribute()
    {
        if (!$this->is_completed) {
            return '<span class="badge badge-warning">In Progress</span>';
        }
        
        return $this->is_passed 
            ? '<span class="badge badge-success">Passed</span>'
            : '<span class="badge badge-danger">Failed</span>';
    }

    public function getRemainingTimeAttribute()
    {
        if (!$this->started_at || $this->is_completed) {
            return 0;
        }
        
        $totalSeconds = $this->selected_duration * 60;
        $elapsed = now()->diffInSeconds($this->started_at);
        $remaining = $totalSeconds - $elapsed;
        
        return max(0, $remaining);
    }

    public function isTimeUp()
    {
        return $this->remaining_time <= 0 && !$this->is_completed;
    }

    public function scopeFilterHistory($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function($query, $search) {
            $query->whereHas('testSeries', function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%');
            });
        });

        $query->when($filters['test_series_id'] ?? false, function($query, $testSeriesId) {
            $query->where('test_series_id', $testSeriesId);
        });

        $query->when($filters['status'] ?? false, function($query, $status) {
            if ($status === 'passed') {
                $query->where('is_passed', true);
            } elseif ($status === 'failed') {
                $query->where('is_passed', false);
            }
        });

        $query->when($filters['category_id'] ?? false, function($query, $categoryId) {
            $query->whereHas('testSeries.category', function($q) use ($categoryId) {
                $q->where('id', $categoryId);
            });
        });

        $query->when($filters['subcategory_id'] ?? false, function($query, $subcategoryId) {
            $query->whereHas('testSeries.subcategory', function($q) use ($subcategoryId) {
                $q->where('id', $subcategoryId);
            });
        });

        $query->when($filters['date_from'] ?? false, function($query, $dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        });

        $query->when($filters['date_to'] ?? false, function($query, $dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        });

        $query->when($filters['score_from'] ?? false, function($query, $score) {
            $query->where('percentage', '>=', $score);
        });

        $query->when($filters['score_to'] ?? false, function($query, $score) {
            $query->where('percentage', '<=', $score);
        });

        $query->when($filters['duration_from'] ?? false, function($query, $duration) {
            $query->where('time_spent', '>=', $duration);
        });

        $query->when($filters['duration_to'] ?? false, function($query, $duration) {
            $query->where('time_spent', '<=', $duration);
        });

        return $query;
    }
}