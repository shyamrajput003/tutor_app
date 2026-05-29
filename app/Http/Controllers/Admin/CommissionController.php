<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RequirementPayment;
use App\Models\User;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $payments = RequirementPayment::with(['requirement', 'user', 'teacher'])
            ->completed()
            ->when($request->search, function($q, $search) {
                $q->whereHas('teacher', function($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                })->orWhereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                });
            })
            ->when($request->date_from, function($q, $date) {
                $q->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function($q, $date) {
                $q->whereDate('created_at', '<=', $date);
            })
            ->latest()
            ->paginate(20);
            
        $totalCommission = RequirementPayment::completed()->sum('admin_commission');
        $totalTeacherPayout = RequirementPayment::completed()->sum('teacher_amount');
        $totalAmount = RequirementPayment::completed()->sum('amount');
        $totalTransactions = RequirementPayment::completed()->count();
        
        $monthlyStats = RequirementPayment::completed()
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, 
                         SUM(amount) as total, SUM(admin_commission) as commission')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();
        
        return view('admin.commissions.index', compact(
            'payments', 
            'totalCommission', 
            'totalTeacherPayout', 
            'totalAmount',
            'totalTransactions',
            'monthlyStats'
        ));
    }
    
    public function teacherEarnings(Request $request)
    {
        $teachers = User::where('type', 'teacher')
            ->withSum(['teacherPayments as total_earnings' => function($q) {
                $q->where('status', 'completed');
            }], 'teacher_amount')
            ->withCount(['teacherPayments as total_transactions' => function($q) {
                $q->where('status', 'completed');
            }])
            ->paginate(20);
            
        return view('admin.commissions.teachers', compact('teachers'));
    }
    
    public function teacherDetail($teacherId)
    {
        $teacher = User::where('type', 'teacher')->findOrFail($teacherId);
        
        $payments = RequirementPayment::where('teacher_id', $teacherId)
            ->completed()
            ->with(['requirement', 'user'])
            ->latest()
            ->paginate(20);
            
        $totalEarnings = RequirementPayment::where('teacher_id', $teacherId)
            ->completed()
            ->sum('teacher_amount');
            
        $totalCommission = RequirementPayment::where('teacher_id', $teacherId)
            ->completed()
            ->sum('admin_commission');
            
        return view('admin.commissions.teacher-detail', compact(
            'teacher', 'payments', 'totalEarnings', 'totalCommission'
        ));
    }
}