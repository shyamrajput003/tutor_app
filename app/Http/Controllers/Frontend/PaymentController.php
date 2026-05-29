<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Course\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // Create Payment
    public function create(Request $request)
    {
        $courseId = $request->get('course');
        $enrollmentId = $request->get('enrollment');

        // Only allow payments for public courses
        $course = Course::where('id', $courseId)->where('is_public', true)->firstOrFail();
        $enrollment = CourseEnrollment::findOrFail($enrollmentId);

        // Verify user ownership
        if ($enrollment->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if already paid
        if ($enrollment->payment_status === 'completed') {
            return redirect()->route('courses.show', $course->slug)
                ->with('success', 'Payment already completed!');
        }

        // For demo, we'll use Razorpay-like integration
        $paymentData = [
            'amount' => $course->final_price * 100, // in paisa
            'currency' => 'INR',
            'order_id' => 'ORD_' . time() . '_' . $course->id,
            'description' => $course->title,
            'customer_name' => Auth::user()->name,
            'customer_email' => Auth::user()->email,
            'customer_phone' => Auth::user()->phone,
            'course' => $course,
            'enrollment' => $enrollment
        ];

        return view('frontend.payment.create', [
            'title' => 'Payment | ' . $course->title,
            'paymentData' => $paymentData
        ]);
    }

    // Verify Payment
    public function verify(Request $request)
    {
        $validator = validator($request->all(), [
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
            'course_id' => 'required|exists:courses,id',
            'enrollment_id' => 'required|exists:course_enrollments,id'
        ]);

        if ($validator->fails()) {
            return redirect()->route('payment.failed')
                ->with('error', 'Invalid payment details.');
        }

        DB::beginTransaction();
        try {
            // Only allow payments for public courses
            $course = Course::where('id', $request->course_id)->where('is_public', true)->first();
            $enrollment = CourseEnrollment::find($request->enrollment_id);

            // Verify payment with Razorpay (mock for now)
            $paymentVerified = $this->verifyRazorpayPayment(
                $request->razorpay_payment_id,
                $request->razorpay_order_id,
                $request->razorpay_signature
            );

            if ($paymentVerified) {
                // Update enrollment
                $enrollment->update([
                    'payment_status' => 'completed',
                    'enrollment_status' => 'active',
                    'payment_method' => 'razorpay',
                    'transaction_id' => $request->razorpay_payment_id,
                    'amount_paid' => $course->final_price,
                    'expires_at' => $course->lifetime_access ? null : now()->addDays($course->access_duration_days)
                ]);

                // Log payment
                Log::info('Payment successful', [
                    'user_id' => Auth::id(),
                    'course_id' => $course->id,
                    'enrollment_id' => $enrollment->id,
                    'payment_id' => $request->razorpay_payment_id,
                    'amount' => $course->final_price
                ]);

                DB::commit();

                return redirect()->route('payment.success', $enrollment)
                    ->with('success', 'Payment successful! You can now access the course.');
            } else {
                throw new \Exception('Payment verification failed.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment verification failed: ' . $e->getMessage());

            return redirect()->route('payment.failed')
                ->with('error', 'Payment verification failed. Please try again.');
        }
    }

    // Payment Success
    public function success(CourseEnrollment $enrollment)
    {
        // Verify user ownership
        if ($enrollment->user_id !== Auth::id()) {
            abort(403);
        }

        $course = $enrollment->course;

        return view('frontend.payment.success', [
            'title' => 'Payment Successful | TutorWale',
            'enrollment' => $enrollment,
            'course' => $course
        ]);
    }

    // Payment Failed
    public function failed()
    {
        return view('frontend.payment.failed', [
            'title' => 'Payment Failed | TutorWale'
        ]);
    }

    // Webhook Handler
    public function webhook(Request $request)
    {
        // Handle Razorpay webhook
        // This is for production use
    }

    // Helper Methods
    private function verifyRazorpayPayment($paymentId, $orderId, $signature)
    {
        // In production, verify with Razorpay API
        // For demo, return true
        return true;
    }
}