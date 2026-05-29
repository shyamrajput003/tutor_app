<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDuration;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TeacherPackagePaymentController extends Controller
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
     * Create PayU payment params for a TEACHER package (auth required).
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'package_id' => 'required|integer',
            'duration_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $package = Package::where('id', $request->package_id)
            ->where('is_active', true)
            ->where('target_type', 'teacher')
            ->firstOrFail();

        // Avoid duplicate purchase for logged-in teachers.
        $alreadyActive = Subscription::where('user_id', Auth::id())
            ->where('user_type', 'teacher')
            ->where('package_id', $package->id)
            ->whereIn('status', ['active', 'trial'])
            ->exists();
        if ($alreadyActive) {
            return response()->json([
                'success' => false,
                'message' => 'Already purchased',
            ], 409);
        }

        // Resolve duration + price.
        $durationId = $request->input('duration_id');
        $durationName = null;
        $days = $package->validity_days ?? 365;
        $amount = (string) $package->final_price;
        $originalPrice = (string) $package->price;

        if ($package->has_durations) {
            if (!$durationId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select a duration',
                ], 422);
            }

            $durations = $package->durations ?? [];
            if (!isset($durations[$durationId])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid duration selection',
                ], 422);
            }

            $duration = PackageDuration::find($durationId);
            if (!$duration) {
                return response()->json([
                    'success' => false,
                    'message' => 'Duration not found',
                ], 422);
            }

            $durationName = $duration->name;
            $days = (int) $duration->days;

            $durationData = $durations[$durationId] ?? [];
            $originalPrice = (string) ($durationData['actual_price'] ?? $duration->actual_price ?? 0);
            $amount = (string) ($durationData['discount_price'] ?? $durationData['actual_price'] ?? $duration->final_price ?? 0);
        }

        DB::beginTransaction();
        try {
            $txnid = 'TPKG_' . time() . '_' . Auth::id() . '_' . $package->id;

            $subscription = Subscription::create([
                'user_id' => Auth::id(),
                'user_type' => 'teacher',
                'package_id' => $package->id,
                'package_name' => $package->name,
                'package_price' => $originalPrice,
                'billing_cycle' => 'one_time',
                'status' => 'pending',
                'duration_id' => $durationId,
                'duration_name' => $durationName,
                'starts_at' => now(),
                'expires_at' => now()->addDays((int) $days),
                'amount_paid' => $amount,
                'discount_amount' => max(0, (float) $originalPrice - (float) $amount),
                'currency' => 'INR',
                'payment_method' => 'payu',
                'transaction_id' => $txnid,
                'metadata' => [
                    'purchase_context' => 'teacher_packages',
                    'package_id' => $package->id,
                    'payer' => [
                        'name' => $request->name,
                        'email' => $request->email,
                        'phone' => $request->phone,
                    ],
                    'ip_address' => $request->ip(),
                ],
            ]);

            $key = $this->payuMerchantKey;
            $productinfo = $package->name;
            $firstname = $request->name;
            $email = $request->email;

            // udf fields to restore context in callback
            $udf1 = (string) $subscription->id;
            $udf2 = (string) $package->id;
            $udf3 = (string) Auth::id();
            $udf4 = (string) $package->slug;
            $udf5 = (string) ($durationId ?? '');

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
                    'amount' => (string) $amount,
                    'productinfo' => $productinfo,
                    'firstname' => $firstname,
                    'email' => $email,
                    'phone' => $request->phone,
                    'surl' => route('teacher.packages.payment.payu.success'),
                    'furl' => route('teacher.packages.payment.payu.failure'),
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
            Log::error('PayU teacher package create order failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Unable to start payment. Please try again.',
            ], 500);
        }
    }

    public function handlePayUSuccess(Request $request)
    {
        try {
            Log::info('PayU Teacher Package Success Callback', $request->all());

            $subscriptionId = $request->input('udf1');
            $packageId = $request->input('udf2');
            $userId = $request->input('udf3');
            $status = (string) $request->input('status');

            if (!$subscriptionId) {
                return redirect()->route('teacher.packages.index')->with('error', 'Invalid payment callback.');
            }

            $subscription = Subscription::find($subscriptionId);
            if (!$subscription) {
                return redirect()->route('teacher.packages.index')->with('error', 'Subscription record not found.');
            }

            // Verify response hash (same candidates as package controller).
            $receivedHash = (string) ($request->input('hash') ?? '');
            $amount = (string) ($request->input('amount') ?? '');
            $txnid = (string) ($request->input('txnid') ?? '');
            $productinfo = (string) ($request->input('productinfo') ?? '');
            $firstname = (string) ($request->input('firstname') ?? '');
            $email = (string) ($request->input('email') ?? '');

            $candidates = [];
            $reverseA = [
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
                // Fallback verification by txn details.
                $requestTxn = (string) ($request->input('txnid') ?? '');
                $requestAmount = (string) ($request->input('amount') ?? '');
                $requestKey = (string) ($request->input('key') ?? '');

                $amountMatches = bccomp((string) $subscription->amount_paid, $requestAmount, 2) === 0;
                $txMatches = $subscription->transaction_id && hash_equals((string) $subscription->transaction_id, $requestTxn);
                $keyMatches = $this->payuMerchantKey && hash_equals((string) $this->payuMerchantKey, $requestKey);

                if (!($status === 'success' && $amountMatches && $txMatches && $keyMatches)) {
                    $subscription->update([
                        'status' => 'cancelled',
                        'logs' => array_merge($subscription->logs ?? [], [
                            [
                                'at' => now()->toDateTimeString(),
                                'type' => 'payu_hash_mismatch',
                                'payload' => $request->all(),
                            ],
                        ]),
                    ]);
                    return redirect()->route('teacher.packages.show', ['id' => $packageId ?: $subscription->package_id])
                        ->with('error', 'Payment verification failed.');
                }
            }

            DB::beginTransaction();
            if ($status === 'success') {
                $subscription->update([
                    'status' => 'active',
                    'payment_method' => 'payu',
                    'metadata' => array_merge($subscription->metadata ?? [], [
                        'payu' => [
                            'mihpayid' => $request->input('mihpayid'),
                            'mode' => $request->input('mode'),
                            'bank_ref_num' => $request->input('bank_ref_num'),
                            'payment_source' => $request->input('PG_TYPE'),
                        ],
                    ]),
                    'logs' => array_merge($subscription->logs ?? [], [
                        [
                            'at' => now()->toDateTimeString(),
                            'type' => 'payu_callback',
                            'status' => $status,
                            'mihpayid' => $request->input('mihpayid'),
                        ],
                    ]),
                ]);

                $subscription->grantAccess();
            } else {
                $subscription->update(['status' => 'cancelled']);
            }
            DB::commit();

            if (!Auth::check() && $userId) {
                $user = User::find($userId);
                if ($user) Auth::login($user);
            }

            if ($status === 'success') {
                return redirect()->route('teacher.packages.index')
                    ->with('success', 'Payment successful! Your package is now active.');
            }

            return redirect()->route('teacher.packages.show', ['id' => $packageId ?: $subscription->package_id])
                ->with('error', 'Payment failed or cancelled.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('PayU teacher package success handling failed', ['error' => $e->getMessage()]);
            return redirect()->route('teacher.packages.index')->with('error', 'Payment processing failed.');
        }
    }

    public function handlePayUFailure(Request $request)
    {
        Log::info('PayU Teacher Package Failure Callback', $request->all());

        $subscriptionId = $request->input('udf1');
        $packageId = $request->input('udf2');

        if ($subscriptionId) {
            $subscription = Subscription::find($subscriptionId);
            if ($subscription) {
                $subscription->update([
                    'status' => 'cancelled',
                    'logs' => array_merge($subscription->logs ?? [], [
                        [
                            'at' => now()->toDateTimeString(),
                            'type' => 'payu_failure',
                            'payload' => $request->all(),
                        ],
                    ]),
                ]);
            }
        }

        return redirect()->route('teacher.packages.show', ['id' => $packageId ?: null])
            ->with('error', 'Payment failed or cancelled.');
    }
}

