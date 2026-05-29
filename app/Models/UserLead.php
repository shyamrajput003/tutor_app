<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLead extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'user_type', 
        'ip_address', 'user_agent', 'is_subscribed', 'city', 'subject', 'message'
    ];

    protected $casts = [
        'is_subscribed' => 'boolean',
    ];
}