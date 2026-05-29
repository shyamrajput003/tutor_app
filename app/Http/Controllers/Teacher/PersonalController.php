<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PersonalController extends Controller
{
    /**
     * Display admin profile
     */
    public function index()
    {
        $admin = Auth::user();
        $activityLogs = $this->getActivityLogs($admin->id);
        $stats = $this->getProfileStats($admin->id);
        
        return view('teacher.personal.profile', compact('admin', 'activityLogs', 'stats'));
    }

    /**
     * Update admin profile
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 
                        Rule::unique('users')->ignore($admin->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.current_password' => 'The current password is incorrect.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $admin->name = $request->name;
            $admin->email = $request->email;
            
            if ($request->filled('phone')) {
                $admin->phone = $request->phone;
            }
            
            $admin->save();

            // Log activity
            $this->logActivity($admin->id, 'Profile Updated', 'Updated personal information');

            return redirect()->route('teacher.profile')
                ->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating profile: ' . $e->getMessage());
        }
    }

    /**
     * Update admin password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $admin = Auth::user();
            $admin->password = Hash::make($request->new_password);
            $admin->save();

            // Log activity
            $this->logActivity($admin->id, 'Password Changed', 'Updated account password');

            return redirect()->route('teacher.profile')
                ->with('success', 'Password updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating password: ' . $e->getMessage());
        }
    }

    /**
     * Upload profile image
     */
    public function uploadImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $admin = Auth::user();
            
            // Delete old image if exists
            if ($admin->profile_image && Storage::exists('public/uploads/profiles/' . $admin->profile_image)) {
                Storage::delete('public/uploads/profiles/' . $admin->profile_image);
            }

            // Upload new image
            $image = $request->file('profile_image');
            $imageName = 'profile_' . $admin->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('public/uploads/profiles', $imageName);
            $admin->profile_image = $imageName;
            $admin->save();

            // Log activity
            $this->logActivity($admin->id, 'Profile Image Updated', 'Uploaded new profile picture');

            return response()->json([
                'success' => true,
                'message' => 'Profile image uploaded successfully!',
                'image_url' => Storage::url('profiles/' . $imageName)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update admin status (Active/Inactive)
     */
    public function updateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'in:active,inactive']
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Invalid status value.');
        }

        try {
            $admin = Auth::user();
            $admin->is_active = $request->status === 'active' ? 1 : 0;
            $admin->save();

            $statusText = $request->status === 'active' ? 'activated' : 'deactivated';
            
            // Log activity
            $this->logActivity($admin->id, 'Status Updated', "Account {$statusText}");

            return redirect()->route('teacher.profile')
                ->with('success', "Account {$statusText} successfully!");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating status: ' . $e->getMessage());
        }
    }

    /**
     * Get activity logs for admin
     */
    private function getActivityLogs($userId)
    {
        // If you have an activity_logs table, fetch from there
        // Otherwise return sample data
        return [
            [
                'id' => 1,
                'action' => 'Login Successful',
                'description' => 'Logged into the admin panel',
                'ip_address' => request()->ip(),
                'created_at' => now()->subHours(2),
                'icon' => 'fa-sign-in-alt',
                'color' => 'success'
            ],
            [
                'id' => 2,
                'action' => 'Profile Updated',
                'description' => 'Updated personal information',
                'ip_address' => request()->ip(),
                'created_at' => now()->subDays(1),
                'icon' => 'fa-user-edit',
                'color' => 'primary'
            ],
            [
                'id' => 3,
                'action' => 'Password Changed',
                'description' => 'Changed account password',
                'ip_address' => request()->ip(),
                'created_at' => now()->subDays(3),
                'icon' => 'fa-key',
                'color' => 'warning'
            ],
            [
                'id' => 4,
                'action' => 'Settings Updated',
                'description' => 'Updated notification preferences',
                'ip_address' => request()->ip(),
                'created_at' => now()->subDays(5),
                'icon' => 'fa-cog',
                'color' => 'info'
            ]
        ];
    }

    /**
     * Get profile statistics
     */
    private function getProfileStats($userId)
    {
        // You can fetch these from your database
        // This is sample data
        return [
            'total_logins' => 156,
            'active_days' => 24,
            'tasks_completed' => 89,
            'messages_sent' => 45,
            'profile_completion' => 75,
            'activity_level' => 85
        ];
    }

    /**
     * Log activity (you can create an Activity model for this)
     */
    private function logActivity($userId, $action, $description)
    {
        // If you have an activity_logs table
        // ActivityLog::create([
        //     'user_id' => $userId,
        //     'action' => $action,
        //     'description' => $description,
        //     'ip_address' => request()->ip(),
        //     'user_agent' => request()->header('User-Agent')
        // ]);
        
        return true;
    }

    /**
     * Export profile data
     */
    public function exportData()
    {
        $admin = Auth::user();
        
        $data = [
            'Personal Information' => [
                'Name' => $admin->name,
                'Email' => $admin->email,
                'Account Type' => $admin->type,
                'Status' => $admin->is_active ? 'Active' : 'Inactive',
                'Last Login' => $admin->last_login_at ? $admin->last_login_at->format('Y-m-d H:i:s') : 'Never',
                'Member Since' => $admin->created_at->format('Y-m-d')
            ],
            'Activity Summary' => $this->getProfileStats($admin->id),
            'Recent Activities' => $this->getActivityLogs($admin->id)
        ];

        // You can implement CSV or PDF export here
        // For now, just return JSON
        return response()->json($data);
    }

    /**
     * Get admin settings
     */
    public function getSettings()
    {
        $admin = Auth::user();
        
        $settings = [
            'email_notifications' => true,
            'sms_notifications' => false,
            'two_factor_auth' => false,
            'theme' => 'light',
            'language' => 'en'
        ];

        return response()->json([
            'settings' => $settings,
            'admin' => $admin->only(['name', 'email', 'type'])
        ]);
    }

    /**
     * Update admin settings
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email_notifications' => ['nullable', 'boolean'],
            'sms_notifications' => ['nullable', 'boolean'],
            'two_factor_auth' => ['nullable', 'boolean'],
            'theme' => ['nullable', 'in:light,dark'],
            'language' => ['nullable', 'in:en,es,fr,de']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Store settings in database or session
            // For example, you can create a user_settings table
            
            $this->logActivity(Auth::id(), 'Settings Updated', 'Updated account preferences');

            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete account (soft delete)
     */
    public function deleteAccount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'current_password']
        ], [
            'password.current_password' => 'The password is incorrect.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Invalid password.');
        }

        try {
            $admin = Auth::user();
            
            // Soft delete
            $admin->delete();

            // Logout user
            Auth::logout();

            // Invalidate session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')
                ->with('info', 'Your account has been deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting account: ' . $e->getMessage());
        }
    }
}