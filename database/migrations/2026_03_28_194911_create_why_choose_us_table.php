<?php
// database/migrations/2024_01_02_000000_create_why_choose_us_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhyChooseUsTable extends Migration
{
    public function up()
    {
        Schema::create('why_choose_us', function (Blueprint $table) {
            $table->id();
            
            // ========== LEFT SIDE IMAGES ==========
            $table->string('main_image')->nullable(); // why-choose-one-img-1.jpg
            $table->string('second_image')->nullable(); // why-choose-one-img-2.jpg
            
            // Shape images
            $table->string('shape_1')->nullable(); // why-choose-one-shape-1.png (float-bob-y)
            $table->string('shape_2')->nullable(); // why-choose-one-shape-2.png (float-bob-x)
            $table->string('shape_3')->nullable(); // why-choose-one-shape-3.png (float-bob-y)
            $table->string('shape_4')->nullable(); // why-choose-one-shape-4.png
            $table->string('shape_5')->nullable(); // why-choose-one-shape-5.png (img-bounce)
            $table->string('shape_6')->nullable(); // why-choose-one-shape-6.png (float-bob-x)
            $table->string('shape_7')->nullable(); // why-choose-one-shape-7.png (float-bob-y)
            
            // ========== RIGHT SIDE CONTENT ==========
            // Tagline & Title
            $table->string('tagline')->default('Why Choose Us');
            $table->string('title')->default('Built on Trust: Discover Why Our Customers Choose us');
            $table->string('title_shape_image')->nullable(); // section-title-shape-1.png
            $table->text('description')->nullable();
            
            // ========== FEATURES/POINTS (Will use separate table) ==========
            // We'll create a separate table for features
            
            // ========== BUTTON & CLIENT SECTION ==========
            $table->string('button_text')->default('Know More');
            $table->string('button_link')->default('/about');
            
            // Client images
            $table->string('client_image_1')->nullable();
            $table->string('client_image_2')->nullable();
            $table->string('client_image_3')->nullable();
            
            // Statistics
            $table->string('instructor_count')->default('100');
            $table->string('instructor_text')->default('Professional Instructor');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        
        // Create features table
        Schema::create('why_choose_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('why_choose_us_id')
                  ->constrained('why_choose_us')
                  ->onDelete('cascade');
            $table->string('icon')->nullable();
            $table->string('title');
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('why_choose_features');
        Schema::dropIfExists('why_choose_us');
    }
}