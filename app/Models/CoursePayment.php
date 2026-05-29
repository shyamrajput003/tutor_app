<?php

namespace App\Models;

use App\Models\Admin\Course\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CoursePayment extends Model
{
    protected $table = 'course_payments';

    protected $fillable = [
        'user_id',
        'course_id',
        'enrollment_id',
        'payment_gateway',
        'transaction_id',
        'gateway_payment_id',
        'payment_response',
        'amount',
        'status',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'success_redirect',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

