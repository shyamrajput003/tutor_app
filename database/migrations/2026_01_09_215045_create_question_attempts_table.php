<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_attempt_id')->constrained('test_attempts')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('test_questions')->onDelete('cascade');
            $table->foreignId('selected_option_id')->nullable()->constrained('test_options')->onDelete('cascade');
            $table->text('descriptive_answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->decimal('marks_obtained', 8, 2)->default(0);
            $table->integer('time_spent')->default(0)->comment('Time spent on this question in seconds');
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('test_attempt_id');
            $table->index('question_id');
            $table->index('is_correct');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_attempts');
    }
};