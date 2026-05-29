<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            
            // Package Type
            $table->enum('package_type', ['test_series', 'course', 'bundle'])->default('test_series');
            
            // Billing Types
            $table->enum('billing_type', ['one_time', 'recurring'])->default('one_time');
            $table->enum('billing_cycle', ['monthly', 'yearly', 'one_time'])->default('one_time');
            
            // Pricing
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('discounted_price', 10, 2)->nullable();
            $table->enum('discount_type', ['percentage', 'fixed'])->nullable();
            $table->decimal('discount_value', 10, 2)->nullable();
            
            // Validity
            $table->integer('validity_days')->nullable(); // For one-time purchase
            $table->integer('trial_days')->default(0);
            
            // Features
            $table->json('features')->nullable();
            $table->json('limitations')->nullable();
            
            // Items included
            $table->json('included_items')->nullable(); // Store test_series_ids or course_ids
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            
            // Metadata
            $table->json('metadata')->nullable();
            $table->json('settings')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['package_type', 'is_active']);
            $table->index(['billing_type', 'billing_cycle']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('packages');
    }
};