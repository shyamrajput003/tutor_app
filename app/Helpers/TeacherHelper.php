<?php

if (!function_exists('teacher_dashboard_url')) {
    function teacher_dashboard_url(): string
    {
        return route('teacher.dashboard');
    }
}
