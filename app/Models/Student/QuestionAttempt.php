<?php

namespace App\Models\Student;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Admin\Test_Series\TestQuestion;
use App\Models\Student\TestAttempt;
use App\Models\Admin\Test_Series\TestOption;

class QuestionAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_attempt_id',
        'question_id',
        'selected_option_id',
        'descriptive_answer',
        'is_correct',
        'marks_obtained',
        'evaluation_data',
        'evaluation_status',
        'time_spent',
        'answered_at'
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'is_correct' => 'boolean',
        'marks_obtained' => 'decimal:2',
        'evaluation_data' => 'array',
        'time_spent' => 'integer'
    ];

    // Relationships
    public function testAttempt(): BelongsTo
    {
        return $this->belongsTo(TestAttempt::class, 'test_attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(TestQuestion::class, 'question_id');
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(TestOption::class, 'selected_option_id');
    }

    public function getFormattedTimeSpentAttribute()
    {
        $minutes = floor($this->time_spent / 60);
        $seconds = $this->time_spent % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}