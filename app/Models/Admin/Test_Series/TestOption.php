<?php

namespace App\Models\Admin\Test_Series;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'status' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(TestQuestion::class, 'question_id');
    }

    public function scopeCorrect($query)
    {
        return $query->where('is_correct', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}