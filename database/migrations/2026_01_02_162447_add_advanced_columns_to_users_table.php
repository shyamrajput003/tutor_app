<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Role / Type
            $table->string('type')->default('user')->after('password')->index();
            // admin | user | teacher | staff

            // Account status
            $table->boolean('is_active')->default(true)->after('type');

            // Login tracking
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('last_login_ip')->nullable()->after('last_login_at');

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'is_active',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
