<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherHiddenDetail extends Model
{
    protected $table = 'teacher_hidden_details';
    
    protected $fillable = [
        'teacher_id',
        'full_address',
        'alternate_phone',
        'whatsapp_number',
        'email_private',
        'qualification_documents',
        'experience_details',
        'video_intro_url',
        'bank_details'
    ];

    protected $casts = [
        'bank_details' => 'array'
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}