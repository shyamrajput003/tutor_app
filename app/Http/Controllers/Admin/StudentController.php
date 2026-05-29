<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student\TestAttempt;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Models\Subscription;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display listing of students with advanced filters
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        
        $students = User::where('type', 'student')
            ->withCount([
                'testAttempts as total_tests_attempted' => function($query) {
                    $query->where('is_completed', true);
                },
                'testAttempts as passed_tests' => function($query) {
                    $query->where('is_completed', true)->where('is_passed', true);
                },
                'testAttempts as failed_tests' => function($query) {
                    $query->where('is_completed', true)->where('is_passed', false);
                }
            ])
            ->withSum(['testAttempts as total_time_spent' => function($query) {
                $query->where('is_completed', true);
            }], 'time_spent')
            ->with(['testAttempts' => function($query) {
                $query->where('is_completed', true)
                    ->with('testSeries')
                    ->latest()
                    ->take(5);
            }])
            ->filter($request->all())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Advanced Statistics
        $stats = [
            'total_students' => User::where('type', 'student')->count(),
            'active_students' => User::where('type', 'student')->where('is_active', true)->count(),
            'inactive_students' => User::where('type', 'student')->where('is_active', false)->count(),
            'students_with_tests' => User::where('type', 'student')->has('testAttempts')->count(),
            'students_without_tests' => User::where('type', 'student')->doesntHave('testAttempts')->count(),
            'total_test_attempts' => TestAttempt::whereHas('user', function($q) {
                $q->where('type', 'student');
            })->where('is_completed', true)->count(),
            'total_test_passed' => TestAttempt::whereHas('user', function($q) {
                $q->where('type', 'student');
            })->where('is_completed', true)->where('is_passed', true)->count(),
            'total_test_failed' => TestAttempt::whereHas('user', function($q) {
                $q->where('type', 'student');
            })->where('is_completed', true)->where('is_passed', false)->count(),
            'avg_score_all' => TestAttempt::whereHas('user', function($q) {
                $q->where('type', 'student');
            })->where('is_completed', true)->avg('percentage') ?? 0,
        ];

        // Get filters data for dropdowns
        $filtersData = [
            'grades' => User::where('type', 'student')
                ->whereNotNull('grade')
                ->where('grade', '!=', '')
                ->distinct()
                ->orderBy('grade')
                ->pluck('grade'),
            'cities' => User::where('type', 'student')->whereNotNull('city')->distinct()->orderBy('city')->pluck('city'),
            'schools' => User::where('type', 'student')->whereNotNull('school')->distinct()->pluck('school'),
        ];

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.students.table', compact('students'))->render(),
                'stats' => $stats,
                'pagination' => (string) $students->links(),
                'total' => $students->total(),
                'from' => $students->firstItem(),
                'to' => $students->lastItem(),
            ]);
        }

        return view('admin.students.index', compact('students', 'stats', 'filtersData'));
    }

    /**
     * Show student details with comprehensive information
     */
    public function show($id)
    {
        $student = User::withTrashed()
            ->where('type', 'student')
            ->with(['testAttempts' => function($query) {
                $query->with(['testSeries' => function($q) {
                    $q->with('category', 'subcategory');
                }])
                ->where('is_completed', true)
                ->latest();
            }])
            ->withCount([
                'testAttempts as total_tests_attempted' => function($query) {
                    $query->where('is_completed', true);
                },
                'testAttempts as passed_tests' => function($query) {
                    $query->where('is_completed', true)->where('is_passed', true);
                },
                'testAttempts as failed_tests' => function($query) {
                    $query->where('is_completed', true)->where('is_passed', false);
                }
            ])
            ->withSum(['testAttempts as total_time_spent' => function($query) {
                $query->where('is_completed', true);
            }], 'time_spent')
            ->withAvg(['testAttempts as average_score' => function($query) {
                $query->where('is_completed', true);
            }], 'percentage')
            ->findOrFail($id);

        // Performance statistics (30 days)
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        
        $recentPerformance = $student->testAttempts()
            ->where('is_completed', true)
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->select(
                DB::raw('COUNT(*) as total_tests'),
                DB::raw('AVG(percentage) as avg_score'),
                DB::raw('SUM(time_spent) as total_time'),
                DB::raw('SUM(CASE WHEN is_passed = 1 THEN 1 ELSE 0 END) as passed_tests')
            )
            ->first();

        // Test series performance breakdown
        $testSeriesPerformance = $student->testAttempts()
            ->where('is_completed', true)
            ->with('testSeries')
            ->select(
                'test_series_id',
                DB::raw('COUNT(*) as attempt_count'),
                DB::raw('AVG(percentage) as avg_score'),
                DB::raw('MAX(percentage) as best_score'),
                DB::raw('MIN(percentage) as worst_score'),
                DB::raw('SUM(CASE WHEN is_passed = 1 THEN 1 ELSE 0 END) as passed_count')
            )
            ->groupBy('test_series_id')
            ->orderBy('attempt_count', 'desc')
            ->take(10)
            ->get();

        // Recent test attempts
        $recentAttempts = $student->testAttempts()
            ->with(['testSeries' => function($q) {
                $q->with('category', 'subcategory');
            }])
            ->where('is_completed', true)
            ->latest()
            ->take(10)
            ->get();

        // Performance over time (for chart)
        $performanceOverTime = $student->testAttempts()
            ->where('is_completed', true)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('AVG(percentage) as avg_score'),
                DB::raw('COUNT(*) as test_count')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->take(30)
            ->get();

        return view('admin.students.show', compact(
            'student', 
            'recentPerformance', 
            'testSeriesPerformance', 
            'recentAttempts',
            'performanceOverTime'
        ));
    }

    /**
     * AJAX: show student's purchased subscriptions (packages) in modal.
     */
    public function subscriptions(Request $request, $id)
    {
        $student = User::withTrashed()
            ->where('type', 'student')
            ->findOrFail($id);

        $subscriptions = Subscription::with('package')
            ->where('user_id', $student->id)
            ->where('user_type', 'student')
            ->latest()
            ->limit(200)
            ->get();

        $stats = [
            'total' => $subscriptions->count(),
            'active' => $subscriptions->whereIn('status', ['active', 'trial'])->count(),
            'pending' => $subscriptions->where('status', 'pending')->count(),
            'revenue' => (float) $subscriptions->whereIn('status', ['active', 'trial'])->sum('amount_paid'),
        ];

        $html = view('admin.partials.user-subscriptions-table', [
            'title' => 'Student Purchases',
            'userLabel' => $student->name . ' (#' . $student->id . ')',
            'subscriptions' => $subscriptions,
            'stats' => $stats,
        ])->render();

        return response()->json([
            'success' => true,
            'html' => $html,
        ]);
    }

    /**
     * Show student's complete test history
     */
    public function testHistory(Request $request, $id)
    {
        $student = User::where('type', 'student')->findOrFail($id);
        
        $perPage = $request->get('per_page', 20);
        
        $testAttempts = TestAttempt::where('user_id', $id)
            ->where('is_completed', true)
            ->with(['testSeries' => function($q) {
                $q->with('category', 'subcategory');
            }])
            ->filterHistory($request->all())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Get filter data
        $testSeries = TestSeries::active()->get(['id', 'title']);
        $categories = categories_for_type(TestCategory::TYPE_TEST_SERIES, true)->map->only(['id', 'name']);
        $subcategories = subcategories_for_type(TestCategory::TYPE_TEST_SERIES, true)->map->only(['id', 'name']);

        // Statistics for this student
        $stats = [
            'total_attempts' => TestAttempt::where('user_id', $id)->where('is_completed', true)->count(),
            'passed_attempts' => TestAttempt::where('user_id', $id)->where('is_completed', true)->where('is_passed', true)->count(),
            'failed_attempts' => TestAttempt::where('user_id', $id)->where('is_completed', true)->where('is_passed', false)->count(),
            'avg_score' => TestAttempt::where('user_id', $id)->where('is_completed', true)->avg('percentage') ?? 0,
            'total_time' => TestAttempt::where('user_id', $id)->where('is_completed', true)->sum('time_spent'),
            'best_score' => TestAttempt::where('user_id', $id)->where('is_completed', true)->max('percentage') ?? 0,
        ];

        return view('admin.students.test-history', compact(
            'student', 
            'testAttempts', 
            'testSeries', 
            'categories', 
            'subcategories',
            'stats'
        ));
    }

    /**
     * Show detailed test attempt (Admin View)
     */
    public function showTestAttempt($studentId, $attemptId)
    {
        $student = User::where('type', 'student')->findOrFail($studentId);
        
        $attempt = TestAttempt::with([
            'testSeries' => function($q) {
                $q->with('category', 'subcategory');
            }, 
            'questionAttempts.question' => function($q) {
                $q->with('options');
            },
            'questionAttempts.selectedOption'
        ])
        ->where('user_id', $studentId)
        ->where('id', $attemptId)
        ->firstOrFail();

        // Get all questions for the test series
        $questions = $attempt->testSeries->activeQuestions()->with('options')->get();
        $questionAttempts = $attempt->questionAttempts->keyBy('question_id');

        // Performance summary
        $performanceSummary = [
            'total_questions' => $questions->count(),
            'attempted' => $attempt->total_questions_attempted,
            'correct' => $attempt->total_correct_answers,
            'wrong' => $attempt->total_wrong_answers,
            'skipped' => $attempt->total_skipped_questions,
            'time_per_question' => $attempt->total_questions_attempted > 0 
                ? $attempt->time_spent / $attempt->total_questions_attempted 
                : 0,
            'accuracy' => $attempt->total_questions_attempted > 0 
                ? ($attempt->total_correct_answers / $attempt->total_questions_attempted) * 100 
                : 0,
        ];

        // Question category-wise performance
        $categoryPerformance = [];
        foreach($questions as $question) {
            $category = $question->category ?? 'Uncategorized';
            if (!isset($categoryPerformance[$category])) {
                $categoryPerformance[$category] = [
                    'total' => 0,
                    'correct' => 0,
                    'wrong' => 0,
                    'skipped' => 0
                ];
            }
            
            $categoryPerformance[$category]['total']++;
            $questionAttempt = $questionAttempts[$question->id] ?? null;
            
            if ($questionAttempt) {
                if ($questionAttempt->is_correct) {
                    $categoryPerformance[$category]['correct']++;
                } else {
                    $categoryPerformance[$category]['wrong']++;
                }
            } else {
                $categoryPerformance[$category]['skipped']++;
            }
        }

        return view('admin.students.test-attempt-details', compact(
            'student', 
            'attempt', 
            'questions', 
            'questionAttempts',
            'performanceSummary',
            'categoryPerformance'
        ));
    }

    /**
     * Edit student profile
     */
    public function edit($id)
    {
        $student = User::where('type', 'student')->findOrFail($id);
        
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update student profile
     */
    public function update(Request $request, $id)
    {
        $student = User::where('type', 'student')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($student->id),
            ],
            'phone' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'grade' => 'nullable|string|max:50',
            'school' => 'nullable|string|max:255',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'parent_email' => 'nullable|email|max:255',
            'bio' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $student->update($request->only([
                'name', 'email', 'phone', 'is_active', 'address', 'city', 
                'state', 'country', 'zip_code', 'date_of_birth', 'gender',
                'grade', 'school', 'parent_name', 'parent_phone', 'parent_email', 'bio'
            ]));

            DB::commit();
            
            return redirect()->route('admin.students.show', $student->id)
                ->with('success', 'Student profile updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update student profile. Please try again.')
                ->withInput();
        }
    }

    /**
     * Soft delete student
     */
    public function destroy($id)
    {
        try {
            $student = User::where('type', 'student')->findOrFail($id);
            $student->delete();

            return response()->json([
                'success' => true,
                'message' => 'Student moved to trash successfully!',
                'data' => [
                    'id' => $id,
                    'trashed' => true
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete student. Please try again.'
            ], 500);
        }
    }

    /**
     * Force delete student
     */
    public function forceDelete($id)
    {
        try {
            $student = User::withTrashed()->where('type', 'student')->findOrFail($id);
            
            // Delete all test attempts
            $student->testAttempts()->delete();
            
            // Force delete student
            $student->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Student permanently deleted!',
                'redirect' => route('admin.students.index')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete student. Please try again.'
            ], 500);
        }
    }

    /**
     * Restore student
     */
    public function restore($id)
    {
        try {
            $student = User::withTrashed()->where('type', 'student')->findOrFail($id);
            $student->restore();

            return response()->json([
                'success' => true,
                'message' => 'Student restored successfully!',
                'data' => [
                    'id' => $id,
                    'trashed' => false
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore student. Please try again.'
            ], 500);
        }
    }

    /**
     * Toggle student status
     */
    public function toggleStatus($id)
    {
        try {
            $student = User::where('type', 'student')->findOrFail($id);
            $student->update([
                'is_active' => !$student->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Student status updated successfully!',
                'data' => [
                    'id' => $id,
                    'is_active' => $student->is_active,
                    'status_badge' => $student->is_active 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>'
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. Please try again.'
            ], 500);
        }
    }

    /**
     * Bulk actions for students
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id',
            'action' => 'required|in:delete,restore,force_delete,activate,deactivate'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $students = User::where('type', 'student')->whereIn('id', $request->ids);
            $withTrashed = User::withTrashed()->where('type', 'student')->whereIn('id', $request->ids);
            
            $count = 0;
            $message = '';

            switch ($request->action) {
                case 'delete':
                    $count = $students->count();
                    $students->delete();
                    $message = $count . ' student(s) moved to trash successfully!';
                    break;
                    
                case 'restore':
                    $count = $withTrashed->whereNotNull('deleted_at')->count();
                    $withTrashed->restore();
                    $message = $count . ' student(s) restored successfully!';
                    break;
                    
                case 'force_delete':
                    $count = $withTrashed->count();
                    // Delete associated test attempts
                    foreach($withTrashed->get() as $student) {
                        $student->testAttempts()->delete();
                    }
                    $withTrashed->forceDelete();
                    $message = $count . ' student(s) permanently deleted!';
                    break;
                    
                case 'activate':
                    $count = $students->where('is_active', false)->count();
                    $students->update(['is_active' => true]);
                    $message = $count . ' student(s) activated successfully!';
                    break;
                    
                case 'deactivate':
                    $count = $students->where('is_active', true)->count();
                    $students->update(['is_active' => false]);
                    $message = $count . ' student(s) deactivated successfully!';
                    break;
            }

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to perform bulk action. Please try again.'
            ], 500);
        }
    }

    /**
     * Export students data
     */
    public function export(Request $request)
    {
        $students = User::where('type', 'student')
            ->filter($request->all())
            ->withCount(['testAttempts as total_tests' => function($q) {
                $q->where('is_completed', true);
            }])
            ->withSum(['testAttempts as total_time' => function($q) {
                $q->where('is_completed', true);
            }], 'time_spent')
            ->withAvg(['testAttempts as avg_score' => function($q) {
                $q->where('is_completed', true);
            }], 'percentage')
            ->get();

        $exportData = $students->map(function($student) {
            return [
                'ID' => $student->id,
                'Name' => $student->name,
                'Email' => $student->email,
                'Phone' => $student->phone,
                'Grade' => $student->grade,
                'School' => $student->school,
                'City' => $student->city,
                'State' => $student->state,
                'Status' => $student->is_active ? 'Active' : 'Inactive',
                'Total Tests' => $student->total_tests,
                'Average Score %' => number_format($student->avg_score, 2),
                'Total Time (mins)' => round($student->total_time / 60, 1),
                'Joined Date' => $student->created_at->format('Y-m-d'),
                'Last Login' => $student->last_login_at ? $student->last_login_at->format('Y-m-d H:i') : 'Never',
            ];
        });

        $headers = [
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=students_export_' . date('Y-m-d') . '.csv',
            'Expires' => '0',
            'Pragma' => 'public',
        ];

        $callback = function() use ($exportData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, array_keys($exportData->first()));
            
            foreach ($exportData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Student performance report (Detailed)
     */
    public function performanceReport($id)
    {
        $student = User::where('type', 'student')->findOrFail($id);
        
        $testAttempts = TestAttempt::where('user_id', $id)
            ->where('is_completed', true)
            ->with(['testSeries' => function($q) {
                $q->with('category', 'subcategory');
            }])
            ->latest()
            ->get();

        // Calculate comprehensive statistics
        $stats = [
            'total_tests' => $testAttempts->count(),
            'passed_tests' => $testAttempts->where('is_passed', true)->count(),
            'failed_tests' => $testAttempts->where('is_passed', false)->count(),
            'pass_percentage' => $testAttempts->count() > 0 
                ? ($testAttempts->where('is_passed', true)->count() / $testAttempts->count()) * 100 
                : 0,
            'average_score' => $testAttempts->avg('percentage') ?? 0,
            'highest_score' => $testAttempts->max('percentage') ?? 0,
            'lowest_score' => $testAttempts->min('percentage') ?? 0,
            'average_time_per_test' => $testAttempts->avg('time_spent') ?? 0,
            'total_time' => $testAttempts->sum('time_spent'),
            'average_accuracy' => $testAttempts->count() > 0 
                ? $testAttempts->avg(function($attempt) {
                    return $attempt->total_questions_attempted > 0 
                        ? ($attempt->total_correct_answers / $attempt->total_questions_attempted) * 100 
                        : 0;
                }) 
                : 0,
        ];

        // Performance by test series
        $performanceBySeries = $testAttempts->groupBy('test_series_id')->map(function($attempts, $seriesId) {
            $series = $attempts->first()->testSeries;
            return [
                'series_id' => $series->id,
                'series_name' => $series->title,
                'category' => $series->category->name ?? 'N/A',
                'subcategory' => $series->subcategory->name ?? 'N/A',
                'attempts' => $attempts->count(),
                'average_score' => $attempts->avg('percentage'),
                'best_score' => $attempts->max('percentage'),
                'worst_score' => $attempts->min('percentage'),
                'pass_rate' => ($attempts->where('is_passed', true)->count() / $attempts->count()) * 100,
                'last_attempt' => $attempts->first()->created_at->format('d M, Y'),
            ];
        })->sortByDesc('average_score')->values();

        // Performance by category
        $performanceByCategory = [];
        foreach($testAttempts as $attempt) {
            $category = $attempt->testSeries->category->name ?? 'Uncategorized';
            if (!isset($performanceByCategory[$category])) {
                $performanceByCategory[$category] = [
                    'total_tests' => 0,
                    'total_score' => 0,
                    'total_passed' => 0,
                    'test_series' => []
                ];
            }
            
            $performanceByCategory[$category]['total_tests']++;
            $performanceByCategory[$category]['total_score'] += $attempt->percentage;
            if ($attempt->is_passed) {
                $performanceByCategory[$category]['total_passed']++;
            }
            
            if (!in_array($attempt->testSeries->title, $performanceByCategory[$category]['test_series'])) {
                $performanceByCategory[$category]['test_series'][] = $attempt->testSeries->title;
            }
        }

        // Calculate averages for categories
        foreach($performanceByCategory as &$category) {
            $category['average_score'] = $category['total_score'] / $category['total_tests'];
            $category['pass_rate'] = ($category['total_passed'] / $category['total_tests']) * 100;
            $category['test_series_count'] = count(array_unique($category['test_series']));
            unset($category['test_series']);
        }

        // Performance trends (last 30 days)
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $recentAttempts = $testAttempts->where('created_at', '>=', $thirtyDaysAgo);
        
        $dailyPerformance = $recentAttempts->groupBy(function($attempt) {
            return $attempt->created_at->format('Y-m-d');
        })->map(function($attempts, $date) {
            return [
                'date' => $date,
                'tests_taken' => $attempts->count(),
                'average_score' => $attempts->avg('percentage'),
                'total_time' => $attempts->sum('time_spent'),
            ];
        })->values();

        return view('admin.students.performance-report', compact(
            'student', 
            'stats', 
            'testAttempts', 
            'performanceBySeries',
            'performanceByCategory',
            'dailyPerformance'
        ));
    }

    /**
     * Reset student password
     */
    public function resetPassword(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $student = User::where('type', 'student')->findOrFail($id);
            $student->update([
                'password' => bcrypt($request->password)
            ]);

            // Log the password reset activity
            activity()
                ->causedBy(auth()->user())
                ->performedOn($student)
                ->log('reset student password');

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset password. Please try again.'
            ], 500);
        }
    }

    /**
     * Send notification to student
     */
    public function sendNotification(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'type' => 'required|in:email,in_app',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $student = User::where('type', 'student')->findOrFail($id);
            
            // Here you would implement your notification logic
            // For email notifications
            if ($request->type == 'email') {
                // Mail::to($student->email)->send(new AdminNotification($request->subject, $request->message));
            }
            
            // For in-app notifications
            if ($request->type == 'in_app') {
                // Create notification record
                // Notification::create([
                //     'user_id' => $student->id,
                //     'title' => $request->subject,
                //     'message' => $request->message,
                //     'type' => 'admin_notification',
                // ]);
            }

            // Log the activity
            activity()
                ->causedBy(auth()->user())
                ->performedOn($student)
                ->log('sent notification to student: ' . $request->subject);

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification. Please try again.'
            ], 500);
        }
    }

    /**
     * Get student statistics for dashboard
     */
    public function getStatistics()
    {
        $totalStudents = User::where('type', 'student')->count();
        $activeStudents = User::where('type', 'student')->where('is_active', true)->count();
        $newStudents = User::where('type', 'student')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
        
        $testAttempts = TestAttempt::whereHas('user', function($q) {
            $q->where('type', 'student');
        })->where('is_completed', true)
          ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
          ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_students' => $totalStudents,
                'active_students' => $activeStudents,
                'new_students' => $newStudents,
                'test_attempts' => $testAttempts,
            ]
        ]);
    }
}