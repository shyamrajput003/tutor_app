<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\RequirementPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class RequirementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display listing of requirements with filters
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        
        $requirements = Requirement::with('reviewer')
            ->filter($request->all())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Statistics
        $stats = [
            'total' => Requirement::count(),
            'pending' => Requirement::where('status', 'pending')->count(),
            'approved' => Requirement::where('status', 'approved')->count(),
            'rejected' => Requirement::where('status', 'rejected')->count(),
            'online' => Requirement::where('mode', 'online')->count(),
            'offline' => Requirement::where('mode', 'offline')->count(),
            'featured' => Requirement::where('is_featured', true)->count(),
            'today' => Requirement::whereDate('created_at', today())->count(),
            'week' => Requirement::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'month' => Requirement::whereMonth('created_at', now()->month)->count(),
        ];

        // Filter data for dropdowns
        $filterData = [
            'cities' => Requirement::whereNotNull('city')->distinct()->pluck('city'),
            'classes' => Requirement::whereNotNull('class_grade_course')->distinct()->pluck('class_grade_course'),
            'subjects' => Requirement::whereNotNull('subject')->distinct()->pluck('subject'),
        ];

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.requirements.table', compact('requirements'))->render(),
                'stats' => $stats,
                'pagination' => (string) $requirements->links(),
                'total' => $requirements->total(),
                'from' => $requirements->firstItem(),
                'to' => $requirements->lastItem(),
            ]);
        }

        return view('admin.requirements.index', compact('requirements', 'stats', 'filterData'));
    }

    /**
     * Show requirement details
     */
    public function show($id)
    {
        $requirement = Requirement::withTrashed()
            ->with('reviewer')
            ->findOrFail($id);

        return view('admin.requirements.show', compact('requirement'));
    }

    /**
     * Edit requirement
     */
    public function edit($id)
    {
        $requirement = Requirement::withTrashed()->findOrFail($id);
        
        return view('admin.requirements.edit', compact('requirement'));
    }

    /**
     * Update requirement
     */
    public function update(Request $request, $id)
    {
        $requirement = Requirement::withTrashed()->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'class_grade_course' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'required_experience_slots' => 'nullable|string|max:255',
            'timings_slot' => 'nullable|string|max:255',
            'fee_range_min' => 'nullable|numeric|min:0',
            'fee_range_max' => 'nullable|numeric|min:0|gte:fee_range_min',
            'daily_hours' => 'nullable|string|max:100',
            'days_in_week' => 'nullable|integer|min:1|max:7',
            'gender_preference' => 'nullable|in:male,female,any',
            'mode' => 'required|in:online,offline',
            'locality_name' => 'required_if:mode,offline|nullable|string|max:255',
            'pincode' => 'required_if:mode,offline|nullable|string|max:20',
            'city' => 'required_if:mode,offline|nullable|string|max:255',
            'state' => 'required_if:mode,offline|nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,approved,rejected',
            'is_featured' => 'boolean',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->all();

            $data['unlock_amount'] = Requirement::computeUnlockAmount(
                $request->input('fee_range_min'),
                $request->input('fee_range_max')
            );
            
            // If status changed to approved/rejected, set reviewer info
            if ($requirement->status != $request->status) {
                $data['reviewed_by'] = auth()->id();
                $data['reviewed_at'] = now();
            }
            
            $requirement->update($data);

            DB::commit();

            return redirect()->route('admin.requirements.show', $requirement->id)
                ->with('success', 'Requirement updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update requirement. Please try again.')
                ->withInput();
        }
    }

    /**
     * Approve requirement - WITH DEBUGGING
     */
    public function approve($id)
    {
        try {
            // Debug - Check if route is hitting
            \Log::info('Approve method called for ID: ' . $id);
            
            $requirement = Requirement::findOrFail($id);
            
            // Debug - Check if requirement found
            \Log::info('Requirement found: ' . $requirement->id . ' - ' . $requirement->name);
            
            $requirement->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now()
            ]);
    
            // Debug - Check if update successful
            \Log::info('Requirement approved successfully');
    
            return response()->json([
                'success' => true,
                'message' => 'Requirement approved successfully!',
                'data' => [
                    'id' => $id,
                    'status' => 'approved',
                    'status_badge' => '<span class="badge bg-success">Approved</span>'
                ]
            ]);
        } catch (\Exception $e) {
            // Log the actual error
            \Log::error('Approve failed: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve requirement. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject requirement
     */
    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $requirement = Requirement::findOrFail($id);
            
            $requirement->update([
                'status' => 'rejected',
                'admin_notes' => $request->rejection_reason,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now()
            ]);

            // Optional: Send rejection notification to user
            // $this->sendRejectionNotification($requirement, $request->rejection_reason);

            return response()->json([
                'success' => true,
                'message' => 'Requirement rejected successfully!',
                'data' => [
                    'id' => $id,
                    'status' => 'rejected',
                    'status_badge' => '<span class="badge bg-danger">Rejected</span>'
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject requirement. Please try again.'
            ], 500);
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured($id)
    {
        try {
            $requirement = Requirement::findOrFail($id);
            $requirement->update([
                'is_featured' => !$requirement->is_featured
            ]);

            return response()->json([
                'success' => true,
                'message' => $requirement->is_featured ? 'Requirement featured!' : 'Requirement unfeatured!',
                'data' => [
                    'id' => $id,
                    'is_featured' => $requirement->is_featured,
                    'featured_badge' => $requirement->is_featured 
                        ? '<span class="badge bg-warning">Featured</span>' 
                        : '<span class="badge bg-secondary">Not Featured</span>'
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle featured status. Please try again.'
            ], 500);
        }
    }

    /**
     * Soft delete requirement
     */
    public function destroy($id)
    {
        try {
            $requirement = Requirement::findOrFail($id);
            $requirement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Requirement moved to trash successfully!',
                'data' => [
                    'id' => $id,
                    'trashed' => true
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete requirement. Please try again.'
            ], 500);
        }
    }

    /**
     * Force delete requirement
     */
    public function forceDelete($id)
    {
        try {
            $requirement = Requirement::withTrashed()->findOrFail($id);
            $requirement->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Requirement permanently deleted!',
                'redirect' => route('admin.requirements.index')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete requirement. Please try again.'
            ], 500);
        }
    }

    /**
     * Restore requirement
     */
    public function restore($id)
    {
        try {
            $requirement = Requirement::withTrashed()->findOrFail($id);
            $requirement->restore();

            return response()->json([
                'success' => true,
                'message' => 'Requirement restored successfully!',
                'data' => [
                    'id' => $id,
                    'trashed' => false
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore requirement. Please try again.'
            ], 500);
        }
    }

    /**
     * Bulk actions for requirements
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:requirements,id',
            'action' => 'required|in:delete,restore,force_delete,approve,reject,featured'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $requirements = Requirement::whereIn('id', $request->ids);
            $withTrashed = Requirement::withTrashed()->whereIn('id', $request->ids);
            
            $count = 0;
            $message = '';

            switch ($request->action) {
                case 'delete':
                    $count = $requirements->count();
                    $requirements->delete();
                    $message = $count . ' requirement(s) moved to trash successfully!';
                    break;
                    
                case 'restore':
                    $count = $withTrashed->whereNotNull('deleted_at')->count();
                    $withTrashed->restore();
                    $message = $count . ' requirement(s) restored successfully!';
                    break;
                    
                case 'force_delete':
                    $count = $withTrashed->count();
                    $withTrashed->forceDelete();
                    $message = $count . ' requirement(s) permanently deleted!';
                    break;
                    
                case 'approve':
                    $count = $requirements->where('status', '!=', 'approved')->count();
                    $requirements->update([
                        'status' => 'approved',
                        'reviewed_by' => auth()->id(),
                        'reviewed_at' => now()
                    ]);
                    $message = $count . ' requirement(s) approved successfully!';
                    break;
                    
                case 'reject':
                    $count = $requirements->where('status', '!=', 'rejected')->count();
                    $requirements->update([
                        'status' => 'rejected',
                        'reviewed_by' => auth()->id(),
                        'reviewed_at' => now()
                    ]);
                    $message = $count . ' requirement(s) rejected successfully!';
                    break;
                    
                case 'featured':
                    $count = $requirements->count();
                    foreach($requirements->get() as $req) {
                        $req->update(['is_featured' => true]);
                    }
                    $message = $count . ' requirement(s) marked as featured!';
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
     * Export requirements data
     */
    public function export(Request $request)
    {
        try {
            // Get filtered requirements
            $query = Requirement::withTrashed();
            
            // Apply filters
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('mobile_no', 'like', "%{$search}%")
                      ->orWhere('subject', 'like', "%{$search}%");
                });
            }
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->filled('mode')) {
                $query->where('mode', $request->mode);
            }
            
            if ($request->filled('city')) {
                $query->where('city', 'like', "%{$request->city}%");
            }
            
            if ($request->filled('featured')) {
                $query->where('is_featured', $request->featured == '1');
            }
            
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            
            if ($request->filled('trashed')) {
                if ($request->trashed == 'with') {
                    $query->withTrashed();
                } elseif ($request->trashed == 'only') {
                    $query->onlyTrashed();
                }
            }
            
            $requirements = $query->latest()->get();
            
            // Generate filename
            $filename = 'requirements_export_' . date('Y-m-d_His') . '.csv';
            
            // Set headers
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0'
            ];
            
            $callback = function() use ($requirements) {
                $file = fopen('php://output', 'w');
                
                // Add BOM for Excel (fixes UTF-8 issues)
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                // Add headers
                fputcsv($file, [
                    'ID',
                    'Name',
                    'Email',
                    'Mobile No',
                    'Class/Course',
                    'Subject',
                    'Mode',
                    'City',
                    'Location',
                    'Fee Range (Min)',
                    'Fee Range (Max)',
                    'Timings',
                    'Days in Week',
                    'Daily Hours',
                    'Gender Preference',
                    'Status',
                    'Featured',
                    'Views',
                    'IP Address',
                    'Created At',
                    'Reviewed By',
                    'Reviewed At',
                    'Admin Notes'
                ]);
                
                // Add data rows
                foreach ($requirements as $req) {
                    fputcsv($file, [
                        $req->id,
                        $req->name,
                        $req->email ?? '',
                        $req->mobile_no,
                        $req->class_grade_course ?? '',
                        $req->subject ?? '',
                        ucfirst($req->mode),
                        $req->city ?? '',
                        $req->locality_name ?? '',
                        $req->fee_range_min ?? '',
                        $req->fee_range_max ?? '',
                        $req->timings_slot ?? '',
                        $req->days_in_week ?? '',
                        $req->daily_hours ?? '',
                        ucfirst($req->gender_preference ?? 'any'),
                        ucfirst($req->status),
                        $req->is_featured ? 'Yes' : 'No',
                        $req->views ?? 0,
                        $req->ip_address ?? '',
                        $req->created_at ? $req->created_at->format('Y-m-d H:i:s') : '',
                        $req->reviewer->name ?? 'N/A',
                        $req->reviewed_at ? $req->reviewed_at->format('Y-m-d H:i:s') : '',
                        $req->admin_notes ?? ''
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
            
        } catch (\Exception $e) {
            \Log::error('Export failed: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Export failed: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Export failed. Please try again.');
        }
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics()
    {
        $stats = [
            'total' => Requirement::count(),
            'pending' => Requirement::where('status', 'pending')->count(),
            'approved' => Requirement::where('status', 'approved')->count(),
            'rejected' => Requirement::where('status', 'rejected')->count(),
            'online' => Requirement::where('mode', 'online')->count(),
            'offline' => Requirement::where('mode', 'offline')->count(),
            'featured' => Requirement::where('is_featured', true)->count(),
            'today' => Requirement::whereDate('created_at', today())->count(),
            'week' => Requirement::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'month' => Requirement::whereMonth('created_at', now()->month)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
    
    /**
     * Show payment history for a requirement
     */
    public function payments($id)
    {
        $requirement = Requirement::withTrashed()->findOrFail($id);
        
        $payments = RequirementPayment::where('requirement_id', $id)
            ->with(['user', 'teacher'])
            ->latest()
            ->paginate(20);
        
        $totalEarnings = RequirementPayment::where('requirement_id', $id)
            ->where('status', 'completed')
            ->sum('amount');
        
        $adminCommission = RequirementPayment::where('requirement_id', $id)
            ->where('status', 'completed')
            ->sum('admin_commission');
        
        $teacherPayout = RequirementPayment::where('requirement_id', $id)
            ->where('status', 'completed')
            ->sum('teacher_amount');
        
        return view('admin.requirements.payments', compact(
            'requirement', 
            'payments', 
            'totalEarnings', 
            'adminCommission', 
            'teacherPayout'
        ));
    }

    /**
     * Admin: list payments for a requirement (AJAX modal).
     */
    public function paymentsModal($id)
    {
        $requirement = Requirement::withTrashed()->findOrFail($id);

        $payments = RequirementPayment::where('requirement_id', $requirement->id)
            ->with(['user:id,name,email,phone', 'teacher:id,name,email,phone'])
            ->latest('id')
            ->limit(200)
            ->get();

        $summary = [
            'total' => $payments->count(),
            'completed' => $payments->where('status', 'completed')->count(),
            'pending' => $payments->where('status', 'pending')->count(),
            'failed' => $payments->where('status', 'failed')->count(),
            'completed_amount' => (float) $payments->where('status', 'completed')->sum('amount'),
        ];

        return response()->json([
            'success' => true,
            'html' => view('admin.requirements.payments-table', compact('requirement', 'payments', 'summary'))->render(),
        ]);
    }
    
    /**
     * Show interested teachers for a requirement
     */
    public function interestedTeachers($id)
    {
        $requirement = Requirement::withTrashed()->findOrFail($id);
        
        $teachers = $requirement->interestedTeachers()
            ->withCount(['teacherPayments' => function($q) use ($id) {
                $q->where('requirement_id', $id)->where('status', 'completed');
            }])
            ->withSum(['teacherPayments as total_earned' => function($q) use ($id) {
                $q->where('requirement_id', $id)->where('status', 'completed');
            }], 'teacher_amount')
            ->paginate(20);
        
        return view('admin.requirements.interested-teachers', compact('requirement', 'teachers'));
    }
    
    /**
     * Get commission reports
     */
    public function commissionReports(Request $request)
    {
        $query = RequirementPayment::with(['requirement', 'user', 'teacher'])
            ->where('status', 'completed');
        
        // Date filters
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Teacher filter
        if ($request->teacher_id) {
            $query->where('teacher_id', $request->teacher_id);
        }
        
        $payments = $query->latest()->paginate(20);
        
        $totalRevenue = RequirementPayment::where('status', 'completed')->sum('amount');
        $totalCommission = RequirementPayment::where('status', 'completed')->sum('admin_commission');
        $totalTeacherPayout = RequirementPayment::where('status', 'completed')->sum('teacher_amount');
        $totalTransactions = RequirementPayment::where('status', 'completed')->count();
        
        // Monthly stats for chart
        $monthlyStats = RequirementPayment::where('status', 'completed')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, 
                         SUM(amount) as revenue, SUM(admin_commission) as commission')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();
        
        // Top teachers
        $topTeachers = User::where('type', 'teacher')
            ->withSum(['teacherPayments as total_earned' => function($q) {
                $q->where('status', 'completed');
            }], 'teacher_amount')
            ->withCount(['teacherPayments as total_transactions' => function($q) {
                $q->where('status', 'completed');
            }])
            ->having('total_earned', '>', 0)
            ->orderBy('total_earned', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.requirements.commission-reports', compact(
            'payments',
            'totalRevenue',
            'totalCommission',
            'totalTeacherPayout',
            'totalTransactions',
            'monthlyStats',
            'topTeachers'
        ));
    }
    
    /**
     * Export commission report
     */
    public function exportCommissionReport(Request $request)
    {
        $payments = RequirementPayment::with(['requirement', 'user', 'teacher'])
            ->where('status', 'completed')
            ->when($request->date_from, function($q, $date) {
                $q->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function($q, $date) {
                $q->whereDate('created_at', '<=', $date);
            })
            ->get();
        
        $exportData = $payments->map(function($payment) {
            return [
                'Transaction ID' => $payment->id,
                'Date' => $payment->created_at->format('d M, Y H:i'),
                'Student' => $payment->user->name,
                'Student Email' => $payment->user->email,
                'Teacher' => $payment->teacher->name,
                'Requirement' => $payment->requirement->subject ?? 'N/A',
                'Amount' => '₹' . number_format($payment->amount, 2),
                'Admin Commission (10%)' => '₹' . number_format($payment->admin_commission, 2),
                'Teacher Payout (90%)' => '₹' . number_format($payment->teacher_amount, 2),
                'Payment ID' => $payment->razorpay_payment_id ?? 'N/A',
            ];
        });
        
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=commission_report_' . date('Y-m-d') . '.csv',
        ];
        
        $callback = function() use ($exportData) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel
            
            if ($exportData->count() > 0) {
                fputcsv($file, array_keys($exportData->first()));
                foreach ($exportData as $row) {
                    fputcsv($file, $row);
                }
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}