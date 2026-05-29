<?php

namespace App\Models\Admin\Test_Series;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestQuestion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'test_series_id',
        'question',
        'slug',
        'question_type',
        'answer',
        'word_limit',
        'answer_format',
        'explanation',
        'marks',
        'sort_order',
        'status',
        'views',
        'helpful_count',
        'not_helpful_count'
    ];

    protected $casts = [
        'status' => 'boolean',
        'marks' => 'integer',
        'sort_order' => 'integer',
        'word_limit' => 'integer'
    ];

    const TYPE_MCQ = 'mcq';
    const TYPE_DESCRIPTIVE = 'descriptive';

    const FORMAT_TEXT = 'text';
    const FORMAT_NUMBER = 'number';
    const FORMAT_DATE = 'date';
    const FORMAT_SHORT_ANSWER = 'short_answer';
    const FORMAT_LONG_ANSWER = 'long_answer';

    public function testSeries(): BelongsTo
    {
        return $this->belongsTo(TestSeries::class, 'test_series_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(TestOption::class, 'question_id')->orderBy('sort_order');
    }

    public function correctOptions(): HasMany
    {
        return $this->hasMany(TestOption::class, 'question_id')->where('is_correct', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeMcq($query)
    {
        return $query->where('question_type', self::TYPE_MCQ);
    }

    public function scopeDescriptive($query)
    {
        return $query->where('question_type', self::TYPE_DESCRIPTIVE);
    }

    public function getQuestionTypeTextAttribute()
    {
        return match($this->question_type) {
            self::TYPE_MCQ => 'Multiple Choice',
            self::TYPE_DESCRIPTIVE => 'Descriptive',
            default => 'Unknown'
        };
    }

    public function getAnswerFormatTextAttribute()
    {
        return match($this->answer_format) {
            self::FORMAT_TEXT => 'Text',
            self::FORMAT_NUMBER => 'Number',
            self::FORMAT_DATE => 'Date',
            self::FORMAT_SHORT_ANSWER => 'Short Answer',
            self::FORMAT_LONG_ANSWER => 'Long Answer',
            default => 'N/A'
        };
    }

    public function getIsMcqAttribute()
    {
        return $this->question_type === self::TYPE_MCQ;
    }

    public function getIsDescriptiveAttribute()
    {
        return $this->question_type === self::TYPE_DESCRIPTIVE;
    }


    public function generateSlug(): void
    {
        if (empty($this->slug)) {
            $baseSlug = \Str::slug(
                \Str::limit(strip_tags($this->question), 80, '')
            );
            $this->slug = $this->id . '-' . ($baseSlug ?: 'question');
            $this->saveQuietly();
        }
    }

    /**
     * Get SEO meta title
     */
    public function getMetaTitleAttribute(): string
    {
        if (!empty($this->testSeries->meta_title)) {
            return str_replace('[question]', $this->question, $this->testSeries->meta_title);
        }
        
        return $this->question . ' - ' . ($this->testSeries->title ?? 'Practice Question');
    }

    /**
     * Get SEO meta description
     */
    public function getMetaDescriptionAttribute(): string
    {
        $description = strip_tags($this->explanation ?? $this->question);
        return \Str::limit($description, 160);
    }

    /**
     * Get canonical URL
     */
    public function getCanonicalUrlAttribute(): string
    {
        return url('/question/' . $this->slug);
    }

    /**
     * Get schema markup for question
     */
    public function getSchemaMarkupAttribute(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Question',
            'name' => $this->question,
            'text' => $this->question,
            'answerCount' => 1,
            'dateCreated' => $this->created_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'url' => url('/')
            ],
            'suggestedAnswer' => [
                '@type' => 'Answer',
                'text' => strip_tags($this->explanation ?? ''),
                'dateCreated' => $this->updated_at->toIso8601String(),
                'url' => $this->canonical_url,
                'author' => [
                    '@type' => 'Organization',
                    'name' => config('app.name')
                ]
            ]
        ];
    }
}