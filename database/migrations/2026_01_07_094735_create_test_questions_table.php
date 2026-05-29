<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_series_id')->constrained('test_series')->onDelete('cascade');
            $table->text('question');
            $table->string('question_type')->default('mcq'); // mcq, true_false, descriptive
            $table->text('explanation')->nullable();
            $table->integer('marks')->default(1);
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
            
            $table->index('test_series_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_questions');
    }
};