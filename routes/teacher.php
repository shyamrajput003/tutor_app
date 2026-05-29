<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\PersonalController;
use App\Http\Controllers\Teacher\CourseController;
use App\Http\Controllers\Teacher\Test_Series\TestCategoryController;
use App\Http\Controllers\Teacher\Test_Series\TestSubcategoryController;
use App\Http\Controllers\Teacher\Test_Series\TestSeriesController;
use App\Http\Controllers\Teacher\Test_Series\ExportImportController;
use App\Http\Controllers\Teacher\PackageController;
use App\Http\Controllers\Teacher\EstoreProductController;
use App\Http\Controllers\Payment\TeacherPackagePaymentController;
use App\Http\Controllers\Teacher\Reports\PaymentReportController;
use App\Http\Controllers\Teacher\PayoutAccountController;

Route::middleware('web')->prefix('teacher')->name('teacher.')->group(function () {

    Route::middleware(['auth', 'teacher'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Logout (teacher sidebar uses POST /teacher/logout; allow GET too for legacy links)
        Route::match(['get', 'post'], 'logout', [LoginController::class, 'logout'])
            ->name('logout');

        // Profile Routes
        Route::prefix('profile')->group(function () {
            Route::get('/', [PersonalController::class, 'index'])
                ->name('Teacher.profile');
            
            Route::put('/update', [PersonalController::class, 'updateProfile'])
                ->name('Teacher.profile.update');
            
            Route::put('/password', [PersonalController::class, 'updatePassword'])
                ->name('Teacher.password.update');
            
            Route::post('/image', [PersonalController::class, 'uploadImage'])
                ->name('Teacher.profile.image');
            
            Route::put('/status', [PersonalController::class, 'updateStatus'])
                ->name('Teacher.profile.status');
            
            Route::post('/export', [PersonalController::class, 'exportData'])
                ->name('Teacher.profile.export');
            
            Route::get('/settings', [PersonalController::class, 'getSettings'])
                ->name('Teacher.profile.settings');
            
            Route::put('/settings', [PersonalController::class, 'updateSettings'])
                ->name('Teacher.profile.settings.update');
            
            Route::delete('/delete', [PersonalController::class, 'deleteAccount'])
                ->name('Teacher.profile.delete');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/payment', [PaymentReportController::class, 'index'])->name('payment');
            Route::post('/payment/request-withdraw', [PaymentReportController::class, 'requestWithdraw'])->name('payment.request-withdraw');
            Route::get('/payment/withdrawals/{id}/proof', [PaymentReportController::class, 'downloadProof'])
                ->whereNumber('id')
                ->name('payment.withdrawal-proof');
        });

        // Payout account details (required before withdrawal request)
        Route::get('/payout/account', [PayoutAccountController::class, 'edit'])->name('payout.account');
        Route::post('/payout/account', [PayoutAccountController::class, 'update'])->name('payout.account.update');

        // Test Series Categories
        Route::prefix('/test-series/categories')->name('test-categories.')->group(function () {
            Route::get('/', [TestCategoryController::class, 'index'])->name('index');
            Route::post('/', [TestCategoryController::class, 'store'])->name('store');
            Route::get('/{category}', [TestCategoryController::class, 'show'])->name('show');
            Route::put('/{category}', [TestCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [TestCategoryController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [TestCategoryController::class, 'bulkAction'])->name('bulk-action');
            Route::put('/{category}/toggle-status', [TestCategoryController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{id}/restore', [TestCategoryController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force-delete', [TestCategoryController::class, 'forceDelete'])->name('force-delete');
        });

        // Test Series Subcategories
        Route::prefix('/test-series/subcategories')->name('test-subcategories.')->group(function () {
            Route::get('/', [TestSubcategoryController::class, 'index'])->name('index');
            Route::post('/', [TestSubcategoryController::class, 'store'])->name('store');
            Route::get('/{subcategory}', [TestSubcategoryController::class, 'show'])->name('show');
            Route::put('/{subcategory}', [TestSubcategoryController::class, 'update'])->name('update');
            Route::delete('/{subcategory}', [TestSubcategoryController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [TestSubcategoryController::class, 'bulkAction'])->name('bulk-action');
            Route::put('/{subcategory}/toggle-status', [TestSubcategoryController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{id}/restore', [TestSubcategoryController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force-delete', [TestSubcategoryController::class, 'forceDelete'])->name('force-delete');
        });

        // Main Test Series Routes
        Route::prefix('/test-series')->name('test-series.')->group(function () {
            // Main Test Series CRUD
            Route::get('/', [TestSeriesController::class, 'index'])->name('index');
            Route::get('/create', [TestSeriesController::class, 'create'])->name('create');
            Route::post('/', [TestSeriesController::class, 'store'])->name('store');
            Route::get('/list', [TestSeriesController::class, 'allList']);
            Route::get('/{testSeries}', [TestSeriesController::class, 'show'])->name('show');
            Route::get('/{testSeries}/edit', [TestSeriesController::class, 'edit'])->name('edit');
            Route::put('/{testSeries}', [TestSeriesController::class, 'update'])->name('update');
            Route::delete('/{testSeries}', [TestSeriesController::class, 'destroy'])->name('destroy');
            
            // AJAX Actions
            Route::post('/bulk-action', [TestSeriesController::class, 'bulkAction'])->name('bulk-action');
            Route::put('/{testSeries}/toggle-status', [TestSeriesController::class, 'toggleStatus'])->name('toggle-status');
            Route::put('/{testSeries}/toggle-featured', [TestSeriesController::class, 'toggleFeatured'])->name('toggle-featured');
            Route::post('/{id}/restore', [TestSeriesController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force-delete', [TestSeriesController::class, 'forceDelete'])->name('force-delete');
            
            // Category/Subcategory AJAX
            Route::get('/get-subcategories/{categoryId}', [TestSeriesController::class, 'getSubcategories'])->name('get-subcategories');
            
            // Questions Management Routes
            Route::prefix('/{testSeries}/questions')->name('questions.')->group(function () {
                Route::get('/', [TestSeriesController::class, 'questions'])->name('index');
                Route::get('/create', [TestSeriesController::class, 'createQuestion'])->name('create');
                Route::post('/', [TestSeriesController::class, 'storeQuestion'])->name('store');
                
                // Single Question Operations
                Route::get('/{question}/edit', [TestSeriesController::class, 'editQuestion'])->name('edit');
                Route::put('/{question}', [TestSeriesController::class, 'updateQuestion'])->name('update');
                Route::delete('/{question}', [TestSeriesController::class, 'deleteQuestion'])->name('delete');
                
                // Question Actions (AJAX)
                Route::get('/{question}/view', [TestSeriesController::class, 'viewQuestion'])->name('view');
                Route::put('/{question}/toggle-status', [TestSeriesController::class, 'toggleQuestionStatus'])->name('toggle-status');
                
                // Bulk Question Actions
                Route::post('/bulk-action', [TestSeriesController::class, 'bulkQuestionAction'])->name('bulk-action');
                
                // IMPORTANT: New export/import routes for specific test series
                Route::get('/export-data', [ExportImportController::class, 'exportForTestSeries'])->name('export-data');
                Route::post('/import-data', [ExportImportController::class, 'importForTestSeries'])->name('import-data');
                Route::get('/download-template', [ExportImportController::class, 'downloadTemplateForTestSeries'])->name('download-template');
            });
        }); 

        Route::prefix('/export-import')->name('export-import.')->group(function () {
            Route::get('/', [ExportImportController::class, 'index'])->name('index');
            Route::post('/export', [ExportImportController::class, 'exportTemplate'])->name('export');
            Route::post('/import', [ExportImportController::class, 'importQuestions'])->name('import');
            Route::get('/download-template', [ExportImportController::class, 'downloadTemplate'])->name('download-template');
            Route::get('/activities', [ExportImportController::class, 'getActivities'])->name('activities');
            Route::get('/view-log/{id}', [ExportImportController::class, 'viewLog'])->name('view-log');
            Route::get('/download/{id}', [ExportImportController::class, 'downloadFile'])->name('download');
            Route::get('/progress/{activityId}', [ExportImportController::class, 'getImportProgress'])->name('progress');
            Route::get('/download-excel-template', [ExportImportController::class, 'downloadExcelTemplate'])->name('download-excel-template');

        });

        // Course Management Routes
        Route::prefix('/courses')->name('courses.')->group(function () {

            Route::prefix('/categories')->name('categories.')->group(function () {
                Route::get('/', [TestCategoryController::class, 'index'])->name('index');
                Route::post('/', [TestCategoryController::class, 'store'])->name('store');
                Route::get('/{category}', [TestCategoryController::class, 'show'])->name('show');
                Route::put('/{category}', [TestCategoryController::class, 'update'])->name('update');
                Route::delete('/{category}', [TestCategoryController::class, 'destroy'])->name('destroy');
                Route::post('/bulk-action', [TestCategoryController::class, 'bulkAction'])->name('bulk-action');
                Route::put('/{category}/toggle-status', [TestCategoryController::class, 'toggleStatus'])->name('toggle-status');
                Route::post('/{id}/restore', [TestCategoryController::class, 'restore'])->name('restore');
                Route::delete('/{id}/force-delete', [TestCategoryController::class, 'forceDelete'])->name('force-delete');
            });

            Route::prefix('/subcategories')->name('subcategories.')->group(function () {
                Route::get('/', [TestSubcategoryController::class, 'index'])->name('index');
                Route::post('/', [TestSubcategoryController::class, 'store'])->name('store');
                Route::get('/{subcategory}', [TestSubcategoryController::class, 'show'])->name('show');
                Route::put('/{subcategory}', [TestSubcategoryController::class, 'update'])->name('update');
                Route::delete('/{subcategory}', [TestSubcategoryController::class, 'destroy'])->name('destroy');
                Route::post('/bulk-action', [TestSubcategoryController::class, 'bulkAction'])->name('bulk-action');
                Route::put('/{subcategory}/toggle-status', [TestSubcategoryController::class, 'toggleStatus'])->name('toggle-status');
                Route::post('/{id}/restore', [TestSubcategoryController::class, 'restore'])->name('restore');
                Route::delete('/{id}/force-delete', [TestSubcategoryController::class, 'forceDelete'])->name('force-delete');
            });

            Route::get('/', [CourseController::class, 'index'])->name('index');
            Route::get('/create', [CourseController::class, 'create'])->name('create');
            Route::post('/', [CourseController::class, 'store'])->name('store');
            Route::get('/{course}', [CourseController::class, 'show'])->name('show');
            Route::get('/{course}/edit', [CourseController::class, 'edit'])->name('edit');
            Route::put('/{course}', [CourseController::class, 'update'])->name('update');
            Route::delete('/{course}', [CourseController::class, 'destroy'])->name('destroy');
            Route::delete('/delete-material/{id}', [CourseController::class, 'deleteMaterial'])->name('delete-material');
            
            // Course Actions
            Route::put('/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('toggle-status');
            
            // Subcategories AJAX
            Route::get('/get-subcategories/{categoryId}', [CourseController::class, 'getSubcategories'])->name('get-subcategories');
        });

        // Package Routes
        Route::prefix('packages')->name('packages.')->group(function () {
            Route::get('/', [PackageController::class, 'index'])->name('index');
            Route::get('/my-packages', [PackageController::class, 'myPackages'])->name('my-packages');
            Route::get('/analytics', [PackageController::class, 'analytics'])->name('analytics');
            Route::get('/students', [PackageController::class, 'students'])->name('students');
            Route::get('/{id}', [PackageController::class, 'show'])->name('show');
            Route::post('/{id}/purchase', [PackageController::class, 'purchase'])->name('purchase');
            Route::get('/purchase/success/{id}', [PackageController::class, 'purchaseSuccess'])->name('purchase-success');
            Route::get('/view/{id}', [PackageController::class, 'viewPackage'])->name('view');

            // PayU create-order for teacher packages (callbacks in routes/web.php)
            Route::post('/payment/payu/create-order', [TeacherPackagePaymentController::class, 'createOrder'])
                ->name('payment.payu.create-order');
        });
        
        // Requirements Routes
        Route::prefix('requirements')->name('requirements.')->group(function () {
            Route::get('/', [RequirementController::class, 'index'])->name('index');
            Route::get('/create', [RequirementController::class, 'create'])->name('create');
            Route::post('/', [RequirementController::class, 'store'])->name('store');
            
            // IMPORTANT: Add this route for my-posts
            Route::get('/my-posts', [RequirementController::class, 'myPosts'])->name('my-posts');
            
            Route::get('/my-interests', [RequirementController::class, 'myInterests'])->name('my-interests');
            Route::get('/earnings', [RequirementController::class, 'earnings'])->name('earnings');
            Route::get('/{id}/edit', [RequirementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RequirementController::class, 'update'])->name('update');
            Route::delete('/{id}', [RequirementController::class, 'destroy'])->name('destroy');
            
            // This route must come AFTER all the specific routes to avoid conflicts
            Route::get('/{id}', [RequirementController::class, 'show'])->name('show')
                ->where('id', '[0-9]+');
            
            Route::post('/{id}/express-interest', [RequirementController::class, 'expressInterest'])->name('express-interest');
            Route::delete('/{id}/remove-interest', [RequirementController::class, 'removeInterest'])->name('remove-interest');
            Route::post('/hidden-details', [RequirementController::class, 'updateHiddenDetails'])->name('hidden-details');
        });

        // E-Store Routes
        Route::prefix('estore')->name('estore.')->group(function () {
            Route::get('/', [EstoreProductController::class, 'index'])->name('index');
            Route::get('/create', [EstoreProductController::class, 'create'])->name('create');
            Route::post('/', [EstoreProductController::class, 'store'])->name('store');
            Route::get('/{product}/payments', [EstoreProductController::class, 'payments'])->name('payments');
            Route::get('/{product}', [EstoreProductController::class, 'show'])->name('show');
            Route::get('/{product}/edit', [EstoreProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [EstoreProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [EstoreProductController::class, 'destroy'])->name('destroy');
            Route::post('/upload-pdf', [EstoreProductController::class, 'uploadPdf'])->name('upload.pdf');

            // New routes for static class/subject
            Route::get('/get-subjects/{class}', [EstoreProductController::class, 'getSubjectsByClass'])->name('get-subjects');
            Route::put('/toggle-status/{product}', [EstoreProductController::class, 'toggleStatus'])->name('toggle-status');
        });

    });
});