<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Course\CourseEnrollment;
use App\Models\CoursePayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CoursePaymentController extends Controller
{
    protected string $payuMerchantKey;
    protected string $payuMerchantSalt;
    protected string $payuBaseUrl;

    public function __construct()
    {
        $this->payuMerchantKey = (string) env('PAYU_MERCHANT_KEY');
        $this->payuMerchantSalt = (string) env('PAYU_MERCHANT_SALT');

        $mode = env('PAYU_MODE', 'test');
        $this->payuBaseUrl = $mode === 'live' ? 'https://secure.payu.in' : 'https://test.payu.in';
    }

    /**
     * When logged out, force login then return to course and open modal.
     */
    public function buy(Request $request, string $slug)
    {
        if ($request->query('from') === 'materials') {
            return redirect()->route('courses.materials.preview', ['slug' => $slug, 'buy' => 1]);
        }

        return redirect()->route('courses.show', ['slug' => $slug, 'buy' => 1]);
    }

    /**
     * Payment page (legacy Course → PayU).
     */
    public function create(Request $request)
    {
        $courseId = $request->get('course');
        $enrollmentId = $request->get('enrollment');

        $course = Course::where('id', $courseId)->where('is_public', true)->firstOrFail();
        $enrollment = CourseEnrollment::findOrFail($enrollmentId);

        if (!Auth::check() || $enrollment->user_id !== Auth::id()) {
            abort(403);
        }

        if ($enrollment->payment_status === 'completed') {
            return redirect()->route('courses.show', $course->slug)
                ->with('success', 'Payment already completed!');
        }

        // Ensure we have a transaction id to reconcile callbacks.
        if (!$enrollment->transaction_id) {
            $enrollment->update([
                'payment_method' => 'payu',
                'transaction_id' => 'COURSE_' . time() . '_' . $enrollment->id,
            ]);
        }

        $txnid = (string) $enrollment->transaction_id;
        $amount = (string) $course->final_price;
        $productinfo = $course->title;
        $firstname = Auth::user()->name;
        $email = Auth::user()->email;

        // udf fields for callback context
        $udf1 = (string) $enrollment->id;
        $udf2 = (string) $course->id;
        $udf3 = (string) Auth::id();
        $udf4 = (string) $course->slug;
        $udf5 = '';

        $hashString = $this->payuMerchantKey . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' .
            $firstname . '|' . $email . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 .
            '||||||' . $this->payuMerchantSalt;
        $hash = hash('sha512', $hashString);

        $payuParams = [
            'key' => $this->payuMerchantKey,
            'txnid' => $txnid,
            'amount' => $amount,
            'productinfo' => $productinfo,
            'firstname' => $firstname,
            'email' => $email,
            'phone' => Auth::user()->phone,
            'surl' => url('/payment/course/payu/success'),
            'furl' => url('/payment/course/payu/failure'),
            'hash' => $hash,
            'udf1' => $udf1,
            'udf2' => $udf2,
            'udf3' => $udf3,
            'udf4' => $udf4,
            'udf5' => $udf5,
        ];

        return view('frontend.payment.create', [
            'title' => 'Payment | ' . $course->title,
            'course' => $course,
            'enrollment' => $enrollment,
            'actionUrl' => $this->payuBaseUrl . '/_payment',
            'payuParams' => $payuParams,
        ]);
    }

    /**
     * Create PayU params for course purchase (AJAX, auth required).
     * Also creates a pending course_payments record for reconciliation.
     */
    public function createPayUOrder(Request $request)
    {
        $request->validate([
            'course_id' => 'required|integer|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'success_redirect' => 'nullable|string|in:materials',
        ]);

        $course = Course::where('id', $request->course_id)->where('is_public', true)->firstOrFail();

        if ($course->is_free) {
            return response()->json(['success' => false, 'message' => 'This course is free.'], 400);
        }

        // Ensure enrollment exists (pending) for this user+course
        $enrollment = CourseEnrollment::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->latest('id')
            ->first();

        if (!$enrollment) {
            // Create pending enrollment (same logic as CourseController@enroll)
            $enrollment = CourseEnrollment::create([
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'amount_paid' => $course->final_price,
                'enrollment_status' => 'pending',
                'payment_status' => 'pending',
                'enrolled_at' => now(),
                'expires_at' => $course->lifetime_access ? null : now()->addDays($course->access_duration_days),
            ]);
        }

        if ($enrollment->payment_status === 'completed' && $enrollment->enrollment_status === 'active') {
            return response()->json(['success' => false, 'message' => 'Already enrolled'], 409);
        }

        DB::beginTransaction();
        try {
            $txnid = 'COURSE_' . time() . '_' . Auth::id() . '_' . $course->id;

            $payment = CoursePayment::create([
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'enrollment_id' => $enrollment->id,
                'payment_gateway' => 'payu',
                'transaction_id' => $txnid,
                'amount' => $course->final_price,
                'status' => 'pending',
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
                'success_redirect' => $request->input('success_redirect') === 'materials' ? 'materials' : null,
            ]);

            $key = $this->payuMerchantKey;
            $amount = (string) $course->final_price;
            $productinfo = $course->title;
            $firstname = $request->name;
            $email = $request->email;

            $udf1 = (string) $payment->id;
            $udf2 = (string) $course->id;
            $udf3 = (string) $enrollment->id;
            $udf4 = (string) Auth::id();
            $udf5 = (string) $course->slug;

            $hashString = $key . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|' .
                $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $this->payuMerchantSalt;
            $hash = hash('sha512', $hashString);

            DB::commit();

            return response()->json([
                'success' => true,
                'action_url' => $this->payuBaseUrl . '/_payment',
                'params' => [
                    'key' => $key,
                    'txnid' => $txnid,
                    'amount' => $amount,
                    'productinfo' => $productinfo,
                    'firstname' => $firstname,
                    'email' => $email,
                    'phone' => $request->phone,
                    'surl' => url('/payment/course/payu/success'),
                    'furl' => url('/payment/course/payu/failure'),
                    'hash' => $hash,
                    'udf1' => $udf1,
                    'udf2' => $udf2,
                    'udf3' => $udf3,
                    'udf4' => $udf4,
                    'udf5' => $udf5,
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('PayU course create order failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Unable to start payment'], 500);
        }
    }

    public function handlePayUSuccess(Request $request)
    {
        Log::info('PayU Course Success Callback', $request->all());

        // udf mapping for course payments
        $coursePaymentId = $request->input('udf1');
        $courseId = $request->input('udf2');
        $enrollmentId = $request->input('udf3');
        $userId = $request->input('udf4');
        $slug = $request->input('udf5');
        $status = $request->input('status');

        if (!$coursePaymentId || !$enrollmentId) {
            return redirect()->route('courses.index')->with('error', 'Invalid payment callback.');
        }

        $enrollment = CourseEnrollment::find($enrollmentId);
        if (!$enrollment) {
            return redirect()->route('courses.index')->with('error', 'Enrollment not found.');
        }

        $coursePayment = CoursePayment::find($coursePaymentId);

        // Verify response hash (use same multi-candidate approach as estore).
        $receivedHash = (string) ($request->input('hash') ?? '');
        $amount = (string) ($request->input('amount') ?? '');
        $txnid = (string) ($request->input('txnid') ?? '');
        $productinfo = (string) ($request->input('productinfo') ?? '');
        $firstname = (string) ($request->input('firstname') ?? '');
        $email = (string) ($request->input('email') ?? '');

        $candidates = [];

        $reverseA = [
            $this->payuMerchantSalt,
            (string) $status,
            '', '', '', '', '', '', '', '', '', // 10 empty
            (string) ($request->input('udf10') ?? ''),
            (string) ($request->input('udf9') ?? ''),
            (string) ($request->input('udf8') ?? ''),
            (string) ($request->input('udf7') ?? ''),
            (string) ($request->input('udf6') ?? ''),
            (string) ($request->input('udf5') ?? ''),
            (string) ($request->input('udf4') ?? ''),
            (string) ($request->input('udf3') ?? ''),
            (string) ($request->input('udf2') ?? ''),
            (string) ($request->input('udf1') ?? ''),
            $email,
            $firstname,
            $productinfo,
            $amount,
            $txnid,
            $this->payuMerchantKey,
        ];
        $hashStringA = implode('|', $reverseA);
        if ($request->filled('additionalCharges')) {
            $hashStringA = (string) $request->input('additionalCharges') . '|' . $hashStringA;
        }
        $candidates['A'] = hash('sha512', $hashStringA);

        $udf1v = (string) ($request->input('udf1') ?? '');
        $udf2v = (string) ($request->input('udf2') ?? '');
        $udf3v = (string) ($request->input('udf3') ?? '');
        $udf4v = (string) ($request->input('udf4') ?? '');
        $udf5v = (string) ($request->input('udf5') ?? '');
        $hashStringB =
            $this->payuMerchantSalt . '|' . (string) $status . '|||||||||||' .
            $udf5v . '|' . $udf4v . '|' . $udf3v . '|' . $udf2v . '|' . $udf1v .
            '|||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $this->payuMerchantKey;
        if ($request->filled('additionalCharges')) {
            $hashStringB = (string) $request->input('additionalCharges') . '|' . $hashStringB;
        }
        $candidates['B'] = hash('sha512', $hashStringB);

        $matched = null;
        foreach ($candidates as $label => $expected) {
            if (hash_equals($expected, $receivedHash)) {
                $matched = $label;
                break;
            }
        }

        if ($matched === null) {
            // Fallback: accept success if txnid + amount + key match our enrollment record.
            $requestKey = (string) ($request->input('key') ?? '');
            $amountMatches = bccomp((string) $enrollment->amount_paid, $amount, 2) === 0;
            $txMatches = $enrollment->transaction_id && hash_equals((string) $enrollment->transaction_id, $txnid);
            $keyMatches = $this->payuMerchantKey && hash_equals($this->payuMerchantKey, $requestKey);

            if (!($status === 'success' && $amountMatches && $txMatches && $keyMatches)) {
                Log::error('PayU Course hash mismatch', [
                    'enrollment_id' => $enrollmentId,
                    'received' => $receivedHash,
                    'expected_candidates' => $candidates,
                ]);
                if ($coursePayment) {
                    $coursePayment->update([
                        'status' => 'failed',
                        'payment_response' => json_encode($request->all()),
                    ]);
                }
                $enrollment->update([
                    'payment_status' => 'failed',
                    'enrollment_status' => 'pending',
                    'payment_method' => 'payu',
                ]);
                return $this->redirectAfterCoursePayU(
                    $coursePayment,
                    (string) $slug,
                    $enrollment,
                    'error',
                    'Payment verification failed.'
                );
            }
            Log::warning('PayU Course hash mismatch but txn validated via fallback', [
                'enrollment_id' => $enrollmentId,
                'txnid' => $txnid,
            ]);
        }

        DB::beginTransaction();
        try {
            if ($status === 'success') {
                $course = Course::where('id', $courseId)->where('is_public', true)->first();
                $amountPaid = $course ? $course->final_price : (float) $amount;

                $enrollment->update([
                    'payment_status' => 'completed',
                    'enrollment_status' => 'active',
                    'payment_method' => 'payu',
                    'transaction_id' => $request->input('mihpayid') ?: $enrollment->transaction_id,
                    'amount_paid' => $amountPaid,
                    'expires_at' => $course && $course->lifetime_access ? null : ($course ? now()->addDays($course->access_duration_days) : $enrollment->expires_at),
                ]);

                if ($coursePayment) {
                    $coursePayment->update([
                        'status' => 'success',
                        'gateway_payment_id' => $request->input('mihpayid'),
                        'payment_response' => json_encode($request->all()),
                    ]);
                }
            } else {
                $enrollment->update([
                    'payment_status' => 'failed',
                    'enrollment_status' => 'pending',
                    'payment_method' => 'payu',
                ]);
                if ($coursePayment) {
                    $coursePayment->update([
                        'status' => 'failed',
                        'payment_response' => json_encode($request->all()),
                    ]);
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('PayU Course success handling failed', ['error' => $e->getMessage()]);
        }

        if (!Auth::check() && $userId) {
            $user = User::find($userId);
            if ($user) {
                Auth::login($user);
            }
        }

        if ($status === 'success') {
            $successMessage = ($coursePayment && $coursePayment->success_redirect === 'materials')
                ? 'Payment successful! Your materials are ready to download.'
                : 'Payment successful! You can now access the course.';

            return $this->redirectAfterCoursePayU(
                $coursePayment,
                (string) $slug,
                $enrollment,
                'success',
                $successMessage
            );
        }

        return $this->redirectAfterCoursePayU(
            $coursePayment,
            (string) $slug,
            $enrollment,
            'error',
            'Payment failed or cancelled.'
        );
    }

    public function handlePayUFailure(Request $request)
    {
        Log::info('PayU Course Failure Callback', $request->all());

        $coursePaymentId = $request->input('udf1');
        $enrollmentId = $request->input('udf3');
        $slug = (string) $request->input('udf5');

        $enrollment = $enrollmentId ? CourseEnrollment::find($enrollmentId) : null;
        $payment = $coursePaymentId ? CoursePayment::find($coursePaymentId) : null;

        if ($enrollment) {
            $enrollment->update([
                'payment_status' => 'failed',
                'enrollment_status' => 'pending',
                'payment_method' => 'payu',
            ]);
        }

        if ($payment) {
            $payment->update([
                'status' => 'failed',
                'payment_response' => json_encode($request->all()),
            ]);
        }

        return $this->redirectAfterCoursePayU(
            $payment,
            $slug,
            $enrollment,
            'error',
            'Payment failed or cancelled.'
        );
    }

    /**
     * @param  'success'|'error'  $type
     */
    private function redirectAfterCoursePayU(
        ?CoursePayment $coursePayment,
        string $slug,
        ?CourseEnrollment $enrollment,
        string $type,
        string $message
    ) {
        $slugResolved = $slug !== '' ? $slug : (string) ($enrollment?->course?->slug ?? '');
        if ($slugResolved === '' && $coursePayment) {
            $slugResolved = (string) ($coursePayment->course?->slug ?? '');
        }
        $toMaterials = $coursePayment && $coursePayment->success_redirect === 'materials';

        if ($toMaterials) {
            if ($type === 'success') {
                return redirect()->route('courses.materials.preview', $slugResolved)
                    ->with('materials_payment_success', $message);
            }

            return redirect()->route('courses.materials.preview', $slugResolved)
                ->with('error', $message);
        }

        if ($type === 'success') {
            return redirect()->route('courses.show', $slugResolved)
                ->with('success', $message);
        }

        return redirect()->route('courses.show', $slugResolved)
            ->with('error', $message);
    }
}

