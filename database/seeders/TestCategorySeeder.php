<?php

namespace Database\Seeders;

use App\Models\TestCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mathematics',
                'slug' => 'mathematics',
                'description' => 'All mathematical tests and quizzes',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Physics',
                'slug' => 'physics',
                'description' => 'Physics test series including mechanics, optics, and thermodynamics',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chemistry',
                'slug' => 'chemistry',
                'description' => 'Organic and inorganic chemistry test series',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Biology',
                'slug' => 'biology',
                'description' => 'Biology test series covering botany and zoology',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'English Grammar',
                'slug' => 'english-grammar',
                'description' => 'English grammar and vocabulary tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'History',
                'slug' => 'history',
                'description' => 'World history and Indian history test series',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Geography',
                'slug' => 'geography',
                'description' => 'Physical and human geography test series',
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Computer Science',
                'slug' => 'computer-science',
                'description' => 'Programming and computer fundamentals tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Reasoning',
                'slug' => 'reasoning',
                'description' => 'Logical and analytical reasoning tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'General Knowledge',
                'slug' => 'general-knowledge',
                'description' => 'Current affairs and general knowledge tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Quantitative Aptitude',
                'slug' => 'quantitative-aptitude',
                'description' => 'Quantitative ability and math aptitude tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Verbal Ability',
                'slug' => 'verbal-ability',
                'description' => 'Verbal reasoning and English proficiency tests',
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Current Affairs',
                'slug' => 'current-affairs',
                'description' => 'Monthly and weekly current affairs tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mock Tests',
                'slug' => 'mock-tests',
                'description' => 'Full length mock test series',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Previous Year Papers',
                'slug' => 'previous-year-papers',
                'description' => 'Previous year question paper practice',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chapter-wise Tests',
                'slug' => 'chapter-wise-tests',
                'description' => 'Subject chapter wise test series',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Topic-wise Tests',
                'slug' => 'topic-wise-tests',
                'description' => 'Specific topic based test series',
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Daily Practice',
                'slug' => 'daily-practice',
                'description' => 'Daily practice questions and tests',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Weekly Revision',
                'slug' => 'weekly-revision',
                'description' => 'Weekly revision test series',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Speed Tests',
                'slug' => 'speed-tests',
                'description' => 'Time bound speed test series',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($categories as $category) {
            TestCategory::create($category);
        }

        // Create some soft deleted records
        $deletedCategories = [
            [
                'name' => 'Old Syllabus',
                'slug' => 'old-syllabus',
                'description' => 'Outdated syllabus test series',
                'status' => false,
                'created_at' => now()->subDays(30),
                'updated_at' => now()->subDays(30),
                'deleted_at' => now()->subDays(15),
            ],
            [
                'name' => 'Archived Tests',
                'slug' => 'archived-tests',
                'description' => 'Archived test series',
                'status' => false,
                'created_at' => now()->subDays(60),
                'updated_at' => now()->subDays(60),
                'deleted_at' => now()->subDays(30),
            ],
        ];

        foreach ($deletedCategories as $category) {
            TestCategory::create($category);
        }

        // Soft delete some existing records for testing
        TestCategory::whereIn('id', [2, 5, 8, 11])->delete();

        $this->command->info('22 test categories created successfully!');
        $this->command->info('✓ 16 Active categories');
        $this->command->info('✓ 4 Inactive categories');
        $this->command->info('✓ 6 Soft deleted categories (including 4 from active)');
    }
}