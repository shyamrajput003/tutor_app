<?php

use App\Models\Requirement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->string('slug', 255)->nullable()->unique()->after('id');
        });

        Requirement::withTrashed()->chunkById(100, function ($requirements) {
            foreach ($requirements as $requirement) {
                Requirement::assignUniqueSlug($requirement);
            }
        });
    }

    public function down(): void
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
