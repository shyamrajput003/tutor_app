<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\User;
use App\Models\RequirementPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequirementController extends Controller
{
    /**
     * Display a listing of the student's requirements
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $perPage = $request->get('per_page', 10);
        
        $requirements = Requirement::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->orWhere('mobile_no', $user->mobile)
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
        
        $stats = [
            'total' => $requirements->total(),
            'approved' => Requirement::where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email)
                  ->orWhere('mobile_no', $user->mobile);
            })->where('status', 'approved')->count(),
            'pending' => Requirement::where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email)
                  ->orWhere('mobile_no', $user->mobile);
            })->where('status', 'pending')->count(),
            'rejected' => Requirement::where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email)
                  ->orWhere('mobile_no', $user->mobile);
            })->where('status', 'rejected')->count(),
        ];
        
        return view('student.requirements.index', [
            'title' => 'My Requirements | TutorWale',
            'requirements' => $requirements,
            'stats' => $stats,
            'filters' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new requirement
     */
    public function create()
    {
        $user = Auth::user();
        
        return view('student.requirements.create', [
            'title' => 'Post New Requirement | TutorWale',
            'user' => $user
        ]);
    }

    /**
     * Store a newly created requirement in storage
     */
    public function store(Request $request)
    {
        $user = Auth::user();
    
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
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    
        $data = $request->all();
        $data['user_id'] = $user->id;
        $data['status'] = 'pending';
        $data['unlock_amount'] = Requirement::computeUnlockAmount(
            $request->input('fee_range_min'),
            $request->input('fee_range_max')
        );
    
        $requirement = Requirement::create($data);
    
        session()->put('requirement_' . $requirement->id, true);
    
        return redirect()->route('student.requirements.index')
            ->with('success', 'Your requirement has been posted successfully! It will be visible after admin approval.');
    }

    /**
     * Display the specified requirement
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $requirement = Requirement::findOrFail($id);
        
        // Check if user owns this requirement
        if ($requirement->user_id != $user->id && 
            $requirement->email != $user->email && 
            $requirement->mobile_no != $user->mobile) {
            abort(403, 'You do not have permission to view this requirement.');
        }
        
        $requirement->increment('views');
        
        // Get recommended teachers for this requirement
        $recommendedTeachers = User::where('type', 'teacher')
            ->where('is_active', true)
            ->where(function($q) use ($requirement) {
                if ($requirement->city) {
                    $q->where('city', $requirement->city);
                }
            })
            ->with('teacherHiddenDetails')
            ->limit(5)
            ->get()
            ->map(function($teacher) use ($requirement, $user) {
                // Check if user has paid for this teacher
                $hasPaid = RequirementPayment::where([
                    'requirement_id' => $requirement->id,
                    'teacher_id' => $teacher->id,
                    'user_id' => $user->id,
                    'status' => 'completed'
                ])->exists();
                
                $teacher->has_paid = $hasPaid;
                $teacher->unlock_amount = $requirement->unlock_amount ?? 99;
                
                return $teacher;
            });
        
        return view('student.requirements.show', [
            'title' => 'Requirement Details | TutorWale',
            'requirement' => $requirement,
            'recommendedTeachers' => $recommendedTeachers
        ]);
    }

    /**
     * Show the form for editing the specified requirement
     */
    public function edit($id)
    {
        $user = Auth::user();
        
        $requirement = Requirement::findOrFail($id);
        
        // Check if user owns this requirement
        if ($requirement->user_id != $user->id && 
            $requirement->email != $user->email && 
            $requirement->mobile_no != $user->mobile) {
            abort(403, 'You do not have permission to edit this requirement.');
        }
        
        // Check if requirement can be edited (only pending or rejected)
        if (!in_array($requirement->status, ['pending', 'rejected'])) {
            return redirect()->route('student.requirements.show', $requirement->id)
                ->with('error', 'This requirement cannot be edited as it has already been ' . $requirement->status);
        }

        return view('student.requirements.edit', [
            'title' => 'Edit Requirement | TutorWale',
            'requirement' => $requirement
        ]);
    }

    /**
     * Update the specified requirement in storage
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
    
        $requirement = Requirement::findOrFail($id);
    
        // Ownership check
        if ($requirement->user_id != $user->id && 
            $requirement->email != $user->email && 
            $requirement->mobile_no != $user->mobile) {
            abort(403, 'You do not have permission to update this requirement.');
        }
    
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
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    
        $data = $request->all();
        $data['unlock_amount'] = Requirement::computeUnlockAmount(
            $request->input('fee_range_min'),
            $request->input('fee_range_max')
        );
    
        // Reset status for approval
        $data['status'] = 'pending';
    
        $requirement->update($data);
    
        return redirect()->route('student.requirements.show', $requirement->id)
            ->with('success', 'Your requirement has been updated and is pending approval.');
    }
    
    /**
     * Verify edit access via mobile number
     */
    public function verifyEdit(Request $request, $id)
    {
        $requirement = Requirement::findOrFail($id);
        
        $request->validate([
            'mobile_no' => 'required|string'
        ]);
        
        if ($requirement->mobile_no === $request->mobile_no) {
            session()->put('requirement_' . $id, true);
            return redirect()->route('student.requirements.edit', $id);
        }
        
        return redirect()->back()
            ->with('error', 'Mobile number does not match our records.');
    }
    
    /**
     * Show teachers for a specific requirement
     */
    public function showTeachers($id)
    {
        $user = Auth::user();
        
        $requirement = Requirement::findOrFail($id);
        
        // Check if user owns this requirement
        if ($requirement->user_id != $user->id && 
            $requirement->email != $user->email && 
            $requirement->mobile_no != $user->mobile) {
            abort(403, 'You do not have permission to view this.');
        }
        
        // Get teachers who match this requirement
        $teachers = User::where('type', 'teacher')
            ->where('is_active', true)
            ->where(function($q) use ($requirement) {
                if ($requirement->city) {
                    $q->where('city', $requirement->city);
                }
            })
            ->with('teacherHiddenDetails')
            ->paginate(12)
            ->through(function($teacher) use ($requirement, $user) {
                $hasPaid = RequirementPayment::where([
                    'requirement_id' => $requirement->id,
                    'teacher_id' => $teacher->id,
                    'user_id' => $user->id,
                    'status' => 'completed'
                ])->exists();
                
                $teacher->has_paid = $hasPaid;
                $teacher->unlock_amount = $requirement->unlock_amount ?? 99;
                
                return $teacher;
            });
        
        return view('student.requirements.teachers', compact('requirement', 'teachers'));
    }
    
    /**
     * Track view for recommendation
     */
    public function trackView($id)
    {
        $requirement = Requirement::findOrFail($id);
        $requirement->increment('views');
        
        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified requirement from storage
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            
            $requirement = Requirement::findOrFail($id);
            
            // Check if user owns this requirement
            if ($requirement->user_id != $user->id && 
                $requirement->email != $user->email && 
                $requirement->mobile_no != $user->mobile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
            
            $requirement->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Requirement deleted successfully.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete requirement: ' . $e->getMessage()
            ], 500);
        }
    }
}