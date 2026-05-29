<?php

namespace App\Providers;

use App\Models\CoursePayment;
use App\Models\EstorePayment;
use App\Models\InstructorPayment;
use App\Models\RequirementPayment;
use App\Models\Subscription;
use App\Observers\PaymentNotificationObserver;
use App\View\Composers\AdminLayoutComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $observer = $this->app->make(PaymentNotificationObserver::class);

        CoursePayment::updated(fn ($m) => $observer->updatedCoursePayment($m));
        EstorePayment::updated(fn ($m) => $observer->updatedEstorePayment($m));
        InstructorPayment::updated(fn ($m) => $observer->updatedInstructorPayment($m));
        RequirementPayment::updated(fn ($m) => $observer->updatedRequirementPayment($m));
        Subscription::updated(fn ($m) => $observer->updatedSubscription($m));

        View::composer(['admin.layouts.navbar', 'admin.layouts.app'], AdminLayoutComposer::class);
    }
}
