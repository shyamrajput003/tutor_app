<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cms_pages')) {
            Schema::create('cms_pages', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title');
                $table->longText('content')->nullable();
                $table->string('meta_title')->nullable();
                $table->string('meta_description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('faq_items')) {
            Schema::create('faq_items', function (Blueprint $table) {
                $table->id();
                $table->string('question');
                $table->longText('answer')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        $now = now();
        $pages = [
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy & Policy',
                'content' => '<p>Update your privacy policy content from the admin panel.</p>',
            ],
            [
                'slug' => 'terms-conditions',
                'title' => 'Terms & Conditions',
                'content' => '<p>Update your terms and conditions content from the admin panel.</p>',
            ],
            [
                'slug' => 'refund-policy',
                'title' => 'Refund Policy',
                'content' => '<p>Update your refund policy content from the admin panel.</p>',
            ],
            [
                'slug' => 'faq',
                'title' => 'Frequently Asked Questions',
                'content' => '<p>Find answers to common questions below.</p>',
            ],
        ];

        foreach ($pages as $page) {
            if (! DB::table('cms_pages')->where('slug', $page['slug'])->exists()) {
                DB::table('cms_pages')->insert(array_merge($page, [
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_items');
        Schema::dropIfExists('cms_pages');
    }
};
