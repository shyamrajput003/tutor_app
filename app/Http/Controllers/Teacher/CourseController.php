<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Course\CourseMaterial;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Get the currently authenticated teacher
     */
    protected function getTeacher()
    {
        return Auth::user();
    }

    /**
     * Scope courses to only teacher's courses
     */
    protected function scopeTeacherCourses($query)
    {
        return $query->where('teacher_id', $this->getTeacher()->id);
    }

    /**
     * List teacher's courses
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 12);
        $teacher = $this->getTeacher();
        $courses = Course::with(['category', 'subcategory', 'teacher'])
            ->where('teacher_id', $teacher->id)
            ->filter([
                'search' => $request->get('search'),
                'category_id' => $request->get('category_id'),
                'status' => $request->get('status'),
                'level' => $request->get('level')
            ])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = categories_for_type(\App\Models\Admin\Test_Series\TestCategory::TYPE_COURSES);

        return view('teacher.courses.index', compact('courses', 'categories'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $categories = categories_for_type(\App\Models\Admin\Test_Series\TestCategory::TYPE_COURSES);
        $levels = ['beginner', 'intermediate', 'advanced', 'expert'];

        return view('teacher.courses.create', compact('categories', 'levels'));
    }

    /**
     * Store new course
     */
    public function store(Request $request)
    {
        $teacher = $this->getTeacher();
        
        // Validate the request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:courses,title',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'category_id' => 'required|exists:test_categories,id',
            'subcategory_id' => 'nullable|exists:test_subcategories,id',
            'level' => 'required|in:beginner,intermediate,advanced,expert',
            'duration' => 'required|string|max:100',
            'is_free' => 'required|boolean',
            'is_public' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'video_preview_url' => 'nullable|url',
            'total_lessons' => 'required|integer|min:0',
            'total_quizzes' => 'required|integer|min:0',
            'requirements' => 'nullable|string',
            'learning_outcomes' => 'nullable|string',
            'certificate_available' => 'nullable|boolean',
            'lifetime_access' => 'nullable|boolean',
            'access_duration_days' => 'nullable|integer|min:1',
            'whatsapp_group_link' => 'nullable|url',
            'telegram_group_link' => 'nullable|url',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'course_pdf' => 'nullable|mimes:pdf|max:10240',
            'course_pdf_access' => 'nullable|in:free,paid,enrolled',
            'pdf_description' => 'nullable|string|max:1000',
        ], [
            'thumbnail.required' => 'Course thumbnail is required.',
            'course_pdf.mimes' => 'Only PDF files are allowed.',
            'course_pdf.max' => 'PDF file size should not exceed 10MB.',
        ]);

        // Custom validation
        $validator->after(function ($validator) use ($request) {
            $isFree = $request->is_free === '1' || $request->is_free === true;
            
            if (!$isFree && (empty($request->price) || $request->price <= 0)) {
                $validator->errors()->add('price', 'Price is required for paid courses and must be greater than 0.');
            }
            
            if (!$isFree && $request->discount_price && $request->price) {
                if ($request->discount_price >= $request->price) {
                    $validator->errors()->add('discount_price', 'Discount price must be less than regular price.');
                }
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->except(['thumbnail', 'cover_image', 'course_pdf']);
            
            // Set teacher as instructor and role as teacher
            $data['teacher_id'] = $teacher->id;
            $data['role_id'] = 2; // Teacher role
            
            // Convert checkbox values
            $data['is_free'] = $request->is_free === '1' || $request->is_free === true;
            $data['is_public'] = $request->is_public === '1' || $request->is_public === 1 || $request->is_public === true;
            $data['is_featured'] = $request->is_featured === '1' || false;
            $data['is_popular'] = $request->is_popular === '1' || false;
            $data['status'] = $request->status === '1' || $request->status === true;
            $data['certificate_available'] = $request->certificate_available === '1' || false;
            $data['lifetime_access'] = $request->lifetime_access === '1' || false;
            
            // Handle pricing
            if ($data['is_free']) {
                $data['price'] = 0;
                $data['discount_price'] = null;
            } else {
                $data['price'] = $request->price ?: 0;
                if (empty($request->discount_price) || $request->discount_price <= 0) {
                    $data['discount_price'] = null;
                }
            }
            
            // Handle PDF upload
            if ($request->hasFile('course_pdf')) {
                $pdfPath = $request->file('course_pdf')->store('courses/pdfs', 'public');
                $data['course_pdf'] = $pdfPath;
                $data['course_pdf_name'] = $request->file('course_pdf')->getClientOriginalName();
                $data['course_pdf_size'] = $request->file('course_pdf')->getSize();
                $data['has_course_pdf'] = true;
            } else {
                $data['has_course_pdf'] = false;
            }

            // Set PDF access type
            $data['course_pdf_access'] = $request->course_pdf_access ?? 'enrolled';
            $data['pdf_description'] = $request->pdf_description;

            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $request->file('thumbnail')->store('courses/thumbnails', 'public');
                $data['thumbnail'] = $thumbnailPath;
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                $coverPath = $request->file('cover_image')->store('courses/covers', 'public');
                $data['cover_image'] = $coverPath;
            }

            // Generate slug
            $data['slug'] = Str::slug($data['title']);
            
            // Set defaults
            $data['total_students'] = 0;
            $data['rating'] = 0;
            $data['total_reviews'] = 0;

            // Create course
            $course = Course::create($data);

            DB::commit();
            
            return redirect()->route('teacher.courses.index')
                ->with('success', 'Course created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create course. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show course details
     */
    public function show($id)
    {
        $teacher = $this->getTeacher();
        $course = Course::with(['category', 'subcategory', 'teacher'])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($id);
        
        return view('teacher.courses.show', compact('course'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $teacher = $this->getTeacher();
        $course = Course::where('teacher_id', $teacher->id)->findOrFail($id);
        
        $categories = categories_for_type(\App\Models\Admin\Test_Series\TestCategory::TYPE_COURSES);
        $subcategories = subcategories_for_category($course->category_id);
        $levels = ['beginner', 'intermediate', 'advanced', 'expert'];
        
        return view('teacher.courses.edit', compact('course', 'categories', 'subcategories', 'levels'));
    }

    /**
     * Update course
     */
    public function update(Request $request, $id)
    {
        $teacher = $this->getTeacher();
        $course = Course::where('teacher_id', $teacher->id)->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:courses,title,' . $course->id,
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'category_id' => 'required|exists:test_categories,id',
            'subcategory_id' => 'nullable|exists:test_subcategories,id',
            'level' => 'required|in:beginner,intermediate,advanced,expert',
            'duration' => 'required|string|max:100',
            'is_free' => 'required|boolean',
            'is_public' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'video_preview_url' => 'nullable|url',
            'total_lessons' => 'required|integer|min:0',
            'total_quizzes' => 'required|integer|min:0',
            'requirements' => 'nullable|string',
            'learning_outcomes' => 'nullable|string',
            'certificate_available' => 'nullable|boolean',
            'lifetime_access' => 'nullable|boolean',
            'access_duration_days' => 'nullable|integer|min:1',
            'whatsapp_group_link' => 'nullable|url',
            'telegram_group_link' => 'nullable|url',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'course_pdf' => 'nullable|mimes:pdf|max:10240',
            'course_pdf_access' => 'nullable|in:free,paid,enrolled',
            'pdf_description' => 'nullable|string|max:1000',
        ]);

        $validator->after(function ($validator) use ($request) {
            $isFree = $request->is_free === '1' || $request->is_free === true;
            
            if (!$isFree && (empty($request->price) || $request->price <= 0)) {
                $validator->errors()->add('price', 'Price is required for paid courses and must be greater than 0.');
            }
            
            if (!$isFree && $request->discount_price && $request->price) {
                if ($request->discount_price >= $request->price) {
                    $validator->errors()->add('discount_price', 'Discount price must be less than regular price.');
                }
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->except(['thumbnail', 'cover_image', 'course_pdf', '_method', '_token']);
            
            // Convert checkbox values
            $data['is_free'] = $request->is_free === '1' || $request->is_free === true;
            $data['is_public'] = $request->is_public === '1' || $request->is_public === 1 || $request->is_public === true;
            $data['is_featured'] = $request->is_featured === '1' || false;
            $data['is_popular'] = $request->is_popular === '1' || false;
            $data['status'] = $request->status === '1' || $request->status === true;
            $data['certificate_available'] = $request->certificate_available === '1' || false;
            $data['lifetime_access'] = $request->lifetime_access === '1' || false;
            
            // Handle pricing
            if ($data['is_free']) {
                $data['price'] = 0;
                $data['discount_price'] = null;
            } else {
                $data['price'] = $request->price ?: 0;
                if (empty($request->discount_price) || $request->discount_price <= 0) {
                    $data['discount_price'] = null;
                }
            }
            
            // Handle new PDF upload
            if ($request->hasFile('course_pdf')) {
                // Delete old PDF if exists
                if ($course->course_pdf && Storage::disk('public')->exists($course->course_pdf)) {
                    Storage::disk('public')->delete($course->course_pdf);
                }
                
                $pdfPath = $request->file('course_pdf')->store('courses/pdfs', 'public');
                $data['course_pdf'] = $pdfPath;
                $data['course_pdf_name'] = $request->file('course_pdf')->getClientOriginalName();
                $data['course_pdf_size'] = $request->file('course_pdf')->getSize();
                $data['has_course_pdf'] = true;
            }

            // Update PDF access and description
            if ($request->has('course_pdf_access')) {
                $data['course_pdf_access'] = $request->course_pdf_access;
            }
            
            if ($request->has('pdf_description')) {
                $data['pdf_description'] = $request->pdf_description;
            }

            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
                    Storage::disk('public')->delete($course->thumbnail);
                }
                
                $thumbnailPath = $request->file('thumbnail')->store('courses/thumbnails', 'public');
                $data['thumbnail'] = $thumbnailPath;
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                if ($course->cover_image && Storage::disk('public')->exists($course->cover_image)) {
                    Storage::disk('public')->delete($course->cover_image);
                }
                
                $coverPath = $request->file('cover_image')->store('courses/covers', 'public');
                $data['cover_image'] = $coverPath;
            }

            // Generate slug if title changed
            if ($course->title !== $data['title']) {
                $data['slug'] = Str::slug($data['title']);
            }

            // Update course
            $course->update($data);

            DB::commit();
            
            return redirect()->route('teacher.courses.index')
                ->with('success', 'Course updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update course. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete course
     */
    public function destroy($id)
    {
        $teacher = $this->getTeacher();
        $course = Course::where('teacher_id', $teacher->id)->findOrFail($id);

        DB::beginTransaction();
        try {
            // Delete course files
            if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            
            if ($course->cover_image && Storage::disk('public')->exists($course->cover_image)) {
                Storage::disk('public')->delete($course->cover_image);
            }
            
            if ($course->course_pdf && Storage::disk('public')->exists($course->course_pdf)) {
                Storage::disk('public')->delete($course->course_pdf);
            }

            // Delete course
            $course->delete();

            DB::commit();
            
            return redirect()->route('teacher.courses.index')
                ->with('success', 'Course deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to delete course. Please try again.');
        }
    }

    /**
     * Get subcategories for selected category
     */
    public function getSubcategories($categoryId)
    {
        $subcategories = subcategories_for_category($categoryId, true)->map->only(['id', 'name']);

        return response()->json($subcategories);
    }

    /**
     * Toggle course status
     */
    public function toggleStatus($id)
    {
        $teacher = $this->getTeacher();
        $course = Course::where('teacher_id', $teacher->id)->findOrFail($id);
        
        $course->status = !$course->status;
        $course->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Course status updated successfully!',
            'status' => $course->status
        ]);
    }

    /**
     * Delete a course material
     */
    public function deleteMaterial($id)
    {
        try {
            $material = CourseMaterial::findOrFail($id);
            
            // Verify the material belongs to a course created by this teacher
            $course = $material->course;
            $teacher = $this->getTeacher();
            
            if ($course->teacher_id !== $teacher->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            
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
}
