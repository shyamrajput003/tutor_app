<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile_no');
            $table->string('email')->nullable();
            $table->string('class_grade_course')->nullable();
            $table->string('subject')->nullable();
            $table->string('required_experience_slots')->nullable();
            $table->string('timings_slot')->nullable();
            $table->decimal('fee_range_min', 10, 2)->nullable();
            $table->decimal('fee_range_max', 10, 2)->nullable();
            $table->string('daily_hours')->nullable();
            $table->integer('days_in_week')->nullable();
            $table->enum('gender_preference', ['male', 'female', 'any'])->default('any');
            $table->enum('mode', ['online', 'offline'])->default('online');
            
            // Offline fields
            $table->string('locality_name')->nullable();
            $table->string('pincode')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for faster search
            $table->index(['status', 'mode', 'city']);
            $table->index('pincode');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('requirements');
    }
};