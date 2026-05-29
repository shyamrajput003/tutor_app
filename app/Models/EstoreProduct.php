<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EstoreProduct extends Model
{
    protected $table = 'estore_products';

    protected $fillable = [
        'user_id', 'class', 'subject', 'title', 'slug', 'description',
        'pricing_type', 'price', 'images', 'pdf_files', 'excel_files',
        'status', 'is_featured', 'type', 'other_type'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'status' => 'boolean',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'download_count' => 'integer'
    ];

    protected $appends = [
        'first_image_url',
        'image_urls',
        'image_url',
        'avg_rating',
        'reviews_count',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });
    }

    // ========== Helper Methods ==========
    
    // ========== Helper Methods ==========

/**
 * Get all images as array
 */
public function getImagesArrayAttribute()
{
    if (empty($this->images)) {
        return [];
    }
    $images = is_array($this->images) ? $this->images : json_decode($this->images, true);
    return $images ?? [];
}

/**
 * Get all PDFs as array
 */
public function getPdfFilesArrayAttribute()
{
    if (empty($this->pdf_files)) {
        return [];
    }
    $pdfs = is_array($this->pdf_files) ? $this->pdf_files : json_decode($this->pdf_files, true);
    return $pdfs ?? [];
}

/**
 * Get all Excels as array
 */
public function getExcelFilesArrayAttribute()
{
    if (empty($this->excel_files)) {
        return [];
    }
    $excels = is_array($this->excel_files) ? $this->excel_files : json_decode($this->excel_files, true);
    return $excels ?? [];
}

/**
 * Get all image URLs
 */
public function getImageUrlsAttribute()
{
    $urls = [];
    foreach ($this->images_array as $image) {
        if (empty($image)) {
            continue;
        }
        if (str_starts_with($image, 'http')) {
            $urls[] = $image;
        } else {
            $urls[] = asset('uploads/' . $image);
        }
    }
    
    if (empty($urls)) {
        $urls[] = asset('assets/admin/images/default-product.jpg');
    }
    
    return $urls;
}

/**
 * Get first image URL (for thumbnail)
 */
public function getFirstImageUrlAttribute()
{
    $images = $this->image_urls;
    return $images[0] ?? asset('assets/admin/images/default-product.jpg');
}

/**
 * Backward-compatible single image accessor used by some views.
 */
public function getImageUrlAttribute()
{
    return $this->first_image_url;
}

/**
 * Rating helpers.
 * If the table has columns, prefer them; otherwise return safe defaults.
 */
public function getAvgRatingAttribute()
{
    if (array_key_exists('avg_rating', $this->attributes)) {
        return (float) ($this->attributes['avg_rating'] ?? 0);
    }

    return 0.0;
}

public function getReviewsCountAttribute()
{
    if (array_key_exists('reviews_count', $this->attributes)) {
        return (int) ($this->attributes['reviews_count'] ?? 0);
    }

    return 0;
}

/**
 * Get all PDF URLs
 */
public function getPdfUrlsAttribute()
{
    $urls = [];
    foreach ($this->pdf_files_array as $pdf) {
        if (!empty($pdf)) {
            $urls[] = asset('uploads/' . $pdf);
        }
    }
    return $urls;
}

/**
 * Get all Excel URLs
 */
public function getExcelUrlsAttribute()
{
    $urls = [];
    foreach ($this->excel_files_array as $excel) {
        if (!empty($excel)) {
            $urls[] = asset('uploads/' . $excel);
        }
    }
    return $urls;
}

/**
 * Get count of images
 */
public function getImagesCountAttribute()
{
    return count($this->images_array);
}

/**
 * Get count of PDFs
 */
public function getPdfsCountAttribute()
{
    return count($this->pdf_files_array);
}

/**
 * Get count of Excels
 */
public function getExcelsCountAttribute()
{
    return count($this->excel_files_array);
}
    
    public function getClassDisplayAttribute()
    {
        return $this->class ?? 'N/A';
    }
    
    public function getSubjectDisplayAttribute()
    {
        return $this->subject ?? 'N/A';
    }

    public function getFinalPriceAttribute()
    {
        return $this->pricing_type == 'free' ? 0 : $this->price;
    }

    public function getPriceDisplayAttribute()
    {
        if ($this->pricing_type == 'free') {
            return '<span class="badge bg-success">FREE</span>';
        }
        return '₹' . number_format($this->price, 2);
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status 
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';
    }
    
    public function incrementViews()
    {
        $this->increment('views_count');
    }
    
    public function incrementDownloads()
    {
        $this->increment('download_count');
    }
}