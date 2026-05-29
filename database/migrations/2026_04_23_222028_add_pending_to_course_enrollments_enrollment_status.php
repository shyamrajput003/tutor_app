<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // MySQL ENUM updates require raw SQL.
        DB::statement("ALTER TABLE `course_enrollments` MODIFY `enrollment_status` ENUM('pending','active','completed','cancelled','expired') NOT NULL DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('course_enrollments')->where('enrollment_status', 'pending')->update(['enrollment_status' => 'active']);

        DB::statement("ALTER TABLE `course_enrollments` MODIFY `enrollment_status` ENUM('active','completed','cancelled','expired') NOT NULL DEFAULT 'active'");
    }
};
