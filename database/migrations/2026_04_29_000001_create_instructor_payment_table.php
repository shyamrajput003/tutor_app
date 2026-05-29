<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructor_payment', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('teacher_id')->index();

            $table->string('payment_gateway')->default('payu');
            $table->string('transaction_id')->unique();
            $table->string('gateway_payment_id')->nullable();
            $table->longText('payment_response')->nullable();

            $table->decimal('amount', 10, 2); // payable
            $table->decimal('original_amount', 10, 2)->nullable(); // crossed/actual
            $table->string('status')->default('pending')->index(); // pending|success|failed

            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'teacher_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_payment');
    }
};

