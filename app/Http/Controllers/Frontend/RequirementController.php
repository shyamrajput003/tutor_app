<?php
// app/Http/Controllers/Frontend/RequirementController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RequirementController extends Controller
{
    /**
     * Display a listing of the requirements
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $requirements = Requirement::approved()
            ->filter($request->all())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $cities = Requirement::approved()
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city')
            ->filter()
            ->values()
            ->toArray();

        $classes = Requirement::approved()
            ->whereNotNull('class_grade_course')
            ->distinct()
            ->pluck('class_grade_course')
            ->filter()
            ->values()
            ->toArray();

        $stats = [
            'total' => Requirement::approved()->count(),
            'online' => Requirement::approved()->online()->count(),
            'offline' => Requirement::approved()->offline()->count(),
            'today' => Requirement::approved()->whereDate('created_at', today())->count()
        ];

        return view('frontend.requirements.index', [
            'title' => 'Find Teachers & Requirements | TutorWale',
            'seo' => [
                'title' => 'Find Teachers & Requirements | TutorWale',
                'description' => 'Find best teachers and tutoring requirements. Post your requirement and get connected with qualified tutors.',
                'canonical' => route('requirements.index'),
            ],
            'requirements' => $requirements,
            'cities' => $cities,
            'classes' => $classes,
            'stats' => $stats,
            'filters' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new requirement
     */
    public function create()
    {
        return view('frontend.requirements.create', [
            'title' => 'Post Your Requirement | TutorWale',
            'seo' => [
                'title' => 'Post Your Requirement | TutorWale',
                'description' => 'Post your tutoring requirement and get connected with qualified teachers.',
                'canonical' => route('requirements.create'),
                'noindex' => true
            ]
        ]);
    }

    /**
     * Store a newly created requirement with auto-user creation
     * ONLY BASIC DETAILS - Name, Email, Mobile, Password, User Type
     */
    public function store(Request $request)
    {
        // Simplified validation - only basic details
        $validator = Validator::make($request->all(), [
            // User fields
            'name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'user_type' => 'required|in:student,parent,school,institute',
            
            // Optional message
            'message' => 'nullable|string|max:1000',
        ], [
            'email.unique' => 'This email is already registered. Please login or use a different email.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        
        try {
            // 1. Create User Account with basic details
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->mobile_no,
                'password' => Hash::make($request->password),
                'type' => $request->user_type,
                'is_active' => true,
            ];
            
            $user = User::create($userData);
            
            // 2. Create Requirement with minimal details
            $requirementData = [
                'user_id' => $user->id,
                'name' => $request->name,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'message' => $request->message,
                'status' => 'pending', // Initially pending for admin approval
                'mode' => 'online', // Default mode
            ];
            
            $requirement = Requirement::create($requirementData);
            
            DB::commit();
            
            // 3. Auto-login the user
            Auth::login($user);
            
            // Update last login info
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);
            
            // 4. Store requirement in session for editing
            session()->put('requirement_' . $requirement->id, true);
            
            // 5. Redirect to student dashboard with success message
            return redirect()->route('student.dashboard')
                ->with('success', 'Your account has been created and you are now logged in! Please complete your requirement details from your dashboard.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Something went wrong: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Legacy URL: /requirements/{id}/{slug} → slug-only URL
     */
    public function showLegacy(int $id, ?string $slug = null)
    {
        $requirement = Requirement::approved()->findOrFail($id);

        return redirect()->to(requirement_show_url($requirement), 301);
    }

    /**
     * Display the specified requirement (slug-only public URL)
     */
    public function show(string $slug)
    {
        if (ctype_digit($slug)) {
            $legacy = Requirement::approved()->find((int) $slug);
            if ($legacy) {
                return redirect()->to(requirement_show_url($legacy), 301);
            }
        }

        $requirement = Requirement::approved()->where('slug', $slug)->first();

        if (!$requirement) {
            $requirement = Requirement::approved()
                ->get()
                ->first(fn ($item) => generateRequirementUrl($item) === $slug);

            if ($requirement) {
                Requirement::assignUniqueSlug($requirement);
                if ($requirement->slug !== $slug) {
                    return redirect()->to(requirement_show_url($requirement), 301);
                }
            }
        }

        if (!$requirement) {
            abort(404);
        }

        $requirement->increment('views');

        $similarRequirements = Requirement::approved()
            ->where('id', '!=', $requirement->id)
            ->where(function($query) use ($requirement) {
                $query->where('city', $requirement->city)
                    ->orWhere('subject', 'like', '%' . $requirement->subject . '%')
                    ->orWhere('class_grade_course', $requirement->class_grade_course);
            })
            ->limit(4)
            ->get();
    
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
            ->map(function ($teacher) use ($requirement) {
                $hasPaid = false;
                if (auth()->check()) {
                    $hasPaid = \App\Models\RequirementPayment::where([
                        'requirement_id' => $requirement->id,
                        'teacher_id' => $teacher->id,
                        'user_id' => auth()->id(),
                        'status' => 'completed',
                    ])->exists();
                }
                $teacher->has_paid = $hasPaid;
                $teacher->unlock_amount = (float) ($requirement->unlock_amount ?? 99);

                return $teacher;
            });
    
        return view('frontend.requirements.show', [
            'title' => $requirement->subject . ' - ' . $requirement->name . ' | TutorWale',
            'seo' => [
                'title' => $requirement->subject . ' - ' . $requirement->class_grade_course . ' in ' . $requirement->city . ' | TutorWale',
                'description' => 'View ' . $requirement->mode . ' ' . $requirement->subject . ' requirement for class ' . $requirement->class_grade_course . ' in ' . $requirement->city,
                'canonical' => requirement_show_url($requirement),
            ],
            'requirement' => $requirement,
            'similarRequirements' => $similarRequirements,
            'recommendedTeachers' => $recommendedTeachers
        ]);
    }

    /**
     * Show the form for editing the specified requirement
     */
    public function edit($id)
    {
        $requirement = Requirement::findOrFail($id);
        
        // Check if user can edit
        if (!session()->has('requirement_' . $id) && !auth()->check()) {
            return redirect()->route('requirements.index')
                ->with('error', 'You are not authorized to edit this requirement.');
        }
        
        if (auth()->check() && auth()->user()->id != $requirement->user_id) {
            return redirect()->route('requirements.index')
                ->with('error', 'You are not authorized to edit this requirement.');
        }

        return view('frontend.requirements.edit', [
            'title' => 'Edit Requirement | TutorWale',
            'requirement' => $requirement
        ]);
    }

    /**
     * Update the specified requirement in storage
     */
    public function update(Request $request, $id)
    {
        $requirement = Requirement::findOrFail($id);
        
        // Check authorization
        if (!session()->has('requirement_' . $id) && !auth()->check()) {
            return redirect()->route('requirements.index')
                ->with('error', 'You are not authorized to edit this requirement.');
        }
        
        if (auth()->check() && auth()->user()->id != $requirement->user_id) {
            return redirect()->route('requirements.index')
                ->with('error', 'You are not authorized to edit this requirement.');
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

        // Reset status to pending for re-approval
        $data = $request->all();
        $data['status'] = 'pending';
        $data['unlock_amount'] = Requirement::computeUnlockAmount(
            $request->input('fee_range_min'),
            $request->input('fee_range_max')
        );

        $requirement->update($data);

        return redirect()->to(requirement_show_url($requirement))
            ->with('success', 'Your requirement has been updated successfully! It will be reviewed again.');
    }

    /**
     * Quick verification before edit
     */
    public function verifyEdit(Request $request, $id)
    {
        $requirement = Requirement::findOrFail($id);

        $request->validate([
            'mobile_no' => 'required|string'
        ]);

        if ($requirement->mobile_no === $request->mobile_no) {
            session()->put('requirement_' . $id, true);
            return redirect()->route('requirements.edit', $id);
        }

        return redirect()->back()
            ->with('error', 'Mobile number does not match our records.');
    }
    
    /**
     * Show teachers for a specific requirement
     */
    public function showTeachers($id)
    {
        $requirement = Requirement::findOrFail($id);
        
        $teachers = User::where('type', 'teacher')
            ->where('is_active', true)
            ->where(function($q) use ($requirement) {
                if ($requirement->city) {
                    $q->where('city', $requirement->city);
                }
            })
            ->with('teacherHiddenDetails')
            ->get()
            ->map(function($teacher) use ($requirement) {
                $hasPaid = false;
                if (auth()->check()) {
                    $hasPaid = \App\Models\RequirementPayment::where([
                        'requirement_id' => $requirement->id,
                        'teacher_id' => $teacher->id,
                        'user_id' => auth()->id(),
                        'status' => 'completed'
                    ])->exists();
                }
                
                $teacher->has_paid = $hasPaid;
                $teacher->unlock_amount = $requirement->unlock_amount ?? 99;
                
                return $teacher;
            });
        
        return view('frontend.requirements.teachers', compact('requirement', 'teachers'));
    }

}