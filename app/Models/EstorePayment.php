<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstorePayment extends Model
{
    protected $table = 'estore_payments';

    protected $fillable = [
        'user_id',
        'product_id',
        'payment_gateway',
        'transaction_id',
        'gateway_payment_id',
        'payment_response',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'amount',
        'status',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pincode'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(EstoreProduct::class, 'product_id');
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }
}