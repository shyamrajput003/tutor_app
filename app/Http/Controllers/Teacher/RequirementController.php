<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\RequirementPayment;
use App\Models\TeacherHiddenDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequirementController extends Controller
{
    protected $teacher;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function($request, $next) {
            if (Auth::user()->type !== 'teacher') {
                abort(403, 'Only teachers can access this.');
            }
            $this->teacher = Auth::user();
            return $next($request);
        });
    }

    /**
     * Show form to create new requirement
     */
    public function create()
    {
        return view('teacher.requirements.create');
    }

    /**
     * Store a new requirement posted by teacher
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'class_grade_course' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'required_experience_slots' => 'nullable|string|max:500',
            'timings_slot' => 'nullable|string|max:255',
            'fee_range_min' => 'required|numeric|min:0',
            'fee_range_max' => 'nullable|numeric|min:0',
            'daily_hours' => 'nullable|string|max:100',
            'days_in_week' => 'nullable|integer|min:1|max:7',
            'gender_preference' => 'required|in:any,male,female',
            'mode' => 'required|in:online,offline',
            'location' => 'required_if:mode,offline|nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:20',
            'message' => 'nullable|string',
        ]);

        // Create requirement with pending status (needs admin approval)
        $requirement = Requirement::create([
            'user_id' => $this->teacher->id,
            'name' => $validated['name'],
            'mobile_no' => $validated['mobile_no'],
            'email' => $validated['email'] ?? null,
            'class_grade_course' => $validated['class_grade_course'],
            'subject' => $validated['subject'],
            'required_experience_slots' => $validated['required_experience_slots'] ?? null,
            'timings_slot' => $validated['timings_slot'] ?? null,
            'fee_range_min' => $validated['fee_range_min'],
            'fee_range_max' => $validated['fee_range_max'] ?? null,
            'unlock_amount' => Requirement::computeUnlockAmount(
                $validated['fee_range_min'],
                $validated['fee_range_max'] ?? null
            ),
            'daily_hours' => $validated['daily_hours'] ?? null,
            'days_in_week' => $validated['days_in_week'] ?? null,
            'gender_preference' => $validated['gender_preference'],
            'mode' => $validated['mode'],
            'location' => $validated['mode'] == 'offline' ? ($validated['location'] ?? null) : null,
            'city' => $validated['city'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending', // Needs admin approval
            'views' => 0,
        ]);

        return redirect()->route('teacher.requirements.index')
            ->with('success', 'Your requirement has been posted and is awaiting admin approval.');
    }

    /**
     * Show edit form for requirement
     */
    public function edit($id)
    {
        $requirement = Requirement::where('user_id', $this->teacher->id)
            ->where('id', $id)
            ->firstOrFail();

        // Only allow editing if status is pending or rejected
        if (!in_array($requirement->status, ['pending', 'rejected'])) {
            return redirect()->route('teacher.requirements.index')
                ->with('error', 'You cannot edit an approved requirement. Please contact support.');
        }

        return view('teacher.requirements.edit', compact('requirement'));
    }

    /**
     * Update requirement
     */
    public function update(Request $request, $id)
    {
        $requirement = Requirement::where('user_id', $this->teacher->id)
            ->where('id', $id)
            ->firstOrFail();

        // Only allow editing if status is pending or rejected
        if (!in_array($requirement->status, ['pending', 'rejected'])) {
            return redirect()->route('teacher.requirements.index')
                ->with('error', 'You cannot edit an approved requirement.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'class_grade_course' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'required_experience_slots' => 'nullable|string|max:500',
            'timings_slot' => 'nullable|string|max:255',
            'fee_range_min' => 'required|numeric|min:0',
            'fee_range_max' => 'nullable|numeric|min:0',
            'daily_hours' => 'nullable|string|max:100',
            'days_in_week' => 'nullable|integer|min:1|max:7',
            'gender_preference' => 'required|in:any,male,female',
            'mode' => 'required|in:online,offline',
            'location' => 'required_if:mode,offline|nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:20',
            'message' => 'nullable|string',
        ]);

        $requirement->update([
            'name' => $validated['name'],
            'mobile_no' => $validated['mobile_no'],
            'email' => $validated['email'] ?? null,
            'class_grade_course' => $validated['class_grade_course'],
            'subject' => $validated['subject'],
            'required_experience_slots' => $validated['required_experience_slots'] ?? null,
            'timings_slot' => $validated['timings_slot'] ?? null,
            'fee_range_min' => $validated['fee_range_min'],
            'fee_range_max' => $validated['fee_range_max'] ?? null,
            'unlock_amount' => Requirement::computeUnlockAmount(
                $validated['fee_range_min'],
                $validated['fee_range_max'] ?? null
            ),
            'daily_hours' => $validated['daily_hours'] ?? null,
            'days_in_week' => $validated['days_in_week'] ?? null,
            'gender_preference' => $validated['gender_preference'],
            'mode' => $validated['mode'],
            'location' => $validated['mode'] == 'offline' ? ($validated['location'] ?? null) : null,
            'city' => $validated['city'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending', // Reset to pending for re-approval
        ]);

        return redirect()->route('teacher.requirements.index')
            ->with('success', 'Requirement updated successfully and is awaiting re-approval.');
    }

    /**
     * Delete/remove requirement
     */
    public function destroy($id)
    {
        $requirement = Requirement::where('user_id', $this->teacher->id)
            ->where('id', $id)
            ->firstOrFail();

        // Only allow deletion if status is pending or rejected
        if (!in_array($requirement->status, ['pending', 'rejected'])) {
            return redirect()->route('teacher.requirements.index')
                ->with('error', 'You cannot delete an approved requirement. Please contact support.');
        }

        $requirement->delete();

        return redirect()->route('teacher.requirements.index')
            ->with('success', 'Requirement deleted successfully.');
    }

    /**
     * Show teacher's own posted requirements
     */
    public function myPosts(Request $request)
    {
        $requirements = Requirement::where('user_id', $this->teacher->id)
            ->withCount(['interestedTeachers as interested_teachers_count'])
            ->filter($request->all())
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('teacher.requirements.my-posts', compact('requirements'));
    }

    // Update your existing index method to include my requirements
    public function index(Request $request)
    {
        $teacher = $this->teacher;
        
        // Get requirements matching teacher's specialization and city
        $requirements = Requirement::approved()
            ->where(function($q) use ($teacher) {
                if ($teacher->specialization) {
                    $q->where('subject', 'like', '%' . $teacher->specialization . '%');
                }
                if ($teacher->city) {
                    $q->orWhere('city', $teacher->city);
                }
            })
            ->withCount(['interestedTeachers as interested_teachers_count' => function($q) {
                $q->where('status', 'completed');
            }])
            ->with(['payments' => function($q) {
                $q->where('status', 'completed')
                  ->with('user');
            }])
            ->filter($request->all())
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Get teacher's own posted requirements (limit to 3 for dashboard)
        $myRequirements = Requirement::where('user_id', $teacher->id)
            ->withCount(['interestedTeachers as interested_teachers_count'])
            ->latest()
            ->limit(3)
            ->get();

        // Check which requirements teacher has expressed interest in
        $interestedIds = DB::table('teacher_requirement_interests')
            ->where('teacher_id', $teacher->id)
            ->pluck('requirement_id')
            ->toArray();

        $stats = [
            'total_available' => Requirement::approved()->count(),
            'interested' => count($interestedIds),
            'total_earned' => RequirementPayment::where('teacher_id', $teacher->id)
                ->where('status', 'completed')
                ->sum('teacher_amount'),
            'total_students' => RequirementPayment::where('teacher_id', $teacher->id)
                ->where('status', 'completed')
                ->distinct('user_id')
                ->count('user_id'),
            'my_posted' => Requirement::where('user_id', $teacher->id)->count(),
            'pending_approval' => Requirement::where('user_id', $teacher->id)
                ->where('status', 'pending')
                ->count(),
        ];

        return view('teacher.requirements.index', compact('requirements', 'interestedIds', 'stats', 'myRequirements'));
    }

    /**
     * Show requirement details
     */
    public function show($id)
    {
        $teacher = $this->teacher;
        
        // Allow teachers to view their own requirements regardless of status
        // For other teachers' requirements, only show approved ones
        $requirement = Requirement::where(function($query) use ($teacher, $id) {
                // Either it's the teacher's own requirement (any status)
                $query->where('user_id', $teacher->id)
                      ->orWhere(function($q) {
                          // Or it's an approved requirement from others
                          $q->where('status', 'approved');
                      });
            })
            ->where('id', $id)
            ->with(['payments' => function($q) {
                $q->where('status', 'completed')
                  ->with('user');
            }])
            ->firstOrFail();
    
        // Increment views (only for approved requirements that are not the teacher's own)
        if ($requirement->status == 'approved' && $requirement->user_id != $teacher->id) {
            $requirement->incrementViews();
        }
    
        // Check if teacher has expressed interest
        $isInterested = DB::table('teacher_requirement_interests')
            ->where('teacher_id', $teacher->id)
            ->where('requirement_id', $id)
            ->exists();
    
        // Check if any student has paid for this teacher
        $paidStudents = RequirementPayment::where('requirement_id', $id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->with('user')
            ->get();
    
        return view('teacher.requirements.show', compact('requirement', 'isInterested', 'paidStudents'));
    }

    /**
     * Express interest in requirement
     */
    public function expressInterest($id)
    {
        $teacher = $this->teacher;
        
        try {
            DB::table('teacher_requirement_interests')->insert([
                'teacher_id' => $teacher->id,
                'requirement_id' => $id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Interest expressed successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to express interest. Please try again.'
            ], 500);
        }
    }

    /**
     * Remove interest from requirement
     */
    public function removeInterest($id)
    {
        $teacher = $this->teacher;
        
        try {
            DB::table('teacher_requirement_interests')
                ->where('teacher_id', $teacher->id)
                ->where('requirement_id', $id)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Interest removed successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove interest. Please try again.'
            ], 500);
        }
    }

    /**
     * Show my interested requirements
     */
    public function myInterests(Request $request)
    {
        $teacher = $this->teacher;
        
        $interestedIds = DB::table('teacher_requirement_interests')
            ->where('teacher_id', $teacher->id)
            ->pluck('requirement_id');

        $requirements = Requirement::approved()
            ->whereIn('id', $interestedIds)
            ->with(['payments' => function($q) {
                $q->where('status', 'completed')
                  ->with('user');
            }])
            ->filter($request->all())
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('teacher.requirements.my-interests', compact('requirements'));
    }

    /**
     * Show earnings from requirements
     */
    public function earnings(Request $request)
    {
        $teacher = $this->teacher;
        
        $payments = RequirementPayment::where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->with(['requirement', 'user'])
            ->latest()
            ->paginate(15);

        $totalEarnings = RequirementPayment::where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->sum('teacher_amount');

        $thisMonthEarnings = RequirementPayment::where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('teacher_amount');

        $totalStudents = RequirementPayment::where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->distinct('user_id')
            ->count('user_id');

        $monthlyStats = RequirementPayment::where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(teacher_amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return view('teacher.requirements.earnings', compact(
            'payments', 
            'totalEarnings', 
            'thisMonthEarnings',
            'totalStudents',
            'monthlyStats'
        ));
    }

    // Add this method for hidden details
    public function updateHiddenDetails(Request $request)
    {
        $teacher = $this->teacher;
        
        $request->validate([
            'full_address' => 'nullable|string',
            'alternate_phone' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'email_private' => 'nullable|email',
            'experience_details' => 'nullable|string',
            'qualification_documents' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'video_intro' => 'nullable|mimes:mp4,mov,avi|max:10240',
        ]);
    
        $hiddenDetails = TeacherHiddenDetail::firstOrNew([
            'teacher_id' => $teacher->id
        ]);
    
        // Handle file uploads
        if ($request->hasFile('qualification_documents')) {
            // Delete old file if exists
            if ($hiddenDetails->qualification_documents && Storage::disk('public')->exists($hiddenDetails->qualification_documents)) {
                Storage::disk('public')->delete($hiddenDetails->qualification_documents);
            }
            $path = $request->file('qualification_documents')->store('teacher-documents', 'public');
            $hiddenDetails->qualification_documents = $path;
        }
    
        if ($request->hasFile('video_intro')) {
            // Delete old file if exists
            if ($hiddenDetails->video_intro_url && Storage::disk('public')->exists($hiddenDetails->video_intro_url)) {
                Storage::disk('public')->delete($hiddenDetails->video_intro_url);
            }
            $path = $request->file('video_intro')->store('teacher-videos', 'public');
            $hiddenDetails->video_intro_url = $path;
        }
    
        $hiddenDetails->fill($request->except(['qualification_documents', 'video_intro']));
        $hiddenDetails->save();
    
        return redirect()->back()->with('success', 'Hidden details updated successfully!');
    }
}