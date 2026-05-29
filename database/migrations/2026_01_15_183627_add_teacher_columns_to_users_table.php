<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTeacherColumnsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            
            // ✅ TEACHER SPECIFIC COLUMNS ONLY:
            
            // Professional Information
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('specialization');
            
            // Additional Info
            $table->string('availability')->nullable()->after('hourly_rate');
            $table->string('expertise')->nullable()->after('availability');
            $table->string('languages')->nullable()->after('expertise');
            
            // Social Links
            $table->string('website')->nullable()->after('languages');
            $table->string('linkedin')->nullable()->after('website');
            $table->string('twitter')->nullable()->after('linkedin');
            $table->string('facebook')->nullable()->after('twitter');
            $table->string('youtube')->nullable()->after('facebook');
            
            // Approval System
            $table->boolean('is_approved')->default(false)->after('is_active');
            $table->timestamp('approved_at')->nullable()->after('is_approved');
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop only teacher columns
            $table->dropColumn([
                'qualification',
                'experience',
                'specialization',
                'hourly_rate',
                'availability',
                'expertise',
                'languages',
                'website',
                'linkedin',
                'twitter',
                'facebook',
                'youtube',
                'is_approved',
                'approved_at',
                'approved_by'
            ]);
        });
    }
}