<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageDuration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PackageDurationController extends Controller
{
    /**
     * Display a listing of durations
     */
    public function index(Request $request)
    {
        $query = PackageDuration::query();
        
        // Filter by type
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }
        
        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $durations = $query->orderBy('type')
            ->orderBy('months')
            ->paginate(10)
            ->withQueryString();
        
        return view('admin.package-durations.index', compact('durations'));
    }

    /**
     * Show form for creating new duration
     */
    public function create()
    {
        return view('admin.package-durations.create');
    }

    /**
     * Store a newly created duration
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:test_series,teacher',
            'months' => 'required|integer|min:1|max:60',
            'days' => 'nullable|integer|min:1',
            'actual_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:actual_price',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Auto-calculate days if not provided
            $days = $request->days ?? ($request->months * 30);
            
            // Generate unique slug
            $baseSlug = Str::slug($request->name . '-' . $request->type);
            $slug = $baseSlug;
            $counter = 1;
            
            while (PackageDuration::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            PackageDuration::create([
                'name' => $request->name,
                'slug' => $slug,
                'type' => $request->type,
                'months' => $request->months,
                'days' => $days,
                'actual_price' => $request->actual_price,
                'discount_price' => $request->discount_price,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0
            ]);

            return redirect()->route('admin.package-durations.index')
                ->with('success', 'Duration created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create duration: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show form for editing duration
     */
    public function edit(PackageDuration $packageDuration)
    {
        return view('admin.package-durations.edit', compact('packageDuration'));
    }

    /**
     * Update the specified duration
     */
    public function update(Request $request, PackageDuration $packageDuration)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:test_series,teacher',
            'months' => 'required|integer|min:1|max:60',
            'days' => 'nullable|integer|min:1',
            'actual_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:actual_price',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $days = $request->days ?? ($request->months * 30);
            
            // Update slug only if name changed
            if ($packageDuration->name != $request->name) {
                $baseSlug = Str::slug($request->name . '-' . $request->type);
                $slug = $baseSlug;
                $counter = 1;
                
                while (PackageDuration::where('slug', $slug)
                    ->where('id', '!=', $packageDuration->id)
                    ->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $packageDuration->slug = $slug;
            }
            
            $packageDuration->update([
                'name' => $request->name,
                'type' => $request->type,
                'months' => $request->months,
                'days' => $days,
                'actual_price' => $request->actual_price,
                'discount_price' => $request->discount_price,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0
            ]);

            return redirect()->route('admin.package-durations.index')
                ->with('success', 'Duration updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update duration: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete the specified duration
     */
    public function destroy(PackageDuration $packageDuration)
    {
        try {
            // Check if this duration is being used in any package
            $packagesUsing = \App\Models\Package::whereJsonContains('durations->' . $packageDuration->id, 'id')
                ->count();
            
            if ($packagesUsing > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete: This duration is used in {$packagesUsing} package(s)"
                ], 422);
            }
            
            $packageDuration->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Duration deleted successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete duration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle duration status
     */
    public function toggleStatus(PackageDuration $packageDuration)
    {
        try {
            $packageDuration->update([
                'is_active' => !$packageDuration->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'is_active' => $packageDuration->is_active
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status'
            ], 500);
        }
    }

    /**
     * Bulk action on durations
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:package_durations,id',
            'action' => 'required|in:delete,activate,inactivate'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            switch ($request->action) {
                case 'delete':
                    // Check if any duration is in use
                    $inUse = [];
                    foreach ($request->ids as $id) {
                        $count = \App\Models\Package::whereJsonContains('durations->' . $id, 'id')->count();
                        if ($count > 0) {
                            $duration = PackageDuration::find($id);
                            $inUse[] = $duration->name;
                        }
                    }
                    
                    if (!empty($inUse)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Cannot delete: Some durations are in use: ' . implode(', ', $inUse)
                        ], 422);
                    }
                    
                    PackageDuration::whereIn('id', $request->ids)->delete();
                    $message = 'Durations deleted successfully!';
                    break;
                    
                case 'activate':
                    PackageDuration::whereIn('id', $request->ids)->update(['is_active' => true]);
                    $message = 'Durations activated successfully!';
                    break;
                    
                case 'inactivate':
                    PackageDuration::whereIn('id', $request->ids)->update(['is_active' => false]);
                    $message = 'Durations inactivated successfully!';
                    break;
                    
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid action'
                    ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to perform bulk action: ' . $e->getMessage()
            ], 500);
        }
    }
}