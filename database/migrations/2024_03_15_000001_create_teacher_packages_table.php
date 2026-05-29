<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('teacher_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->string('package_name');
            $table->decimal('package_price', 10, 2);
            $table->decimal('paid_amount', 10, 2);
            $table->enum('billing_cycle', ['monthly', 'yearly', 'one_time']);
            $table->enum('status', ['active', 'expired', 'cancelled', 'trial'])->default('active');
            $table->timestamp('starts_at');
            $table->timestamp('expires_at')->nullable();
            $table->json('features')->nullable();
            $table->json('included_items')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['teacher_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('teacher_packages');
    }
};