<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\CoursePayment;
use App\Models\EstorePayment;
use App\Models\InstructorPayment;
use App\Models\PaymentNotificationSetting;
use App\Models\RequirementPayment;
use App\Models\Subscription;
use App\Models\User;

class AdminPaymentNotificationService
{
    public function notifyCoursePayment(CoursePayment $payment, string $event): void
    {
        $payment->loadMissing('course');

        $this->createIfAllowed('course', $payment->id, $event, (float) $payment->amount, function () use ($payment, $event) {
            $course = $payment->course;
            $payer = $this->payerLabel($payment->user_id, $payment->name, $payment->email);

            return [
                'title' => $event === 'success' ? 'Course payment received' : 'Course payment failed',
                'message' => sprintf(
                    '%s paid ₹%s for "%s".',
                    $payer,
                    number_format((float) $payment->amount, 2),
                    $course?->title ?? 'Course #' . $payment->course_id
                ),
                'meta' => [
                    'amount' => (float) $payment->amount,
                    'status' => $payment->status,
                    'reference' => $course?->title,
                    'payer' => $payer,
                    'transaction_id' => $payment->transaction_id,
                ],
            ];
        });
    }

    public function notifyEstorePayment(EstorePayment $payment, string $event): void
    {
        $payment->loadMissing('product');

        $this->createIfAllowed('estore', $payment->id, $event, (float) $payment->amount, function () use ($payment, $event) {
            $product = $payment->product;
            $payer = $this->payerLabel($payment->user_id, $payment->name, $payment->email);

            return [
                'title' => $event === 'success' ? 'E-Store payment received' : 'E-Store payment failed',
                'message' => sprintf(
                    '%s paid ₹%s for "%s".',
                    $payer,
                    number_format((float) $payment->amount, 2),
                    $product?->title ?? 'Product #' . $payment->product_id
                ),
                'meta' => [
                    'amount' => (float) $payment->amount,
                    'status' => $payment->status,
                    'reference' => $product?->title,
                    'payer' => $payer,
                    'transaction_id' => $payment->transaction_id,
                ],
            ];
        });
    }

    public function notifyInstructorPayment(InstructorPayment $payment, string $event): void
    {
        $payment->loadMissing('teacher');

        $this->createIfAllowed('instructor', $payment->id, $event, (float) $payment->amount, function () use ($payment, $event) {
            $teacher = $payment->teacher;
            $payer = $this->payerLabel($payment->user_id, $payment->name, $payment->email);

            return [
                'title' => $event === 'success' ? 'Instructor unlock payment' : 'Instructor payment failed',
                'message' => sprintf(
                    '%s paid ₹%s to unlock %s.',
                    $payer,
                    number_format((float) $payment->amount, 2),
                    $teacher?->name ?? 'teacher #' . $payment->teacher_id
                ),
                'meta' => [
                    'amount' => (float) $payment->amount,
                    'status' => $payment->status,
                    'reference' => $teacher?->name,
                    'payer' => $payer,
                    'transaction_id' => $payment->transaction_id,
                ],
            ];
        });
    }

    public function notifyRequirementPayment(RequirementPayment $payment, string $event): void
    {
        $payment->loadMissing(['requirement', 'user']);

        $this->createIfAllowed('requirement', $payment->id, $event, (float) $payment->amount, function () use ($payment, $event) {
            $requirement = $payment->requirement;
            $payer = $payment->user?->name ?? 'User #' . $payment->user_id;

            return [
                'title' => $event === 'success' ? 'Requirement payment received' : 'Requirement payment failed',
                'message' => sprintf(
                    '%s paid ₹%s for requirement #%s.',
                    $payer,
                    number_format((float) $payment->amount, 2),
                    $payment->requirement_id
                ),
                'meta' => [
                    'amount' => (float) $payment->amount,
                    'status' => $payment->status,
                    'reference' => $requirement?->title ?? 'Requirement #' . $payment->requirement_id,
                    'payer' => $payer,
                    'transaction_id' => $payment->transaction_id ?? $payment->razorpay_payment_id,
                ],
            ];
        });
    }

    public function notifySubscriptionPayment(Subscription $subscription, string $event): void
    {
        $subscription->loadMissing('user');

        $sourceType = ($subscription->user_type === 'teacher') ? 'package_teacher' : 'package_student';

        $this->createIfAllowed($sourceType, $subscription->id, $event, (float) $subscription->amount_paid, function () use ($subscription, $event, $sourceType) {
            $payer = $subscription->user?->name ?? 'User #' . $subscription->user_id;
            $label = $sourceType === 'package_teacher' ? 'Teacher package' : 'Student package';

            return [
                'title' => $event === 'success' ? "{$label} payment received" : "{$label} payment failed",
                'message' => sprintf(
                    '%s paid ₹%s for package "%s".',
                    $payer,
                    number_format((float) $subscription->amount_paid, 2),
                    $subscription->package_name ?? 'Package'
                ),
                'meta' => [
                    'amount' => (float) $subscription->amount_paid,
                    'status' => $subscription->status,
                    'reference' => $subscription->package_name,
                    'payer' => $payer,
                    'transaction_id' => $subscription->transaction_id,
                    'subscription_number' => $subscription->subscription_number,
                ],
            ];
        });
    }

    protected function createIfAllowed(
        string $sourceType,
        int $sourceId,
        string $event,
        float $amount,
        callable $payloadBuilder
    ): void {
        $settings = PaymentNotificationSetting::current();

        if (! $settings->isSourceEnabled($sourceType) || ! $settings->isEventEnabled($event)) {
            return;
        }

        if ($amount < (float) $settings->min_amount) {
            return;
        }

        $exists = AdminNotification::query()
            ->where('type', 'payment')
            ->where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->where('meta->event', $event)
            ->exists();

        if ($exists) {
            return;
        }

        $payload = $payloadBuilder();

        AdminNotification::create([
            'type' => 'payment',
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'title' => $payload['title'],
            'message' => $payload['message'],
            'meta' => array_merge($payload['meta'] ?? [], [
                'event' => $event,
                'source_type' => $sourceType,
            ]),
        ]);
    }

    protected function payerLabel(?int $userId, ?string $name, ?string $email): string
    {
        if ($userId) {
            $user = User::find($userId);
            if ($user?->name) {
                return $user->name;
            }
        }

        return $name ?: ($email ?: 'Guest');
    }
}
