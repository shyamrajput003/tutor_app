<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\WebController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialAuthController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Payment\CoursePaymentController;
use App\Http\Controllers\Payment\InstructorPaymentController;
use App\Http\Controllers\Payment\TeacherPackagePaymentController;
use App\Http\Controllers\Frontend\TestSeriesController;
use App\Http\Controllers\Frontend\QuestionController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\EstoreController;
use App\Http\Controllers\Payment\EstorePaymentController;
use App\Http\Controllers\Frontend\PackageController;
use App\Http\Controllers\Frontend\RequirementController;
use App\Http\Controllers\Frontend\LeadController;
use App\Http\Controllers\Frontend\NewsletterController;
Route::get('/clear-cache', function () {

    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return response()->json('All cache cleared successfully!');
});

Route::get('/linked', function () {
    Artisan::call('storage:link');

    return response()->json([
        'message' => 'Storage linked successfully!'
    ]);
});

Route::get('/make-controller/{path}', function ($path) {
    if (request('key') !== 'SECRET123') {
        abort(403);
    }

    $controller = str_replace('-', '/', $path);
    Artisan::call("make:controller {$controller} --resource");
    return response()->json("Controller {$controller} created successfully");
});


Route::get('/make-model/{name}', function ($name) {
    Artisan::call("make:model $name -mfs");
    return response()->json("Model {$name} with migration & seeder created");
});

Route::get('/make-table/{table}', function ($table) {
    Artisan::call("make:migration create_{$table}_table");
    return response()->json("Migration for table '{$table}' created");
});

Route::get('/run-migrate', function () {
    Artisan::call('migrate', ['--force' => true]);
    return response()->json('Migration run successfully');
});

