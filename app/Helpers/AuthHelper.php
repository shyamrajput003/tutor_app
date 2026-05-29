<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('user_type')) {
    function user_type(): ?string
    {
        return Auth::check() ? Auth::user()->type : null;
    }
}

if (!function_exists('is_student')) {
    function is_student(): bool
    {
        return Auth::check() && Auth::user()->isStudent();
    }
}

if (!function_exists('is_teacher')) {
    function is_teacher(): bool
    {
        return Auth::check() && Auth::user()->isTeacher();
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }
}
