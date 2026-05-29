<?php
// database/migrations/2024_xx_xx_xxxxxx_add_subcategory_id_and_durations_to_packages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('packages', function (Blueprint $table) {
            // First check if columns exist before adding
            if (!Schema::hasColumn('packages', 'subcategory_id')) {
                $table->unsignedBigInteger('subcategory_id')->nullable()->after('id'); // Change 'id' to any existing column
            }
            
            if (!Schema::hasColumn('packages', 'durations')) {
                $table->json('durations')->nullable()->after('price');
            }
            
            if (!Schema::hasColumn('packages', 'target_type')) {
                $table->string('target_type')->default('student')->after('package_type');
            }
            
            // Add foreign key constraint if subcategory_id column exists
            if (Schema::hasColumn('packages', 'subcategory_id')) {
                try {
                    $table->foreign('subcategory_id')
                          ->references('id')
                          ->on('test_subcategories')
                          ->onDelete('set null');
                } catch (\Exception $e) {
                    // Foreign key might already exist
                }
            }
        });
    }

    public function down()
    {
        Schema::table('packages', function (Blueprint $table) {
            // Drop foreign key first
            try {
                $table->dropForeign(['subcategory_id']);
            } catch (\Exception $e) {
                // Foreign key might not exist
            }
            
            // Drop columns
            if (Schema::hasColumn('packages', 'subcategory_id')) {
                $table->dropColumn('subcategory_id');
            }
            
            if (Schema::hasColumn('packages', 'durations')) {
                $table->dropColumn('durations');
            }
            
            if (Schema::hasColumn('packages', 'target_type')) {
                $table->dropColumn('target_type');
            }
        });
    }
};