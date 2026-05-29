<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin\Test_Series\TestQuestion;

class GenerateQuestionSlugs extends Command
{
    protected $signature = 'seo:generate-question-slugs';
    protected $description = 'Generate SEO-friendly slugs for existing questions';

    public function handle()
    {
        $this->info('Starting slug generation for questions...');
        
        $questions = TestQuestion::whereNull('slug')->get();
        $count = 0;
        
        foreach ($questions as $question) {
            $baseSlug = \Str::slug(
                \Str::limit(strip_tags($question->question), 80, '')
            );
            $question->slug = $question->id . '-' . ($baseSlug ?: 'question');
            $question->saveQuietly();
            
            $count++;
            $this->info("Generated slug for question ID: {$question->id}");
        }
        
        $this->info("Completed! Generated slugs for {$count} questions.");
        
        // Update questions that might have empty slugs
        $emptySlugs = TestQuestion::where('slug', '')->orWhereNull('slug')->get();
        foreach ($emptySlugs as $question) {
            $baseSlug = \Str::slug(
                \Str::limit(strip_tags($question->question), 80, '')
            );
            $question->slug = $question->id . '-' . ($baseSlug ?: 'question');
            $question->saveQuietly();
        }
        
        return Command::SUCCESS;
    }
}