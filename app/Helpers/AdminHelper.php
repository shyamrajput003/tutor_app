<?php

if (!function_exists('admin_dashboard_url')) {
    function admin_dashboard_url(): string
    {
        return route('admin.dashboard');
    }
}
