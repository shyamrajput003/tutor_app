<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_package_access', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            
            // Item type (test_series, course, etc.)
            $table->string('item_type');
            $table->unsignedBigInteger('item_id');
            
            // Access details
            $table->timestamp('granted_at');
            $table->timestamp('expires_at')->nullable();
            $table->integer('remaining_attempts')->nullable(); // For limited attempts
            $table->integer('total_attempts')->nullable();
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'item_type', 'item_id']);
            $table->index(['item_type', 'item_id']);
            $table->index('expires_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_package_access');
    }
};