<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSlidingTextsTable extends Migration
{
    public function up()
    {
        Schema::create('sliding_texts', function (Blueprint $table) {
            $table->id();
            $table->string('text');
            $table->string('hover_text')->nullable();
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sliding_texts');
    }
}