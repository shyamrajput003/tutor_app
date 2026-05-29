<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('test_series_id')->constrained('test_series')->onDelete('cascade');
            $table->integer('selected_duration')->comment('Duration selected by student in minutes');
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->integer('time_spent')->default(0)->comment('Time spent in seconds');
            $table->integer('total_questions_attempted')->default(0);
            $table->integer('total_correct_answers')->default(0);
            $table->integer('total_wrong_answers')->default(0);
            $table->integer('total_skipped_questions')->default(0);
            $table->decimal('total_marks_obtained', 8, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->boolean('is_completed')->default(false);
            $table->boolean('is_passed')->default(false);
            $table->json('selected_answers')->nullable()->comment('Stores user answers as JSON');
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('test_series_id');
            $table->index('is_completed');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_attempts');
    }
};