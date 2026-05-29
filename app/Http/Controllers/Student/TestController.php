<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\UserPackageAccess;
use App\Models\Student\TestAttempt;
use App\Models\Student\QuestionAttempt;
use App\Services\TranslationService;
use App\Services\DescriptiveEvaluationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('student');
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 12);
        $lang = $request->get('lang', 'en');
        $categoryId = $request->get('category_id');
        $subcategoryId = $request->get('subcategory_id');
        
        // Get all categories
        $categories = categories_for_type(\App\Models\Admin\Test_Series\TestCategory::TYPE_TEST_SERIES);
        
        // Get subcategories based on selected category
        $subcategories = collect();
        if ($categoryId) {
            $subcategories = \App\Models\Admin\Test_Series\TestSubcategory::active()
                ->where('category_id', $categoryId)
                ->get();
        } else {
            // If no category selected, get all subcategories
            $subcategories = subcategories_for_type(\App\Models\Admin\Test_Series\TestCategory::TYPE_TEST_SERIES);
        }
        
        // Filter test series
        $testSeries = TestSeries::with(['category', 'subcategory'])
            ->active()
            ->where('is_public', true)
            ->filter([
                'search' => $request->get('search'),
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
                'type' => $request->get('type'),
                'featured' => $request->get('featured')
            ])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Get user's ongoing tests
        $ongoingTests = TestAttempt::with('testSeries')
            ->where('user_id', Auth::id())
            ->where('is_completed', false)
            ->get();

        // Translate if language is not English
        if ($lang !== 'en') {
            // Translate paginated test series
            $translated = $testSeries->getCollection()->map(function ($test) use ($lang) {
                $test->title = TranslationService::translate($test->title, $lang);
                $test->description = TranslationService::translate($test->description, $lang);
                if ($test->category) {
                    $test->category->name = TranslationService::translate($test->category->name, $lang);
                }
                if ($test->subcategory) {
                    $test->subcategory->name = TranslationService::translate($test->subcategory->name, $lang);
                }
                return $test;
            });
            $testSeries->setCollection($translated);

            // Translate ongoing tests' titles
            foreach ($ongoingTests as $ongoing) {
                if ($ongoing->testSeries) {
                    $ongoing->testSeries->title = TranslationService::translate($ongoing->testSeries->title, $lang);
                }
            }
            
            // Translate categories
            foreach ($categories as $category) {
                $category->name = TranslationService::translate($category->name, $lang);
            }
            
            // Translate subcategories
            foreach ($subcategories as $subcategory) {
                $subcategory->name = TranslationService::translate($subcategory->name, $lang);
            }
        }

        return view('student.test-series.index', compact('testSeries', 'categories', 'subcategories', 'ongoingTests', 'lang', 'categoryId', 'subcategoryId'));
    }

    private function userCanAccessTestSeries(TestSeries $testSeries): bool
    {
        if (!$testSeries->is_paid) {
            return true;
        }

        $user = Auth::user();
        if ($user && $user->studentHasPremiumTestAccess()) {
            return true;
        }

        return UserPackageAccess::active()
            ->where('user_id', Auth::id())
            ->where('item_type', 'test_series')
            ->where('item_id', $testSeries->id)
            ->exists();
    }

    private function denyTestSeriesAccessResponse()
    {
        return redirect()
            ->route('student.packages.index')
            ->with('error', 'Please purchase a package or use your free trial to access this test series.');
    }

    // Show test details and start options
    public function show($id, Request $request)
    {
        $lang = $request->get('lang', 'en');
        
        $testSeries = TestSeries::with(['category', 'subcategory', 'activeQuestions.options'])
            ->active()
            ->where('is_public', true)
            ->findOrFail($id);

        if (!$this->userCanAccessTestSeries($testSeries)) {
            return $this->denyTestSeriesAccessResponse();
        }

        // Check if user already has ongoing attempt
        $ongoingAttempt = TestAttempt::where('user_id', Auth::id())
            ->where('test_series_id', $testSeries->id)
            ->where('is_completed', false)
            ->first();

        if ($ongoingAttempt) {
            return redirect()->route('student.tests.take', ['attemptId' => $ongoingAttempt->id, 'lang' => $lang]);
        }

        // Get user's previous attempts
        $previousAttempts = TestAttempt::where('user_id', Auth::id())
            ->where('test_series_id', $testSeries->id)
            ->completed()
            ->latest()
            ->take(3)
            ->get();

        // Always translate - detect source language and translate if different from requested language
        $testSeries->title = TranslationService::translate($testSeries->title, $lang);
        $testSeries->description = TranslationService::translate($testSeries->description, $lang);
        if ($testSeries->category) {
            $testSeries->category->name = TranslationService::translate($testSeries->category->name, $lang);
        }
        
        // Translate questions and options
        if ($testSeries->activeQuestions) {
            foreach ($testSeries->activeQuestions as $question) {
                $question->question = TranslationService::translate($question->question, $lang);
                $question->explanation = TranslationService::translate($question->explanation, $lang);
                
                if ($question->options) {
                    foreach ($question->options as $option) {
                        $option->option_text = TranslationService::translate($option->option_text, $lang);
                    }
                }
            }
        }

        return view('student.test-series.show', compact('testSeries', 'previousAttempts', 'lang'));
    }

    // Start test with selected duration
    public function startTest(Request $request, $id)
    {
        $lang = $request->get('lang', 'en');
        
        $request->validate([
            'duration' => 'required|integer|min:10|max:' . (24 * 60) // Max 24 hours
        ]);

        $testSeries = TestSeries::active()->findOrFail($id);

        if (!$this->userCanAccessTestSeries($testSeries)) {
            return $this->denyTestSeriesAccessResponse();
        }

        // Check if already has ongoing attempt
        $existingAttempt = TestAttempt::where('user_id', Auth::id())
            ->where('test_series_id', $testSeries->id)
            ->where('is_completed', false)
            ->first();

        if ($existingAttempt) {
            return redirect()->route('student.tests.take', ['attemptId' => $existingAttempt->id, 'lang' => $lang]);
        }

        DB::beginTransaction();
        try {
            // Create test attempt
            $attempt = TestAttempt::create([
                'user_id' => Auth::id(),
                'test_series_id' => $testSeries->id,
                'selected_duration' => $request->duration,
                'started_at' => now(),
                'is_completed' => false,
                'is_passed' => false,
            ]);

            DB::commit();
            
            return redirect()->route('student.tests.take', ['attemptId' => $attempt->id, 'lang' => $lang])
                ->with('success', 'Test started successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to start test. Please try again.');
        }
    }

    // Take test interface
    public function takeTest($attemptId, Request $request)
    {
        $lang = $request->get('lang', 'en');
        
        $attempt = TestAttempt::with(['testSeries', 'testSeries.activeQuestions.options'])
            ->where('user_id', Auth::id())
            ->findOrFail($attemptId);

        if ($attempt->testSeries && !$this->userCanAccessTestSeries($attempt->testSeries)) {
            return $this->denyTestSeriesAccessResponse();
        }

        // Check if test is completed
        if ($attempt->is_completed) {
            return redirect()->route('student.tests.result', ['attemptId' => $attemptId, 'lang' => $lang]);
        }

        // Check if time is up
        if ($attempt->isTimeUp()) {
            return $this->submitTest($request, $attemptId);
        }

        // Use already loaded questions from the relationship
        $questions = $attempt->testSeries->activeQuestions;
        
        // Get user's answered questions
        $answeredQuestions = $attempt->questionAttempts()->with('selectedOption')->get()->keyBy('question_id');

        // Always translate - detect source language and translate if different from requested language
        $attempt->testSeries->title = TranslationService::translate($attempt->testSeries->title, $lang);
        
        foreach ($questions as $question) {
            $question->question = TranslationService::translate($question->question, $lang);
            if (!empty($question->explanation)) {
                $question->explanation = TranslationService::translate($question->explanation, $lang);
            }
            
            if ($question->options) {
                foreach ($question->options as $option) {
                    $option->option_text = TranslationService::translate($option->option_text, $lang);
                }
            }
        }

        return view('student.test-series.take', compact('attempt', 'questions', 'answeredQuestions', 'lang'));
    }

    // Save answer for a question
    public function saveAnswer(Request $request, $attemptId)  // ✅ Parameter name changed to match route
    {
        $request->validate([
            'question_id' => 'required|exists:test_questions,id',
            'answer' => 'nullable',
            'time_spent' => 'required|integer|min:0'
        ]);

        $attempt = TestAttempt::where('user_id', Auth::id())
            ->where('id', $attemptId)
            ->where('is_completed', false)
            ->firstOrFail();

        $testSeries = TestSeries::find($attempt->test_series_id);
        if ($testSeries && !$this->userCanAccessTestSeries($testSeries)) {
            return response()->json(['message' => 'Package required to access this test series.'], 403);
        }

        $question = \App\Models\Admin\Test_Series\TestQuestion::with('options')->findOrFail($request->question_id);

        DB::beginTransaction();
        try {
            // Check if already answered
            $questionAttempt = QuestionAttempt::updateOrCreate(
                [
                    'test_attempt_id' => $attempt->id,
                    'question_id' => $question->id
                ],
                [
                    'time_spent' => $request->time_spent,
                    'answered_at' => now()
                ]
            );

            // Handle answer based on question type
            if ($question->question_type === 'mcq') {
                $selectedOption = \App\Models\Admin\Test_Series\TestOption::find($request->answer);
                
                if ($selectedOption) {
                    $questionAttempt->update([
                        'selected_option_id' => $selectedOption->id,
                        'is_correct' => $selectedOption->is_correct,
                        'marks_obtained' => $selectedOption->is_correct ? $question->marks : 0
                    ]);
                }
            } else {
                // For descriptive questions
                $questionAttempt->update([
                    'descriptive_answer' => $request->answer,
                    'is_correct' => null, // Will be evaluated later
                    'marks_obtained' => 0
                ]);
            }

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Answer saved successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to save answer'
            ], 500);
        }
    }

    // Submit test
    public function submitTest(Request $request, $attemptId)  // ✅ Parameter name changed to match route
    {
        $lang = $request->get('lang', 'en');
        
        $attempt = TestAttempt::with(['testSeries', 'questionAttempts.question'])
            ->where('user_id', Auth::id())
            ->where('id', $attemptId)
            ->where('is_completed', false)
            ->firstOrFail();

        if ($attempt->testSeries && !$this->userCanAccessTestSeries($attempt->testSeries)) {
            return $this->denyTestSeriesAccessResponse();
        }

        DB::beginTransaction();
        try {
            // Calculate time spent
            $timeSpent = now()->diffInSeconds($attempt->started_at);
            
            // Evaluate descriptive answers before calculating results
            $questionAttempts = $attempt->questionAttempts;
            foreach ($questionAttempts as $questionAttempt) {
                // Check if it's a descriptive question that needs evaluation
                // Evaluate if: descriptive type + has answer + (not evaluated OR marks are 0 or very low)
                if ($questionAttempt->question && 
                    $questionAttempt->question->question_type === 'descriptive' && 
                    !empty($questionAttempt->descriptive_answer) &&
                    ($questionAttempt->evaluation_status !== 'evaluated' || 
                     ($questionAttempt->marks_obtained == 0 && !empty($questionAttempt->question->answer)))) {
                    
                    // Get expected answer and marks
                    $expectedAnswer = $questionAttempt->question->answer ?? '';
                    $maxMarks = $questionAttempt->question->marks ?? 1;
                    $wordLimit = $questionAttempt->question->word_limit;
                    
                    // Evaluate the answer
                    $evaluation = DescriptiveEvaluationService::evaluate(
                        $questionAttempt->descriptive_answer,
                        $expectedAnswer,
                        $maxMarks,
                        $wordLimit
                    );
                    
                    // Use the is_correct flag from evaluation service
                    // It already handles identical answers and high similarity cases
                    $isCorrect = $evaluation['is_correct'] ?? ($evaluation['marks'] > ($maxMarks * 0.4));
                    
                    // Update question attempt with evaluation results
                    $questionAttempt->update([
                        'marks_obtained' => $evaluation['marks'],
                        'is_correct' => $isCorrect,
                        'evaluation_data' => [
                            'similarity' => $evaluation['similarity'],
                            'keyword_match_percentage' => $evaluation['keyword_match_percentage'],
                            'word_count' => $evaluation['word_count'],
                            'word_limit_exceeded' => $evaluation['word_limit_exceeded'],
                            'feedback' => $evaluation['feedback'],
                            'evaluated_at' => now()->toDateTimeString()
                        ],
                        'evaluation_status' => 'evaluated'
                    ]);
                }
            }
            
            // Reload question attempts to get updated marks
            $questionAttempts = $attempt->fresh()->questionAttempts;
            $totalQuestions = $attempt->testSeries->activeQuestions()->count();
            
            $totalCorrect = $questionAttempts->where('is_correct', true)->count();
            $totalWrong = $questionAttempts->where('is_correct', false)->count();
            $totalSkipped = $totalQuestions - $questionAttempts->count();
            $totalMarks = $questionAttempts->sum('marks_obtained');
            
            // Calculate percentage
            $maxMarks = $attempt->testSeries->total_marks;
            $percentage = $maxMarks > 0 ? ($totalMarks / $maxMarks) * 100 : 0;
            
            // Check if passed
            $isPassed = $totalMarks >= $attempt->testSeries->passing_marks;

            // Update attempt
            $attempt->update([
                'ended_at' => now(),
                'time_spent' => $timeSpent,
                'total_questions_attempted' => $questionAttempts->count(),
                'total_correct_answers' => $totalCorrect,
                'total_wrong_answers' => $totalWrong,
                'total_skipped_questions' => $totalSkipped,
                'total_marks_obtained' => $totalMarks,
                'percentage' => $percentage,
                'is_completed' => true,
                'is_passed' => $isPassed,
                'remarks' => $isPassed ? 'Congratulations! You passed the test.' : 'Better luck next time!'
            ]);

            DB::commit();
            
            return redirect()->route('student.tests.result', ['attemptId' => $attempt->id, 'lang' => $lang])
                ->with('success', 'Test submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Test submission error: ' . $e->getMessage(), [
                'attempt_id' => $attemptId,
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Failed to submit test. Please try again.');
        }
    }

    // Show test result
    public function showResult($attemptId, Request $request)  // ✅ Parameter name changed to match route
    {
        $lang = $request->get('lang', 'en');
        
        $attempt = TestAttempt::with([
            'testSeries', 
            'questionAttempts.question',
            'questionAttempts.selectedOption'
        ])
        ->where('user_id', Auth::id())
        ->completed()
        ->findOrFail($attemptId);

        if ($attempt->testSeries && !$this->userCanAccessTestSeries($attempt->testSeries)) {
            return $this->denyTestSeriesAccessResponse();
        }
        
        // Re-evaluate descriptive answers if they seem incorrect
        // Check for: marks are 0/low but answer exists, or is_correct is false but marks suggest it should be correct
        $needsReevaluation = false;
        foreach ($attempt->questionAttempts as $questionAttempt) {
            if ($questionAttempt->question && 
                $questionAttempt->question->question_type === 'descriptive' && 
                !empty($questionAttempt->descriptive_answer) &&
                !empty($questionAttempt->question->answer)) {
                
                // Check if answer seems correct but marked wrong
                $studentAnswer = trim(strip_tags($questionAttempt->descriptive_answer));
                $expectedAnswer = trim(strip_tags($questionAttempt->question->answer));
                
                // Quick similarity check
                $similarity = 0;
                similar_text(
                    mb_strtolower($studentAnswer, 'UTF-8'),
                    mb_strtolower($expectedAnswer, 'UTF-8'),
                    $similarity
                );
                
                // If similarity is high but marked incorrect, re-evaluate
                if ($similarity >= 90 && (!$questionAttempt->is_correct || $questionAttempt->marks_obtained < ($questionAttempt->question->marks * 0.8))) {
                    $needsReevaluation = true;
                    break;
                }
                
                // Also re-evaluate if marks are 0 but answer exists
                if ($questionAttempt->marks_obtained == 0 && !empty($studentAnswer)) {
                    $needsReevaluation = true;
                    break;
                }
            }
        }
        
        // Re-evaluate if needed
        if ($needsReevaluation) {
            DB::beginTransaction();
            try {
                $this->reevaluateDescriptiveAnswers($attempt);
                DB::commit();
                // Reload attempt after re-evaluation
                $attempt = $attempt->fresh(['testSeries', 'questionAttempts.question', 'questionAttempts.selectedOption']);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Re-evaluation error: ' . $e->getMessage());
            }
        }

        // Get question-wise analysis
        $questions = $attempt->testSeries->activeQuestions()->with('options')->get();
        $questionAttempts = $attempt->questionAttempts->keyBy('question_id');

        // Always translate - detect source language and translate if different from requested language
        $attempt->testSeries->title = TranslationService::translate($attempt->testSeries->title, $lang);
        $attempt->remarks = TranslationService::translate($attempt->remarks, $lang);
        
        foreach ($questions as $question) {
            $question->question = TranslationService::translate($question->question, $lang);
            $question->explanation = TranslationService::translate($question->explanation, $lang);
            
            if ($question->options) {
                foreach ($question->options as $option) {
                    $option->option_text = TranslationService::translate($option->option_text, $lang);
                }
            }
        }

        return view('student.test-series.result', compact('attempt', 'questions', 'questionAttempts', 'lang'));
    }

    // Test history
    public function history(Request $request)
    {
        $lang = $request->get('lang', 'en');
        $perPage = $request->get('per_page', 10);
        
        $attempts = TestAttempt::with('testSeries')
            ->where('user_id', Auth::id())
            ->completed()
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Statistics
        $stats = [
            'total_tests' => TestAttempt::where('user_id', Auth::id())->completed()->count(),
            'passed_tests' => TestAttempt::where('user_id', Auth::id())->completed()->passed()->count(),
            'average_score' => TestAttempt::where('user_id', Auth::id())->completed()->avg('percentage') ?? 0,
            'total_time_spent' => TestAttempt::where('user_id', Auth::id())->completed()->sum('time_spent')
        ];

        // Always translate - detect source language and translate if different from requested language
        // Translate paginated attempts
        $translated = $attempts->getCollection()->map(function ($attempt) use ($lang) {
            if ($attempt->testSeries) {
                $attempt->testSeries->title = TranslationService::translate($attempt->testSeries->title, $lang);
            }
            return $attempt;
        });
        $attempts->setCollection($translated);

        return view('student.test-series.history', compact('attempts', 'stats', 'lang'));
    }

    // Resume ongoing test
    public function resumeTest($attemptId, Request $request)
    {
        $lang = $request->get('lang', 'en');
        
        $attempt = TestAttempt::with('testSeries')
            ->where('user_id', Auth::id())
            ->where('id', $attemptId)
            ->where('is_completed', false)
            ->firstOrFail();

        if ($attempt->testSeries && !$this->userCanAccessTestSeries($attempt->testSeries)) {
            return $this->denyTestSeriesAccessResponse();
        }

        // Check if time is up
        if ($attempt->isTimeUp()) {
            return $this->submitTest($request, $attemptId);
        }

        return redirect()->route('student.tests.take', ['attemptId' => $attempt->id, 'lang' => $lang]);
    }
    
    /**
     * Re-evaluate descriptive answers for a test attempt
     * This method can be called to fix incorrect evaluations
     */
    private function reevaluateDescriptiveAnswers(TestAttempt $attempt): void
    {
        $questionAttempts = $attempt->questionAttempts()->with('question')->get();
        
        foreach ($questionAttempts as $questionAttempt) {
            if ($questionAttempt->question && 
                $questionAttempt->question->question_type === 'descriptive' && 
                !empty($questionAttempt->descriptive_answer) &&
                !empty($questionAttempt->question->answer)) {
                
                // Get expected answer and marks
                $expectedAnswer = $questionAttempt->question->answer ?? '';
                $maxMarks = $questionAttempt->question->marks ?? 1;
                $wordLimit = $questionAttempt->question->word_limit;
                
                // Re-evaluate the answer
                $evaluation = DescriptiveEvaluationService::evaluate(
                    $questionAttempt->descriptive_answer,
                    $expectedAnswer,
                    $maxMarks,
                    $wordLimit
                );
                
                // Use the is_correct flag from evaluation service
                $isCorrect = $evaluation['is_correct'] ?? ($evaluation['marks'] > ($maxMarks * 0.4));
                
                // Update question attempt with new evaluation results
                $questionAttempt->update([
                    'marks_obtained' => $evaluation['marks'],
                    'is_correct' => $isCorrect,
                    'evaluation_data' => [
                        'similarity' => $evaluation['similarity'],
                        'keyword_match_percentage' => $evaluation['keyword_match_percentage'],
                        'word_count' => $evaluation['word_count'],
                        'word_limit_exceeded' => $evaluation['word_limit_exceeded'],
                        'feedback' => $evaluation['feedback'],
                        'evaluated_at' => now()->toDateTimeString(),
                        'reevaluated' => true
                    ],
                    'evaluation_status' => 'evaluated'
                ]);
            }
        }
        
        // Recalculate test attempt totals
        $questionAttempts = $attempt->fresh()->questionAttempts;
        $totalCorrect = $questionAttempts->where('is_correct', true)->count();
        $totalWrong = $questionAttempts->where('is_correct', false)->count();
        $totalMarks = $questionAttempts->sum('marks_obtained');
        
        $maxMarks = $attempt->testSeries->total_marks;
        $percentage = $maxMarks > 0 ? ($totalMarks / $maxMarks) * 100 : 0;
        $isPassed = $totalMarks >= $attempt->testSeries->passing_marks;
        
        // Update attempt totals
        $attempt->update([
            'total_correct_answers' => $totalCorrect,
            'total_wrong_answers' => $totalWrong,
            'total_marks_obtained' => $totalMarks,
            'percentage' => $percentage,
            'is_passed' => $isPassed,
            'remarks' => $isPassed ? 'Congratulations! You passed the test.' : 'Better luck next time!'
        ]);
    }
}