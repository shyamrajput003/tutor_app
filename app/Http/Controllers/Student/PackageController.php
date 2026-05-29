<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDuration;
use App\Models\Subscription;
use App\Models\UserPackageAccess;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Course\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    /**
     * Display all available packages
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get active packages with new fields
        $packages = Package::active()
            ->withCount('activeSubscriptions')
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get()
            ->groupBy('package_type');
        
        // Get user's active subscriptions
        $userSubscriptions = Subscription::with('package')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'trial'])
            ->get();
        
        // Get recent purchases
        $recentPurchases = Subscription::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
        
        // Get recommended packages
        $recommendedPackages = $this->getRecommendedPackages($user);
        
        // Get stats
        $stats = [
            'active_subscriptions' => $userSubscriptions->count(),
            'total_spent' => Subscription::where('user_id', $user->id)->sum('amount_paid'),
            'tests_accessed' => UserPackageAccess::where('user_id', $user->id)
                ->where('item_type', 'test_series')
                ->count(),
            'courses_accessed' => UserPackageAccess::where('user_id', $user->id)
                ->where('item_type', 'course')
                ->count(),
        ];
        
        return view('student.packages.index', compact(
            'packages', 
            'userSubscriptions', 
            'recentPurchases', 
            'recommendedPackages',
            'stats'
        ));
    }
    
    /**
     * Display package details with durations
     */
    public function show($id)
    {
        $package = Package::withCount('activeSubscriptions')->findOrFail($id);
        
        if (!$package->is_active) {
            return redirect()->route('student.packages.index')
                ->with('error', 'This package is not available.');
        }
        
        $user = Auth::user();
        
        // Check if user already has this package
        $existingSubscription = Subscription::where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->whereIn('status', ['active', 'trial'])
            ->first();
        
        // Get included items with details
        $includedItems = $this->getIncludedItemsWithDetails($package);
        
        // Get similar packages
        $similarPackages = Package::active()
            ->where('package_type', $package->package_type)
            ->where('id', '!=', $package->id)
            ->take(3)
            ->get();
        
        // Get user's purchase eligibility
        $canPurchase = $package->canUserPurchase($user);
        
        return view('student.packages.show', compact(
            'package', 
            'existingSubscription', 
            'includedItems', 
            'similarPackages',
            'canPurchase'
        ));
    }
    
    /**
     * Show checkout page
     */
    public function checkout($id)
    {
        $package = Package::active()->findOrFail($id);
        $user = Auth::user();
        
        // Check if user can purchase
        if (!$package->canUserPurchase($user)) {
            return redirect()->route('student.packages.show', $package->id)
                ->with('error', 'You already have an active subscription for this package.');
        }
        
        // Get payment methods (you can integrate with payment gateway)
        $paymentMethods = [
            ['id' => 'razorpay', 'name' => 'Razorpay', 'icon' => 'fa-brands fa-razorpay'],
            ['id' => 'stripe', 'name' => 'Stripe', 'icon' => 'fa-brands fa-stripe'],
            ['id' => 'paypal', 'name' => 'PayPal', 'icon' => 'fa-brands fa-paypal'],
            ['id' => 'cod', 'name' => 'Cash on Delivery', 'icon' => 'fa-solid fa-money-bill'],
        ];
        
        return view('student.packages.checkout', compact('package', 'paymentMethods', 'user'));
    }
    
    /**
     * Process purchase with duration selection
     */
    public function purchase(Request $request, $id)
    {
        $package = Package::active()->findOrFail($id);
        $user = Auth::user();
        
        // Validate
        $request->validate([
            'duration_id' => 'required_if:package.has_durations,true',
            'duration_name' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'terms' => 'required|accepted',
        ]);
        
        // Check if user can purchase
        if (!$package->canUserPurchase($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active subscription for this package.'
            ], 422);
        }
        
        DB::beginTransaction();
        try {
            // Get duration details if applicable
            $durationData = null;
            $expiresAt = null;
            
            if ($package->has_durations && $request->duration_id) {
                $duration = PackageDuration::find($request->duration_id);
                if ($duration) {
                    $durationData = [
                        'id' => $duration->id,
                        'name' => $duration->name,
                        'days' => $duration->days
                    ];
                    $expiresAt = now()->addDays($duration->days);
                }
            } else {
                // Legacy expiry calculation
                $days = $package->validity_days ?? 365;
                $expiresAt = now()->addDays($days);
            }
            
            // Generate unique transaction ID
            $transactionId = 'TXN_' . strtoupper(uniqid());
            
            // Create subscription with duration
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'user_type' => 'student',
                'package_id' => $package->id,
                'package_name' => $package->name,
                'package_price' => $package->price,
                'subscription_number' => 'SUB-' . strtoupper(uniqid()),
                'billing_cycle' => $request->billing_cycle ?? 'one_time',
                'duration_id' => $request->duration_id,
                'duration_name' => $request->duration_name,
                'status' => 'active',
                'starts_at' => now(),
                'expires_at' => $expiresAt,
                'amount_paid' => $request->amount,
                'discount_amount' => $package->price - $request->amount,
                'currency' => 'INR',
                'payment_method' => $request->payment_method,
                'transaction_id' => $transactionId,
                'auto_renew' => false, // Duration-based packages don't auto-renew
                'metadata' => [
                    'purchased_at' => now()->toDateTimeString(),
                    'duration' => $durationData,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]
            ]);
            
            // Grant access to items
            if (!empty($package->included_items)) {
                foreach ($package->included_items as $itemId) {
                    UserPackageAccess::create([
                        'user_id' => $user->id,
                        'package_id' => $package->id,
                        'subscription_id' => $subscription->id,
                        'item_type' => $package->package_type,
                        'item_id' => $itemId,
                        'access_starts_at' => now(),
                        'access_expires_at' => $expiresAt,
                        'is_active' => true,
                    ]);
                }
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Package purchased successfully!',
                'data' => [
                    'subscription_id' => $subscription->id,
                    'redirect_url' => route('student.packages.purchase-success', $subscription->id)
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to process purchase: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Purchase success page
     */
    public function purchaseSuccess($subscriptionId)
    {
        $subscription = Subscription::with('package')
            ->where('user_id', Auth::id())
            ->findOrFail($subscriptionId);
        
        return view('student.packages.success', compact('subscription'));
    }
    
    /**
     * My subscriptions page
     */
    public function mySubscriptions()
    {
        $user = Auth::user();
        
        $subscriptions = Subscription::with('package')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $stats = [
            'active' => Subscription::where('user_id', $user->id)
                ->whereIn('status', ['active', 'trial'])
                ->count(),
            'expired' => Subscription::where('user_id', $user->id)
                ->where('status', 'expired')
                ->count(),
            'total_spent' => Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->sum('amount_paid'),
            'next_billing' => Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->where('auto_renew', true)
                ->min('expires_at'),
        ];
        
        return view('student.packages.my-subscriptions', compact('subscriptions', 'stats'));
    }
    
    /**
     * View single subscription
     */
    public function viewSubscription($id)
    {
        $subscription = Subscription::with(['package', 'accessItems'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        
        // Get access items with details
        $accessItems = [];
        foreach ($subscription->accessItems as $access) {
            if ($access->item_type === 'test_series') {
                $access->item_details = TestSeries::find($access->item_id);
            } elseif ($access->item_type === 'course') {
                $access->item_details = Course::find($access->item_id);
            }
            $accessItems[] = $access;
        }
        
        return view('student.packages.subscription-detail', compact('subscription', 'accessItems'));
    }
    
    /**
     * Cancel subscription
     */
    public function cancelSubscription(Request $request, $id)
    {
        $subscription = Subscription::where('user_id', Auth::id())
            ->whereIn('status', ['active', 'trial'])
            ->findOrFail($id);
        
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);
        
        try {
            $subscription->cancel($request->cancellation_reason);
            
            return response()->json([
                'success' => true,
                'message' => 'Subscription cancelled successfully.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel subscription.'
            ], 500);
        }
    }
    
    /**
     * Toggle auto-renewal
     */
    public function toggleAutoRenew($id)
    {
        $subscription = Subscription::where('user_id', Auth::id())
            ->where('status', 'active')
            ->findOrFail($id);
        
        try {
            $subscription->update([
                'auto_renew' => !$subscription->auto_renew
            ]);
            
            return response()->json([
                'success' => true,
                'message' => $subscription->auto_renew ? 'Auto-renewal enabled' : 'Auto-renewal disabled',
                'auto_renew' => $subscription->auto_renew
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update setting.'
            ], 500);
        }
    }
    
    /**
     * Get access to package items
     */
    public function myAccess()
    {
        $user = Auth::user();

        // Active/trial subscriptions only
        $subscriptions = Subscription::with([
                'package',
                'accessItems' => function ($q) use ($user) {
                    $q->active()->where('user_id', $user->id);
                }
            ])
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'trial'])
            ->latest()
            ->get();

        // Load related items in bulk to avoid N+1.
        $testIds = $subscriptions->flatMap(fn ($s) => $s->accessItems)
            ->where('item_type', 'test_series')
            ->pluck('item_id')
            ->unique()
            ->values();
        $courseIds = $subscriptions->flatMap(fn ($s) => $s->accessItems)
            ->where('item_type', 'course')
            ->pluck('item_id')
            ->unique()
            ->values();

        $testsById = TestSeries::whereIn('id', $testIds)->get()->keyBy('id');
        $coursesById = Course::whereIn('id', $courseIds)->get()->keyBy('id');

        foreach ($subscriptions as $sub) {
            foreach ($sub->accessItems as $access) {
                if ($access->item_type === 'test_series') {
                    $access->item = $testsById->get($access->item_id);
                } elseif ($access->item_type === 'course') {
                    $access->item = $coursesById->get($access->item_id);
                }
            }
        }

        return view('student.packages.my-access', compact('subscriptions'));
    }
    
    /**
     * Calculate expiry date
     */
    private function calculateExpiryDate($package, $billingCycle)
    {
        if ($package->billing_type === 'one_time') {
            $days = $package->validity_days ?? 365;
            return now()->addDays($days);
        }
        
        if ($billingCycle === 'monthly') {
            return now()->addMonth();
        } elseif ($billingCycle === 'yearly') {
            return now()->addYear();
        }
        
        return now()->addDays(30); // Default
    }
    
    /**
     * Get included items with details
     */
    private function getIncludedItemsWithDetails($package)
    {
        $items = collect();
        
        if (empty($package->included_items)) {
            return $items;
        }
        
        foreach ($package->included_items as $itemId) {
            if ($package->package_type === 'test_series') {
                $item = TestSeries::active()->find($itemId);
                if ($item) {
                    $items->push([
                        'type' => 'test_series',
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'thumbnail' => $item->thumbnail ?? asset('assets/images/default-test.jpg'),
                        'questions' => $item->total_questions,
                        'duration' => $item->duration,
                        'url' => route('student.tests.show', $item->id)
                    ]);
                }
            } elseif ($package->package_type === 'course') {
                $item = Course::active()->find($itemId);
                if ($item) {
                    $items->push([
                        'type' => 'course',
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'thumbnail' => $item->thumbnail ?? asset('assets/images/default-course.jpg'),
                        'lessons' => $item->lessons_count ?? 0,
                        'duration' => $item->duration,
                        'url' => route('student.courses.show', $item->id)
                    ]);
                }
            }
        }
        
        return $items;
    }
    
    /**
     * Get recommended packages
     */
    private function getRecommendedPackages($user)
    {
        $previousPackageIds = Subscription::where('user_id', $user->id)
            ->pluck('package_id')
            ->toArray();
        
        $recommended = Package::active()
            ->whereNotIn('id', $previousPackageIds)
            ->withCount('subscriptions')
            ->orderBy('is_popular', 'desc')
            ->orderBy('is_featured', 'desc')
            ->orderBy('subscriptions_count', 'desc')
            ->take(6)
            ->get();
        
        return $recommended;
    }
}