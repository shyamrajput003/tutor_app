<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        return view('frontend.register');
    } 

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        // Validate based on user type
        $validationRules = $this->getValidationRules($request->type);
        
        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Create user with basic info
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'type' => $request->type,
                'is_active' => true,
            ];

            // Add type-specific fields
            $typeSpecificFields = $this->getTypeSpecificFields($request);
            $userData = array_merge($userData, $typeSpecificFields);

            $user = User::create($userData);

            if ($user->type === 'student') {
                $user->ensureStudentTrialStarted();
            }

            // Log the user in
            Auth::login($user);

            // Update last login info
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            DB::commit();

            // Redirect based on user type
            return $this->redirectToDashboard($user->type);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Get validation rules based on user type
     */
    private function getValidationRules(string $type): array
    {
        $commonRules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'type' => 'required|in:student,teacher,parent,school',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
        ];
    
        $typeSpecificRules = match($type) {
            'student' => [
                'parent_name' => 'nullable|string|max:255',
                'grade' => 'nullable|string|max:50',
                'school' => 'nullable|string|max:255',
            ],
            'teacher' => [
                'qualification' => 'required|string|max:500',
                'experience' => 'nullable|string|max:100',
                'specialization' => 'required|string|max:255',
            ],
            'parent' => [
                'parent_name' => 'nullable|string|max:255',
            ],
            'school' => [
                'institute_name' => 'required|string|max:255',
                'institute_type' => 'required|string|max:50',
                'registration_number' => 'nullable|string|max:100',
                'established_year' => 'nullable|integer|min:1900|max:' . date('Y'),
                'affiliation' => 'nullable|string|max:255',
                'website' => 'nullable|url|max:255',
            ],
            default => [],
        };
    
        return array_merge($commonRules, $typeSpecificRules);
    }
    
    /**
     * Get type-specific fields from request
     */
    private function getTypeSpecificFields(Request $request): array
    {
        $fields = [];
    
        switch ($request->type) {
            case 'student':
                $fields = [
                    'parent_name' => $request->parent_name,
                    'grade' => $request->grade,
                    'school' => $request->school,
                ];
                break;
                
            case 'teacher':
                $fields = [
                    'qualification' => $request->qualification,
                    'experience' => $request->experience,
                    'specialization' => $request->specialization,
                    'bio' => $request->bio,
                ];
                break;
                
            case 'parent':
                $fields = [
                    'parent_name' => $request->parent_name,
                ];
                break;
                
            case 'school':
                $fields = [
                    'institute_name' => $request->institute_name,
                    'institute_type' => $request->institute_type,
                    'registration_number' => $request->registration_number,
                    'established_year' => $request->established_year,
                    'affiliation' => $request->affiliation,
                    'website' => $request->website,
                    'name' => $request->institute_name, // Use institute name as display name
                ];
                break;
        }
    
        // Add common optional fields
        $commonFields = [
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'zip_code' => $request->zip_code,
            'bio' => $request->bio,
        ];
    
        return array_merge($fields, $commonFields);
    }
    
    /**
     * Redirect to appropriate dashboard
     */
    private function redirectToDashboard(string $type)
    {
        return match($type) {
            'student' => redirect()->route('student.dashboard')->with('success', 'Welcome to Student Dashboard!'),
            'teacher' => redirect()->route('teacher.dashboard')->with('success', 'Welcome to Teacher Dashboard!'),
            'parent' => redirect()->route('parent.dashboard')->with('success', 'Welcome to Parent Dashboard!'),
            'school' => redirect()->route('school.dashboard')->with('success', 'Welcome to School/Institute Dashboard!'),
            default => redirect('register')->with('success', 'Registration successful!'),
        };
    }
}