<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('course_sections')->onDelete('cascade'); // Yeh change karein
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('content')->nullable();
            $table->enum('lesson_type', ['video', 'article', 'quiz', 'assignment'])->default('video');
            $table->string('video_url')->nullable();
            $table->integer('video_duration')->nullable()->comment('Duration in seconds');
            $table->string('attachment')->nullable();
            $table->boolean('is_preview')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
            
            $table->index('course_id');
            $table->index('section_id');
            $table->index('slug');
            $table->index('lesson_type');
            $table->index('is_preview');
            $table->index('sort_order');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_lessons');
    }
};