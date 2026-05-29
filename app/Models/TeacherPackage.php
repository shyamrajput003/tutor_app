<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeacherPackage extends Model
{
    use SoftDeletes;

    protected $table = 'teacher_packages';

    protected $fillable = [
        'teacher_id',
        'package_id',
        'package_name',
        'package_price',
        'duration_id',
        'duration_name',
        'paid_amount',
        'billing_cycle',
        'status',
        'starts_at',
        'expires_at',
        'features',
        'included_items',
        'metadata'
    ];

    protected $casts = [
        'features' => 'array',
        'included_items' => 'array',
        'metadata' => 'array',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'package_price' => 'decimal:2',
        'paid_amount' => 'decimal:2'
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function getIsActiveAttribute()
    {
        return $this->status === 'active' && 
               (!$this->expires_at || $this->expires_at > now());
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->expires_at) return null;
        return now()->diffInDays($this->expires_at, false);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => 'badge-success',
            'expired' => 'badge-danger',
            'cancelled' => 'badge-secondary',
            'trial' => 'badge-info'
        ];
        
        $class = $badges[$this->status] ?? 'badge-secondary';
        return '<span class="badge ' . $class . '">' . ucfirst($this->status) . '</span>';
    }
}