<?php
// database/migrations/2024_01_01_000000_create_estore_payments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstorePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('estore_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->string('razorpay_payment_id')->unique();
            $table->string('razorpay_order_id');
            $table->string('razorpay_signature');
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('success');
            
            // Customer details
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();
            
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('product_id')->references('id')->on('estore_products')->onDelete('cascade');
            
            $table->index(['user_id', 'product_id']);
            $table->index('razorpay_payment_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('estore_payments');
    }
}