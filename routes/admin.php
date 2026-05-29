<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PersonalController;
use App\Http\Controllers\Admin\Test_Series\TestCategoryController;
use App\Http\Controllers\Admin\Test_Series\TestSubcategoryController;
use App\Http\Controllers\Admin\Test_Series\TestSeriesController;
use App\Http\Controllers\Admin\Test_Series\ExportImportController;
use App\Http\Controllers\Admin\Course\CourseController;
use App\Http\Controllers\Admin\Course\CourseSectionController;
use App\Http\Controllers\Admin\Course\CourseLessonController;
use App\Http\Controllers\Admin\Course\CourseMaterialController;
use App\Http\Controllers\Admin\Course\CourseQuizController;
use App\Http\Controllers\Admin\RequirementController;
use App\Http\Controllers\Admin\SlidingTextController;
use App\Http\Controllers\Admin\Course\CourseEnrollmentController;
use App\Http\Controllers\Admin\Course\CourseReviewController;
use App\Http\Controllers\Admin\Course\CourseCategoryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\EstoreClassSubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\UserLeadController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\WhyChooseUsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\EstoreProductController;
use App\Http\Controllers\Admin\PackageDurationController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\FooterPageController;
use App\Http\Controllers\Admin\Reports\PaymentCommissionController;
use App\Http\Controllers\Admin\Withdrawals\WithdrawalController;

