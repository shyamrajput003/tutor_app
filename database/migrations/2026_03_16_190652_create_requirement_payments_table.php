<?php
// database/migrations/2024_03_17_add_razorpay_and_hidden_details_to_existing_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Teacher hidden details table (new)
        if (!Schema::hasTable('teacher_hidden_details')) {
            Schema::create('teacher_hidden_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('teacher_id'); // users table se link
                $table->string('full_address')->nullable();
                $table->string('alternate_phone')->nullable();
                $table->string('whatsapp_number')->nullable();
                $table->string('email_private')->nullable();
                $table->string('qualification_documents')->nullable();
                $table->text('experience_details')->nullable();
                $table->string('video_intro_url')->nullable();
                $table->json('bank_details')->nullable();
                $table->timestamps();
                
                $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
                $table->unique('teacher_id');
            });
        }

        // 2. Requirement payments table (new)
        if (!Schema::hasTable('requirement_payments')) {
            Schema::create('requirement_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('requirement_id');
                $table->unsignedBigInteger('user_id'); // payer
                $table->unsignedBigInteger('teacher_id'); // users.type = teacher
                
                // Payment details
                $table->decimal('amount', 10, 2);
                $table->decimal('admin_commission', 10, 2); // 10%
                $table->decimal('teacher_amount', 10, 2);   // 90%
                
                // Razorpay details
                $table->string('razorpay_order_id')->nullable();
                $table->string('razorpay_payment_id')->nullable();
                $table->string('razorpay_signature')->nullable();
                
                $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
                $table->json('payment_response')->nullable();
                
                // Access tracking
                $table->timestamp('teacher_details_accessed_at')->nullable();
                $table->integer('access_count')->default(0);
                
                $table->timestamps();
                
                $table->foreign('requirement_id')->references('id')->on('requirements')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
                
                $table->index('status');
                $table->index('razorpay_order_id');
            });
        }

        // 3. Add payment_status to requirements table (optional)
        if (!Schema::hasColumn('requirements', 'payment_required')) {
            Schema::table('requirements', function (Blueprint $table) {
                $table->boolean('payment_required')->default(true)->after('status');
                $table->decimal('unlock_amount', 10, 2)->default(99.00)->after('payment_required');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('requirement_payments');
        Schema::dropIfExists('teacher_hidden_details');
        
        if (Schema::hasColumn('requirements', 'payment_required')) {
            Schema::table('requirements', function (Blueprint $table) {
                $table->dropColumn(['payment_required', 'unlock_amount']);
            });
        }
    }
};