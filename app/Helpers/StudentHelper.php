<?php

if (!function_exists('student_dashboard_url')) {
    function student_dashboard_url(): string
    {
        return route('student.dashboard');
    }
}
