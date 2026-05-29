<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        
        $enrolledCourses = 0;
        $completedCourses = 0;
        
        // Check if CourseEnrollment model exists
        if (class_exists('App\Models\CourseEnrollment')) {
            $enrolledCourses = CourseEnrollment::where('user_id', $user->id)->count();
            $completedCourses = CourseEnrollment::where('user_id', $user->id)
                ->where('progress', 100)
                ->count();
        }
        
        $data = [
            'user' => $user,
            'enrolledCourses' => $enrolledCourses,
            'completedCourses' => $completedCourses,
            'pendingAssignments' => 0,
            'studyHours' => 12,
            'courseProgress' => [
                ['name' => 'Mathematics', 'progress' => 75],
                ['name' => 'Science', 'progress' => 45],
                ['name' => 'English', 'progress' => 90],
            ],
            'activeSubscriptionsCount' => Subscription::where('user_id', $user->id)
                ->whereIn('status', ['active', 'trial'])
                ->count(),
            'recentPackages' => Subscription::with('package')
                ->where('user_id', $user->id)
                ->latest()
                ->take(3)
                ->get(),
        ];
        
        return view('school.dashboard.index', $data);
    }
}