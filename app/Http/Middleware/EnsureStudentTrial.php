<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentTrial
{
    /**
     * Start the one-time student free trial window when eligible.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->type === 'student') {
            $user->ensureStudentTrialStarted();
        }

        return $next($request);
    }
}
