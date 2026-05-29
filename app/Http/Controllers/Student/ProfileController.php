<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'student']);
    }

    public function index()
    {
        $user = Auth::user();
        return view('student.profile.index', compact('user'));
    }
    
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'current_password' => 'required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Increased to 5MB
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'bio' => 'nullable|string|max:1000',
            'parent_name' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:50',
            'school' => 'nullable|string|max:255',
        ]);
        
        // Verify current password if changing password
        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
        }
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            
            // Delete old avatar if exists
            $this->deleteOldAvatar($user);
            
            // Generate unique filename
            $filename = 'student_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            
            // Define custom path
            $path = 'uploads/avatar/student/' . $filename;
            
            // Store the file in public directory
            $avatar->move(public_path('uploads/avatar/student'), $filename);
            
            // Update user profile image
            $user->profile_image = $path;
        }
        
        // Update user data
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->country = $request->country;
        $user->zip_code = $request->zip_code;
        $user->date_of_birth = $request->date_of_birth;
        $user->gender = $request->gender;
        $user->bio = $request->bio;
        $user->parent_name = $request->parent_name;
        $user->grade = $request->grade;
        $user->school = $request->school;
        
        // Update password if provided
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }
        
        $user->save();
        
        return back()->with('success', 'Profile updated successfully!');
    }
    
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);
        
        $user = Auth::user();
        $avatar = $request->file('avatar');
        
        // Delete old avatar if exists
        $this->deleteOldAvatar($user);
        
        // Generate unique filename
        $filename = 'student_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
        
        // Define custom path
        $path = 'uploads/avatar/student/' . $filename;
        
        // Store the file in public directory
        $avatar->move(public_path('uploads/avatar/student'), $filename);
        
        // Update user profile image
        $user->profile_image = $path;
        $user->save();
        
        return response()->json([
            'success' => true,
            'avatar_url' => $user->getAvatarUrl()
        ]);
    }
    
    public function removeAvatar()
    {
        $user = Auth::user();
        
        // Delete old avatar if exists
        $this->deleteOldAvatar($user);
        
        $user->profile_image = null;
        $user->save();
        
        return response()->json([
            'success' => true,
            'avatar_url' => $user->getAvatarUrl()
        ]);
    }
    
    /**
     * Delete old avatar file from public directory
     */
    private function deleteOldAvatar($user)
    {
        if ($user->profile_image) {
            $oldAvatarPath = public_path($user->profile_image);
            
            // Check if file exists and delete
            if (file_exists($oldAvatarPath)) {
                unlink($oldAvatarPath);
            }
            
            // Also check if file exists without 'public/' prefix
            $alternativePath = public_path('storage/' . $user->profile_image);
            if (file_exists($alternativePath)) {
                unlink($alternativePath);
            }
        }
    }
    
    /**
     * Get user's avatar URL
     * This should be in your User model, but adding here for reference
     */
    public function getAvatarUrl($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }
        
        if ($user->profile_image) {
            // Check if it's a full URL or path
            if (filter_var($user->profile_image, FILTER_VALIDATE_URL)) {
                return $user->profile_image;
            }
            
            // Check if file exists in public directory
            if (file_exists(public_path($user->profile_image))) {
                return asset($user->profile_image);
            }
            
            // Check if it's a storage path
            if (Str::startsWith($user->profile_image, 'avatars/')) {
                return asset('storage/' . $user->profile_image);
            }
        }
        
        // Return default avatar based on user type
        return $this->getDefaultAvatar($user);
    }
    
    /**
     * Get default avatar URL
     */
    private function getDefaultAvatar($user)
    {
        $colors = [
            'admin' => 'FF6B6B',
            'teacher' => '4ECDC4',
            'student' => '45B7D1',
            'parent' => '96CEB4',
            'staff' => 'FFEAA7',
        ];
        
        $color = $colors[$user->type] ?? '4e54c8';
        return 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . 
               '&background=' . $color . '&color=fff&size=200';
    }
    
    /**
     * Create directory if not exists
     */
    private function ensureAvatarDirectoryExists()
    {
        $directory = public_path('uploads/avatar/student');
        
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
    }
}