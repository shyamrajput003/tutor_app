<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\TestController;
use App\Http\Controllers\Student\PackageController;
use App\Http\Controllers\Student\RequirementController;
use App\Http\Controllers\Payment\RequirementPaymentController;

// ========== PAYU CALLBACK ROUTES (NO AUTH, NO CSRF) ==========
Route::any('/payment/payu/success', [RequirementPaymentController::class, 'handlePayUSuccess'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ]);

Route::any('/payment/payu/failure', [RequirementPaymentController::class, 'handlePayUFailure'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ]);

// Student routes with auth
Route::middleware(['web', 'auth', 'student', 'student.trial'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Profile Routes
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
        Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
        Route::post('/profile/avatar/remove', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');

        // Test Series Routes
        Route::prefix('tests')->name('tests.')->group(function () {
            Route::get('/history', [TestController::class, 'history'])->name('history');
            Route::get('/', [TestController::class, 'index'])->name('index');
            Route::get('/{id}', [TestController::class, 'show'])->name('show');
            Route::post('/{id}/start', [TestController::class, 'startTest'])->name('start');
            Route::get('/take/{attemptId}', [TestController::class, 'takeTest'])->name('take');
            Route::post('/{attemptId}/save-answer', [TestController::class, 'saveAnswer'])->name('save-answer');
            Route::post('/{attemptId}/submit', [TestController::class, 'submitTest'])->name('submit');
            Route::get('/result/{attemptId}', [TestController::class, 'showResult'])->name('result');
            Route::get('/resume/{attemptId}', [TestController::class, 'resumeTest'])->name('resume');
        });

        // Package & Subscription Routes
        Route::prefix('packages')->name('packages.')->group(function () {
            Route::get('/', [PackageController::class, 'index'])->name('index');
            Route::get('/my-subscriptions', [PackageController::class, 'mySubscriptions'])->name('my-subscriptions');
            Route::get('/my-access', [PackageController::class, 'myAccess'])->name('my-access');
            Route::get('/{id}', [PackageController::class, 'show'])->name('show');
            Route::get('/{id}/checkout', [PackageController::class, 'checkout'])->name('checkout');
            Route::post('/{id}/purchase', [PackageController::class, 'purchase'])->name('purchase');
            Route::get('/purchase/success/{subscriptionId}', [PackageController::class, 'purchaseSuccess'])->name('purchase-success');
            Route::get('/subscription/{id}', [PackageController::class, 'viewSubscription'])->name('view-subscription');
            Route::post('/subscription/{id}/cancel', [PackageController::class, 'cancelSubscription'])->name('cancel-subscription');
            Route::post('/subscription/{id}/toggle-renew', [PackageController::class, 'toggleAutoRenew'])->name('toggle-renew');
        });

        // ========== REQUIREMENT ROUTES ==========
        Route::prefix('requirements')->name('requirements.')->group(function () {
            Route::get('/', [RequirementController::class, 'index'])->name('index');
            Route::get('/create', [RequirementController::class, 'create'])->name('create');
            Route::post('/', [RequirementController::class, 'store'])->name('store');
            Route::get('/{id}', [RequirementController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [RequirementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RequirementController::class, 'update'])->name('update');
            Route::delete('/{id}', [RequirementController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/verify', [RequirementController::class, 'verifyEdit'])->name('verify-edit');
            Route::get('/{id}/teachers', [RequirementController::class, 'showTeachers'])->name('teachers');
            Route::post('/{id}/track-view', [RequirementController::class, 'trackView'])->name('track-view');
        });
    });

// ========== AUTHENTICATED PAYMENT ROUTES ==========
Route::middleware(['web', 'auth'])->prefix('payment')->name('payment.')->group(function () {
    Route::post('/payu/create-order', [RequirementPaymentController::class, 'createPayUOrder'])->name('payu.create-order');
    Route::get('/check-status/{requirementId}/{teacherId}', [RequirementPaymentController::class, 'checkPaymentStatus'])->name('check-status');
    Route::get('/teacher/{teacherId}/hidden-details', [RequirementPaymentController::class, 'getTeacherDetails'])->name('teacher.hidden-details');
});