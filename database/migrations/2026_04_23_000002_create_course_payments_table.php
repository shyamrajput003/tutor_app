<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('enrollment_id');

            $table->string('payment_gateway')->default('payu');
            $table->string('transaction_id')->unique(); // PayU txnid
            $table->string('gateway_payment_id')->nullable(); // PayU mihpayid
            $table->longText('payment_response')->nullable();

            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // pending/success/failed

            // Customer details
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'course_id', 'enrollment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_payments');
    }
};

