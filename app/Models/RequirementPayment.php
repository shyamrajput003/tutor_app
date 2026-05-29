<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequirementPayment extends Model
{
    protected $table = 'requirement_payments';
    
    protected $fillable = [
        'requirement_id',
        'user_id',
        'teacher_id',
        'amount',
        'admin_commission',
        'teacher_amount',
        'payment_gateway',           // new - 'razorpay' or 'payu'
        'transaction_id',            // new - PayU transaction ID
        'payment_gateway_transaction_id', // new - PayU payment ID
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'status',
        'payment_response',
        'teacher_details_accessed_at',
        'access_count'
    ];

    protected $casts = [
        'payment_response' => 'array',
        'teacher_details_accessed_at' => 'datetime',
        'amount' => 'decimal:2',
        'admin_commission' => 'decimal:2',
        'teacher_amount' => 'decimal:2'
    ];

    public function requirement()
    {
        return $this->belongsTo(Requirement::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id')->where('type', 'teacher');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}