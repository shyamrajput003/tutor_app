<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            
            // User/Student
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('user_type')->default('student'); // student, institute, teacher
            
            // Package
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->string('package_name');
            $table->decimal('package_price', 10, 2);
            
            // Subscription Details
            $table->string('subscription_number')->unique();
            $table->enum('billing_cycle', ['monthly', 'yearly', 'one_time']);
            $table->enum('status', [
                'pending', 
                'active', 
                'expired', 
                'cancelled', 
                'suspended',
                'trial'
            ])->default('pending');
            
            // Dates
            $table->timestamp('starts_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            // Payment
            $table->decimal('amount_paid', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('INR');
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            
            // Auto-renewal
            $table->boolean('auto_renew')->default(true);
            $table->timestamp('next_billing_date')->nullable();
            
            // Access Details
            $table->json('access_details')->nullable(); // What items they can access
            $table->json('usage_stats')->nullable(); // Track usage
            
            // Metadata
            $table->json('metadata')->nullable();
            $table->json('logs')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['package_id', 'status']);
            $table->index('expires_at');
            $table->index('subscription_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
};