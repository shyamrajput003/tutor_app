<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->foreignId('category_id')->constrained('test_categories')->onDelete('cascade');
            $table->foreignId('subcategory_id')->nullable()->constrained('test_subcategories')->onDelete('set null');
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->boolean('is_free')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_popular')->default(false);
            $table->boolean('status')->default(true);
            $table->enum('level', ['beginner', 'intermediate', 'advanced', 'expert'])->default('beginner');
            $table->string('duration')->nullable();
            $table->integer('total_lessons')->default(0);
            $table->integer('total_quizzes')->default(0);
            $table->integer('total_students')->default(0);
            $table->decimal('rating', 3, 1)->default(0);
            $table->integer('total_reviews')->default(0);
            $table->string('thumbnail')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('video_preview_url')->nullable();
            $table->text('requirements')->nullable();
            $table->text('learning_outcomes')->nullable();
            $table->boolean('certificate_available')->default(false);
            $table->boolean('lifetime_access')->default(true);
            $table->integer('access_duration_days')->nullable();
            $table->string('whatsapp_group_link')->nullable();
            $table->string('telegram_group_link')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
            
            $table->index('slug');
            $table->index('category_id');
            $table->index('instructor_id');
            $table->index('is_free');
            $table->index('is_featured');
            $table->index('is_popular');
            $table->index('status');
            $table->index('price');
            $table->index('rating');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};