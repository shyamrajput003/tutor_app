<?php
// database/migrations/2024_xx_xx_xxxxxx_create_package_durations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('package_durations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 1 Month, 3 Months, etc.
            $table->string('slug'); // 1-month, 3-months, etc.
            $table->integer('months'); // 1, 3, 6, 12
            $table->integer('days'); // 30, 90, 180, 365
            $table->string('type')->default('test_series'); // test_series, teacher
            $table->decimal('actual_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('package_durations');
    }
};