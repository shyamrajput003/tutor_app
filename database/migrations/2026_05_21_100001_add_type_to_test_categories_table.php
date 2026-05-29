<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('test_categories', 'type')) {
            Schema::table('test_categories', function (Blueprint $table) {
                $table->string('type', 20)->default('test_series')->after('slug')->index();
            });
        }

        if (Schema::hasTable('courses') && Schema::hasTable('test_series')) {
            DB::table('test_categories')->update(['type' => 'test_series']);

            $courseOnlyIds = DB::table('courses')
                ->whereNotNull('category_id')
                ->distinct()
                ->pluck('category_id');

            $testSeriesCategoryIds = DB::table('test_series')
                ->whereNotNull('category_id')
                ->distinct()
                ->pluck('category_id');

            $courseOnly = $courseOnlyIds->diff($testSeriesCategoryIds);

            if ($courseOnly->isNotEmpty()) {
                DB::table('test_categories')
                    ->whereIn('id', $courseOnly)
                    ->update(['type' => 'courses']);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('test_categories', 'type')) {
            Schema::table('test_categories', function (Blueprint $table) {
                $table->dropIndex(['type']);
                $table->dropColumn('type');
            });
        }
    }
};
