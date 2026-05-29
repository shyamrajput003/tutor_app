<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('current_user')) {
    function current_user()
    {
        return Auth::user();
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return Auth::check();
    }
}

if (!function_exists('auth_user')) {
    function auth_user()
    {
        return Auth::user(); // full users table row (Model)
    }
}

if (!function_exists('generateRequirementUrl')) {
    /**
     * Generate SEO-friendly URL for requirement
     * Format: mode-class_grade-subject-in-locality-city-state
     */
    function generateRequirementUrl($requirement)
    {
        $mode = $requirement->mode ?? 'requirement';
        $classGrade = $requirement->class_grade_course ? Str::slug($requirement->class_grade_course) : 'class';
        $subject = $requirement->subject ? Str::slug($requirement->subject) : 'subject';
        $locality = $requirement->locality_name ? Str::slug($requirement->locality_name) : 'locality';
        $city = $requirement->city ? Str::slug($requirement->city) : 'city';
        $state = $requirement->state ? Str::slug($requirement->state) : 'state';
        $pincode = $requirement->pincode ? Str::slug($requirement->pincode) : 'pincode';
        
        return $mode . '-' . $classGrade . '-' . $subject . '-in-' . $locality . '-' . $city . '-' . $state . '-' . $pincode;
    }
}

if (!function_exists('requirement_public_slug')) {
    function requirement_public_slug($requirement): string
    {
        if ($requirement instanceof \App\Models\Requirement) {
            return $requirement->publicSlug();
        }

        return generateRequirementUrl($requirement);
    }
}

if (!function_exists('requirement_show_url')) {
    function requirement_show_url($requirement): string
    {
        return route('requirements.show', ['slug' => requirement_public_slug($requirement)]);
    }
}

if (!function_exists('estore_route_params')) {
    function estore_route_params($product): array
    {
        return [
            'class' => \Illuminate\Support\Str::slug($product->class ?? 'all'),
            'subject' => \Illuminate\Support\Str::slug($product->subject ?? 'all'),
            'slug' => $product->slug,
        ];
    }
}

if (!function_exists('estore_show_url')) {
    function estore_show_url($product): string
    {
        return route('estore.show', estore_route_params($product));
    }
}

if (!function_exists('generateInstructorUrl')) {
    /**
     * SEO slug: tutor-firstname-subject-in-locality-city-state-pincode
     */
    function generateInstructorUrl($teacher): string
    {
        $firstName = \Illuminate\Support\Str::slug(
            $teacher instanceof \App\Models\User
                ? $teacher->first_name
                : \Illuminate\Support\Str::before((string) ($teacher->name ?? 'tutor'), ' ')
        ) ?: 'tutor';

        $subject = !empty($teacher->specialization)
            ? \Illuminate\Support\Str::slug($teacher->specialization)
            : 'subject';

        $locality = !empty($teacher->address)
            ? \Illuminate\Support\Str::slug($teacher->address)
            : 'locality';

        $city = !empty($teacher->city)
            ? \Illuminate\Support\Str::slug($teacher->city)
            : 'city';

        $state = !empty($teacher->state)
            ? \Illuminate\Support\Str::slug($teacher->state)
            : 'state';

        $pincode = !empty($teacher->zip_code)
            ? \Illuminate\Support\Str::slug((string) $teacher->zip_code)
            : 'pincode';

        $slug = "tutor-{$firstName}-{$subject}-in-{$locality}-{$city}-{$state}-{$pincode}";

        return \Illuminate\Support\Str::limit($slug, 240, '');
    }
}

if (!function_exists('instructor_public_slug')) {
    function instructor_public_slug($teacher): string
    {
        if ($teacher instanceof \App\Models\User) {
            return $teacher->publicInstructorSlug();
        }

        return generateInstructorUrl($teacher);
    }
}

if (!function_exists('instructor_show_url')) {
    function instructor_show_url($teacher): string
    {
        return route('instructor.show', ['teacher' => instructor_public_slug($teacher)]);
    }
}

if (!function_exists('maskName')) {
    /**
     * Mask name - show first letter and last letter with asterisks in between
     * Example: Shyam Rajput -> S**** R*****
     */
    function maskName($name)
    {
        if (empty($name)) {
            return '';
        }
        
        $parts = explode(' ', $name);
        $maskedParts = [];
        
        foreach ($parts as $part) {
            $length = strlen($part);
            if ($length <= 2) {
                $maskedParts[] = $part;
            } elseif ($length == 3) {
                $maskedParts[] = $part[0] . '**';
            } else {
                $maskedParts[] = $part[0] . str_repeat('*', $length - 2) . $part[$length - 1];
            }
        }
        
        return implode(' ', $maskedParts);
    }
}

if (!function_exists('maskEmail')) {
    /**
     * Mask email - show first 2 letters and domain
     * Example: shyam@gmail.com -> sh****@gmail.com
     */
    function maskEmail($email)
    {
        if (empty($email)) {
            return '';
        }
        
        $parts = explode('@', $email);
        $username = $parts[0];
        $domain = $parts[1] ?? '';
        
        if (strlen($username) <= 2) {
            $maskedUsername = $username;
        } else {
            $maskedUsername = substr($username, 0, 2) . str_repeat('*', strlen($username) - 2);
        }
        
        return $maskedUsername . '@' . $domain;
    }
}

if (!function_exists('maskMobile')) {
    /**
     * Mask mobile number - show first 2 and last 2 digits
     * Example: 9876543210 -> 98******10
     */
    function maskMobile($mobile)
    {
        if (empty($mobile)) {
            return '';
        }
        
        $length = strlen($mobile);
        if ($length <= 4) {
            return $mobile;
        }
        
        return substr($mobile, 0, 2) . str_repeat('*', $length - 4) . substr($mobile, -2);
    }
}
