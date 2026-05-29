<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsPage extends Model
{
    public const SLUGS = [
        'privacy-policy' => 'Privacy & Policy',
        'terms-conditions' => 'Terms & Conditions',
        'refund-policy' => 'Refund Policy',
        'faq' => 'FAQ',
    ];

    protected $fillable = [
        'slug',
        'title',
        'content',
        'meta_title',
        'meta_description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function findBySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }
}
