<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\RequirementPayment;
use App\Models\TeacherHiddenDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RequirementPaymentController extends Controller
{
    protected $payuMerchantKey;
    protected $payuMerchantSalt;
    protected $payuBaseUrl;

    public function __construct()
    {
        $this->payuMerchantKey = env('PAYU_MERCHANT_KEY');
        $this->payuMerchantSalt = env('PAYU_MERCHANT_SALT');
        
        $mode = env('PAYU_MODE', 'test');
        $this->payuBaseUrl = $mode == 'live' ? 'https://secure.payu.in' : 'https://test.payu.in';
    }

    public function createPayUOrder(Request $request)
    {
        try {
            $request->validate([
                'requirement_id' => 'required|exists:requirements,id',
                'teacher_id' => 'required|exists:users,id',
                'amount' => 'nullable|numeric|min:1',
                'name' => 'required|string|max:255',
                'mobile' => 'required|string|max:20',
                'email' => 'nullable|email',
                'source' => 'nullable|in:student,public',
            ]);

            $teacher = User::where('type', 'teacher')->find($request->teacher_id);
            if (!$teacher) {
                throw new \Exception('Invalid teacher');
            }

            $requirement = Requirement::findOrFail($request->requirement_id);
            $amount = round((float) ($requirement->unlock_amount ?? 99), 2);
            if ($amount < 1) {
                $amount = 99;
            }
            
            $existingPayment = RequirementPayment::where([
                'requirement_id' => $request->requirement_id,
                'teacher_id' => $request->teacher_id,
                'user_id' => Auth::id(),
                'status' => 'completed'
            ])->first();
            
            if ($existingPayment) {
                return response()->json(['success' => false, 'message' => 'Already paid'], 400);
            }

            $txnId = 'TXN_' . time() . '_' . Auth::id() . '_' . $request->teacher_id;
            $source = $request->input('source') === 'public' ? 'public' : 'student';
            
            $payment = RequirementPayment::create([
                'requirement_id' => $request->requirement_id,
                'user_id' => Auth::id(),
                'teacher_id' => $request->teacher_id,
                'amount' => $amount,
                'admin_commission' => round($amount * 0.10, 2),
                'teacher_amount' => round($amount * 0.90, 2),
                'payment_gateway' => 'payu',
                'transaction_id' => $txnId,
                'status' => 'pending'
            ]);
            
            // PayU Hash Calculation
            $key = $this->payuMerchantKey;
            $productinfo = 'Unlock Teacher Contact Details';
            $firstname = $request->name;
            $email = $request->email ?? Auth::user()->email;
            $udf1 = $payment->id;
            $udf2 = $request->requirement_id;
            $udf3 = $request->teacher_id;
            $udf4 = Auth::id();
            $udf5 = $source;
            
            $hashString = $key . '|' . $txnId . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $this->payuMerchantSalt;
            $hash = hash('sha512', $hashString);
            
            $payuParams = [
                'key' => $key,
                'txnid' => $txnId,
                'amount' => $amount,
                'productinfo' => $productinfo,
                'firstname' => $firstname,
                'phone' => $request->mobile,
                'email' => $email,
                'surl' => rtrim($request->root(), '/') . '/payment/payu/success',
                'furl' => rtrim($request->root(), '/') . '/payment/payu/failure',
                'hash' => $hash,
                'udf1' => $udf1,
                'udf2' => $udf2,
                'udf3' => $udf3,
                'udf4' => $udf4,
                'udf5' => $udf5,
            ];
            
            return response()->json([
                'success' => true,
                'params' => $payuParams,
                'action_url' => $this->payuBaseUrl . '/_payment'
            ]);
            
        } catch (\Exception $e) {
            Log::error('PayU error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function handlePayUSuccess(Request $request)
    {
        Log::info('PayU Success Callback', $request->all());
        Log::info('PAYU HIT', $request->all());
        
        try {
            $paymentId = $request->input('udf1');
            $requirementId = $request->input('udf2');
            $teacherId = $request->input('udf3');
            $status = $request->input('status');
            
            if (!$paymentId) {
                return redirect()->route('login')->with('error', 'Invalid payment callback');
            }

            $payment = RequirementPayment::find($paymentId);
            if (!$payment) {
                return redirect()->route('login')->with('error', 'Payment record not found');
            }

            $paySource = (string) $request->input('udf5', 'public');
            
            // Verify PayU response hash (multi-candidate + txn/amount/key fallback — same approach as packages).
            $receivedHash = (string) ($request->input('hash') ?? '');
            $amountStr = (string) ($request->input('amount') ?? '');
            $txnidStr = (string) ($request->input('txnid') ?? '');
            $productinfoStr = (string) ($request->input('productinfo') ?? '');
            $firstnameStr = (string) ($request->input('firstname') ?? '');
            $emailStr = (string) ($request->input('email') ?? '');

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
                $emailStr,
                $firstnameStr,
                $productinfoStr,
                $amountStr,
                $txnidStr,
                (string) $this->payuMerchantKey,
            ];
            $hashStringA = implode('|', $reverseHashPartsA);
            if ($request->filled('additionalCharges')) {
                $hashStringA = (string) $request->input('additionalCharges') . '|' . $hashStringA;
            }

            $udf1v = (string) ($request->input('udf1') ?? '');
            $udf2v = (string) ($request->input('udf2') ?? '');
            $udf3v = (string) ($request->input('udf3') ?? '');
            $udf4v = (string) ($request->input('udf4') ?? '');
            $udf5v = (string) ($request->input('udf5') ?? '');
            $hashStringB =
                (string) $this->payuMerchantSalt . '|' . (string) $status . '|||||||||||' .
                $udf5v . '|' . $udf4v . '|' . $udf3v . '|' . $udf2v . '|' . $udf1v .
                '|||||' . $emailStr . '|' . $firstnameStr . '|' . $productinfoStr . '|' . $amountStr . '|' . $txnidStr . '|' . (string) $this->payuMerchantKey;
            if ($request->filled('additionalCharges')) {
                $hashStringB = (string) $request->input('additionalCharges') . '|' . $hashStringB;
            }

            $candidates = [
                'A' => hash('sha512', $hashStringA),
                'B' => hash('sha512', $hashStringB),
            ];

            $hashOk = false;
            foreach ($candidates as $expected) {
                if ($receivedHash !== '' && hash_equals($expected, $receivedHash)) {
                    $hashOk = true;
                    break;
                }
            }

            $requestKey = (string) ($request->input('key') ?? '');
            $keyMatches = $this->payuMerchantKey && hash_equals((string) $this->payuMerchantKey, $requestKey);
            $txMatches = $payment->transaction_id && hash_equals((string) $payment->transaction_id, $txnidStr);
            $amountMatches = bccomp((string) $payment->amount, $amountStr, 2) === 0;
            $fallbackOk = strtolower((string) $status) === 'success' && $keyMatches && $txMatches && $amountMatches;

            if (! $hashOk && ! $fallbackOk) {
                Log::error('PayU requirement hash mismatch', [
                    'txnid' => $txnidStr,
                    'payment_id' => $paymentId,
                    'received' => $receivedHash,
                    'expected_candidates' => $candidates,
                ]);
                return redirect()->route('login')->with('error', 'Invalid signature');
            }

            if (! $hashOk && $fallbackOk) {
                Log::warning('PayU requirement verified via txn/amount/key fallback', [
                    'payment_id' => $paymentId,
                    'txnid' => $txnidStr,
                ]);
            }
            
            DB::beginTransaction();
            
            if (strtolower((string) $status) === 'success') {
                $payment->update([
                    'payment_gateway_transaction_id' => $request->input('mihpayid'),
                    'payment_response' => json_encode($request->all()),
                    'status' => 'completed'
                ]);
                
                DB::commit();

                // Always log in as the payer from our verified payment row (PayU may arrive with a stale
                // or empty session; skipping login when Auth::check() was true could leave the wrong user).
                if (! Auth::loginUsingId((int) $payment->user_id, false)) {
                    $paymentData = [
                        'requirement_id' => (int) $requirementId,
                        'teacher_id' => (int) $teacherId,
                        'source' => $paySource,
                    ];
                    $request->session()->put('payment_success_data', $paymentData);

                    $redirectPath = $this->buildRequirementRedirectPath((int) $requirementId, $paySource, (int) $teacherId);

                    return redirect()->route('login', ['redirect' => $redirectPath])
                        ->with('success', 'Payment successful! Please login to view the teacher\'s details.');
                }

                $request->session()->regenerate();

                return $this->redirectRequirementAfterPayU($request, (int) $requirementId, (int) $teacherId, $paySource);
            } else {
                $payment->update(['status' => 'failed']);
                DB::commit();
                return redirect()->route('login')->with('error', 'Payment failed');
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('PayU success error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Payment verification failed');
        }
    }

    public function handlePayUFailure(Request $request)
    {
        Log::info('PayU Failure Callback', $request->all());

        $paymentId = $request->input('udf1');
        $requirementId = (int) $request->input('udf2', 0);
        $paySource = (string) $request->input('udf5', 'public');

        if ($paymentId) {
            $payment = RequirementPayment::find($paymentId);
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'payment_response' => json_encode($request->all()),
                ]);
            }
        }

        $requirement = $requirementId ? Requirement::find($requirementId) : null;
        $root = rtrim($request->root(), '/');
        if ($requirement) {
            if ($paySource === 'student') {
                $path = route('student.requirements.show', ['id' => $requirement->id], false);

                return redirect()->to($root . $path)->with('error', 'Payment was cancelled or failed.');
            }
            $path = parse_url(requirement_show_url($requirement), PHP_URL_PATH) ?: requirement_show_url($requirement);

            return redirect()->to($root . $path)->with('error', 'Payment was cancelled or failed.');
        }

        return redirect()->route('login')->with('error', 'Payment was cancelled or failed');
    }

    /**
     * Return user to the same requirement screen they paid from (student panel vs public site).
     */
    private function redirectRequirementAfterPayU(Request $request, int $requirementId, int $teacherId, string $paySource): \Illuminate\Http\RedirectResponse
    {
        $requirement = Requirement::find($requirementId);
        $root = rtrim($request->root(), '/');
        $msg = 'Payment successful! Full teacher contact details are available below.';

        if (! $requirement) {
            $request->session()->put('payment_success_data', [
                'requirement_id' => $requirementId,
                'teacher_id' => $teacherId,
                'source' => $paySource,
            ]);

            $redirectPath = $this->buildRequirementRedirectPath($requirementId, $paySource, $teacherId);
            return redirect()->route('login', ['redirect' => $redirectPath])->with('success', $msg);
        }

        if ($paySource === 'student') {
            $path = route('student.requirements.show', ['id' => $requirement->id], false);

            return redirect()
                ->to($root . $path)
                ->with('success', $msg)
                ->with('unlock_teacher_id', $teacherId);
        }

        $path = parse_url(requirement_show_url($requirement), PHP_URL_PATH) ?: requirement_show_url($requirement);

        return redirect()
            ->to($root . $path)
            ->with('success', $msg)
            ->with('unlock_teacher_id', $teacherId);
    }

    private function buildRequirementRedirectPath(int $requirementId, string $paySource, int $teacherId = 0): string
    {
        if ($paySource === 'student') {
            $path = route('student.requirements.show', ['id' => $requirementId], false);
            if ($teacherId > 0) {
                $path .= '?unlock_teacher_id=' . $teacherId;
            }
            return $path;
        }

        $requirement = Requirement::find($requirementId);
        if (! $requirement) {
            return '/';
        }

        $path = parse_url(requirement_show_url($requirement), PHP_URL_PATH) ?: requirement_show_url($requirement);
        if ($teacherId > 0) {
            $path .= '?unlock_teacher_id=' . $teacherId;
        }
        return $path;
    }

    public function checkPaymentStatus($requirementId, $teacherId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'has_access' => false, 'message' => 'Not logged in']);
            }
            
            $hasAccess = RequirementPayment::where([
                'requirement_id' => $requirementId,
                'teacher_id' => $teacherId,
                'user_id' => Auth::id(),
                'status' => 'completed'
            ])->exists();
            
            return response()->json(['success' => true, 'has_access' => $hasAccess]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'has_access' => false], 500);
        }
    }

    public function getTeacherDetails(Request $request, $teacherId)
    {
        try {
            if (! Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Not logged in'], 401);
            }

            $requirementId = (int) $request->query('requirement_id');
            if ($requirementId < 1) {
                return response()->json(['success' => false, 'message' => 'requirement_id is required'], 422);
            }

            $hasAccess = RequirementPayment::where([
                'requirement_id' => $requirementId,
                'teacher_id' => $teacherId,
                'user_id' => Auth::id(),
                'status' => 'completed',
            ])->exists();

            if (! $hasAccess) {
                return response()->json(['success' => false, 'message' => 'Payment required'], 403);
            }

            $teacher = User::where('type', 'teacher')->findOrFail($teacherId);
            $hiddenDetails = TeacherHiddenDetail::where('teacher_id', $teacherId)->first();

            $phone = $hiddenDetails->alternate_phone ?? $teacher->phone ?? null;
            $email = $hiddenDetails->email_private ?? $teacher->email ?? null;

            return response()->json([
                'success' => true,
                'data' => [
                    'teacher_name' => $teacher->name,
                    'phone' => $phone ?: 'Not available',
                    'email' => $email ?: 'Not available',
                    'whatsapp' => $hiddenDetails->whatsapp_number ?? null,
                    'full_address' => $hiddenDetails->full_address ?? null,
                    'experience' => $hiddenDetails->experience_details ?? null,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}