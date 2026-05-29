<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Generic PayU callbacks (legacy)
        'payment/payu/success',
        'payment/payu/success/*',
        'payment/payu/failure',
        'payment/payu/failure/*',

        // Course PayU callbacks
        'payment/course/payu/success',
        'payment/course/payu/success*',
        'payment/course/payu/failure',
        'payment/course/payu/failure*',

        // E-Store PayU callbacks
        'estore/payment/payu/success',
        'estore/payment/payu/success*',
        'estore/payment/payu/failure',
        'estore/payment/payu/failure*',

        // Packages PayU callbacks
        'packages/payment/payu/success',
        'packages/payment/payu/success*',
        'packages/payment/payu/failure',
        'packages/payment/payu/failure*',

        // Instructor PayU callbacks
        'payment/instructor/payu/success',
        'payment/instructor/payu/success*',
        'payment/instructor/payu/failure',
        'payment/instructor/payu/failure*',

        // If app is accessed under /tutor_app or /tutor_app/public (XAMPP subfolder setups)
        'tutor_app/packages/payment/payu/success*',
        'tutor_app/packages/payment/payu/failure*',
        'tutor_app/public/packages/payment/payu/success*',
        'tutor_app/public/packages/payment/payu/failure*',
        'tutor_app/estore/payment/payu/success*',
        'tutor_app/estore/payment/payu/failure*',
        'tutor_app/public/estore/payment/payu/success*',
        'tutor_app/public/estore/payment/payu/failure*',
        'tutor_app/payment/course/payu/success*',
        'tutor_app/payment/course/payu/failure*',
        'tutor_app/public/payment/course/payu/success*',
        'tutor_app/public/payment/course/payu/failure*',
        'tutor_app/payment/instructor/payu/success*',
        'tutor_app/payment/instructor/payu/failure*',
        'tutor_app/public/payment/instructor/payu/success*',
        'tutor_app/public/payment/instructor/payu/failure*',
    ];
}