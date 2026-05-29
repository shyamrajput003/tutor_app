<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('test_questions', function (Blueprint $table) {

            if (!Schema::hasColumn('test_questions', 'slug')) {
                $table->string('slug')->unique()->nullable()->after('question');
            }

            if (!Schema::hasColumn('test_questions', 'views')) {
                $table->integer('views')->default(0)->after('status');
            }

            if (!Schema::hasColumn('test_questions', 'helpful_count')) {
                $table->integer('helpful_count')->default(0)->after('views');
            }

            if (!Schema::hasColumn('test_questions', 'not_helpful_count')) {
                $table->integer('not_helpful_count')->default(0)->after('helpful_count');
            }
        });
    }

    public function down()
    {
        Schema::table('test_questions', function (Blueprint $table) {
            $table->dropColumn(['slug', 'views', 'helpful_count', 'not_helpful_count']);
        });
    }
};