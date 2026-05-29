<?php

namespace App\Http\Controllers\Admin\Test_Series;

use App\Http\Controllers\Controller;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TestSubcategoryController extends Controller
{
    public function index(Request $request)
    {
        $categoryType = resolve_category_type_from_request($request);
        $categoryTypeLabel = category_type_label($categoryType);
        $panel = str_starts_with($request->route()?->getName() ?? '', 'teacher.') ? 'teacher' : 'admin';
        $routes = category_routes_for_type($categoryType, $panel);
        $routePrefix = $routes['routePrefix'];
        $subRoutePrefix = $routes['subRoutePrefix'];
        $subcategoriesView = $panel . '.test-series.subcategories';
        $perPage = $request->get('per_page', 10);

        $subcategories = TestSubcategory::with('category')
            ->filter([
                'search' => $request->get('search'),
                'category_id' => $request->get('category_id'),
                'status' => $request->get('status'),
                'date_from' => $request->get('date_from'),
                'date_to' => $request->get('date_to'),
                'trashed' => $request->get('trashed'),
                'category_type' => $categoryType,
            ])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = categories_for_type($categoryType);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view($subcategoriesView . '.table', compact(
                    'subcategories', 'categories', 'categoryType', 'categoryTypeLabel', 'routePrefix', 'subRoutePrefix'
                ))->render(),
            ]);
        }

        return view($subcategoriesView . '.index', compact(
            'subcategories', 'categories', 'categoryType', 'categoryTypeLabel', 'routePrefix', 'subRoutePrefix'
        ));
    }

    public function store(Request $request): JsonResponse
    {
        $type = resolve_category_type_from_request($request);

        $validator = Validator::make($request->all(), [
            'category_id' => [
                'required',
                Rule::exists('test_categories', 'id')->where(fn ($q) => $q->where('type', $type)),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $subcategory = TestSubcategory::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'description' => $request->description,
                'status' => (bool) $request->status
            ]);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Subcategory created successfully!',
                'data' => $subcategory
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create subcategory. Please try again.'
            ], 500);
        }
    }

    public function show(TestSubcategory $subcategory): JsonResponse
    {
        $subcategory->load('category');
        return response()->json([
            'success' => true,
            'data' => $subcategory
        ]);
    }

    public function update(Request $request, TestSubcategory $subcategory): JsonResponse
    {
        $type = resolve_category_type_from_request($request);

        $validator = Validator::make($request->all(), [
            'category_id' => [
                'required',
                Rule::exists('test_categories', 'id')->where(fn ($q) => $q->where('type', $type)),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $subcategory->update([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'description' => $request->description,
                'status' => (bool) $request->status
            ]);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Subcategory updated successfully!',
                'data' => $subcategory
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update subcategory. Please try again.'
            ], 500);
        }
    }

    public function destroy(TestSubcategory $subcategory): JsonResponse
    {
        DB::beginTransaction();
        try {
            // Force delete all related courses
            foreach ($subcategory->courses as $course) {
                $course->forceDelete();
            }

            // Force delete all related test series
            foreach ($subcategory->testSeries as $testSeries) {
                $testSeries->forceDelete();
            }

            // Force delete the subcategory
            $subcategory->forceDelete();

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Subcategory and all related data permanently deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete subcategory. Please try again.'
            ], 500);
        }
    }

    public function forceDelete($id): JsonResponse
    {
        try {
            $subcategory = TestSubcategory::withTrashed()->findOrFail($id);
            $subcategory->forceDelete();
            
            return response()->json([
                'success' => true,
                'message' => 'Subcategory permanently deleted!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete subcategory. Please try again.'
            ], 500);
        }
    }

    public function restore($id): JsonResponse
    {
        try {
            $subcategory = TestSubcategory::withTrashed()->findOrFail($id);
            $subcategory->restore();
            
            return response()->json([
                'success' => true,
                'message' => 'Subcategory restored successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore subcategory. Please try again.'
            ], 500);
        }
    }

    public function toggleStatus(TestSubcategory $subcategory): JsonResponse
    {
        try {
            $subcategory->update([
                'status' => !$subcategory->status
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'data' => [
                    'status' => $subcategory->status,
                    'status_badge' => $subcategory->status_badge
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. Please try again.'
            ], 500);
        }
    }

    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:test_subcategories,id',
            'action' => 'required|in:delete,restore,force_delete,activate,inactivate'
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
                    TestSubcategory::whereIn('id', $request->ids)->delete();
                    $message = 'Subcategories deleted successfully!';
                    break;
                    
                case 'restore':
                    TestSubcategory::withTrashed()->whereIn('id', $request->ids)->restore();
                    $message = 'Subcategories restored successfully!';
                    break;
                    
                case 'force_delete':
                    TestSubcategory::withTrashed()->whereIn('id', $request->ids)->forceDelete();
                    $message = 'Subcategories permanently deleted!';
                    break;
                    
                case 'activate':
                    TestSubcategory::whereIn('id', $request->ids)->update(['status' => true]);
                    $message = 'Subcategories activated successfully!';
                    break;
                    
                case 'inactivate':
                    TestSubcategory::whereIn('id', $request->ids)->update(['status' => false]);
                    $message = 'Subcategories inactivated successfully!';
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
                'message' => 'Failed to perform bulk action. Please try again.'
            ], 500);
        }
    }
}