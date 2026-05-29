<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Add PDF related columns
            $table->string('course_pdf')->nullable()->after('cover_image');
            $table->string('course_pdf_name')->nullable()->after('course_pdf');
            $table->integer('course_pdf_size')->nullable()->after('course_pdf_name');
            $table->enum('course_pdf_access', ['free', 'paid', 'enrolled'])->default('enrolled')->after('course_pdf_size');
            $table->boolean('has_course_pdf')->default(false)->after('course_pdf_access');
            $table->text('pdf_description')->nullable()->after('has_course_pdf');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'course_pdf',
                'course_pdf_name',
                'course_pdf_size',
                'course_pdf_access',
                'has_course_pdf',
                'pdf_description'
            ]);
        });
    }
};