<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDuration;
use App\Models\Admin\Test_Series\TestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    /**
     * Display all packages
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        
        $packages = Package::with(['subcategory.category'])
            ->where('is_active', true)
            ->where('target_type', 'student') // Only student packages
            ->filter($request->all())
            ->withCount('activeSubscriptions')
            ->orderBy('is_popular', 'desc')
            ->orderBy('sort_order')
            ->orderBy('price')
            ->paginate($perPage)
            ->withQueryString();

        $categories = categories_for_type(TestCategory::TYPE_TEST_SERIES);
        
        $stats = [
            'total' => Package::where('is_active', true)->where('target_type', 'student')->count(),
            'test_series' => Package::where('is_active', true)->where('target_type', 'student')->where('package_type', 'test_series')->count(),
            'courses' => Package::where('is_active', true)->where('target_type', 'student')->where('package_type', 'course')->count(),
            'bundles' => Package::where('is_active', true)->where('target_type', 'student')->where('package_type', 'bundle')->count(),
        ];

        $popularPackages = Package::where('is_active', true)
            ->where('target_type', 'student')
            ->where('is_popular', true)
            ->withCount('activeSubscriptions')
            ->orderBy('active_subscriptions_count', 'desc')
            ->limit(4)
            ->get();

        return view('frontend.packages.index', [
            'title' => 'Packages | TutorWale',
            'seo' => [
                'title' => 'Buy Best Learning Packages | TutorWale',
                'description' => 'Choose from our comprehensive learning packages including test series, courses and bundles. Get access to premium content at best prices.',
                'canonical' => url('/packages'),
            ],
            'packages' => $packages,
            'categories' => $categories,
            'stats' => $stats,
            'popularPackages' => $popularPackages,
            'filters' => $request->all()
        ]);
    }

    /**
     * Display package details
     */
    public function show($slug)
    {
        $package = Package::with(['subcategory.category'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->where('target_type', 'student')
            ->withCount('activeSubscriptions')
            ->firstOrFail();

        // Get included items with details
        $includedItems = $this->getIncludedItemsWithDetails($package);

        // Get similar packages
        $similarPackages = Package::where('is_active', true)
            ->where('target_type', 'student')
            ->where('package_type', $package->package_type)
            ->where('id', '!=', $package->id)
            ->withCount('activeSubscriptions')
            ->inRandomOrder()
            ->limit(4)
            ->get();

        // Check if user is already enrolled (for logged in users)
        $isEnrolled = false;
        $existingSubscription = null;
        if (Auth::check()) {
            $existingSubscription = \App\Models\Subscription::where('user_id', Auth::id())
                ->where('package_id', $package->id)
                ->whereIn('status', ['active', 'trial'])
                ->first();
            $isEnrolled = !is_null($existingSubscription);
        }

        // Get durations list with prices
        $durations = [];
        if ($package->has_durations) {
            $durations = $package->durations_list;
        }

        // Calculate savings
        $maxSaving = 0;
        if ($package->has_durations) {
            foreach ($durations as $duration) {
                $saving = $duration->pivot_actual_price - $duration->pivot_discount_price;
                if ($saving > $maxSaving) {
                    $maxSaving = $saving;
                }
            }
        }

        $seoTitle = $package->meta_title ?: ($package->name . ' | TutorWale Packages');
        $seoDescription = $package->meta_description ?: Str::limit(strip_tags($package->description), 160);

        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $package->name,
            'description' => strip_tags($package->description),
            'image' => asset('assets/images/package-default.jpg'),
            'brand' => [
                '@type' => 'Brand',
                'name' => 'TutorWale'
            ],
            'offers' => [
                '@type' => 'AggregateOffer',
                'lowPrice' => $package->min_price,
                'highPrice' => $package->max_price,
                'priceCurrency' => 'INR',
                'offerCount' => $package->has_durations ? count($durations) : 1,
                'availability' => 'https://schema.org/InStock',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.5',
                'reviewCount' => $package->active_subscriptions_count
            ]
        ];

        return view('frontend.packages.show', [
            'title' => $package->name . ' | TutorWale Packages',
            'seo' => [
                'title' => $seoTitle,
                'description' => $seoDescription,
                'canonical' => route('packages.show', $package->slug),
            ],
            'structuredData' => $structuredData,
            'package' => $package,
            'includedItems' => $includedItems,
            'similarPackages' => $similarPackages,
            'isEnrolled' => $isEnrolled,
            'existingSubscription' => $existingSubscription,
            'durations' => $durations,
            'maxSaving' => $maxSaving
        ]);
    }

    /**
     * Checkout page for package purchase
     */
    public function checkout($slug)
    {
        $package = Package::where('slug', $slug)
            ->where('is_active', true)
            ->where('target_type', 'student')
            ->firstOrFail();

        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to purchase this package.');
        }

        // Check if already purchased
        $existingSubscription = \App\Models\Subscription::where('user_id', Auth::id())
            ->where('package_id', $package->id)
            ->whereIn('status', ['active', 'trial'])
            ->first();

        if ($existingSubscription) {
            return redirect()->route('packages.show', $package->slug)
                ->with('info', 'You already have this package.');
        }

        $durationId = request('duration');
        $selectedDuration = null;

        if ($durationId && $package->has_durations) {
            $durations = $package->durations_list;
            foreach ($durations as $duration) {
                if ($duration->id == $durationId) {
                    $selectedDuration = $duration;
                    break;
                }
            }
        }

        return view('frontend.packages.checkout', compact('package', 'selectedDuration'));
    }

    /**
     * Process package purchase
     */
    public function purchase(Request $request, $slug)
    {
        $package = Package::where('slug', $slug)
            ->where('is_active', true)
            ->where('target_type', 'student')
            ->firstOrFail();

        $request->validate([
            'duration_id' => 'required_if:package.has_durations,true',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to continue'
            ], 401);
        }

        // Use global DB facade to avoid namespace/import edge cases.
        \DB::beginTransaction();
        try {
            // Get duration details
            $expiresAt = null;
            $durationName = null;

            if ($request->duration_id && $package->has_durations) {
                $duration = PackageDuration::find($request->duration_id);
                if ($duration) {
                    $expiresAt = now()->addDays($duration->days);
                    $durationName = $duration->name;
                }
            } else {
                $days = $package->validity_days ?? 365;
                $expiresAt = now()->addDays($days);
            }

            // Create subscription
            $subscription = \App\Models\Subscription::create([
                'user_id' => Auth::id(),
                'user_type' => 'student',
                'package_id' => $package->id,
                'package_name' => $package->name,
                'package_price' => $package->price,
                'subscription_number' => 'SUB-' . strtoupper(uniqid()),
                'billing_cycle' => 'one_time',
                'duration_id' => $request->duration_id,
                'duration_name' => $durationName,
                'status' => 'active',
                'starts_at' => now(),
                'expires_at' => $expiresAt,
                'amount_paid' => $request->amount,
                'currency' => 'INR',
                'payment_method' => $request->payment_method,
                'transaction_id' => 'TXN_' . strtoupper(uniqid()),
                'metadata' => [
                    'purchased_at' => now()->toDateTimeString(),
                    'ip_address' => $request->ip(),
                ]
            ]);
            // Access is granted by Subscription model hook (created) for active/trial.

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Package purchased successfully!',
                'data' => [
                    'subscription_id' => $subscription->id,
                    'redirect_url' => route('packages.purchase-success', $subscription->id)
                ]
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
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
        $subscription = \App\Models\Subscription::with('package')
            ->where('user_id', Auth::id())
            ->findOrFail($subscriptionId);

        return view('frontend.packages.success', compact('subscription'));
    }

    /**
     * Get included items with details
     */
    private function getIncludedItemsWithDetails($package)
    {
        $items = [];

        if (empty($package->included_items)) {
            return $items;
        }

        foreach ($package->included_items as $itemId) {
            if ($package->package_type === 'test_series') {
                $item = \App\Models\Admin\Test_Series\TestSeries::active()->find($itemId);
                if ($item) {
                    $items[] = [
                        'type' => 'test_series',
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'thumbnail' => $item->thumbnail_url ?? asset('assets/images/default-test.jpg'),
                        'questions' => $item->total_questions,
                        'duration' => $item->duration,
                        'url' => route('test-series.show', $item->slug)
                    ];
                }
            } elseif ($package->package_type === 'course') {
                $item = \App\Models\Admin\Course\Course::active()->find($itemId);
                if ($item) {
                    $items[] = [
                        'type' => 'course',
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'thumbnail' => $item->thumbnail_url ?? asset('assets/images/default-course.jpg'),
                        'lessons' => $item->lessons_count ?? 0,
                        'duration' => $item->duration,
                        'url' => route('courses.show', $item->slug)
                    ];
                }
            }
        }

        return $items;
    }
}