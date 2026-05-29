<?php

namespace Database\Seeders;

use App\Models\TestCategory;
use App\Models\TestSubcategory;
use Illuminate\Database\Seeder;

class TestSubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = TestCategory::all();
        
        $subcategories = [
            // Mathematics subcategories
            ['category_id' => 1, 'name' => 'Algebra', 'status' => true],
            ['category_id' => 1, 'name' => 'Geometry', 'status' => true],
            ['category_id' => 1, 'name' => 'Calculus', 'status' => true],
            ['category_id' => 1, 'name' => 'Trigonometry', 'status' => false],
            
            // Physics subcategories
            ['category_id' => 2, 'name' => 'Mechanics', 'status' => true],
            ['category_id' => 2, 'name' => 'Optics', 'status' => true],
            ['category_id' => 2, 'name' => 'Thermodynamics', 'status' => true],
            ['category_id' => 2, 'name' => 'Electromagnetism', 'status' => false],
            
            // Chemistry subcategories
            ['category_id' => 3, 'name' => 'Organic Chemistry', 'status' => true],
            ['category_id' => 3, 'name' => 'Inorganic Chemistry', 'status' => true],
            ['category_id' => 3, 'name' => 'Physical Chemistry', 'status' => true],
            
            // Biology subcategories
            ['category_id' => 4, 'name' => 'Botany', 'status' => true],
            ['category_id' => 4, 'name' => 'Zoology', 'status' => true],
            ['category_id' => 4, 'name' => 'Genetics', 'status' => false],
            
            // Computer Science subcategories
            ['category_id' => 8, 'name' => 'Programming', 'status' => true],
            ['category_id' => 8, 'name' => 'Database', 'status' => true],
            ['category_id' => 8, 'name' => 'Networking', 'status' => true],
            
            // Reasoning subcategories
            ['category_id' => 9, 'name' => 'Logical Reasoning', 'status' => true],
            ['category_id' => 9, 'name' => 'Analytical Reasoning', 'status' => true],
        ];

        foreach ($subcategories as $subcategory) {
            TestSubcategory::create([
                'category_id' => $subcategory['category_id'],
                'name' => $subcategory['name'],
                'slug' => \Str::slug($subcategory['name']),
                'description' => 'Test series for ' . $subcategory['name'],
                'status' => $subcategory['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info(count($subcategories) . ' test subcategories created successfully!');
    }
}