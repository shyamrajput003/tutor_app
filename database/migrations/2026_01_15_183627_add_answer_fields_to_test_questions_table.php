<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('test_questions', function (Blueprint $table) {
            $table->text('answer')->nullable()->after('question_type');
            $table->integer('word_limit')->nullable()->after('answer');
            $table->string('answer_format')->nullable()->after('word_limit');
        });
    }

    public function down()
    {
        Schema::table('test_questions', function (Blueprint $table) {
            $table->dropColumn(['answer', 'word_limit', 'answer_format']);
        });
    }
};