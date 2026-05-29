<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Test_Series\TestQuestion;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $id = (int) explode('-', $slug, 2)[0];
        if ($id <= 0) {
            abort(404);
        }

        $question = TestQuestion::with(['options', 'testSeries'])
            ->where('id', $id)
            ->where('status', true)
            ->firstOrFail();

        // Only show questions from public & active test series
        if (!$question->testSeries || !$question->testSeries->status || !$question->testSeries->is_public) {
            abort(404);
        }

        $expectedSlug = $question->slug ?: ($question->id . '-question');
        if ($slug !== $expectedSlug) {
            return redirect()->route('questions.show', ['slug' => $expectedSlug], 301);
        }

        $questionText = strip_tags($question->question);
        $seoTitle = \Illuminate\Support\Str::limit($questionText, 70, '') . ' | TutorWale';
        $seoDescription = \Illuminate\Support\Str::limit(
            strip_tags($question->explanation ?: $question->testSeries->description ?: $questionText),
            160
        );

        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $questionText,
            'url' => route('questions.show', $expectedSlug),
            'isPartOf' => [
                '@type' => 'CreativeWork',
                'name' => $question->testSeries->title,
                'url' => route('test-series.show', $question->testSeries->slug),
            ],
        ];

        return view('frontend.questions.show', [
            'title' => $seoTitle,
            'seo' => [
                'title' => $seoTitle,
                'description' => $seoDescription,
                'canonical' => route('questions.show', $expectedSlug),
            ],
            'structuredData' => $structuredData,
            'question' => $question,
        ]);
    }
}

