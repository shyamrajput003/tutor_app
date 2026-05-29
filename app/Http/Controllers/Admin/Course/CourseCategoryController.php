<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CourseCategoryController extends Controller
{
    // List all categories
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $categories = CourseCategory::withCount(['courses', 'subcategories'])
            ->filter([
                'search' => $request->get('search'),
                'status' => $request->get('status')
            ])
            ->when($request->get('sort_by') == 'latest', function($q) {
                return $q->latest();
            })
            ->when($request->get('sort_by') == 'name', function($q) {
                return $q->orderBy('name');
            })
            ->when(!$request->get('sort_by') || $request->get('sort_by') == 'sort_order', function($q) {
                return $q->orderBy('sort_order');
            })
            ->paginate($perPage)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.courses.categories.table', compact('categories'))->render()
            ]);
        }

        return view('admin.courses.categories.index', compact('categories'));
    }

    // Store new category
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:course_categories,name',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $data = $request->except(['image']);

            // Handle image upload to custom path (SIMPLE METHOD)
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = 'category_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                
                // Define the upload path
                $uploadPath = public_path('uploads/course/category');
                
                // Create directory if not exists
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                // Simply move the file (NO RESIZE)
                $image->move($uploadPath, $imageName);
                
                $data['image'] = 'uploads/course/category/' . $imageName;
            }

            // Set slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Create category
            $category = CourseCategory::create($data);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully!',
                'data' => $category
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Category Store Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create category. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // Update category
    public function update(Request $request, CourseCategory $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:course_categories,name,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $data = $request->except(['image', '_method']);

            // Handle image upload (SIMPLE METHOD)
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image && file_exists(public_path($category->image))) {
                    unlink(public_path($category->image));
                }
                
                $image = $request->file('image');
                $imageName = 'category_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                
                // Define the upload path
                $uploadPath = public_path('uploads/course/category');
                
                // Create directory if not exists
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                // Simply move the file (NO RESIZE)
                $image->move($uploadPath, $imageName);
                
                $data['image'] = 'uploads/course/category/' . $imageName;
            }

            // Set slug if name changed
            if ($category->name !== $data['name']) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Update category
            $category->update($data);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully!',
                'data' => $category
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Category Update Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update category. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // Show category details
    public function show(CourseCategory $category)
    {
        $category->load(['courses', 'subcategories']);
        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    // Delete category
    public function destroy(CourseCategory $category)
    {
        DB::beginTransaction();
        try {
            // Force delete all related subcategories
            foreach ($category->subcategories as $subcategory) {
                $subcategory->forceDelete();
            }

            // Force delete all related courses (if any)
            foreach ($category->courses as $course) {
                $course->forceDelete();
            }

            // Delete image if exists
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }
            
            // Force delete category
            $category->forceDelete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Category and all related data permanently deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Category Delete Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete category. Please try again.'
            ], 500);
        }
    }

    // Toggle category status
    public function toggleStatus(CourseCategory $category)
    {
        try {
            $category->update([
                'status' => !$category->status
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Category status updated successfully!',
                'data' => [
                    'status' => $category->status,
                    'status_badge' => $category->status_badge
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. Please try again.'
            ], 500);
        }
    }

    // Bulk actions
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:course_categories,id',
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
                    // Check if any category has courses
                    $categoriesWithCourses = CourseCategory::whereIn('id', $request->ids)
                        ->has('courses')
                        ->count();
                    
                    if ($categoriesWithCourses > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Some categories have associated courses and cannot be deleted.'
                        ], 422);
                    }
                    
                    // Delete images before deleting categories
                    $categories = CourseCategory::whereIn('id', $request->ids)->get();
                    foreach ($categories as $cat) {
                        if ($cat->image && file_exists(public_path($cat->image))) {
                            unlink(public_path($cat->image));
                        }
                    }
                    
                    CourseCategory::whereIn('id', $request->ids)->delete();
                    $message = 'Categories deleted successfully!';
                    break;
                    
                case 'activate':
                    CourseCategory::whereIn('id', $request->ids)->update(['status' => true]);
                    $message = 'Categories activated successfully!';
                    break;
                    
                case 'inactivate':
                    CourseCategory::whereIn('id', $request->ids)->update(['status' => false]);
                    $message = 'Categories inactivated successfully!';
                    break;
            }

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bulk Action Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to perform bulk action. Please try again.'
            ], 500);
        }
    }
}