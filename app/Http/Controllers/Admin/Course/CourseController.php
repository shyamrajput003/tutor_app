<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Course\CourseMaterial;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use App\Models\CoursePayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // List all courses
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 12);
        
        $courses = Course::with(['category', 'subcategory', 'teacher'])
            ->filter([
                'search' => $request->get('search'),
                'category_id' => $request->get('category_id'),
                'teacher_id' => $request->get('teacher_id'),
                'status' => $request->get('status'),
                'type' => $request->get('type'),
                'featured' => $request->get('featured'),
                'level' => $request->get('level')
            ])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = categories_for_type(TestCategory::TYPE_COURSES);
        $instructors = User::where('type', 'teacher')->get();

        return view('admin.courses.index', compact('courses', 'categories', 'instructors'));
    } 

    /**
     * Admin: list payments for a course (AJAX modal).
     */
    public function payments(Course $course)
    {
        $payments = CoursePayment::where('course_id', $course->id)
            ->latest('id')
            ->limit(200)
            ->get();

        $userIds = $payments->pluck('user_id')->filter()->unique()->values();
        $users = $userIds->isEmpty()
            ? collect()
            : User::whereIn('id', $userIds)->get(['id', 'name', 'email', 'phone'])->keyBy('id');

        $summary = [
            'total' => $payments->count(),
            'success' => $payments->where('status', 'success')->count(),
            'pending' => $payments->where('status', 'pending')->count(),
            'failed' => $payments->where('status', 'failed')->count(),
            'success_amount' => (float) $payments->where('status', 'success')->sum('amount'),
        ];

        return response()->json([
            'success' => true,
            'html' => view('admin.courses.payments-table', compact('course', 'payments', 'users', 'summary'))->render(),
        ]);
    }

    // Show create form
    public function create()
    {
        $categories = categories_for_type(TestCategory::TYPE_COURSES);
        $instructors = User::where('type', 'teacher')->get();
        $levels = ['beginner', 'intermediate', 'advanced', 'expert'];
        
        return view('admin.courses.create', compact('categories', 'instructors', 'levels'));
    }

    // Store new course
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:courses,title',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'category_id' => 'required|exists:test_categories,id',
            'subcategory_id' => 'nullable|exists:test_subcategories,id',
            'duration' => 'required|string|max:100',
            'is_free' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'total_lessons' => 'required|integer|min:0',
            'total_quizzes' => 'required|integer|min:0',
            'video_preview_url' => 'nullable|url|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Prepare course data
            $data = $request->except(['thumbnail', 'cover_image', 'materials', '_token']);
            
            // Set default values
            $data['role_id'] = auth()->id() ?? 1;
            $data['is_public'] = true;
            $data['slug'] = Str::slug($data['title']);
            $data['total_students'] = 0;
            $data['rating'] = 0;
            $data['total_reviews'] = 0;
            
            // Convert boolean values
            $data['is_free'] = $request->is_free == '1';
            $data['is_featured'] = $request->is_featured == '1';
            $data['is_popular'] = $request->is_popular == '1';
            $data['status'] = $request->status == '1';
            $data['certificate_available'] = $request->certificate_available == '1';
            $data['lifetime_access'] = $request->lifetime_access == '1';
            $data['video_preview_url'] = $request->filled('video_preview_url')
                ? trim($request->video_preview_url)
                : null;
            
            // Handle pricing
            if ($data['is_free']) {
                $data['price'] = 0;
                $data['discount_price'] = null;
            } else {
                $data['price'] = $request->price ?? 0;
                $data['discount_price'] = (!empty($request->discount_price) && $request->discount_price > 0) ? $request->discount_price : null;
            }

            // Handle thumbnail upload - FIXED: Using 'uploads' disk consistently
            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = time() . '_thumb_' . Str::random(6) . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnailPath = $thumbnail->storeAs('courses/thumbnails', $thumbnailName, 'uploads');
                $data['thumbnail'] = $thumbnailPath;
            }

            // Handle cover image upload - FIXED: Using 'uploads' disk consistently
            if ($request->hasFile('cover_image')) {
                $coverImage = $request->file('cover_image');
                $coverName = time() . '_cover_' . Str::random(6) . '.' . $coverImage->getClientOriginalExtension();
                $coverPath = $coverImage->storeAs('courses/covers', $coverName, 'uploads');
                $data['cover_image'] = $coverPath;
            }

            // Create course
            $course = Course::create($data);

            // Handle materials if present - FIXED: Using 'uploads' disk consistently
            if ($request->has('materials') && is_array($request->materials)) {
                $materialCount = 0;
                foreach ($request->materials as $index => $materialData) {
                    // Skip if no title and no file
                    $hasTitle = isset($materialData['title']) && !empty(trim($materialData['title']));
                    $hasFile = isset($materialData['file']) && $materialData['file'] instanceof \Illuminate\Http\UploadedFile;
                    
                    if (!$hasTitle && !$hasFile) {
                        continue;
                    }
                    
                    $filePath = null;
                    $fileName = null;
                    $fileSize = null;
                    $fileType = null;
                    
                    // Handle file upload
                    if ($hasFile) {
                        $file = $materialData['file'];
                        $originalName = $file->getClientOriginalName();
                        $extension = $file->getClientOriginalExtension();
                        $newFileName = time() . '_' . Str::slug($materialData['title'] ?? 'material') . '_' . $index . '_' . Str::random(6) . '.' . $extension;
                        $filePath = $file->storeAs('courses/materials', $newFileName, 'uploads');
                        $fileName = $originalName;
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                    }
                    
                    // Create material only if we have title or file
                    if ($hasTitle || $filePath) {
                        CourseMaterial::create([
                            'course_id' => $course->id,
                            'title' => $materialData['title'] ?? 'Untitled Material',
                            'description' => $materialData['description'] ?? null,
                            'file_path' => $filePath,
                            'file_name' => $fileName,
                            'file_size' => $fileSize,
                            'file_type' => $fileType,
                            'sort_order' => $materialData['sort_order'] ?? $materialCount,
                            'is_active' => true,
                            'download_count' => 0
                        ]);
                        $materialCount++;
                    }
                }
            }

            DB::commit();
            
            return redirect()->route('admin.courses.index')
                ->with('success', 'Course created successfully! ' . ($materialCount > 0 ? $materialCount . ' material(s) added.' : ''));
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Course creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to create course: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Show course details
    public function show(Course $course)
    {
        $course->load(['category', 'subcategory', 'teacher', 'sections' => function($query) {
            $query->with(['lessons', 'quizzes'])->orderBy('sort_order');
        }]);
        
        // Calculate statistics - Fix the lessons count
        $totalLessons = 0;
        foreach ($course->sections as $section) {
            $totalLessons += $section->lessons->count();
        }
        
        $stats = [
            'total_lessons' => $totalLessons,
            'total_quizzes' => $course->quizzes()->count(),
            'total_students' => $course->enrollments()->count(),
            'total_reviews' => $course->reviews()->count(),
            'average_rating' => $course->reviews()->where('is_approved', true)->avg('rating') ?? 0,
        ];
        
        // Get recent enrollments
        $recentEnrollments = $course->enrollments()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();
            
        // Get recent reviews
        $recentReviews = $course->reviews()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.courses.show', compact('course', 'stats', 'recentEnrollments', 'recentReviews'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        $categories = categories_for_type(TestCategory::TYPE_COURSES);
        $subcategories = TestSubcategory::where('category_id', $course->category_id)->active()->get();
        $instructors = User::where('type', 'teacher')->get();
        $levels = ['beginner', 'intermediate', 'advanced', 'expert'];
        
        // Load materials with course
        $course->load('materials');
        return view('admin.courses.edit', compact('course', 'categories', 'subcategories', 'instructors', 'levels'));
    }

    public function update(Request $request, Course $course)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:courses,title,' . $course->id,
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'category_id' => 'required|exists:test_categories,id',
            'subcategory_id' => 'nullable|exists:test_subcategories,id',
            'duration' => 'required|string|max:100',
            'is_free' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'total_lessons' => 'required|integer|min:0',
            'total_quizzes' => 'required|integer|min:0',
            'video_preview_url' => 'nullable|url|max:500',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    
        DB::beginTransaction();
        try {
            $data = $request->except(['thumbnail', 'cover_image', 'materials', 'new_materials', 'existing_materials', '_token', '_method']);
            
            // Convert boolean values
            $data['is_free'] = $request->is_free == '1';
            $data['is_featured'] = $request->is_featured == '1';
            $data['is_popular'] = $request->is_popular == '1';
            $data['status'] = $request->status == '1';
            $data['certificate_available'] = $request->certificate_available == '1';
            $data['lifetime_access'] = $request->lifetime_access == '1';
            $data['video_preview_url'] = $request->filled('video_preview_url')
                ? trim($request->video_preview_url)
                : null;
            
            // Handle pricing
            if ($data['is_free']) {
                $data['price'] = 0;
                $data['discount_price'] = null;
            } else {
                $data['price'] = $request->price ?? 0;
                $data['discount_price'] = (!empty($request->discount_price) && $request->discount_price > 0) ? $request->discount_price : null;
            }
    
            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                if ($course->thumbnail && Storage::disk('uploads')->exists($course->thumbnail)) {
                    Storage::disk('uploads')->delete($course->thumbnail);
                }
                
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = time() . '_thumb_' . Str::random(6) . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnailPath = $thumbnail->storeAs('courses/thumbnails', $thumbnailName, 'uploads');
                $data['thumbnail'] = $thumbnailPath;
            }
    
            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                if ($course->cover_image && Storage::disk('uploads')->exists($course->cover_image)) {
                    Storage::disk('uploads')->delete($course->cover_image);
                }
                
                $coverImage = $request->file('cover_image');
                $coverName = time() . '_cover_' . Str::random(6) . '.' . $coverImage->getClientOriginalExtension();
                $coverPath = $coverImage->storeAs('courses/covers', $coverName, 'uploads');
                $data['cover_image'] = $coverPath;
            }
    
            // Update slug if title changed
            if ($course->title !== $data['title']) {
                $data['slug'] = Str::slug($data['title']);
            }
    
            // Update course
            $course->update($data);
    
            // ================ FIXED MATERIALS HANDLING ================
            
            // Array to store IDs that should be kept
            $idsToKeep = [];
            
            // IMPORTANT: Handle existing materials from 'existing_materials' array
            if ($request->has('existing_materials') && is_array($request->existing_materials)) {
                foreach ($request->existing_materials as $materialId => $materialData) {
                    // $materialId is the key from the array (the actual ID)
                    if (!empty($materialId) && is_numeric($materialId)) {
                        $idsToKeep[] = $materialId;
                        $material = CourseMaterial::find($materialId);
                        
                        if ($material) {
                            // Update material details
                            $material->title = $materialData['title'] ?? $material->title;
                            $material->description = $materialData['description'] ?? null;
                            $material->sort_order = $materialData['sort_order'] ?? 0;
                            $material->is_active = true;
                            
                            // Restore if soft deleted
                            if ($material->trashed()) {
                                $material->restore();
                            }
                            
                            $material->save();
                            
                            \Log::info('Updated existing material: ' . $materialId);
                        }
                    }
                }
            }
            
            // Handle new materials
            if ($request->has('new_materials') && is_array($request->new_materials)) {
                foreach ($request->new_materials as $index => $materialData) {
                    if (!empty($materialData['title'])) {
                        $newMaterial = $this->createMaterialFromData($course->id, $materialData);
                        if ($newMaterial) {
                            $idsToKeep[] = $newMaterial->id;
                            \Log::info('Created new material: ' . $newMaterial->id);
                        }
                    }
                }
            }
            
            // Delete materials that are not in the keep list
            $materialsToDelete = $course->materials()->whereNotIn('id', $idsToKeep)->get();
            \Log::info('Materials to delete: ' . $materialsToDelete->count());
            \Log::info('IDs to keep: ', $idsToKeep);
            
            foreach ($materialsToDelete as $material) {
                // Delete physical file
                if ($material->file_path && Storage::disk('uploads')->exists($material->file_path)) {
                    Storage::disk('uploads')->delete($material->file_path);
                    \Log::info('Deleted file: ' . $material->file_path);
                }
                // Permanently delete from database
                $material->forceDelete();
                \Log::info('Deleted material: ' . $material->id);
            }
            
            DB::commit();
            
            return redirect()->route('admin.courses.index')
                ->with('success', 'Course updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Course update failed: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return redirect()->back()
                ->with('error', 'Failed to update course: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Helper method to create material from data
    private function createMaterialFromData($courseId, $materialData)
    {
        if (empty($materialData['title'])) {
            return null;
        }
        
        $filePath = null;
        $fileName = null;
        $fileSize = null;
        $fileType = null;
        
        // Handle file upload if present
        if (isset($materialData['file']) && $materialData['file'] instanceof \Illuminate\Http\UploadedFile) {
            $file = $materialData['file'];
            
            // Only accept PDF files
            if ($file->getMimeType() === 'application/pdf' && $file->getSize() <= 10 * 1024 * 1024) {
                $newFileName = time() . '_' . Str::slug($materialData['title']) . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('courses/materials', $newFileName, 'uploads');
                $fileName = $file->getClientOriginalName();
                $fileSize = $file->getSize();
                $fileType = $file->getMimeType();
            }
        }
        
        return CourseMaterial::create([
            'course_id' => $courseId,
            'title' => $materialData['title'],
            'description' => $materialData['description'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'file_type' => $fileType,
            'sort_order' => $materialData['sort_order'] ?? 0,
            'is_active' => true,
            'download_count' => 0
        ]);
    }
    
    // Separate method for AJAX material update (for edit modal)
    public function updateMaterial(Request $request, $id)
    {
        try {
            $material = CourseMaterial::findOrFail($id);
            
            $material->title = $request->title;
            $material->description = $request->description;
            $material->sort_order = $request->sort_order ?? 0;
            
            // Handle file upload - FIXED: Using 'uploads' disk consistently
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                
                // Validate file
                if ($file->getMimeType() !== 'application/pdf') {
                    return response()->json(['success' => false, 'message' => 'Only PDF files are allowed'], 422);
                }
                
                if ($file->getSize() > 10 * 1024 * 1024) {
                    return response()->json(['success' => false, 'message' => 'File size should be less than 10MB'], 422);
                }
                
                // Delete old file
                if ($material->file_path && Storage::disk('uploads')->exists($material->file_path)) {
                    Storage::disk('uploads')->delete($material->file_path);
                }
                
                // Upload new file
                $newFileName = time() . '_' . Str::slug($material->title) . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('courses/materials', $newFileName, 'uploads');
                
                $material->file_path = $filePath;
                $material->file_name = $file->getClientOriginalName();
                $material->file_size = $file->getSize();
                $material->file_type = $file->getMimeType();
            }
            
            $material->save();
            
            return response()->json(['success' => true, 'message' => 'Material updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    // Separate method for AJAX material delete
    public function deleteMaterial($id)
    {
        try {
            $material = CourseMaterial::findOrFail($id);
            
            // Delete file from storage
            if ($material->file_path && Storage::disk('uploads')->exists($material->file_path)) {
                Storage::disk('uploads')->delete($material->file_path);
            }
            
            $material->delete();
            
            return response()->json(['success' => true, 'message' => 'Material deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete material'], 500);
        }
    }

    // Delete course
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $course = Course::withTrashed()->find($id);
            
            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'Course not found.'
                ], 404);
            }
            
            if ($course->trashed()) {
                if ($course->thumbnail && Storage::disk('uploads')->exists($course->thumbnail)) {
                    Storage::disk('uploads')->delete($course->thumbnail);
                }
                if ($course->cover_image && Storage::disk('uploads')->exists($course->cover_image)) {
                    Storage::disk('uploads')->delete($course->cover_image);
                }
                if ($course->course_pdf && Storage::disk('uploads')->exists($course->course_pdf)) {
                    Storage::disk('uploads')->delete($course->course_pdf);
                }
                
                $course->forceDelete();
                $message = 'Course permanently deleted!';
            } else {
                $course->delete();
                $message = 'Course moved to trash successfully!';
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Course deletion failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete course. Please try again.'
            ], 500);
        }
    }

    // Toggle course status
    public function toggleStatus(Course $course)
    {
        try {
            $course->update(['status' => !$course->status]);
            
            return response()->json([
                'success' => true,
                'message' => 'Course status updated successfully!',
                'data' => [
                    'status' => $course->status,
                    'status_badge' => $course->status_badge
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. Please try again.'
            ], 500);
        }
    }

    // Toggle featured status
    public function toggleFeatured(Course $course)
    {
        try {
            $course->update(['is_featured' => !$course->is_featured]);
            
            return response()->json([
                'success' => true,
                'message' => 'Featured status updated successfully!',
                'data' => [
                    'is_featured' => $course->is_featured,
                    'featured_badge' => $course->featured_badge
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update featured status. Please try again.'
            ], 500);
        }
    }

    // Toggle popular status
    public function togglePopular(Course $course)
    {
        try {
            $course->update(['is_popular' => !$course->is_popular]);
            
            return response()->json([
                'success' => true,
                'message' => 'Popular status updated successfully!',
                'data' => [
                    'is_popular' => $course->is_popular,
                    'popular_badge' => $course->is_popular 
                        ? '<span class="badge bg-warning">Popular</span>' 
                        : ''
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update popular status. Please try again.'
            ], 500);
        }
    }

    // Duplicate course
    public function duplicate(Course $course)
    {
        DB::beginTransaction();
        try {
            $newCourse = $course->replicate();
            $newCourse->title = $course->title . ' (Copy)';
            $newCourse->slug = Str::slug($newCourse->title);
            $newCourse->total_students = 0;
            $newCourse->rating = 0;
            $newCourse->total_reviews = 0;
            $newCourse->is_featured = false;
            $newCourse->is_popular = false;
            $newCourse->save();
            
            DB::commit();
            
            return redirect()->route('admin.courses.edit', $newCourse)
                ->with('success', 'Course duplicated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to duplicate course. Please try again.');
        }
    }

    // Bulk actions
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:courses,id',
            'action' => 'required|in:delete,activate,inactivate,feature,unfeature,popular,unpopular'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $courses = Course::whereIn('id', $request->ids);
            
            switch ($request->action) {
                case 'delete':
                    $courses->delete();
                    $message = 'Courses moved to trash successfully!';
                    break;
                    
                case 'activate':
                    $courses->update(['status' => true]);
                    $message = 'Courses activated successfully!';
                    break;
                    
                case 'inactivate':
                    $courses->update(['status' => false]);
                    $message = 'Courses inactivated successfully!';
                    break;
                    
                case 'feature':
                    $courses->update(['is_featured' => true]);
                    $message = 'Courses marked as featured!';
                    break;
                    
                case 'unfeature':
                    $courses->update(['is_featured' => false]);
                    $message = 'Courses unfeatured successfully!';
                    break;
                    
                case 'popular':
                    $courses->update(['is_popular' => true]);
                    $message = 'Courses marked as popular!';
                    break;
                    
                case 'unpopular':
                    $courses->update(['is_popular' => false]);
                    $message = 'Courses removed from popular!';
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

    // Get subcategories by category
    public function getSubcategories($categoryId)
    {
        $subcategories = subcategories_for_category($categoryId);
        
        return response()->json([
            'success' => true,
            'subcategories' => $subcategories
        ]);
    }
    
    public function downloadPdf(Course $course)
    {
        if (!$course->has_course_pdf || !$course->course_pdf) {
            return redirect()->back()->with('error', 'Course PDF not found.');
        }

        $filePath = public_path('uploads/' . $course->course_pdf);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'PDF file not found.');
        }

        $fileName = $course->course_pdf_name ?: 'course-material-' . Str::slug($course->title) . '.pdf';
        
        return response()->download($filePath, $fileName);
    }
    
    // Export courses in multiple formats
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $type = $request->get('type', 'all');
        
        $query = Course::with(['category', 'subcategory', 'teacher'])
            ->filter([
                'search' => $request->get('search'),
                'category_id' => $request->get('category_id'),
                'teacher_id' => $request->get('teacher_id'),
                'status' => $request->get('status'),
                'type' => $request->get('type'),
                'featured' => $request->get('featured'),
                'level' => $request->get('level'),
                'has_pdf' => $request->get('has_pdf')
            ]);
            
        // Apply type filter
        switch ($type) {
            case 'active':
                $query->where('status', true);
                break;
            case 'inactive':
                $query->where('status', false);
                break;
            case 'free':
                $query->where('is_free', true);
                break;
            case 'paid':
                $query->where('is_free', false);
                break;
        }
        
        $courses = $query->get();
        
        if ($format === 'pdf') {
            return $this->exportPdf($courses, $request);
        } else {
            return $this->exportExcel($courses, $request);
        }
    }
    
    // Export to PDF
    public function exportPdf($courses = null, Request $request = null)
    {
        if (!$courses && $request) {
            $courses = Course::with(['category', 'subcategory', 'teacher'])
                ->filter([
                    'search' => $request->get('search'),
                    'category_id' => $request->get('category_id'),
                    'teacher_id' => $request->get('teacher_id'),
                    'status' => $request->get('status'),
                    'type' => $request->get('type'),
                    'featured' => $request->get('featured'),
                    'level' => $request->get('level'),
                    'has_pdf' => $request->get('has_pdf')
                ])
                ->get();
        }
        
        $data = [
            'courses' => $courses,
            'title' => 'Courses Report',
            'date' => now()->format('d/m/Y'),
            'total' => $courses->count(),
            'totalActive' => $courses->where('status', true)->count(),
            'totalFree' => $courses->where('is_free', true)->count(),
            'totalWithPdf' => $courses->where('has_course_pdf', true)->count(),
            'filters' => [
                'search' => $request->get('search'),
                'category' => $request->get('category_id') ? \App\Models\Admin\Test_Series\TestCategory::find($request->get('category_id'))->name ?? null : null,
                'instructor' => $request->get('teacher_id') ? \App\Models\User::find($request->get('teacher_id'))->name ?? null : null,
            ]
        ];
        
        $pdf = PDF::loadView('admin.courses.exports.pdf', $data);
        
        return $pdf->download('courses-report-' . now()->format('Y-m-d') . '.pdf');
    }
    
    // Export to Excel
    public function exportExcel($courses = null, Request $request = null)
    {
        if (!$courses && $request) {
            $courses = Course::with(['category', 'subcategory', 'teacher'])
                ->filter([
                    'search' => $request->get('search'),
                    'category_id' => $request->get('category_id'),
                    'teacher_id' => $request->get('teacher_id'),
                    'status' => $request->get('status'),
                    'type' => $request->get('type'),
                    'featured' => $request->get('featured'),
                    'level' => $request->get('level'),
                    'has_pdf' => $request->get('has_pdf')
                ])
                ->get();
        }
        
        return Excel::download(new CoursesExport($courses), 'courses-report-' . now()->format('Y-m-d') . '.xlsx');
    }
}