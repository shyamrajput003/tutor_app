<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('teacher_packages', function (Blueprint $table) {
            $table->unsignedBigInteger('duration_id')->nullable()->after('paid_amount');
            $table->string('duration_name')->nullable()->after('duration_id');
        });
    }

    public function down()
    {
        Schema::table('teacher_packages', function (Blueprint $table) {
            $table->dropColumn(['duration_id', 'duration_name']);
        });
    }
};