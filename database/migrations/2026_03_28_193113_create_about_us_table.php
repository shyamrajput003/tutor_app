<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAboutUsTable extends Migration
{
    public function up()
    {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            
            // ========== LEFT SIDE IMAGES ==========
            // Main images
            $table->string('left_image_1')->nullable(); // abou-one-img-1.jpg
            $table->string('left_image_2')->nullable(); // abou-one-img-2.jpg
            
            // Shape images
            $table->string('shape_1')->nullable(); // about-one-shape-1.png
            $table->string('shape_2')->nullable(); // about-one-shape-2.png
            $table->string('left_shape_1')->nullable(); // about-one-left-shape-1.png (rotate-me)
            $table->string('img_shape_1')->nullable(); // about-one-img-shape-1.png (float-bob-y)
            $table->string('experience_box_shape')->nullable(); // about-one-experience-box-shape.png
            
            // Experience box
            $table->string('experience_icon')->nullable(); // about-one-experience-icon.png
            $table->string('experience_years')->default('25');
            $table->string('experience_years_text')->default('Years');
            $table->string('experience_text')->default('of experience');
            
            // Awards box
            $table->string('awards_count')->default('45');
            $table->string('awards_text')->default('Awards Winning');
            
            // ========== RIGHT SIDE CONTENT ==========
            // Tagline
            $table->string('tagline')->default('About Us');
            
            // Title
            $table->string('title')->default('Our Story: Built On Values, Driven By Innovation');
            $table->string('title_shape_image')->nullable(); // Title ke saath wali shape
            
            // Description
            $table->text('description')->nullable();
            
            // Mission Section
            $table->string('mission_title')->default('Our Mission:');
            $table->text('mission_text')->nullable();
            $table->string('mission_icon')->nullable();
            
            // Vision Section
            $table->string('vision_title')->default('Our Vision');
            $table->text('vision_text')->nullable();
            $table->string('vision_icon')->nullable();
            
            // Button & Live Class
            $table->string('button_text')->default('Know More');
            $table->string('button_link')->default('/about');
            $table->string('live_class_text')->default('Live Class');
            $table->string('live_class_shape')->nullable();
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('about_us');
    }
}