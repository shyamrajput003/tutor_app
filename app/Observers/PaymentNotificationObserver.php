<?php

namespace App\Observers;

use App\Models\CoursePayment;
use App\Models\EstorePayment;
use App\Models\InstructorPayment;
use App\Models\RequirementPayment;
use App\Models\Subscription;
use App\Services\AdminPaymentNotificationService;

class PaymentNotificationObserver
{
    public function __construct(
        protected AdminPaymentNotificationService $notifications
    ) {
    }

    public function updatedCoursePayment(CoursePayment $payment): void
    {
        if (! $payment->wasChanged('status')) {
            return;
        }

        if ($payment->status === 'success') {
            $this->notifications->notifyCoursePayment($payment, 'success');
        } elseif ($payment->status === 'failed') {
            $this->notifications->notifyCoursePayment($payment, 'failed');
        }
    }

    public function updatedEstorePayment(EstorePayment $payment): void
    {
        if (! $payment->wasChanged('status')) {
            return;
        }

        if ($payment->status === 'success') {
            $this->notifications->notifyEstorePayment($payment, 'success');
        } elseif ($payment->status === 'failed') {
            $this->notifications->notifyEstorePayment($payment, 'failed');
        }
    }

    public function updatedInstructorPayment(InstructorPayment $payment): void
    {
        if (! $payment->wasChanged('status')) {
            return;
        }

        if ($payment->status === 'success') {
            $this->notifications->notifyInstructorPayment($payment, 'success');
        } elseif ($payment->status === 'failed') {
            $this->notifications->notifyInstructorPayment($payment, 'failed');
        }
    }

    public function updatedRequirementPayment(RequirementPayment $payment): void
    {
        if (! $payment->wasChanged('status')) {
            return;
        }

        if ($payment->status === 'completed') {
            $this->notifications->notifyRequirementPayment($payment, 'success');
        } elseif ($payment->status === 'failed') {
            $this->notifications->notifyRequirementPayment($payment, 'failed');
        }
    }

    public function updatedSubscription(Subscription $subscription): void
    {
        if (! $subscription->wasChanged('status')) {
            return;
        }

        if (in_array($subscription->status, ['active', 'trial'], true)) {
            $this->notifications->notifySubscriptionPayment($subscription, 'success');
        } elseif (in_array($subscription->status, ['cancelled'], true) && (float) $subscription->amount_paid > 0) {
            $this->notifications->notifySubscriptionPayment($subscription, 'failed');
        }
    }
}
