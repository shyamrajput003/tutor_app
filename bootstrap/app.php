<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\SchoolMiddleware;
use App\Http\Middleware\EnsureStudentTrial;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        then: function () {
            Route::middleware('web')->group(function () {
                require base_path('routes/student.php');
                require base_path('routes/teacher.php');
                require base_path('routes/admin.php');
                require base_path('routes/school.php');
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // PayU posts back server-to-server; it won't include Laravel's CSRF token.
        // Exempt these callback endpoints from CSRF verification.
        $middleware->validateCsrfTokens(except: [
            'payment/payu/success',
            'payment/payu/failure',
            'payment/payu/*',
            'payment/course/payu/success',
            'payment/course/payu/failure',
            'payment/course/payu/*',
            'payment/instructor/payu/success',
            'payment/instructor/payu/failure',
            'payment/instructor/payu/*',
            'estore/payment/payu/success',
            'estore/payment/payu/failure',
            'estore/payment/payu/*',
            'packages/payment/payu/success',
            'packages/payment/payu/failure',
            'packages/payment/payu/*',
            'teacher/packages/payment/payu/success',
            'teacher/packages/payment/payu/failure',
            'teacher/packages/payment/payu/*',

            // XAMPP subfolder setups
            'tutor_app/payment/instructor/payu/*',
            'tutor_app/public/payment/instructor/payu/*',
            'tutor_app/teacher/packages/payment/payu/*',
            'tutor_app/public/teacher/packages/payment/payu/*',
        ]);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'student' => StudentMiddleware::class,
            'teacher' => TeacherMiddleware::class,
            'school' => SchoolMiddleware::class,
            'student.trial' => EnsureStudentTrial::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withCommands([
        \App\Console\Commands\GenerateQuestionSlugs::class,
    ])
    ->create();
