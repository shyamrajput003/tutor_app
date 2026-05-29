<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstoreProductsTable extends Migration
{
    public function up()
    {
        Schema::create('estore_products', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('category_id')->constrained('test_categories')->onDelete('cascade');
            $table->foreignId('subcategory_id')->nullable()->constrained('test_subcategories')->onDelete('set null');
            
            // Basic Info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            
            // Pricing
            $table->enum('pricing_type', ['free', 'paid'])->default('paid');
            $table->decimal('price', 10, 2)->default(0);
            
            // Files
            $table->string('image')->nullable(); // Product Image
            $table->string('pdf_file')->nullable(); // PDF File
            $table->string('excel_file')->nullable(); // Excel File
            
            // File details
            $table->string('pdf_file_name')->nullable();
            $table->string('excel_file_name')->nullable();
            
            // Status
            $table->boolean('status')->default(true);
            $table->boolean('is_featured')->default(false);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('estore_products');
    }
}