Route::get('/run-seeder/{seeder}', function ($seeder) {

    Artisan::call('db:seed', [
        '--class' => $seeder,
        '--force' => true
    ]);

    return response()->json([
        'message' => "Seeder {$seeder} executed",
        'output' => Artisan::output()
    ]);
});

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{slug}/materials', [CourseController::class, 'materialsPreview'])->name('courses.materials.preview');
Route::get('/courses/{slug}/materials/view/{material}', [CourseController::class, 'viewMaterialPdf'])->name('courses.materials.view');
Route::get('/courses/{slug}/materials/stream/{material}', [CourseController::class, 'streamMaterialPdf'])->name('courses.materials.stream');
Route::get('/courses/{slug}/materials/download/all', [CourseController::class, 'downloadAllMaterials'])->name('courses.materials.download.all');
Route::get('/courses/{slug}/materials/download/{material}', [CourseController::class, 'downloadMaterial'])->name('courses.materials.download');
Route::post('/course/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
Route::middleware('auth')->get('/courses/{slug}/buy', [CoursePaymentController::class, 'buy'])->name('courses.buy');


Route::prefix('packages')->name('packages.')->group(function () {
    Route::get('/', [PackageController::class, 'index'])->name('index');
    Route::get('/{slug}', [PackageController::class, 'show'])->name('show');

    // When logged out, redirect to login and come back to open the modal
    Route::middleware('auth')->get('/{slug}/buy', [\App\Http\Controllers\Payment\PackagePaymentController::class, 'buy'])->name('buy');

    // PayU payment routes for packages (auth for create, no-auth callbacks)
    Route::middleware('auth')->post('/payment/payu/create-order', [\App\Http\Controllers\Payment\PackagePaymentController::class, 'createOrder'])
        ->name('payment.payu.create-order');
    // PayU callbacks (no auth) - same style as eStore (CSRF excluded via VerifyCsrfToken::$except)
    Route::any('/payment/payu/success', [\App\Http\Controllers\Payment\PackagePaymentController::class, 'handlePayUSuccess'])
        ->name('payment.payu.success');
    Route::any('/payment/payu/failure', [\App\Http\Controllers\Payment\PackagePaymentController::class, 'handlePayUFailure'])
        ->name('payment.payu.failure');

    // Legacy routes (kept for backward compatibility if any links exist)
    Route::get('/{slug}/checkout', [PackageController::class, 'checkout'])->name('checkout')->middleware('auth');
    Route::post('/{slug}/purchase', [PackageController::class, 'purchase'])->name('purchase')->middleware('auth');
    Route::get('/purchase/success/{subscriptionId}', [PackageController::class, 'purchaseSuccess'])->name('purchase-success')->middleware('auth');
});

// Teacher Packages (PayU) - callbacks (no auth; CSRF excluded in bootstrap/app.php)
Route::any('/teacher/packages/payment/payu/success', [TeacherPackagePaymentController::class, 'handlePayUSuccess'])
    ->name('teacher.packages.payment.payu.success');
Route::any('/teacher/packages/payment/payu/failure', [TeacherPackagePaymentController::class, 'handlePayUFailure'])
    ->name('teacher.packages.payment.payu.failure');

// Payment Routes
Route::post('/payment/create', [CoursePaymentController::class, 'create'])->name('payment.create');
Route::middleware('auth')->post('/payment/course/payu/create-order', [CoursePaymentController::class, 'createPayUOrder'])->name('payment.course.payu.create-order');
Route::any('/payment/course/payu/success', [CoursePaymentController::class, 'handlePayUSuccess'])->name('payment.course.payu.success');
Route::any('/payment/course/payu/failure', [CoursePaymentController::class, 'handlePayUFailure'])->name('payment.course.payu.failure');

// Instructor (PayU) - unlock instructor contact details
Route::middleware('auth')->get('/instructor/{teacher}/buy', [InstructorPaymentController::class, 'buy'])->name('instructor.buy');
Route::middleware('auth')->post('/payment/instructor/payu/create-order', [InstructorPaymentController::class, 'createOrder'])->name('payment.instructor.payu.create-order');
Route::any('/payment/instructor/payu/success', [InstructorPaymentController::class, 'handlePayUSuccess'])->name('payment.instructor.payu.success');
Route::any('/payment/instructor/payu/failure', [InstructorPaymentController::class, 'handlePayUFailure'])->name('payment.instructor.payu.failure');
Route::get('/payment/success/{enrollment}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

Route::get('/', [WebController::class, 'index'])->name('home');
Route::get('/about-us', [WebController::class, 'aboutUs']);
Route::get('/instructor', [WebController::class, 'instructors'])->name('instructors');
Route::get('/instructor/{teacher}', [WebController::class, 'instructor'])->name('instructor.show');
Route::get('/events', [WebController::class, 'events']);
Route::get('/product', [WebController::class, 'product']);
Route::get('/blog', [WebController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [WebController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [WebController::class, 'contact']);
Route::get('/privacy-policy', [WebController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-condition', [WebController::class, 'termsConditions'])->name('terms-conditions');
Route::get('/terms-conditions', [WebController::class, 'termsConditions']);
Route::get('/refund-policy', [WebController::class, 'refundPolicy'])->name('refund-policy');
Route::get('/faq', [WebController::class, 'faq'])->name('faq');
Route::get('/search', [WebController::class, 'search'])->name('search');

Route::get('/lead/captcha', [LeadController::class, 'captcha'])->name('lead.captcha');
Route::get('/lead/captcha/image', [LeadController::class, 'captchaImage'])->name('lead.captcha.image');
Route::post('/lead/store', [LeadController::class, 'store'])->name('lead.store');
Route::post('/lead/check', [LeadController::class, 'checkStatus'])->name('lead.check');

Route::prefix('requirements')->name('requirements.')->group(function () {
    Route::get('/', [RequirementController::class, 'index'])->name('index');
    Route::get('/create', [RequirementController::class, 'create'])->name('create');
    Route::post('/', [RequirementController::class, 'store'])->name('store');
    Route::post('/{id}/verify', [RequirementController::class, 'verifyEdit'])->name('verify')->whereNumber('id');
    Route::get('/{id}/edit', [RequirementController::class, 'edit'])->name('edit')->whereNumber('id');
    Route::put('/{id}', [RequirementController::class, 'update'])->name('update')->whereNumber('id');
    Route::get('/{id}/teachers', [RequirementController::class, 'showTeachers'])->name('teachers')->whereNumber('id');
    // Legacy URLs with numeric ID — permanent redirect to slug-only URL
    Route::get('/{id}/{slug}', [RequirementController::class, 'showLegacy'])
        ->whereNumber('id')
        ->where('slug', '.*');
    Route::get('/{slug}', [RequirementController::class, 'show'])
        ->where('slug', '^(?!create$).+')
        ->name('show');
});

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::prefix('estore')->name('estore.')->group(function () {
    Route::get('/', [EstoreController::class, 'index'])->name('index');
    Route::get('/download/pdf/{product}', [EstoreController::class, 'downloadPdf'])->name('download.pdf');
    Route::get('/download/excel/{product}', [EstoreController::class, 'downloadExcel'])->name('download.excel');
    Route::get('/preview/pdf/{product}', [EstoreController::class, 'previewPdf'])->name('preview.pdf');
    Route::get('/get-subjects/{class}', [EstoreController::class, 'getSubjectsByClass'])->name('get-subjects');

    // Branded PDF viewer page (logo + pages on site, not browser PDF tab)
    Route::get('/{class}/{subject}/{slug}/preview/pdf/{index?}', [EstoreController::class, 'previewPdfPage'])
        ->where('index', '[0-9]*')
        ->name('preview.page');

    // When logged out, redirect to login and come back to open the modal
    Route::middleware('auth')->get('/{class}/{subject}/{slug}/buy', [EstorePaymentController::class, 'buy'])->name('buy');

    Route::get('/{class}/{subject}/{slug}', [EstoreController::class, 'show'])->name('show');

    // Legacy slug-only URLs — permanent redirect to class/subject/slug URL
    Route::get('/{slug}', [EstoreController::class, 'showLegacy']);

    // Payment Routes
    Route::middleware('auth')->group(function () {
        Route::post('/payment/payu/create-order', [EstorePaymentController::class, 'createOrder'])->name('payment.payu.create-order');
    });
    Route::post('/check-purchase', [EstorePaymentController::class, 'checkPurchase'])->name('check-purchase');

    // PayU callbacks (no auth)
    Route::any('/payment/payu/success', [EstorePaymentController::class, 'handlePayUSuccess'])->name('payment.payu.success');
    Route::any('/payment/payu/failure', [EstorePaymentController::class, 'handlePayUFailure'])->name('payment.payu.failure');
});

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Social login (Google)
Route::get('/auth/google/redirect', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Logout Route (for authenticated users only)
Route::middleware('auth')->post('/logout', [LoginController::class, 'logout'])->name('logout');

// Public Test Series Routes
Route::get('/test-series', [TestSeriesController::class, 'index'])->name('test-series.index');
Route::get('/test-series/filter', [TestSeriesController::class, 'filter'])->name('test-series.filter');
Route::get('/test-series/{slug}', [TestSeriesController::class, 'show'])->name('test-series.show');
Route::get('/list-series', [TestSeriesController::class, 'allList'])->name('test-series.allList');
Route::get('/list-series/get-subcategories/{categoryId}', [TestSeriesController::class, 'getSubcategories'])->name('test-series.getSubcategories');
Route::get('/list-series/get-titles/{subcategoryId}', [TestSeriesController::class, 'getTitles'])->name('test-series.getTitles');

// Public Question SEO Landing Page
Route::get('/question/{slug}', [QuestionController::class, 'show'])->name('questions.show');

// SEO helpers
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/debug-session', function() {
    return [
        'session_id' => session()->getId(),
        'session_all' => session()->all(),
        'errors' => session('errors'),
        'old_input' => session('_old_input'),
        'flash_data' => session()->get('_flash')
    ];
});