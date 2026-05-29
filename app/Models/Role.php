<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relationship to courses
     */
    public function courses(): HasMany
    {
        return $this->hasMany(\App\Models\Admin\Course\Course::class, 'role_id');
    }
}