Route::middleware('web')->prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('login', [AuthController::class, 'login'])
            ->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('logout', [AuthController::class, 'logout'])
            ->name('logout');

        // Profile Routes
        Route::prefix('profile')->group(function () {
            Route::get('/', [PersonalController::class, 'index'])
                ->name('admin.profile');
            
            Route::put('/update', [PersonalController::class, 'updateProfile'])
                ->name('admin.profile.update');
            
            Route::put('/password', [PersonalController::class, 'updatePassword'])
                ->name('admin.password.update');
            
            Route::post('/image', [PersonalController::class, 'uploadImage'])
                ->name('admin.profile.image');
            
            Route::put('/status', [PersonalController::class, 'updateStatus'])
                ->name('admin.profile.status');
            
            Route::post('/export', [PersonalController::class, 'exportData'])
                ->name('admin.profile.export');
            
            Route::get('/settings', [PersonalController::class, 'getSettings'])
                ->name('admin.profile.settings');
            
            Route::put('/settings', [PersonalController::class, 'updateSettings'])
                ->name('admin.profile.settings.update');
            
            Route::delete('/delete', [PersonalController::class, 'deleteAccount'])
                ->name('admin.profile.delete');
        });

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

            Route::get('/get-test-series/{subcategoryId}', [TestSeriesController::class, 'getTestSeriesBySubcategory'])->name('get-test-series');
            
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

        // Legacy redirect
        Route::redirect('/course-categories', '/admin/courses/categories');

        // Course Management Routes
        Route::prefix('/courses')->name('courses.')->group(function () {

            // Course Categories & Subcategories (type: courses)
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
            
            // Courses
            Route::get('/', [CourseController::class, 'index'])->name('index');
            Route::get('/create', [CourseController::class, 'create'])->name('create');
            Route::post('/', [CourseController::class, 'store'])->name('store');
            Route::get('/{course}/payments', [CourseController::class, 'payments'])->name('payments');
            Route::get('/{course}', [CourseController::class, 'show'])->name('show');
            Route::get('/{course}/edit', [CourseController::class, 'edit'])->name('edit');
            Route::put('/{course}', [CourseController::class, 'update'])->name('update');
            Route::delete('/{course}', [CourseController::class, 'destroy'])->name('destroy');
            Route::delete('/delete-material/{id}', [CourseController::class, 'deleteMaterial'])->name('delete-material');
            Route::put('/update-material/{id}', [CourseController::class, 'updateMaterial'])->name('update-material');
            Route::post('/restore/{id}', [CourseController::class, 'restore'])->name('restore');
            
            // Course Actions
            Route::post('/bulk-action', [CourseController::class, 'bulkAction'])->name('bulk-action');
            Route::put('/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('toggle-status');
            Route::put('/{course}/toggle-featured', [CourseController::class, 'toggleFeatured'])->name('toggle-featured');
            Route::put('/{course}/toggle-popular', [CourseController::class, 'togglePopular'])->name('toggle-popular');
            Route::get('/{course}/duplicate', [CourseController::class, 'duplicate'])->name('duplicate');
            
            Route::get('/{course}/download-pdf', [CourseController::class, 'downloadPdf'])->name('download-pdf');
            
            // Subcategories
            Route::get('/get-subcategories/{categoryId}', [CourseController::class, 'getSubcategories'])->name('get-subcategories');
            
            Route::get('/export', [CourseController::class, 'export'])->name('export');
            Route::get('/export/pdf', [CourseController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/export/excel', [CourseController::class, 'exportExcel'])->name('export.excel');
            
            // Course Sections
            Route::prefix('/{course}/sections')->name('sections.')->group(function () {
                Route::get('/', [CourseSectionController::class, 'index'])->name('index');
                Route::post('/', [CourseSectionController::class, 'store'])->name('store');
                Route::put('/{section}', [CourseSectionController::class, 'update'])->name('update');
                Route::delete('/{section}', [CourseSectionController::class, 'destroy'])->name('destroy');
                Route::post('/reorder', [CourseSectionController::class, 'reorder'])->name('reorder');
            });
            
            // Course Lessons
            Route::prefix('/{course}/lessons')->name('lessons.')->group(function () {
                Route::get('/create', [CourseLessonController::class, 'create'])->name('create');
                Route::post('/', [CourseLessonController::class, 'store'])->name('store');
                Route::get('/{lesson}/edit', [CourseLessonController::class, 'edit'])->name('edit');
                Route::put('/{lesson}', [CourseLessonController::class, 'update'])->name('update');
                Route::delete('/{lesson}', [CourseLessonController::class, 'destroy'])->name('destroy');
                Route::post('/reorder', [CourseLessonController::class, 'reorder'])->name('reorder');
                Route::put('/{lesson}/toggle-preview', [CourseLessonController::class, 'togglePreview'])->name('toggle-preview');
            });
            
            // Course Quizzes
            Route::prefix('/{course}/quizzes')->name('quizzes.')->group(function () {
                Route::get('/create', [CourseQuizController::class, 'create'])->name('create');
                Route::post('/', [CourseQuizController::class, 'store'])->name('store');
                Route::get('/{quiz}/edit', [CourseQuizController::class, 'edit'])->name('edit');
                Route::put('/{quiz}', [CourseQuizController::class, 'update'])->name('update');
                Route::delete('/{quiz}', [CourseQuizController::class, 'destroy'])->name('destroy');
                Route::put('/{quiz}/toggle-publish', [CourseQuizController::class, 'togglePublish'])->name('toggle-publish');
            });
            
            // Course Enrollments
            Route::prefix('/{course}/enrollments')->name('enrollments.')->group(function () {
                Route::get('/', [CourseEnrollmentController::class, 'index'])->name('index');
                Route::post('/manual', [CourseEnrollmentController::class, 'manualEnrollment'])->name('manual');
                Route::put('/{enrollment}/update-status', [CourseEnrollmentController::class, 'updateStatus'])->name('update-status');
                Route::delete('/{enrollment}', [CourseEnrollmentController::class, 'destroy'])->name('destroy');
            });
            
            // Course Reviews
            Route::prefix('/{course}/reviews')->name('reviews.')->group(function () {
                Route::get('/', [CourseReviewController::class, 'index'])->name('index');
                Route::put('/{review}/toggle-approve', [CourseReviewController::class, 'toggleApprove'])->name('toggle-approve');
                Route::put('/{review}/toggle-featured', [CourseReviewController::class, 'toggleFeatured'])->name('toggle-featured');
                Route::delete('/{review}', [CourseReviewController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('/{course}/materials')->name('materials.')->group(function () {
                Route::post('/', [CourseMaterialController::class, 'store'])->name('store');
                Route::put('/{material}', [CourseMaterialController::class, 'update'])->name('update');
                Route::delete('/{material}', [CourseMaterialController::class, 'destroy'])->name('destroy');
                Route::get('/{material}/download', [CourseMaterialController::class, 'download'])->name('download');
                Route::post('/reorder', [CourseMaterialController::class, 'reorder'])->name('reorder');
                Route::put('/{material}/toggle-status', [CourseMaterialController::class, 'toggleStatus'])->name('toggle-status');
                Route::get('/{material}/edit', [CourseMaterialController::class, 'edit'])->name('edit');
            });
        });

        // Package Routes
        Route::prefix('/packages')->name('packages.')->group(function () {
            Route::get('/get-durations', [PackageController::class, 'getDurations'])->name('get-durations');
            Route::get('/get-items', [PackageController::class, 'getItems'])->name('get-items');
            Route::get('/', [PackageController::class, 'index'])->name('index');
            Route::get('/create', [PackageController::class, 'create'])->name('create');
            Route::post('/', [PackageController::class, 'store'])->name('store');
            Route::get('/{package}', [PackageController::class, 'show'])->name('show');
            Route::get('/{package}/edit', [PackageController::class, 'edit'])->name('edit');
            Route::put('/{package}', [PackageController::class, 'update'])->name('update');
            Route::delete('/{package}', [PackageController::class, 'destroy'])->name('destroy');
            
            // AJAX Actions
            Route::post('/bulk-action', [PackageController::class, 'bulkAction'])->name('bulk-action');
            Route::put('/{package}/toggle-status', [PackageController::class, 'toggleStatus'])->name('toggle-status');
        });

        Route::prefix('/package-durations')->name('package-durations.')->group(function () {
            Route::get('/', [PackageDurationController::class, 'index'])->name('index');
            Route::get('/create', [PackageDurationController::class, 'create'])->name('create');
            Route::post('/', [PackageDurationController::class, 'store'])->name('store');
            Route::get('/{packageDuration}/edit', [PackageDurationController::class, 'edit'])->name('edit');
            Route::put('/{packageDuration}', [PackageDurationController::class, 'update'])->name('update');
            Route::delete('/{packageDuration}', [PackageDurationController::class, 'destroy'])->name('destroy');
            Route::put('/{packageDuration}/toggle-status', [PackageDurationController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/bulk-action', [PackageDurationController::class, 'bulkAction'])->name('bulk-action');
        });

        // Payments (unified)
        Route::prefix('/payments')->name('payments.')->group(function () {
            Route::get('/', [PaymentController::class, 'index'])->name('index');
            Route::put('/notification-settings', [PaymentController::class, 'updateNotificationSettings'])->name('notification-settings');
            Route::get('/notifications/list', [PaymentController::class, 'notifications'])->name('notifications.feed');
            Route::get('/notifications', [PaymentController::class, 'notificationsIndex'])->name('notifications.index');
            Route::post('/notifications/mark-all-read', [PaymentController::class, 'markAllNotificationsRead'])->name('notifications.mark-all-read');
            Route::post('/notifications/{notification}/read', [PaymentController::class, 'markNotificationRead'])->name('notifications.read');
        });

        // Subscription Routes
        Route::prefix('/subscriptions')->name('subscriptions.')->group(function () {
            Route::get('/', [SubscriptionController::class, 'index'])->name('index');
            Route::get('/active', [SubscriptionController::class, 'active'])->name('active');
            Route::get('/expiring', [SubscriptionController::class, 'expiringSoon'])->name('expiring');
            Route::get('/{subscription}', [SubscriptionController::class, 'show'])->name('show');
            Route::put('/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('cancel');
            Route::put('/{subscription}/toggle-auto-renew', [SubscriptionController::class, 'toggleAutoRenew'])->name('toggle-auto-renew');
            
            // Reports
            Route::get('/reports/revenue', [SubscriptionController::class, 'revenueReport'])->name('reports.revenue');
            Route::get('/reports/popular', [SubscriptionController::class, 'popularPackages'])->name('reports.popular');
        });

        // Students Routes
        Route::prefix('/students')->name('students.')->group(function () {
            Route::get('/', [StudentController::class, 'index'])->name('index');

            // Static endpoints (must be registered before /{id})
            Route::get('/export', [StudentController::class, 'export'])->name('export');
            Route::post('/bulk-action', [StudentController::class, 'bulkAction'])->name('bulk-action');
            Route::get('/statistics/overview', [StudentController::class, 'getStatistics'])->name('statistics');

            Route::prefix('/test-attempt')->name('test-attempt.')->group(function () {
                Route::get('/{id}', [StudentController::class, 'showTestAttempt'])->whereNumber('id')->name('show');
            });

            Route::get('/{id}', [StudentController::class, 'show'])->whereNumber('id')->name('show');
            Route::get('/{id}/subscriptions', [StudentController::class, 'subscriptions'])->whereNumber('id')->name('subscriptions');
            Route::get('/{id}/edit', [StudentController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [StudentController::class, 'update'])->whereNumber('id')->name('update');

            // Test History
            Route::get('/{id}/test-history', [StudentController::class, 'testHistory'])->whereNumber('id')->name('test-history');

            // Performance Reports
            Route::get('/{id}/performance-report', [StudentController::class, 'performanceReport'])->whereNumber('id')->name('performance-report');

            // Actions
            Route::delete('/{id}', [StudentController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::post('/{id}/restore', [StudentController::class, 'restore'])->whereNumber('id')->name('restore');
            Route::delete('/{id}/force', [StudentController::class, 'forceDelete'])->whereNumber('id')->name('force-delete');
            Route::put('/{id}/toggle-status', [StudentController::class, 'toggleStatus'])->whereNumber('id')->name('toggle-status');

            // Password & Notifications
            Route::post('/{id}/reset-password', [StudentController::class, 'resetPassword'])->whereNumber('id')->name('reset-password');
            Route::post('/{id}/send-notification', [StudentController::class, 'sendNotification'])->whereNumber('id')->name('send-notification');
        });
        
        // Teachers Routes
        Route::prefix('/teachers')->name('teachers.')->group(function () {
            Route::get('/', [TeacherController::class, 'index'])->name('index');
            Route::get('/create', [TeacherController::class, 'create'])->name('create');
            Route::post('/', [TeacherController::class, 'store'])->name('store');

            // Export (must be registered before /{id} to avoid being captured as an id)
            Route::get('/export', [TeacherController::class, 'export'])->name('export');

            // Bulk Actions (must be registered before /{id})
            Route::post('/bulk-action', [TeacherController::class, 'bulkAction'])->name('bulk-action');

            // Statistics (must be registered before /{id})
            Route::get('/statistics/overview', [TeacherController::class, 'getStatistics'])->name('statistics');

            Route::get('/{id}', [TeacherController::class, 'show'])->whereNumber('id')->name('show');
            Route::get('/{id}/subscriptions', [TeacherController::class, 'subscriptions'])->name('subscriptions');
            Route::get('/{id}/edit', [TeacherController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TeacherController::class, 'update'])->name('update');
            
            // Test Series
            Route::get('/{id}/test-series', [TeacherController::class, 'teacherTestSeries'])->name('test-series');
            
            // Profile View
            Route::get('/{id}/profile', [TeacherController::class, 'profile'])->name('profile');

            // Instructor Payments (who paid to unlock this teacher's contact)
            Route::get('/{id}/instructor-payments', [TeacherController::class, 'instructorPayments'])->name('instructor-payments');
            
            // Approval Actions
            Route::put('/{id}/toggle-approval', [TeacherController::class, 'toggleApproval'])->name('toggle-approval');
            Route::post('/{id}/quick-approve', [TeacherController::class, 'quickApprove'])->name('quick-approve');
            
            // Actions
            Route::delete('/{id}', [TeacherController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/restore', [TeacherController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force', [TeacherController::class, 'forceDelete'])->name('force-delete');
            Route::put('/{id}/toggle-status', [TeacherController::class, 'toggleStatus'])->name('toggle-status');
            
            // Password & Notifications
            Route::post('/{id}/reset-password', [TeacherController::class, 'resetPassword'])->name('reset-password');
            Route::post('/{id}/send-notification', [TeacherController::class, 'sendNotification'])->name('send-notification');
        });

        // Reports
        Route::prefix('/reports')->name('reports.')->group(function () {
            Route::get('/payment/commission', [PaymentCommissionController::class, 'index'])->name('payment.commission');
            Route::post('/payment/commission', [PaymentCommissionController::class, 'save'])->name('payment.commission.save');
        });

        // Withdrawals (teacher payout requests)
        Route::prefix('/withdrawals')->name('withdrawals.')->group(function () {
            Route::get('/pending', [WithdrawalController::class, 'pending'])->name('pending');
            Route::get('/completed', [WithdrawalController::class, 'completed'])->name('completed');
            Route::get('/{id}', [WithdrawalController::class, 'show'])->whereNumber('id')->name('show');
            Route::post('/{id}/approve', [WithdrawalController::class, 'approve'])->whereNumber('id')->name('approve');
            Route::post('/{id}/reject', [WithdrawalController::class, 'reject'])->whereNumber('id')->name('reject');
            Route::post('/{id}/mark-paid', [WithdrawalController::class, 'markPaid'])->whereNumber('id')->name('mark-paid');
        });
        
        Route::prefix('/requirements')->name('requirements.')->group(function () {
            Route::get('/', [RequirementController::class, 'index'])->name('index');
            Route::get('/{id}/payments-modal', [RequirementController::class, 'paymentsModal'])->name('payments-modal');
            Route::get('/{id}', [RequirementController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [RequirementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RequirementController::class, 'update'])->name('update');
            
            // Status Actions
            Route::post('/{id}/approve', [RequirementController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [RequirementController::class, 'reject'])->name('reject');
            Route::put('/{id}/toggle-featured', [RequirementController::class, 'toggleFeatured'])->name('toggle-featured');
            
            // Delete/Restore
            Route::delete('/{id}', [RequirementController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/restore', [RequirementController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force', [RequirementController::class, 'forceDelete'])->name('force-delete');
            
            // Bulk Actions
            Route::post('/bulk-action', [RequirementController::class, 'bulkAction'])->name('bulk-action');
            
            // Export
            Route::match(['get', 'post'], '/export', [RequirementController::class, 'export'])->name('export');
            
            // Statistics
            Route::get('/statistics/overview', [RequirementController::class, 'getStatistics'])->name('statistics');
        });
        
        // E-Store Routes
        Route::prefix('estore')->name('estore.')->group(function () {
            // Class & Subject Management Routes
            Route::prefix('classes')->name('classes.')->group(function () {
                Route::get('/', [EstoreClassSubjectController::class, 'index'])->name('index');
                Route::post('/', [EstoreClassSubjectController::class, 'store'])->name('store');
                Route::put('/{id}', [EstoreClassSubjectController::class, 'update'])->name('update');
                Route::delete('/{id}', [EstoreClassSubjectController::class, 'destroy'])->name('destroy');
                Route::post('/{id}/add-subject', [EstoreClassSubjectController::class, 'addSubject'])->name('add-subject');
                Route::delete('/{id}/remove-subject', [EstoreClassSubjectController::class, 'removeSubject'])->name('remove-subject');
                Route::post('/update-sort', [EstoreClassSubjectController::class, 'updateSortOrder'])->name('update-sort');
            });
            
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
        
        Route::prefix('/footer-pages')->name('footer-pages.')->group(function () {
            Route::get('/', [FooterPageController::class, 'index'])->name('index');
            Route::get('/{slug}/edit', [FooterPageController::class, 'edit'])->name('edit');
            Route::put('/{slug}', [FooterPageController::class, 'update'])->name('update');
            Route::post('/faq/items', [FooterPageController::class, 'storeFaqItem'])->name('faq-items.store');
            Route::put('/faq/items/{faqItem}', [FooterPageController::class, 'updateFaqItem'])->name('faq-items.update');
            Route::delete('/faq/items/{faqItem}', [FooterPageController::class, 'destroyFaqItem'])->name('faq-items.destroy');
        });

        Route::prefix('/about-us')->name('about-us.')->group(function () {
            Route::get('/', [AboutUsController::class, 'index'])->name('index');
            Route::put('/about-us', [AboutUsController::class, 'update'])->name('update');
            Route::delete('/remove-image/{type}', [AboutUsController::class, 'removeImage'])->name('remove-image');
        });
        
        Route::prefix('/why-choose-us')->name('why-choose-us.')->group(function () {
            Route::get('/', [WhyChooseUsController::class, 'index'])->name('index');
            Route::put('/', [WhyChooseUsController::class, 'update'])->name('update');
            Route::delete('/remove-image/{field}', [WhyChooseUsController::class, 'removeImage'])->name('remove-image');
            
            // Feature Routes
            Route::post('/feature', [WhyChooseUsController::class, 'storeFeature'])->name('feature.store');
            Route::put('/feature/{id}', [WhyChooseUsController::class, 'updateFeature'])->name('feature.update');
            Route::delete('/feature/{id}', [WhyChooseUsController::class, 'deleteFeature'])->name('feature.delete');
        });
        
        Route::prefix('/blogs')->name('blogs.')->group(function () { 
            Route::get('/', [BlogController::class, 'index'])->name('index');
            Route::get('/create', [BlogController::class, 'create'])->name('create');
            Route::post('/', [BlogController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BlogController::class, 'update'])->name('update');
            Route::delete('/{id}', [BlogController::class, 'destroy'])->name('destroy');
            Route::put('/{id}/toggle-status', [BlogController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}/remove-image/{type}', [BlogController::class, 'removeImage'])->name('remove-image');
            Route::post('/bulk-action', [BlogController::class, 'bulkAction'])->name('bulk-action');
        });
        
        // Testimonial Routes
        Route::prefix('/testimonials')->name('testimonials.')->group(function () {
            Route::get('/', [TestimonialController::class, 'index'])->name('index');
            Route::get('/create', [TestimonialController::class, 'create'])->name('create');
            Route::post('/', [TestimonialController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [TestimonialController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TestimonialController::class, 'update'])->name('update');
            Route::delete('/{id}', [TestimonialController::class, 'destroy'])->name('destroy');
            Route::put('/{id}/toggle-status', [TestimonialController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}/remove-image', [TestimonialController::class, 'removeImage'])->name('remove-image');
            Route::post('/bulk-action', [TestimonialController::class, 'bulkAction'])->name('bulk-action');
        });
        
        // User Leads Routes
        Route::prefix('/leads')->name('leads.')->group(function () {
            Route::get('/', [UserLeadController::class, 'index'])->name('index');
            Route::get('/{id}', [UserLeadController::class, 'show'])->name('show');
            Route::delete('/{id}', [UserLeadController::class, 'destroy'])->name('destroy');
            Route::get('/export/data', [UserLeadController::class, 'export'])->name('export');
        });
        
        // Sliding Text Routes
        Route::prefix('/sliding-texts')->name('sliding-texts.')->group(function () {
            Route::get('/', [SlidingTextController::class, 'index'])->name('index');
            Route::get('/create', [SlidingTextController::class, 'create'])->name('create');
            Route::post('/', [SlidingTextController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [SlidingTextController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SlidingTextController::class, 'update'])->name('update');
            Route::delete('/{id}', [SlidingTextController::class, 'destroy'])->name('destroy');
            Route::put('/{id}/toggle-status', [SlidingTextController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}/remove-image', [SlidingTextController::class, 'removeImage'])->name('remove-image');
        });
    });
});