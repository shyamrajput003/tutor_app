<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add type column with default 'student'
            if (!Schema::hasColumn('users', 'type')) {
                $table->enum('type', ['admin', 'teacher', 'student', 'parent', 'staff'])
                      ->default('student')
                      ->after('email');
            }

            // Add phone column
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('type');
            }

            // Add profile fields
            $profileFields = [
                'avatar' => 'string',
                'address' => 'text',
                'city' => 'string',
                'state' => 'string',
                'country' => 'string',
                'zip_code' => 'string',
                'date_of_birth' => 'date',
                'gender' => 'enum',
                'bio' => 'text',
                'qualification' => 'text',
                'experience' => 'string',
                'specialization' => 'string',
                'parent_name' => 'string',
                'grade' => 'string',
                'school' => 'string',
            ];

            foreach ($profileFields as $field => $type) {
                if (!Schema::hasColumn('users', $field)) {
                    if ($type === 'enum' && $field === 'gender') {
                        $table->enum('gender', ['male', 'female', 'other'])->nullable();
                    } elseif ($type === 'text') {
                        $table->text($field)->nullable();
                    } else {
                        $table->string($field)->nullable();
                    }
                }
            }

            // Add active status and login tracking
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'last_login_ip')) {
                $table->string('last_login_ip')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columnsToDrop = [
                'type', 'phone', 'avatar', 'address', 'city', 'state', 'country', 
                'zip_code', 'date_of_birth', 'gender', 'bio', 'qualification', 
                'experience', 'specialization', 'parent_name', 'grade', 'school',
                'is_active', 'last_login_at', 'last_login_ip'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};