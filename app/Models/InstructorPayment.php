<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class InstructorPayment extends Model
{
    protected $table = 'instructor_payment';

    protected $fillable = [
        'user_id',
        'teacher_id',
        'payment_gateway',
        'transaction_id',
        'gateway_payment_id',
        'payment_response',
        'amount',
        'original_amount',
        'status',
        'name',
        'email',
        'phone',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}

