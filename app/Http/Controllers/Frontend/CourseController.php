<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Course\CourseEnrollment;
use App\Models\Admin\Test_Series\TestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
    
        // Debug - check if search is coming through
        \Log::info('Courses Search:', ['search' => $request->get('search'), 'category' => $request->get('category')]);
        
        $courses = Course::with(['category', 'subcategory', 'instructor', 'materials'])
            ->where('status', true)
            ->where('is_public', true)
            ->filter([
                'search' => $request->get('search'),  // Make sure this is 'search'
                'category_id' => $request->get('category'),
                'type' => $request->get('type'),
                'level' => $request->get('level'),
                'has_materials' => $request->get('has_materials')
            ])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = categories_for_type(\App\Models\Admin\Test_Series\TestCategory::TYPE_COURSES);
        $instructors = \App\Models\User::where('type', 'teacher')->get();
        
        $stats = [
            'total' => Course::where('status', true)->where('is_public', true)->count(),
            'free' => Course::where('status', true)->where('is_public', true)->where('is_free', true)->count(),
            'paid' => Course::where('status', true)->where('is_public', true)->where('is_free', false)->count(),
            'with_materials' => Course::where('status', true)->where('is_public', true)->whereHas('materials', function($q) {
                $q->where('is_active', true);
            })->count()
        ];

        return view('frontend.courses.index', [
            'title' => 'Courses | TutorWale',
            'seo' => [
                'title' => 'Courses | TutorWale',
                'description' => 'Browse all courses on TutorWale. Learn with structured lessons, materials, and expert instructors.',
                'canonical' => url('/courses'),
            ],
            'courses' => $courses,
            'categories' => $categories,
            'instructors' => $instructors,
            'stats' => $stats,
            'filters' => $request->all()
        ]);
    }

    // Course Details
    public function show($slug)
    {
        $course = Course::with(['category', 'subcategory', 'instructor', 'sections.lessons', 'reviews.user', 'materials'])
            ->where('slug', $slug)
            ->where('status', true)
            ->where('is_public', true)
            ->firstOrFail();

        // Check if user is enrolled
        $isEnrolled = false;
        $enrollment = null;
        if (Auth::check()) {
            $enrollment = $course->enrollments()
                ->where('user_id', Auth::id())
                ->where('enrollment_status', 'active')
                ->where('payment_status', 'completed')
                ->first();
            $isEnrolled = !is_null($enrollment);
        }

        // Get similar courses
        $similarCourses = Course::with(['category', 'instructor'])
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('status', true)
            ->where('is_public', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        // Calculate course statistics
        $totalLessons = 0;
        $totalDuration = 0;
        foreach ($course->sections as $section) {
            $totalLessons += $section->lessons->count();
            $totalDuration += $section->lessons->sum('video_duration');
        }

        // Calculate average rating
        $averageRating = $course->reviews()
            ->where('is_approved', true)
            ->avg('rating') ?? 0;

        $totalReviews = $course->reviews()->where('is_approved', true)->count();

        // Get active materials
        $activeMaterials = $course->activeMaterials;

        $seoTitle = $course->meta_title ?: ($course->title . ' | TutorWale');
        $seoDescription = $course->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($course->short_description ?: $course->description), 160);
        $seoKeywords = $course->meta_keywords ?: '';

        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $course->title,
            'description' => strip_tags($course->short_description ?: $course->description),
            'provider' => [
                '@type' => 'Organization',
                'name' => 'TutorWale',
                'url' => url('/'),
            ],
            'url' => route('courses.show', $course->slug),
            'image' => $course->thumbnail_url,
        ];

        return view('frontend.courses.show', [
            'title' => $course->title . ' | TutorWale',
            'seo' => [
                'title' => $seoTitle,
                'description' => $seoDescription,
                'keywords' => $seoKeywords,
                'canonical' => route('courses.show', $course->slug),
                'image' => $course->thumbnail_url,
            ],
            'structuredData' => $structuredData,
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'enrollment' => $enrollment,
            'similarCourses' => $similarCourses,
            'totalLessons' => $totalLessons,
            'totalDuration' => $this->formatDuration($totalDuration),
            'averageRating' => round($averageRating, 1),
            'totalReviews' => $totalReviews,
            'materials' => $activeMaterials
        ]);
    }

    // Materials Preview Page
    public function materialsPreview($slug)
    {
        $course = Course::with(['materials'])
            ->where('slug', $slug)
            ->where('status', true)
            ->where('is_public', true)
            ->firstOrFail();

        // Check if course has materials
        if (!$course->has_materials) {
            abort(404, 'This course has no materials available.');
        }

        // Check if user can access materials
        $canAccess = $this->checkMaterialsAccess($course);

        // Same enrollment flag as course details page (Blade expects this on preview)
        $isEnrolled = false;
        $enrollment = null;
        if (Auth::check()) {
            $enrollment = $course->enrollments()
                ->where('user_id', Auth::id())
                ->where('enrollment_status', 'active')
                ->where('payment_status', 'completed')
                ->first();
            $isEnrolled = !is_null($enrollment);
        }

        // If user can access, redirect to materials page
        if ($canAccess) {
            return view('frontend.courses.materials', [
                'title' => 'Course Materials | ' . $course->title,
                'course' => $course,
                'materials' => $course->activeMaterials
            ]);
        }

        // If not enrolled, show purchase page
        return view('frontend.courses.materials-preview', [
            'title' => 'Purchase Course Materials | ' . $course->title,
            'course' => $course,
            'materials' => $course->activeMaterials,
            'isEnrolled' => $isEnrolled,
            'enrollment' => $enrollment,
        ]);
    }

    // Download single material
    public function downloadMaterial($slug, $materialId)
    {
        $course = Course::where('slug', $slug)
            ->where('status', true)
            ->where('is_public', true)
            ->firstOrFail();

        $material = $this->findCourseMaterial($course, $materialId);

        if (!$this->checkMaterialsAccess($course)) {
            abort(403, 'You do not have access to this material.');
        }

        $fullPath = $this->resolveMaterialFilePath($material);
        if (!$fullPath) {
            abort(404, 'File not found.');
        }

        $material->increment('download_count');

        return response()->download($fullPath, $material->file_name);
    }

    /**
     * Branded PDF viewer page for a course material.
     */
    public function viewMaterialPdf(string $slug, int $material)
    {
        $course = Course::where('slug', $slug)
            ->where('status', true)
            ->where('is_public', true)
            ->firstOrFail();

        $materialModel = $this->findCourseMaterial($course, $material);

        if (!$this->checkMaterialsAccess($course)) {
            abort(403, 'You do not have access to this material.');
        }

        $fullPath = $this->resolveMaterialFilePath($materialModel);
        if (!$fullPath) {
            abort(404, 'File not found.');
        }

        return view('frontend.courses.material-pdf-preview', [
            'course' => $course,
            'material' => $materialModel,
            'pageTitle' => $materialModel->title . ' — PDF Preview',
            'heading' => $course->title,
            'subheading' => $materialModel->file_name ?? $materialModel->title,
            'backUrl' => route('courses.show', $course->slug) . '#materials',
            'backLabel' => 'Back to Course',
            'pdfStreamUrl' => route('courses.materials.stream', ['slug' => $course->slug, 'material' => $materialModel->id]),
        ]);
    }

    /**
     * Stream PDF bytes for the branded viewer (same access rules as download).
     */
    public function streamMaterialPdf(string $slug, int $material)
    {
        $course = Course::where('slug', $slug)
            ->where('status', true)
            ->where('is_public', true)
            ->firstOrFail();

        $materialModel = $this->findCourseMaterial($course, $material);

        if (!$this->checkMaterialsAccess($course)) {
            abort(403, 'You do not have access to this material.');
        }

        $fullPath = $this->resolveMaterialFilePath($materialModel);
        if (!$fullPath) {
            abort(404, 'File not found.');
        }

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . ($materialModel->file_name ?? basename($fullPath)) . '"',
        ]);
    }

    // Download all materials as ZIP
    public function downloadAllMaterials($slug)
    {
        $course = Course::where('slug', $slug)
            ->where('status', true)
            ->where('is_public', true)
            ->firstOrFail();

        // Check if user can access
        if (!$this->checkMaterialsAccess($course)) {
            abort(403, 'You do not have access to these materials.');
        }

        $materials = $course->activeMaterials;
        
        if ($materials->isEmpty()) {
            abort(404, 'No materials found.');
        }

        // Create ZIP file
        $zipFileName = 'course-materials-' . Str::slug($course->title) . '-' . time() . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);
        
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($materials as $material) {
                $filePath = $this->resolveMaterialFilePath($material);
                if ($filePath) {
                    $zip->addFile($filePath, $material->file_name);
                    // Increment download count
                    $material->increment('download_count');
                }
            }
            $zip->close();
        }

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    // Enroll in course (including materials access)
    public function enroll(Request $request, Course $course)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to enroll in this course.');
        }

        // Check if already enrolled (paid and completed, or free)
        $existingEnrollment = $course->enrollments()
            ->where('user_id', Auth::id())
            ->where('enrollment_status', 'active')
            ->where('payment_status', 'completed')
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('courses.show', $course->slug)
                ->with('info', 'You are already enrolled in this course.');
        }

        DB::beginTransaction();
        try {
            $enrollment = CourseEnrollment::create([
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'amount_paid' => $course->is_free ? 0 : $course->final_price,
                'enrollment_status' => $course->is_free ? 'active' : 'pending',
                'payment_status' => $course->is_free ? 'completed' : 'pending',
                'enrolled_at' => now(),
                'expires_at' => $course->lifetime_access ? null : now()->addDays($course->access_duration_days)
            ]);

            // If free course, enroll immediately
            if ($course->is_free) {
                DB::commit();
                return redirect()->route('courses.show', $course->slug)
                    ->with('success', 'Successfully enrolled in the course! You now have access to all materials.');
            }

            // For paid courses, redirect to payment
            DB::commit();
            return redirect()->route('payment.create', ['course' => $course->id, 'enrollment' => $enrollment->id])
                ->with('info', 'Please complete the payment to access the course and materials.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to enroll. Please try again.');
        }
    }

    // Helper Methods
    private function checkMaterialsAccess($course)
    {
        if (!$course->has_materials) {
            return false;
        }

        if (!Auth::check()) {
            return false;
        }

        // Paid courses: require completed payment; free enrollments are stored as completed too.
        return $course->enrollments()
            ->where('user_id', Auth::id())
            ->where('enrollment_status', 'active')
            ->where('payment_status', 'completed')
            ->exists();
    }

    private function formatDuration($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }
        
        return $minutes . 'm';
    }

    private function findCourseMaterial(Course $course, int $materialId)
    {
        return $course->materials()
            ->where('id', $materialId)
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function resolveMaterialFilePath($material): ?string
    {
        if ($material->file_path && Storage::disk('uploads')->exists($material->file_path)) {
            return Storage::disk('uploads')->path($material->file_path);
        }

        $publicPath = storage_path('app/public/' . $material->file_path);
        if (file_exists($publicPath)) {
            return $publicPath;
        }

        return null;
    }
}