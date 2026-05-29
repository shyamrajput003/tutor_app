<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\UserPackageAccess;
use App\Models\Subscription;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Course\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    /**
     * Display all packages with durations
     */
    public function index(Request $request)
    {
        $teacher = Auth::user();
        
        $packages = Package::active()
            ->where('target_type', 'teacher')
            ->withCount('subscriptions')
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get()
            ->groupBy('package_type');
        
        // Teacher dashboard should list packages from `packages` table only (target_type=teacher).
        // Purchased packages are tracked via subscriptions (user_type=teacher).
        $teacherPackages = Subscription::with('package')
            ->where('user_id', $teacher->id)
            ->where('user_type', 'teacher')
            ->whereIn('status', ['active', 'trial'])
            ->latest('id')
            ->get();
        
        $myActiveCount = Subscription::where('user_id', $teacher->id)
            ->where('user_type', 'teacher')
            ->whereIn('status', ['active', 'trial'])
            ->count();

        $myRevenue = (float) Subscription::where('user_id', $teacher->id)
            ->where('user_type', 'teacher')
            ->whereIn('status', ['active', 'trial', 'expired', 'cancelled'])
            ->sum('amount_paid');

        // Get stats
        $stats = [
            'total_packages' => Package::active()->where('target_type', 'teacher')->count(),
            'my_packages' => $myActiveCount,
            'total_students' => 0,
            'total_revenue' => $myRevenue,
        ];
        
        // Get content stats
        $contentStats = [
            'test_series' => TestSeries::where('role_id', $teacher->id)->count(),
            'courses' => Course::where('teacher_id', $teacher->id)->count(),
        ];
        
        return view('teacher.packages.index', compact(
            'packages', 
            'teacherPackages', 
            'stats', 
            'contentStats'
        ));
    }

    /**
     * Display package details with durations
     */
    public function show($id)
    {
        $package = Package::withCount('subscriptions')->findOrFail($id);
        $teacher = Auth::user();
        
        $target = $package->target_type;
        if (!$package->is_active || $target !== 'teacher') {
            return redirect()->route('teacher.packages.index')
                ->with('error', 'This package is not available for teachers.');
        }
        
        // Teacher packages are tracked via subscriptions (not teacher_packages table).
        $existingPackage = Subscription::where('user_id', $teacher->id)
            ->where('user_type', 'teacher')
            ->where('package_id', $package->id)
            ->whereIn('status', ['active', 'trial'])
            ->latest('id')
            ->first();
        
        // Get included items with details
        $includedItems = $this->getIncludedItemsWithDetails($package);
        
        // Get similar packages
        $similarPackages = Package::active()
            ->where('target_type', 'teacher')
            ->where('package_type', $package->package_type)
            ->where('id', '!=', $package->id)
            ->take(3)
            ->get();
        
        // Eligibility: only one active/trial at a time for this package.
        $canPurchase = $existingPackage ? false : true;
        
        // Get package benefits for teacher
        $benefits = $this->getTeacherBenefits($package);
        
        return view('teacher.packages.show', compact(
            'package', 
            'existingPackage', 
            'includedItems', 
            'similarPackages',
            'canPurchase',
            'benefits'
        ));
    }

    /**
     * Purchase package with duration selection
     */
    public function purchase(Request $request, $id)
    {
        // Teacher packages are purchased via PayU create-order flow.
        // This endpoint is kept for backward compatibility only.
        return response()->json([
            'success' => false,
            'message' => 'Please use PayU payment to purchase this package.',
        ], 410);
    }

    /**
     * Purchase success page (supports legacy links).
     */
    public function purchaseSuccess($id)
    {
        $subscription = Subscription::with('package')
            ->where('user_id', Auth::id())
            ->where('user_type', 'teacher')
            ->findOrFail($id);

        return view('teacher.packages.success', compact('subscription'));
    }

    /**
     * My purchased packages with durations
     */
    public function myPackages(Request $request)
    {
        $teacher = Auth::user();

        // Teacher purchases are stored in subscriptions (PayU + other gateways).
        $query = Subscription::with('package')
            ->where('user_id', $teacher->id)
            ->where('user_type', 'teacher');
        
        // Filters
        if ($request->filled('search')) {
            $query->where('package_name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('billing_cycle')) {
            $query->where('billing_cycle', $request->billing_cycle);
        }
        
        $packages = $query->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();
        
        // Add days remaining (helper for blade)
        foreach ($packages as $package) {
            $package->days_remaining = $package->expires_at ? now()->diffInDays($package->expires_at, false) : null;
        }
        
        $stats = [
            'active' => Subscription::where('user_id', $teacher->id)
                ->where('user_type', 'teacher')
                ->where('status', 'active')
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })
                ->count(),
            'expired' => Subscription::where('user_id', $teacher->id)
                ->where('user_type', 'teacher')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now())
                ->count(),
            'total_spent' => (float) Subscription::where('user_id', $teacher->id)
                ->where('user_type', 'teacher')
                ->whereIn('status', ['active', 'trial', 'cancelled', 'expired'])
                ->sum('amount_paid'),
        ];
        
        return view('teacher.packages.my-packages', compact('packages', 'stats'));
    }

    /**
     * View single package with duration details
     */
    public function viewPackage($id)
    {
        $subscription = Subscription::with('package')
            ->where('user_id', Auth::id())
            ->where('user_type', 'teacher')
            ->findOrFail($id);
        
        // Get access items
        $accessItems = UserPackageAccess::where('user_id', Auth::id())
            ->where('package_id', $subscription->package_id)
            ->get();
        
        foreach ($accessItems as $access) {
            if ($access->item_type === 'test_series') {
                $access->item_details = TestSeries::find($access->item_id);
            } elseif ($access->item_type === 'course') {
                $access->item_details = Course::find($access->item_id);
            }
        }
        
        // Calculate usage percentage
        $usagePercentage = 0;
        if ($subscription->expires_at && $subscription->starts_at) {
            $totalDays = $subscription->starts_at->diffInDays($subscription->expires_at);
            $usedDays = $subscription->starts_at->diffInDays(now());
            $usagePercentage = $totalDays > 0 ? min(100, round(($usedDays / $totalDays) * 100)) : 0;
        }
        
        return view('teacher.packages.view', [
            'subscription' => $subscription,
            'accessItems' => $accessItems,
            'usagePercentage' => $usagePercentage,
        ]);
    }

    /**
     * Helper Methods
     */
    
    private function canTeacherPurchase($teacher, $package)
    {
        return !Subscription::where('user_id', $teacher->id)
            ->where('user_type', 'teacher')
            ->where('package_id', $package->id)
            ->whereIn('status', ['active', 'trial'])
            ->exists();
    }

    private function getIncludedItemsWithDetails($package)
    {
        $items = [];
        
        if (empty($package->included_items)) {
            return $items;
        }
        
        foreach ($package->included_items as $itemId) {
            if ($package->package_type === 'test_series') {
                $item = TestSeries::find($itemId);
                if ($item) {
                    $items[] = [
                        'type' => 'test_series',
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'questions' => $item->total_questions,
                        'url' => route('teacher.test-series.show', $item->id)
                    ];
                }
            } elseif ($package->package_type === 'course') {
                $item = Course::find($itemId);
                if ($item) {
                    $items[] = [
                        'type' => 'course',
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'lessons' => $item->lessons_count ?? 0,
                        'url' => route('teacher.courses.show', $item->id)
                    ];
                }
            }
        }
        
        return $items;
    }

    private function getTeacherBenefits($package)
    {
        $benefits = [
            'Create unlimited test series',
            'Add unlimited questions',
            'Get detailed student analytics',
            'Priority support',
            'Access to premium features',
            'Monetize your content',
        ];
        
        if ($package->package_type === 'bundle') {
            $benefits[] = 'Advanced analytics dashboard';
            $benefits[] = 'White-label solutions';
            $benefits[] = 'Dedicated account manager';
        }
        
        return $benefits;
    }

    // Access granting is handled by Subscription::grantAccess() after payment success.
}