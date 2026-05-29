<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StudentMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('StudentMiddleware triggered', [
            'url' => $request->fullUrl(),
            'ip' => $request->ip()
        ]);

        // Check authentication
        if (!Auth::check()) {
            Log::warning('StudentMiddleware: User not authenticated');
            return redirect()->route('login')->with('error', 'Please login first');
        }

        $user = Auth::user();
        
        Log::info('StudentMiddleware - User details', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_type' => $user->type,
            'is_active' => $user->is_active,
            'has_isStudent' => method_exists($user, 'isStudent'),
        ]);

        // Check if user is active
        if (!$user->is_active) {
            Log::warning('StudentMiddleware: User account inactive', ['user_id' => $user->id]);
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your account has been deactivated.');
        }

        // Check if user is student
        if (!$user->isStudent()) {
            Log::warning('StudentMiddleware: Access denied - not a student', [
                'user_id' => $user->id,
                'user_type' => $user->type,
                'expected' => 'student'
            ]);
            
            return redirect()->route('login')
                ->with('error', 'Access denied! You are not registered as a student.');
        }

        Log::info('StudentMiddleware: Access granted', ['user_id' => $user->id]);
        return $next($request);
    }
}