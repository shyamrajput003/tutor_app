<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('question_attempts', function (Blueprint $table) {
            $table->json('evaluation_data')->nullable()->after('marks_obtained');
            $table->string('evaluation_status')->default('pending')->after('evaluation_data');
        });
    }

    public function down()
    {
        Schema::table('question_attempts', function (Blueprint $table) {
            $table->dropColumn(['evaluation_data', 'evaluation_status']);
        });
    }
};