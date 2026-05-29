<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('export_import_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('test_series_id')->constrained('test_series')->onDelete('cascade');
            $table->enum('activity_type', ['export', 'import']);
            $table->string('file_name');
            $table->string('file_path')->nullable();
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->integer('records_processed')->default(0);
            $table->integer('error_count')->default(0);
            $table->text('error_message')->nullable();
            $table->string('log_file')->nullable();
            $table->boolean('has_file')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('export_import_activities');
    }
};