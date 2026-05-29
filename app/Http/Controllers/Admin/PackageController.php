<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Course\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\PackageDuration;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $packages = Package::query()
            ->filter($request->all())
            ->with(['subcategory.category'])
            ->withCount('activeSubscriptions')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // attach duration names
        foreach ($packages as $package) {

            $package->duration_names = [];

            if (!empty($package->durations)) {

                $durationIds = array_keys((array) $package->durations);

                $package->duration_names = PackageDuration::whereIn('id', $durationIds)
                    ->pluck('name')
                    ->toArray();
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.packages.table', compact('packages'))->render()
            ]);
        }

        return view('admin.packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        $package->loadCount('activeSubscriptions');
        $subscriptions = $package->subscriptions()
            ->with('user')
            ->latest()
            ->paginate(10);
            
        return view('admin.packages.show', compact('package', 'subscriptions'));
    }

    public function destroy(Package $package)
    {
        try {
            // Check if package has active subscriptions
            if ($package->activeSubscriptions()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete package with active subscriptions'
                ], 422);
            }

            $package->delete();

            return response()->json([
                'success' => true,
                'message' => 'Package deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete package: ' . $e->getMessage()
            ], 500);
        }
    }

    public function toggleStatus(Package $package)
    {
        try {
            $package->update([
                'is_active' => !$package->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Package status updated!',
                'data' => [
                    'is_active' => $package->is_active
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status'
            ], 500);
        }
    }

    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:packages,id',
            'action' => 'required|in:delete,activate,inactivate'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            switch ($request->action) {
                case 'delete':
                    $packages = Package::whereIn('id', $request->ids)->get();
                    foreach ($packages as $package) {
                        if ($package->activeSubscriptions()->count() > 0) {
                            throw new \Exception("Package '{$package->name}' has active subscriptions");
                        }
                    }
                    Package::whereIn('id', $request->ids)->delete();
                    $message = 'Packages deleted successfully!';
                    break;
                    
                case 'activate':
                    Package::whereIn('id', $request->ids)->update(['is_active' => true]);
                    $message = 'Packages activated successfully!';
                    break;
                    
                case 'inactivate':
                    Package::whereIn('id', $request->ids)->update(['is_active' => false]);
                    $message = 'Packages inactivated successfully!';
                    break;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getItems(Request $request)
    {
        $type = $request->get('type');
        $subcategoryId = $request->get('subcategory_id');
        
        if ($type === 'test_series') {
            $query = TestSeries::query()
                ->where('status', true)
                ->where('is_paid', true);
            
            if ($subcategoryId) {
                $query->where('subcategory_id', $subcategoryId);
            }
            
            $items = $query->orderBy('title')->get(['id', 'title as name', 'subcategory_id']);
            
            foreach ($items as $item) {
                if ($item->subcategory_id) {
                    $subcategory = TestSubcategory::find($item->subcategory_id);
                    $item->subcategory_name = $subcategory ? $subcategory->name : '';
                }
            }
            
        } elseif ($type === 'course') {
            $items = Course::where('status', true)
                ->orderBy('title')
                ->get(['id', 'title as name']);
        } else {
            $items = [];
        }
        
        return response()->json([
            'success' => true,
            'items' => $items
        ]);
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->when($filters['package_type'] ?? null, function ($q, $type) {
                $q->where('package_type', $type);
            })
            ->when($filters['billing_type'] ?? null, function ($q, $type) {
                $q->where('billing_type', $type);
            })
            ->when($filters['billing_cycle'] ?? null, function ($q, $cycle) {
                $q->where('billing_cycle', $cycle);
            })
            ->when($filters['status'] ?? null, function ($q, $status) {
                if ($status === 'active') {
                    $q->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->when($filters['popular'] ?? null, function ($q) {
                $q->where('is_popular', true);
            })
            ->when($filters['featured'] ?? null, function ($q) {
                $q->where('is_featured', true);
            })
            ->when($filters['min_price'] ?? null, function ($q, $price) {
                $q->where('price', '>=', $price);
            })
            ->when($filters['max_price'] ?? null, function ($q, $price) {
                $q->where('price', '<=', $price);
            });
    }

    public function create()
    {
        $testSeries = TestSeries::active()->get();
        $courses = Course::active()->get();
        $subcategories = TestSubcategory::with('category')->active()->get();
        
        return view('admin.packages.create', compact('testSeries', 'courses', 'subcategories'));
    }

    public function edit(Package $package)
    {
        $testSeries = TestSeries::active()->get();
        $courses = Course::active()->get();
        $subcategories = TestSubcategory::with('category')->active()->get();
        
        return view('admin.packages.edit', compact('package', 'testSeries', 'courses', 'subcategories'));
    }

    public function update(Request $request, Package $package)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:packages,name,' . $package->id,
            'package_type' => 'required|in:test_series,course,bundle',
            'target_type' => 'required|in:student,teacher',
            'subcategory_id' => 'required|exists:test_subcategories,id',
            'durations_data' => 'required|json',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'included_items' => 'required|array',
            'included_items.*' => 'integer',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Parse durations data
            $durationsData = json_decode($request->durations_data, true);
            
            // Calculate base price from durations
            $prices = array_column($durationsData, 'discount_price') ?: array_column($durationsData, 'actual_price');
            $basePrice = !empty($prices) ? min($prices) : 0;
            
            $package->update([
                'name' => $request->name,
                'package_type' => $request->package_type,
                'target_type' => $request->target_type,
                'subcategory_id' => $request->subcategory_id,
                'description' => $request->description,
                'price' => $basePrice,
                'durations' => $durationsData,
                'features' => $request->features,
                'included_items' => $request->included_items,
                'is_active' => $request->boolean('is_active', true),
                'is_popular' => $request->boolean('is_popular', false),
                'is_featured' => $request->boolean('is_featured', false),
                'sort_order' => $request->sort_order ?? 0,
                'metadata' => array_merge($package->metadata ?? [], [
                    'updated_by' => auth()->id(),
                    'updated_at' => now()->toDateTimeString()
                ])
            ]);

            return redirect()->route('admin.packages.index')
                ->with('success', 'Package updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update package: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function getDurations(Request $request)
    {
        $type = $request->get('type');
        $durations = PackageDuration::where('type', $type)
            ->where('is_active', true)
            ->orderBy('months')
            ->get()
            ->map(function($duration) {
                return [
                    'id' => $duration->id,
                    'name' => $duration->name,
                    'months' => $duration->months,
                    'days' => $duration->days,
                    'actual_price' => (float) $duration->actual_price,
                    'discount_price' => $duration->discount_price ? (float) $duration->discount_price : null,
                    'discount_percentage' => $duration->discount_percentage,
                    'final_price' => (float) $duration->final_price
                ];
            });
        
        return response()->json([
            'success' => true,
            'durations' => $durations
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:packages',
            'package_type' => 'required|in:test_series,course,bundle',
            'target_type' => 'required|in:student,teacher',
            'subcategory_id' => 'required|exists:test_subcategories,id',
            'durations_data' => 'required|json',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'included_items' => 'required|array',
            'included_items.*' => 'integer',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Parse durations data
            $durationsData = json_decode($request->durations_data, true);
            
            // Calculate price range
            $prices = array_column($durationsData, 'discount_price');
            $minPrice = !empty($prices) ? min($prices) : 0;
            
            $package = Package::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'package_type' => $request->package_type,
                'target_type' => $request->target_type,
                'subcategory_id' => $request->subcategory_id,
                'description' => $request->description,
                'price' => $minPrice,
                'durations' => $durationsData,
                'features' => $request->features ?? [],
                'included_items' => $request->included_items,
                'is_active' => $request->boolean('is_active', true),
                'is_popular' => $request->boolean('is_popular', false),
                'is_featured' => $request->boolean('is_featured', false),
                'sort_order' => $request->sort_order ?? 0,
                'metadata' => [
                    'created_by' => auth()->id(),
                    'created_at' => now()->toDateTimeString()
                ]
            ]);

            DB::commit();

            return redirect()->route('admin.packages.index')
                ->with('success', 'Package created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create package: ' . $e->getMessage())
                ->withInput();
        }
    }
}