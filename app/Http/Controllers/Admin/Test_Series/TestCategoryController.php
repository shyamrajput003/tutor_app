<?php

namespace App\Http\Controllers\Admin\Test_Series;

use App\Http\Controllers\Controller;
use App\Models\Admin\Test_Series\TestCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TestCategoryController extends Controller
{
    public function index(Request $request)
    {
        $meta = $this->categoryMeta($request);
        $perPage = $request->get('per_page', 10);

        $categories = TestCategory::filter([
            'search' => $request->get('search'),
            'status' => $request->get('status'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'trashed' => $request->get('trashed'),
            'type' => $meta['categoryType'],
        ])
            ->latest()
            ->paginate($perPage);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view($meta['categoriesView'] . '.table', array_merge($meta, compact('categories')))->render(),
                'pagination' => (string) $categories->links(),
            ]);
        }

        return view($meta['categoriesView'] . '.index', array_merge($meta, compact('categories')));
    }

    public function store(Request $request): JsonResponse
    {
        $type = resolve_category_type_from_request($request);

        $validator = Validator::make($request->all(), [
            'type' => ['required', Rule::in([TestCategory::TYPE_TEST_SERIES, TestCategory::TYPE_COURSES])],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('test_categories', 'name')->where(fn ($q) => $q->where('type', $type)),
            ],
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $data = [
                'name' => $request->name,
                'type' => category_type_normalize($request->type),
                'description' => $request->description,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/categories'), $imageName);
                $data['image'] = $imageName;
            }

            $category = TestCategory::create($data);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Category created successfully!',
                'data' => $category,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Failed to create category. Please try again.'], 500);
        }
    }

    public function show(TestCategory $category): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $category]);
    }

    public function update(Request $request, TestCategory $category): JsonResponse
    {
        $type = category_type_normalize($request->input('type', $category->type ?? resolve_category_type_from_request($request)));

        $validator = Validator::make($request->all(), [
            'type' => ['required', Rule::in([TestCategory::TYPE_TEST_SERIES, TestCategory::TYPE_COURSES])],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('test_categories', 'name')->where(fn ($q) => $q->where('type', $type))->ignore($category->id),
            ],
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $data = [
                'name' => $request->name,
                'type' => $type,
                'description' => $request->description,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                if ($category->image && file_exists(public_path('uploads/categories/' . $category->image))) {
                    unlink(public_path('uploads/categories/' . $category->image));
                }

                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/categories'), $imageName);
                $data['image'] = $imageName;
            }

            $category->update($data);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully!',
                'data' => $category,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Failed to update category. Please try again.'], 500);
        }
    }

    public function destroy(TestCategory $category): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($category->image && file_exists(public_path('uploads/categories/' . $category->image))) {
                unlink(public_path('uploads/categories/' . $category->image));
            }

            foreach ($category->subcategories as $subcategory) {
                $subcategory->forceDelete();
            }
            foreach ($category->courses as $course) {
                $course->forceDelete();
            }
            foreach ($category->testSeries as $testSeries) {
                $testSeries->forceDelete();
            }

            $category->forceDelete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Category and all related data permanently deleted successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Failed to delete category. Please try again.'], 500);
        }
    }

    public function forceDelete($id): JsonResponse
    {
        try {
            $category = TestCategory::withTrashed()->findOrFail($id);

            if ($category->image && file_exists(public_path('uploads/categories/' . $category->image))) {
                unlink(public_path('uploads/categories/' . $category->image));
            }

            $category->forceDelete();

            return response()->json(['success' => true, 'message' => 'Category permanently deleted!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete category. Please try again.'], 500);
        }
    }

    public function restore($id): JsonResponse
    {
        try {
            TestCategory::withTrashed()->findOrFail($id)->restore();

            return response()->json(['success' => true, 'message' => 'Category restored successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to restore category. Please try again.'], 500);
        }
    }

    public function toggleStatus(TestCategory $category): JsonResponse
    {
        try {
            $category->update(['status' => ! $category->status]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'data' => ['status' => $category->status, 'status_badge' => $category->status_badge],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update status. Please try again.'], 500);
        }
    }

    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:test_categories,id',
            'action' => 'required|in:delete,restore,force_delete,activate,inactivate',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $categories = TestCategory::withTrashed()->whereIn('id', $request->ids)->get();

            switch ($request->action) {
                case 'delete':
                    TestCategory::whereIn('id', $request->ids)->delete();
                    $message = 'Categories deleted successfully!';
                    break;
                case 'restore':
                    TestCategory::withTrashed()->whereIn('id', $request->ids)->restore();
                    $message = 'Categories restored successfully!';
                    break;
                case 'force_delete':
                    foreach ($categories as $category) {
                        if ($category->image && file_exists(public_path('uploads/categories/' . $category->image))) {
                            unlink(public_path('uploads/categories/' . $category->image));
                        }
                    }
                    TestCategory::withTrashed()->whereIn('id', $request->ids)->forceDelete();
                    $message = 'Categories permanently deleted!';
                    break;
                case 'activate':
                    TestCategory::whereIn('id', $request->ids)->update(['status' => true]);
                    $message = 'Categories activated successfully!';
                    break;
                case 'inactivate':
                    TestCategory::whereIn('id', $request->ids)->update(['status' => false]);
                    $message = 'Categories inactivated successfully!';
                    break;
                default:
                    $message = 'Action completed.';
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Failed to perform bulk action. Please try again.'], 500);
        }
    }

    protected function categoryMeta(Request $request): array
    {
        $categoryType = resolve_category_type_from_request($request);
        $panel = str_starts_with($request->route()?->getName() ?? '', 'teacher.') ? 'teacher' : 'admin';
        $routes = category_routes_for_type($categoryType, $panel);
        $viewBase = $panel === 'teacher' ? 'teacher' : 'admin';

        return [
            'categoryType' => $categoryType,
            'categoryTypeLabel' => category_type_label($categoryType),
            'routePrefix' => $routes['routePrefix'],
            'subRoutePrefix' => $routes['subRoutePrefix'],
            'categoriesView' => $viewBase . '.test-series.categories',
            'subcategoriesView' => $viewBase . '.test-series.subcategories',
        ];
    }
}
