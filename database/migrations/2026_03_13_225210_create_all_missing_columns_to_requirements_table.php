<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('requirements', function (Blueprint $table) {
            // Pehle check karo columns exist karte hain ya nahi
            
            // Admin notes column (agar nahi hai to add karo)
            if (!Schema::hasColumn('requirements', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('views');
            }
            
            // Reviewed by column (agar nahi hai to add karo)
            if (!Schema::hasColumn('requirements', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable()->after('admin_notes');
            }
            
            // Reviewed at column (agar nahi hai to add karo)
            if (!Schema::hasColumn('requirements', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            
            // Foreign key constraint (agar columns exist karte hain to add karo)
            if (Schema::hasColumn('requirements', 'reviewed_by')) {
                try {
                    $table->foreign('reviewed_by')
                          ->references('id')
                          ->on('users')
                          ->onDelete('set null');
                } catch (\Exception $e) {
                    // Foreign key already exists, ignore error
                }
            }
        });
    }

    public function down()
    {
        Schema::table('requirements', function (Blueprint $table) {
            // Drop foreign key first
            try {
                $table->dropForeign(['reviewed_by']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, ignore
            }
            
            // Drop columns
            if (Schema::hasColumn('requirements', 'reviewed_at')) {
                $table->dropColumn('reviewed_at');
            }
            
            if (Schema::hasColumn('requirements', 'reviewed_by')) {
                $table->dropColumn('reviewed_by');
            }
            
            if (Schema::hasColumn('requirements', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
        });
    }
};