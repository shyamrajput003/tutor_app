<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_notification_settings')) {
            return;
        }

        Schema::create('payment_notification_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('notify_course')->default(true);
            $table->boolean('notify_estore')->default(true);
            $table->boolean('notify_instructor')->default(true);
            $table->boolean('notify_requirement')->default(true);
            $table->boolean('notify_package_student')->default(true);
            $table->boolean('notify_package_teacher')->default(true);
            $table->boolean('notify_on_success')->default(true);
            $table->boolean('notify_on_failed')->default(false);
            $table->decimal('min_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_notification_settings');
    }
};
