<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('export_import_activities', function (Blueprint $table) {
            $table->string('activity_subtype')->nullable()->after('activity_type');
        });
    }

    public function down()
    {
        Schema::table('export_import_activities', function (Blueprint $table) {
            $table->dropColumn('activity_subtype');
        });
    }
};