<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create roles table
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Insert default roles
        DB::table('roles')->insert([
            ['name' => 'admin', 'description' => 'Administrator role', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'teacher', 'description' => 'Teacher role', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Update courses table
        Schema::table('courses', function (Blueprint $table) {
            // Add role_id column before renaming instructor_id
            $table->unsignedBigInteger('role_id')->default(1)->after('instructor_id');
            
            // Add foreign key for role_id
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });

        // Rename instructor_id to teacher_id
        if (Schema::hasColumn('courses', 'instructor_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->renameColumn('instructor_id', 'teacher_id');
            });
        }

        // Update foreign key indexes
        Schema::table('courses', function (Blueprint $table) {
            // Index for teacher_id
            $table->index('teacher_id');
            $table->index('role_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes
        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex('courses_teacher_id_index');
            $table->dropIndex('courses_role_id_index');
            $table->dropForeign('courses_role_id_foreign');
        });

        // Rename teacher_id back to instructor_id
        if (Schema::hasColumn('courses', 'teacher_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->renameColumn('teacher_id', 'instructor_id');
            });
        }

        // Drop role_id column
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('role_id');
        });

        // Drop roles table
        Schema::dropIfExists('roles');
    }
};
