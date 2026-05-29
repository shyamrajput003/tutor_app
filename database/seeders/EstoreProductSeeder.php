<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EstoreProduct;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EstoreProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, clear existing records (optional - comment if you don't want to delete)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        EstoreProduct::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get some category IDs from test_categories table
        $categories = TestCategory::pluck('id')->toArray();
        
        // If no categories exist, show error
        if (empty($categories)) {
            $this->command->error('No categories found! Please run TestCategorySeeder first.');
            return;
        }

        // Get subcategory IDs
        $subcategories = TestSubcategory::pluck('id')->toArray();

        // Create sample products
        $products = [
            [
                'title' => 'Mathematics Practice Workbook',
                'description' => 'Comprehensive mathematics workbook with 500+ practice questions for Class 10 students. Includes step-by-step solutions and chapter-wise tests.',
                'pricing_type' => 'paid',
                'price' => 499.00,
                'image' => 'estore/products/images/maths-workbook.jpg',
                'pdf_file' => 'estore/products/pdf/maths-workbook.pdf',
                'pdf_file_name' => 'Mathematics_Workbook_Class10.pdf',
                'excel_file' => 'estore/products/excel/maths-formulas.xlsx',
                'excel_file_name' => 'Mathematics_Formulas.xlsx',
                'status' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Science NCERT Solutions - Class 9',
                'description' => 'Complete NCERT solutions for Class 9 Science. Chapter-wise explanations, diagrams, and practice questions. Perfect for exam preparation.',
                'pricing_type' => 'free',
                'price' => 0,
                'image' => 'estore/products/images/science-ncert.jpg',
                'pdf_file' => 'estore/products/pdf/science-solutions.pdf',
                'pdf_file_name' => 'Science_NCERT_Solutions_Class9.pdf',
                'excel_file' => null,
                'excel_file_name' => null,
                'status' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'English Grammar Practice Sheets',
                'description' => '500+ English grammar worksheets with answer keys. Covers tenses, parts of speech, sentence structure, and more. Ideal for daily practice.',
                'pricing_type' => 'paid',
                'price' => 299.00,
                'image' => 'estore/products/images/english-grammar.jpg',
                'pdf_file' => 'estore/products/pdf/english-grammar.pdf',
                'pdf_file_name' => 'English_Grammar_Worksheets.pdf',
                'excel_file' => 'estore/products/excel/grammar-tracker.xlsx',
                'excel_file_name' => 'Grammar_Progress_Tracker.xlsx',
                'status' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Sample Question Papers - Class 12',
                'description' => '20 sample question papers for Class 12 board exams. Includes previous year papers with marking scheme and solutions.',
                'pricing_type' => 'paid',
                'price' => 699.00,
                'image' => 'estore/products/images/sample-papers.jpg',
                'pdf_file' => 'estore/products/pdf/sample-papers.pdf',
                'pdf_file_name' => 'Class12_Sample_Papers.pdf',
                'excel_file' => 'estore/products/excel/marking-scheme.xlsx',
                'excel_file_name' => 'Marking_Scheme.xlsx',
                'status' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Hindi Grammar Practice Book',
                'description' => 'Complete Hindi grammar practice book for Class 6-8. Includes vyakaran exercises, comprehension passages, and writing practice.',
                'pricing_type' => 'free',
                'price' => 0,
                'image' => 'estore/products/images/hindi-grammar.jpg',
                'pdf_file' => 'estore/products/pdf/hindi-grammar.pdf',
                'pdf_file_name' => 'Hindi_Grammar_Book.pdf',
                'excel_file' => null,
                'excel_file_name' => null,
                'status' => false,
                'is_featured' => false,
            ],
        ];

        $this->command->info('Creating 5 sample products...');

        foreach ($products as $index => $productData) {
            // Assign random category and subcategory
            $categoryId = $categories[array_rand($categories)];
            
            // Get subcategories for this category
            $categorySubcategories = TestSubcategory::where('category_id', $categoryId)->pluck('id')->toArray();
            $subcategoryId = !empty($categorySubcategories) ? $categorySubcategories[array_rand($categorySubcategories)] : null;

            // Create product
            $product = EstoreProduct::create([
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
                'title' => $productData['title'],
                'slug' => \Str::slug($productData['title']),
                'description' => $productData['description'],
                'pricing_type' => $productData['pricing_type'],
                'price' => $productData['price'],
                'image' => $productData['image'],
                'pdf_file' => $productData['pdf_file'],
                'pdf_file_name' => $productData['pdf_file_name'],
                'excel_file' => $productData['excel_file'],
                'excel_file_name' => $productData['excel_file_name'],
                'status' => $productData['status'],
                'is_featured' => $productData['is_featured'],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now(),
            ]);

            $this->command->info('✓ Created: ' . $product->title);
        }

        $this->command->info('✅ 5 products created successfully!');
    }
}