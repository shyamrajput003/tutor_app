<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Mail\TeacherApprovalMail;
use Illuminate\Support\Facades\Mail;
use App\Models\InstructorPayment;
use App\Models\Subscription;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display listing of teachers with advanced filters
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        
        $teachers = User::where('type', 'teacher')
            ->withCount([
                'testSeries as total_test_series' => function($query) {
                    $query->where('is_active', true);
                },
                'testSeries as pending_test_series' => function($query) {
                    $query->where('is_active', false);
                }
            ])
            ->with(['testSeries' => function($query) {
                $query->latest()->take(5);
            }])
            ->filter($request->all())
            ->filterTeachers($request->all())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Advanced Statistics
        $stats = [
            'total_teachers' => User::where('type', 'teacher')->count(),
            'approved_teachers' => User::where('type', 'teacher')->where('is_approved', true)->count(),
            'pending_teachers' => User::where('type', 'teacher')->where('is_approved', false)->count(),
            'active_teachers' => User::where('type', 'teacher')->where('is_active', true)->count(),
            'inactive_teachers' => User::where('type', 'teacher')->where('is_active', false)->count(),
            'teachers_with_test_series' => User::where('type', 'teacher')->has('testSeries')->count(),
            'total_test_series' => TestSeries::whereHas('teacher')->count(),
            'active_test_series' => TestSeries::whereHas('teacher')->where('is_active', true)->count(),
            'pending_test_series' => TestSeries::whereHas('teacher')->where('is_active', false)->count(),
        ];

        // Get filters data for dropdowns
        $filtersData = [
            'qualifications' => User::where('type', 'teacher')->whereNotNull('qualification')->distinct()->pluck('qualification'),
            'specializations' => User::where('type', 'teacher')->whereNotNull('specialization')->distinct()->pluck('specialization'),
            'cities' => User::where('type', 'teacher')->whereNotNull('city')->distinct()->pluck('city'),
            'subcategories' => TestSubcategory::active()->orderBy('name')->get(['id', 'name']),
            'experience_levels' => [
                '0-2 years', '2-5 years', '5-10 years', '10+ years'
            ],
        ];

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.teachers.table', compact('teachers'))->render(),
                'stats' => $stats,
                'pagination' => (string) $teachers->links(),
                'total' => $teachers->total(),
                'from' => $teachers->firstItem(),
                'to' => $teachers->lastItem(),
            ]);
        }

        return view('admin.teachers.index', compact('teachers', 'stats', 'filtersData'));
    }

    /**
     * Show teacher details with comprehensive information
     */
    public function show($id)
    {
        $teacher = User::withTrashed()
            ->where('type', 'teacher')
            ->with(['testSeries' => function($query) {
                $query->with(['category', 'subcategory'])
                    ->withCount(['questions', 'testAttempts'])
                    ->latest();
            }])
            ->withCount([
                'testSeries as total_test_series',
                'testSeries as active_test_series' => function($query) {
                    $query->where('is_active', true);
                },
                'testSeries as pending_test_series' => function($query) {
                    $query->where('is_active', false);
                }
            ])
            ->findOrFail($id);

        // Teacher statistics (30 days)
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        
        $recentActivity = $teacher->testSeries()
            ->select(
                DB::raw('COUNT(*) as total_created'),
                DB::raw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_series'),
                DB::raw('SUM(total_questions) as total_questions')
            )
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->first();

        // Test series performance breakdown
        $testSeriesStats = $teacher->testSeries()
            ->withCount(['questions', 'testAttempts'])
            ->with(['category', 'subcategory'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Recent test series
        $recentTestSeries = $teacher->testSeries()
            ->with(['category', 'subcategory'])
            ->latest()
            ->take(10)
            ->get();

        // Monthly activity (for chart)
        $monthlyActivity = $teacher->testSeries()
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as test_series_count'),
                DB::raw('SUM(total_questions) as total_questions')
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->take(12)
            ->get();

        return view('admin.teachers.show', compact(
            'teacher', 
            'recentActivity', 
            'testSeriesStats', 
            'recentTestSeries',
            'monthlyActivity'
        ));
    }

    /**
     * Show teacher's all test series
     */
    public function teacherTestSeries(Request $request, $id)
    {
        $teacher = User::where('type', 'teacher')->findOrFail($id);
        
        $perPage = $request->get('per_page', 20);
        
        $testSeries = TestSeries::where('role_id', $id)
            ->with(['category', 'subcategory'])
            ->withCount(['questions', 'testAttempts'])
            ->filter($request->all())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Get filter data
        $categories = categories_for_type(TestCategory::TYPE_TEST_SERIES, true)->map->only(['id', 'name']);
        $subcategories = subcategories_for_type(TestCategory::TYPE_TEST_SERIES, true)->map->only(['id', 'name']);

        // Statistics for this teacher
        $stats = [
            'total_test_series' => TestSeries::where('role_id', $id)->count(),
            'active_test_series' => TestSeries::where('role_id', $id)->where('is_active', true)->count(),
            'pending_test_series' => TestSeries::where('role_id', $id)->where('is_active', false)->count(),
            'total_questions' => TestSeries::where('role_id', $id)->sum('total_questions'),
            'total_attempts' => DB::table('test_attempts')
                ->join('test_series', 'test_attempts.test_series_id', '=', 'test_series.id')
                ->where('test_series.role_id', $id)
                ->where('test_attempts.is_completed', true)
                ->count(),
            'avg_rating' => TestSeries::where('role_id', $id)->avg('rating') ?? 0,
        ];

        return view('admin.teachers.test-series', compact(
            'teacher', 
            'testSeries', 
            'categories', 
            'subcategories',
            'stats'
        ));
    }

    /**
     * List who paid to unlock this teacher's contact details.
     * Returns HTML for a modal table (AJAX).
     */
    public function instructorPayments(Request $request, $id)
    {
        $teacher = User::withTrashed()
            ->where('type', 'teacher')
            ->findOrFail($id);

        $payments = InstructorPayment::where('teacher_id', $teacher->id)
            ->with(['user:id,name,email,phone'])
            ->latest('id')
            ->limit(200)
            ->get();

        $summary = [
            'total' => $payments->count(),
            'success' => $payments->where('status', 'success')->count(),
            'pending' => $payments->where('status', 'pending')->count(),
            'failed' => $payments->where('status', 'failed')->count(),
            'success_amount' => (float) $payments->where('status', 'success')->sum('amount'),
        ];

        return response()->json([
            'success' => true,
            'html' => view('admin.teachers.instructor-payments-table', compact('teacher', 'payments', 'summary'))->render(),
        ]);
    }

    /**
     * AJAX: show teacher's purchased subscriptions (packages) in modal.
     */
    public function subscriptions(Request $request, $id)
    {
        $teacher = User::withTrashed()
            ->where('type', 'teacher')
            ->findOrFail($id);

        $subscriptions = Subscription::with('package')
            ->where('user_id', $teacher->id)
            ->where('user_type', 'teacher')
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
            'title' => 'Teacher Purchases',
            'userLabel' => $teacher->name . ' (#' . $teacher->id . ')',
            'subscriptions' => $subscriptions,
            'stats' => $stats,
        ])->render();

        return response()->json([
            'success' => true,
            'html' => $html,
        ]);
    }

    /**
     * Edit teacher profile
     */
    public function edit($id)
    {
        $teacher = User::where('type', 'teacher')->findOrFail($id);
        
        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update teacher profile
     */
    public function update(Request $request, $id)
    {
        $teacher = User::where('type', 'teacher')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($teacher->id),
            ],
            'phone' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
            'is_approved' => 'required|boolean',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'qualification' => 'required|string|max:255',
            'experience' => 'required|integer|min:0|max:50',
            'specialization' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'expertise' => 'nullable|string|max:500',
            'languages' => 'nullable|string|max:500',
            'hourly_rate' => 'nullable|numeric|min:0',
            'availability' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->only([
                'name', 'email', 'phone', 'is_active', 'is_approved', 'address', 'city', 
                'state', 'country', 'zip_code', 'date_of_birth', 'gender',
                'qualification', 'experience', 'specialization', 'bio',
                'expertise', 'languages', 'hourly_rate', 'availability',
                'website', 'linkedin', 'twitter', 'facebook', 'youtube'
            ]);

            // If teacher is being approved, send notification email
            if ($teacher->is_approved == false && $request->is_approved == true) {
                $data['approved_at'] = Carbon::now();
                $data['approved_by'] = auth()->id();
                
                // Send approval email
                Mail::to($teacher->email)->queue(new TeacherApprovalMail($teacher));
            }

            $teacher->update($data);

            DB::commit();
            
            return redirect()->route('admin.teachers.show', $teacher->id)
                ->with('success', 'Teacher profile updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update teacher profile. Please try again.')
                ->withInput();
        }
    }

    /**
     * Toggle teacher approval status
     */
    public function toggleApproval($id)
    {
        try {
            $teacher = User::where('type', 'teacher')->findOrFail($id);
            
            DB::beginTransaction();
            
            $teacher->update([
                'is_approved' => !$teacher->is_approved,
                'approved_at' => $teacher->is_approved ? null : Carbon::now(),
                'approved_by' => $teacher->is_approved ? null : auth()->id(),
            ]);

            // If approved, send notification email
            if ($teacher->is_approved) {
                Mail::to($teacher->email)->queue(new TeacherApprovalMail($teacher));
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Teacher approval status updated successfully!',
                'data' => [
                    'id' => $id,
                    'is_approved' => $teacher->is_approved,
                    'approval_badge' => $teacher->is_approved 
                        ? '<span class="badge bg-success">Approved</span>' 
                        : '<span class="badge bg-warning">Pending</span>'
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update approval status. Please try again.'
            ], 500);
        }
    }

    /**
     * Soft delete teacher
     */
    public function destroy($id)
    {
        try {
            $teacher = User::where('type', 'teacher')->findOrFail($id);
            $teacher->delete();

            return response()->json([
                'success' => true,
                'message' => 'Teacher moved to trash successfully!',
                'data' => [
                    'id' => $id,
                    'trashed' => true
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete teacher. Please try again.'
            ], 500);
        }
    }

    /**
     * Force delete teacher
     */
    public function forceDelete($id)
    {
        try {
            $teacher = User::withTrashed()->where('type', 'teacher')->findOrFail($id);
            
            // Delete all test series created by teacher
            $teacher->testSeries()->delete();
            
            // Force delete teacher
            $teacher->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Teacher permanently deleted!',
                'redirect' => route('admin.teachers.index')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete teacher. Please try again.'
            ], 500);
        }
    }

    /**
     * Restore teacher
     */
    public function restore($id)
    {
        try {
            $teacher = User::withTrashed()->where('type', 'teacher')->findOrFail($id);
            $teacher->restore();

            return response()->json([
                'success' => true,
                'message' => 'Teacher restored successfully!',
                'data' => [
                    'id' => $id,
                    'trashed' => false
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore teacher. Please try again.'
            ], 500);
        }
    }

    /**
     * Toggle teacher status
     */
    public function toggleStatus($id)
    {
        try {
            $teacher = User::where('type', 'teacher')->findOrFail($id);
            $teacher->update([
                'is_active' => !$teacher->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Teacher status updated successfully!',
                'data' => [
                    'id' => $id,
                    'is_active' => $teacher->is_active,
                    'status_badge' => $teacher->is_active 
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
     * Bulk actions for teachers
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id',
            'action' => 'required|in:delete,restore,force_delete,activate,deactivate,approve,disapprove'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $teachers = User::where('type', 'teacher')->whereIn('id', $request->ids);
            $withTrashed = User::withTrashed()->where('type', 'teacher')->whereIn('id', $request->ids);
            
            $count = 0;
            $message = '';

            switch ($request->action) {
                case 'delete':
                    $count = $teachers->count();
                    $teachers->delete();
                    $message = $count . ' teacher(s) moved to trash successfully!';
                    break;
                    
                case 'restore':
                    $count = $withTrashed->whereNotNull('deleted_at')->count();
                    $withTrashed->restore();
                    $message = $count . ' teacher(s) restored successfully!';
                    break;
                    
                case 'force_delete':
                    $count = $withTrashed->count();
                    // Delete associated test series
                    foreach($withTrashed->get() as $teacher) {
                        $teacher->testSeries()->delete();
                    }
                    $withTrashed->forceDelete();
                    $message = $count . ' teacher(s) permanently deleted!';
                    break;
                    
                case 'activate':
                    $count = $teachers->where('is_active', false)->count();
                    $teachers->update(['is_active' => true]);
                    $message = $count . ' teacher(s) activated successfully!';
                    break;
                    
                case 'deactivate':
                    $count = $teachers->where('is_active', true)->count();
                    $teachers->update(['is_active' => false]);
                    $message = $count . ' teacher(s) deactivated successfully!';
                    break;
                    
                case 'approve':
                    $count = $teachers->where('is_approved', false)->count();
                    $teachers->update([
                        'is_approved' => true,
                        'approved_at' => Carbon::now(),
                        'approved_by' => auth()->id()
                    ]);
                    
                    // Send approval emails
                    $approvedTeachers = $teachers->where('is_approved', false)->get();
                    foreach ($approvedTeachers as $teacher) {
                        Mail::to($teacher->email)->queue(new TeacherApprovalMail($teacher));
                    }
                    
                    $message = $count . ' teacher(s) approved successfully!';
                    break;
                    
                case 'disapprove':
                    $count = $teachers->where('is_approved', true)->count();
                    $teachers->update([
                        'is_approved' => false,
                        'approved_at' => null,
                        'approved_by' => null
                    ]);
                    $message = $count . ' teacher(s) disapproved successfully!';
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
     * Export teachers data
     */
    public function export(Request $request)
    {
        $teachers = User::where('type', 'teacher')
            ->filter($request->all())
            ->filterTeachers($request->all())
            ->withCount(['testSeries as total_test_series'])
            ->withSum(['testSeries as total_questions'], 'total_questions')
            ->withCount(['testSeries as active_test_series' => function($q) {
                $q->where('is_active', true);
            }])
            ->get();

        $exportData = $teachers->map(function($teacher) {
            return [
                'ID' => $teacher->id,
                'Name' => $teacher->name,
                'Email' => $teacher->email,
                'Phone' => $teacher->phone,
                'Qualification' => $teacher->qualification,
                'Specialization' => $teacher->specialization,
                'Experience' => $teacher->experience . ' years',
                'City' => $teacher->city,
                'State' => $teacher->state,
                'Status' => $teacher->is_active ? 'Active' : 'Inactive',
                'Approval' => $teacher->is_approved ? 'Approved' : 'Pending',
                'Total Test Series' => $teacher->total_test_series,
                'Active Test Series' => $teacher->active_test_series,
                'Total Questions' => $teacher->total_questions ?? 0,
                'Hourly Rate' => $teacher->hourly_rate ? '$' . $teacher->hourly_rate : 'N/A',
                'Joined Date' => $teacher->created_at->format('Y-m-d'),
                'Approved Date' => $teacher->approved_at ? $teacher->approved_at->format('Y-m-d') : 'N/A',
                'Last Login' => $teacher->last_login_at ? $teacher->last_login_at->format('Y-m-d H:i') : 'Never',
            ];
        });

        $headers = [
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=teachers_export_' . date('Y-m-d') . '.csv',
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
     * Reset teacher password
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
            $teacher = User::where('type', 'teacher')->findOrFail($id);
            $teacher->update([
                'password' => Hash::make($request->password)
            ]);

            // Log the password reset activity
            activity()
                ->causedBy(auth()->user())
                ->performedOn($teacher)
                ->log('reset teacher password');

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
     * Send notification to teacher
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
            $teacher = User::where('type', 'teacher')->findOrFail($id);
            
            // Here you would implement your notification logic
            // For email notifications
            if ($request->type == 'email') {
                // Mail::to($teacher->email)->send(new AdminNotification($request->subject, $request->message));
            }
            
            // For in-app notifications
            if ($request->type == 'in_app') {
                // Create notification record
                // Notification::create([
                //     'user_id' => $teacher->id,
                //     'title' => $request->subject,
                //     'message' => $request->message,
                //     'type' => 'admin_notification',
                // ]);
            }

            // Log the activity
            activity()
                ->causedBy(auth()->user())
                ->performedOn($teacher)
                ->log('sent notification to teacher: ' . $request->subject);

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
     * Get teacher statistics for dashboard
     */
    public function getStatistics()
    {
        $totalTeachers = User::where('type', 'teacher')->count();
        $approvedTeachers = User::where('type', 'teacher')->where('is_approved', true)->count();
        $pendingTeachers = User::where('type', 'teacher')->where('is_approved', false)->count();
        $newTeachers = User::where('type', 'teacher')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
        
        $testSeriesCount = TestSeries::whereHas('teacher')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_teachers' => $totalTeachers,
                'approved_teachers' => $approvedTeachers,
                'pending_teachers' => $pendingTeachers,
                'new_teachers' => $newTeachers,
                'test_series_created' => $testSeriesCount,
            ]
        ]);
    }

    /**
     * Show create teacher form
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store new teacher
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
            'is_active' => 'required|boolean',
            'is_approved' => 'required|boolean',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'qualification' => 'required|string|max:255',
            'experience' => 'required|integer|min:0|max:50',
            'specialization' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'expertise' => 'nullable|string|max:500',
            'languages' => 'nullable|string|max:500',
            'hourly_rate' => 'nullable|numeric|min:0',
            'availability' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->only([
                'name', 'email', 'phone', 'is_active', 'is_approved', 'address', 'city', 
                'state', 'country', 'zip_code', 'date_of_birth', 'gender',
                'qualification', 'experience', 'specialization', 'bio',
                'expertise', 'languages', 'hourly_rate', 'availability'
            ]);

            $data['password'] = Hash::make($request->password);
            $data['type'] = 'teacher';
            $data['email_verified_at'] = Carbon::now();
            
            if ($request->is_approved) {
                $data['approved_at'] = Carbon::now();
                $data['approved_by'] = auth()->id();
            }

            $teacher = User::create($data);

            // If approved, send welcome email
            if ($teacher->is_approved) {
                Mail::to($teacher->email)->queue(new TeacherApprovalMail($teacher));
            }

            DB::commit();
            
            return redirect()->route('admin.teachers.show', $teacher->id)
                ->with('success', 'Teacher created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create teacher. Please try again.')
                ->withInput();
        }
    }

    /**
     * Quick approve teacher
     */
    public function quickApprove($id)
    {
        try {
            $teacher = User::where('type', 'teacher')->findOrFail($id);
            
            DB::beginTransaction();
            
            $teacher->update([
                'is_approved' => true,
                'approved_at' => Carbon::now(),
                'approved_by' => auth()->id(),
            ]);

            // Send approval email
            Mail::to($teacher->email)->queue(new TeacherApprovalMail($teacher));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Teacher approved successfully!',
                'data' => [
                    'id' => $id,
                    'is_approved' => true,
                    'approval_badge' => '<span class="badge bg-success">Approved</span>'
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve teacher. Please try again.'
            ], 500);
        }
    }

    /**
     * View teacher profile (public view)
     */
    public function profile($id)
    {
        $teacher = User::where('type', 'teacher')
            ->where('is_active', true)
            ->where('is_approved', true)
            ->with(['testSeries' => function($query) {
                $query->where('is_active', true)
                    ->with(['category', 'subcategory'])
                    ->withCount(['questions', 'testAttempts'])
                    ->latest();
            }])
            ->findOrFail($id);

        return view('admin.teachers.profile', compact('teacher'));
    }
}