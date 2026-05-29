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

class PackagePaymentController extends Controller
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
     * Auth-only bounce route: after login redirect back to package page and open modal.
     */
    public function buy(string $slug, Request $request)
    {
        $query = ['buy' => 1];
        if ($request->filled('duration')) {
            $query['duration'] = $request->input('duration');
        }

        return redirect()->route('packages.show', array_merge(['slug' => $slug], $query));
    }

    /**
     * Create PayU payment params for a package (auth required).
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'package_id' => 'required|integer',
            'duration_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'context' => 'nullable|string|in:frontend,student',
        ]);

        $package = Package::where('id', $request->package_id)
            ->where('is_active', true)
            ->where('target_type', 'student')
            ->firstOrFail();

        // Avoid duplicate purchase for logged-in users.
        $alreadyActive = Subscription::where('user_id', Auth::id())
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
            $txnid = 'PKG_' . time() . '_' . Auth::id() . '_' . $package->id;

            $context = $request->input('context', 'frontend');

            $subscription = Subscription::create([
                'user_id' => Auth::id(),
                'user_type' => 'student',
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
                'transaction_id' => $txnid, // PayU txnid
                'metadata' => [
                    'slug' => $package->slug,
                    'purchase_context' => $context === 'student' ? 'student_packages' : 'packages',
                    'requested_duration_days' => (int) $days,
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
            $udf1 = (string) $subscription->id;       // subscription id (our record)
            $udf2 = (string) $package->id;            // package id
            $udf3 = (string) Auth::id();              // user id
            $udf4 = (string) $package->slug;          // slug
            $udf5 = (string) ($durationId ?? '');     // duration id

            $hashString = $key . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|' .
                $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $this->payuMerchantSalt;
            $hash = hash('sha512', $hashString);

            // Use named routes so it matches current host (127.0.0.1:8000, localhost subfolder, etc.)
            $surl = route('packages.payment.payu.success');
            $furl = route('packages.payment.payu.failure');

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
                    'surl' => $surl,
                    'furl' => $furl,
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
            Log::error('PayU package create order failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Unable to start payment. Please try again.',
            ], 500);
        }
    }

    /**
     * PayU success callback (no auth, no csrf).
     */
    public function handlePayUSuccess(Request $request)
    {
        try {
            Log::info('PayU Package Success Callback', $request->all());

            $subscriptionId = $request->input('udf1');
            $packageId = $request->input('udf2');
            $userId = $request->input('udf3');
            $slug = $request->input('udf4');
            $durationId = $request->input('udf5');
            $status = (string) $request->input('status');

            if (!$subscriptionId) {
                return redirect()->route('packages.index')->with('error', 'Invalid payment callback.');
            }

            $subscription = Subscription::find($subscriptionId);
            if (!$subscription) {
                return redirect()->route('packages.index')->with('error', 'Subscription record not found.');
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
                Log::error('PayU Package hash mismatch', [
                    'subscription_id' => $subscriptionId,
                    'received' => $receivedHash,
                    'expected_candidates' => $candidates,
                ]);

                // Fallback verification (same idea as eStore).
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
                    return $this->redirectAfterPayU($subscription, false, $slug, $packageId)
                        ->with('error', 'Payment verification failed.');
                }
            }

            DB::beginTransaction();

            $logs = $subscription->logs ?? [];
            $logs[] = [
                'at' => now()->toDateTimeString(),
                'type' => 'payu_callback',
                'status' => $status,
                'mihpayid' => $request->input('mihpayid'),
                'payload' => $request->all(),
            ];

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
                            'duration_id' => $durationId ?: $subscription->duration_id,
                            'package_id' => $packageId ?: $subscription->package_id,
                        ],
                    ]),
                    'logs' => $logs,
                ]);

                // Ensure access is granted after activation.
                $subscription->grantAccess();
            } else {
                $subscription->update([
                    'status' => 'cancelled',
                    'logs' => $logs,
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

            $redirectSlug = $slug ?: (string) optional($subscription->package)->slug;
            if (!$redirectSlug) {
                $redirectSlug = (string) optional(Package::find($packageId))->slug;
            }

            if ($status === 'success') {
                return $this->redirectAfterPayU($subscription, true, $redirectSlug, $packageId)
                    ->with('success', 'Payment successful! Your package is now active.');
            }

            return $this->redirectAfterPayU($subscription, false, $redirectSlug, $packageId)
                ->with('error', 'Payment failed or cancelled.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('PayU package success handling failed', ['error' => $e->getMessage()]);
            return redirect()->route('packages.index')->with('error', 'Payment processing failed.');
        }
    }

    public function handlePayUFailure(Request $request)
    {
        Log::info('PayU Package Failure Callback', $request->all());

        $subscriptionId = $request->input('udf1');
        $slug = $request->input('udf4');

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

        if (isset($subscription) && $subscription instanceof Subscription) {
            return $this->redirectAfterPayU($subscription, false, (string) $slug, (string) $subscription->package_id)
                ->with('error', 'Payment failed or cancelled.');
        }

        if ($slug) {
            return redirect()->route('packages.show', ['slug' => $slug])
                ->with('error', 'Payment failed or cancelled.');
        }

        return redirect()->route('packages.index')
            ->with('error', 'Payment failed or cancelled.');
    }

    private function redirectAfterPayU(Subscription $subscription, bool $success, string $slug, $packageId)
    {
        $context = (string) (($subscription->metadata['purchase_context'] ?? '') ?: '');

        if ($context === 'student_packages') {
            if ($success) {
                return redirect()->route('student.packages.purchase-success', ['subscriptionId' => $subscription->id]);
            }

            return redirect()->route('student.packages.show', ['id' => $packageId ?: $subscription->package_id]);
        }

        $slugResolved = $slug !== '' ? $slug : (string) (($subscription->metadata['slug'] ?? '') ?: '');
        if ($slugResolved === '') {
            $slugResolved = (string) optional($subscription->package)->slug;
        }

        return redirect()->route('packages.show', ['slug' => $slugResolved]);
    }
}

