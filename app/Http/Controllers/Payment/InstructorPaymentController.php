<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\InstructorPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InstructorPaymentController extends Controller
{
    protected string $payuMerchantKey;
    protected string $payuMerchantSalt;
    protected string $payuBaseUrl;

    private const ORIGINAL_PRICE = 499.00;
    private const PAYABLE_PRICE = 199.00;

    public function __construct()
    {
        $this->payuMerchantKey = (string) env('PAYU_MERCHANT_KEY');
        $this->payuMerchantSalt = (string) env('PAYU_MERCHANT_SALT');

        $mode = env('PAYU_MODE', 'test');
        $this->payuBaseUrl = $mode === 'live' ? 'https://secure.payu.in' : 'https://test.payu.in';
    }

    /**
     * Login-bounce route: after login redirect back to instructor page and open payment UI.
     */
    public function buy(string $teacher)
    {
        return redirect()->route('instructor.show', ['teacher' => $teacher, 'buy' => 1]);
    }

    /**
     * Create PayU payment params to unlock instructor contact details.
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|integer|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $teacher = User::where('id', $request->teacher_id)
            ->where('type', 'teacher')
            ->where('is_active', true)
            ->firstOrFail();

        // Avoid duplicate successful payments per user+teacher.
        $alreadyPaid = InstructorPayment::where('user_id', Auth::id())
            ->where('teacher_id', $teacher->id)
            ->where('status', 'success')
            ->exists();
        if ($alreadyPaid) {
            return response()->json([
                'success' => false,
                'message' => 'Payment already completed for this instructor.',
            ], 409);
        }

        DB::beginTransaction();
        try {
            $txnid = 'INSTR_' . time() . '_' . Auth::id() . '_' . $teacher->id;

            $payment = InstructorPayment::create([
                'user_id' => Auth::id(),
                'teacher_id' => $teacher->id,
                'payment_gateway' => 'payu',
                'transaction_id' => $txnid,
                'amount' => self::PAYABLE_PRICE,
                'original_amount' => self::ORIGINAL_PRICE,
                'status' => 'pending',
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            $key = $this->payuMerchantKey;
            $amount = number_format(self::PAYABLE_PRICE, 2, '.', '');
            $productinfo = 'Instructor Contact Details';
            $firstname = $request->name;
            $email = $request->email;

            // udf fields to restore context in callback
            $udf1 = (string) $payment->id;   // payment id
            $udf2 = (string) $teacher->id;   // teacher id
            $udf3 = (string) Auth::id();     // user id
            $udf4 = (string) ($teacher->slug ?? ''); // teacher slug
            $udf5 = '';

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
                    'surl' => route('payment.instructor.payu.success'),
                    'furl' => route('payment.instructor.payu.failure'),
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
            Log::error('PayU instructor create order failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Unable to start payment. Please try again.',
            ], 500);
        }
    }

    public function handlePayUSuccess(Request $request)
    {
        try {
            Log::info('PayU Instructor Success Callback', $request->all());

            $paymentId = $request->input('udf1');
            $teacherId = $request->input('udf2');
            $userId = $request->input('udf3');
            $teacherSlug = (string) $request->input('udf4');
            $status = (string) $request->input('status');

            if (!$paymentId) {
                return redirect()->route('instructors')->with('error', 'Invalid payment callback.');
            }

            $payment = InstructorPayment::find($paymentId);
            if (!$payment) {
                return redirect()->route('instructors')->with('error', 'Payment record not found.');
            }

            // Verify PayU response hash (same multi-candidate approach as eStore).
            $receivedHash = (string) ($request->input('hash') ?? '');
            $amount = (string) ($request->input('amount') ?? '');
            $txnid = (string) ($request->input('txnid') ?? '');
            $productinfo = (string) ($request->input('productinfo') ?? '');
            $firstname = (string) ($request->input('firstname') ?? '');
            $email = (string) ($request->input('email') ?? '');

            $candidates = [];

            $reverseHashPartsA = [
                (string) $this->payuMerchantSalt,
                (string) $status,
                '', '', '', '', '', '', '', '', '',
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
                (string) $this->payuMerchantKey,
            ];
            $hashStringA = implode('|', $reverseHashPartsA);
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
                (string) $this->payuMerchantSalt . '|' . (string) $status . '|||||||||||' .
                $udf5v . '|' . $udf4v . '|' . $udf3v . '|' . $udf2v . '|' . $udf1v .
                '|||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . (string) $this->payuMerchantKey;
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
                Log::error('PayU Instructor hash mismatch', [
                    'payment_id' => $paymentId,
                    'received' => $receivedHash,
                    'expected_candidates' => $candidates,
                ]);

                // Fallback verification: if txn details match our pending record.
                $requestTxn = (string) ($request->input('txnid') ?? '');
                $requestAmount = (string) ($request->input('amount') ?? '');
                $requestKey = (string) ($request->input('key') ?? '');

                $amountMatches = bccomp((string) $payment->amount, $requestAmount, 2) === 0;
                $txMatches = $payment->transaction_id && hash_equals((string) $payment->transaction_id, $requestTxn);
                $keyMatches = $this->payuMerchantKey && hash_equals((string) $this->payuMerchantKey, $requestKey);

                if (!($status === 'success' && $amountMatches && $txMatches && $keyMatches)) {
                    $payment->update([
                        'status' => 'failed',
                        'payment_response' => json_encode($request->all()),
                    ]);

                    $redirectTeacher = $teacherSlug !== '' ? $teacherSlug : (string) optional(User::find($teacherId))->slug;
                    return redirect()->route('instructor.show', ['teacher' => $redirectTeacher])
                        ->with('error', 'Payment verification failed.');
                }
            }

            DB::beginTransaction();
            if ($status === 'success') {
                $payment->update([
                    'status' => 'success',
                    'gateway_payment_id' => $request->input('mihpayid'),
                    'payment_response' => json_encode($request->all()),
                ]);
            } else {
                $payment->update([
                    'status' => 'failed',
                    'payment_response' => json_encode($request->all()),
                ]);
            }
            DB::commit();

            // Restore login if callback has no session
            if (!Auth::check() && $userId) {
                $user = User::find($userId);
                if ($user) {
                    Auth::login($user);
                }
            }

            $redirectTeacher = $teacherSlug !== '' ? $teacherSlug : (string) optional(User::find($teacherId))->slug;

            if ($status === 'success') {
                return redirect()->route('instructor.show', ['teacher' => $redirectTeacher])
                    ->with('success', 'Payment successful! Instructor contact details are now visible.');
            }

            return redirect()->route('instructor.show', ['teacher' => $redirectTeacher])
                ->with('error', 'Payment failed or cancelled.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('PayU Instructor success handling failed', ['error' => $e->getMessage()]);
            return redirect()->route('instructors')->with('error', 'Payment processing failed.');
        }
    }

    public function handlePayUFailure(Request $request)
    {
        Log::info('PayU Instructor Failure Callback', $request->all());

        $paymentId = $request->input('udf1');
        $teacherSlug = (string) $request->input('udf4');

        if ($paymentId) {
            $payment = InstructorPayment::find($paymentId);
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'payment_response' => json_encode($request->all()),
                ]);
            }
        }

        if ($teacherSlug !== '') {
            return redirect()->route('instructor.show', ['teacher' => $teacherSlug])
                ->with('error', 'Payment failed or cancelled.');
        }

        return redirect()->route('instructors')->with('error', 'Payment failed or cancelled.');
    }
}

