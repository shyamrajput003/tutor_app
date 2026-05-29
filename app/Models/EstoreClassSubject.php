<?php
// app/Models/EstoreClassSubject.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstoreClassSubject extends Model
{
    protected $table = 'estore_class_subjects';
    
    protected $fillable = [
        'class_name',
        'subjects',
        'sort_order',
        'status'
    ];
    
    protected $casts = [
        'subjects' => 'array', // Store subjects as JSON
        'status' => 'boolean',
        'sort_order' => 'integer'
    ];
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
    
    // Accessor for formatted subjects
    public function getSubjectsListAttribute()
    {
        if (is_array($this->subjects)) {
            return implode(', ', $this->subjects);
        }
        return $this->subjects;
    }
    
    // Helper to get subjects as array
    public function getSubjectsArrayAttribute()
    {
        if (is_array($this->subjects)) {
            return $this->subjects;
        }
        return [];
    }
}