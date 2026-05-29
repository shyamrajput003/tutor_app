<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\AboutUs;
use App\Models\WhyChooseUs;
use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\EstoreProduct;
use App\Models\SlidingText;
use App\Models\InstructorPayment;
use App\Models\CmsPage;
use App\Models\FaqItem;

class WebController extends Controller
{

    public function index()
    {
        $latestCourses = Course::where('status', true)
            ->where('is_public', true)
            ->with(['category', 'instructor', 'materials'])
            ->latest()
            ->limit(10)
            ->get();
            
        $teachers = User::where('type', 'teacher')
            ->where('is_active', true)
            ->latest()
            ->limit(8)
            ->get();
        
        $categories = TestCategory::ofType(TestCategory::TYPE_TEST_SERIES)->where('status', true)
            ->orderBy('name')
            ->get();
    
        $popularCategories = TestCategory::ofType(TestCategory::TYPE_TEST_SERIES)->where('status', true)
            ->withCount('testSeries')
            ->orderBy('test_series_count', 'desc')
            ->limit(5)
            ->get();
            
        $testSeries = TestSeries::with(['category', 'subcategory', 'teacher'])
            ->where('status', true)
            ->where('is_public', true)
            ->latest()
            ->limit(10)
            ->get();
            
        $featuredProducts = EstoreProduct::where('status', true)
            ->where('is_featured', true)
            ->latest()
            ->limit(6)
            ->get();
            
        $latestProducts = EstoreProduct::where('status', true)
            ->latest()
            ->limit(8)
            ->get();
            
        $popularProducts = EstoreProduct::where('status', true)
            ->orderBy('views_count', 'desc')
            ->limit(6)
            ->get();
            
        // Get distinct classes and subjects for filtering (optional)
        $homepageClasses = EstoreProduct::where('status', true)
            ->whereNotNull('class')
            ->distinct()
            ->pluck('class')
            ->take(6);
            
        $homepageSubjects = EstoreProduct::where('status', true)
            ->whereNotNull('subject')
            ->distinct()
            ->pluck('subject')
            ->take(8);
            
        $aboutUs = AboutUs::getData();
        $whyChooseUs = WhyChooseUs::getData();
        $latestBlogs = Blog::getLatestBlogs(6);
        $testimonials = Testimonial::getActiveTestimonials();
        $slidingTexts = SlidingText::getActiveSlidingTexts();
    
        return view('frontend.index', [
            'title' => 'Home | TutorWale',
            'categories' => $categories,
            'popularCategories' => $popularCategories,
            'aboutUs' => $aboutUs,
            'whyChooseUs' => $whyChooseUs,
            'latestCourses' => $latestCourses,
            'teachers' => $teachers,
            'latestBlogs' => $latestBlogs,
            'testimonials' => $testimonials,
            'testSeries' => $testSeries,
            'featuredProducts' => $featuredProducts,
            'latestProducts' => $latestProducts,
            'popularProducts' => $popularProducts,
            'homepageClasses' => $homepageClasses,
            'homepageSubjects' => $homepageSubjects,
            'slidingTexts' => $slidingTexts,
        ]);
    }

    public function aboutUs()
    {
        return view('frontend.about-us', [
            'title' => 'About Us | TutorWale'
        ]);
    }

    public function instructors(Request $request)
    {
        $query = User::query()
            ->where('type', 'teacher')
            ->where('is_active', true);

        $nameSearch = trim((string) $request->query('name', ''));
        if ($nameSearch !== '') {
            $query->where('name', 'like', '%' . $nameSearch . '%');
        }

        $addressSearch = trim((string) $request->query('address', ''));
        if ($addressSearch !== '') {
            $term = '%' . $addressSearch . '%';
            $query->where(function ($q) use ($term) {
                $q->where('address', 'like', $term)
                    ->orWhere('city', 'like', $term)
                    ->orWhere('state', 'like', $term)
                    ->orWhere('country', 'like', $term)
                    ->orWhere('zip_code', 'like', $term);
            });
        }

        $gender = strtolower(trim((string) $request->query('gender', '')));
        if ($gender !== '') {
            $query->whereRaw('LOWER(TRIM(gender)) = ?', [$gender]);
        }

        $teachers = $query->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.instructors', [
            'title' => 'Our Instructors | TutorWale',
            'teachers' => $teachers,
        ]);
    }

    public function instructor(string $teacherSlug)
    {
        $teacher = User::where('type', 'teacher')
            ->where('is_active', true)
            ->where('slug', $teacherSlug)
            ->first();

        if (!$teacher) {
            $teacher = User::where('type', 'teacher')
                ->where('is_active', true)
                ->get()
                ->first(function (User $item) use ($teacherSlug) {
                    return $item->slug === $teacherSlug
                        || \Illuminate\Support\Str::slug($item->first_name) === $teacherSlug
                        || generateInstructorUrl($item) === $teacherSlug;
                });
        }

        if (!$teacher) {
            abort(404);
        }

        $canonicalSlug = $teacher->publicInstructorSlug();
        if ($teacherSlug !== $canonicalSlug) {
            return redirect()->to(instructor_show_url($teacher), 301);
        }

        $hasPaidForContact = false;
        if (auth()->check()) {
            $hasPaidForContact = InstructorPayment::where('user_id', auth()->id())
                ->where('teacher_id', $teacher->id)
                ->where('status', 'success')
                ->exists();
        }

        $courses = \App\Models\Admin\Course\Course::where('teacher_id', $teacher->id)
                                                ->where('status', true)
                                                ->where('is_public', true)
                                                ->withCount('enrollments')
                                                ->latest()
                                                ->paginate(6, ['*'], 'courses_page');

        $testSeries = \App\Models\Admin\Test_Series\TestSeries::where('role_id', $teacher->id)
                                                            ->where('status', true)
                                                            ->where('is_public', true)
                                                            ->withCount('testAttempts')
                                                            ->orderBy('test_attempts_count', 'desc')
                                                            ->paginate(6, ['*'], 'testseries_page');

        $estoreProducts = \App\Models\EstoreProduct::where('user_id', $teacher->id)
            ->where('status', true)
            ->latest()
            ->paginate(6, ['*'], 'estore_page');

        $totalStudents = $courses->sum('enrollments_count') + 
                        \App\Models\Student\TestAttempt::whereHas('testSeries', function($q) use ($teacher) {
                            $q->where('role_id', $teacher->id);
                        })->distinct('user_id')->count('user_id');

        $totalCourses = \App\Models\Admin\Course\Course::where('teacher_id', $teacher->id)
                                                    ->where('status', true)
                                                    ->count();

        $totalTestSeries = \App\Models\Admin\Test_Series\TestSeries::where('role_id', $teacher->id)
                                                                ->where('status', true)
                                                                ->count();

        $totalEstoreProducts = \App\Models\EstoreProduct::where('user_id', $teacher->id)
            ->where('status', true)
            ->count();

        $totalReviews = \App\Models\Admin\Course\CourseReview::whereHas('course', function($q) use ($teacher) {
                            $q->where('teacher_id', $teacher->id);
                        })->count();

        $averageRating = \App\Models\Admin\Course\CourseReview::whereHas('course', function($q) use ($teacher) {
                            $q->where('teacher_id', $teacher->id);
                        })->avg('rating') ?? 0;

        return view('frontend.instructor', [
            'title' => $teacher->first_name . ' - Instructor | TutorWale',
            'teacher' => $teacher,
            'courses' => $courses,
            'testSeries' => $testSeries,
            'estoreProducts' => $estoreProducts,
            'totalStudents' => $totalStudents,
            'totalCourses' => $totalCourses,
            'totalTestSeries' => $totalTestSeries,
            'totalEstoreProducts' => $totalEstoreProducts,
            'totalReviews' => $totalReviews,
            'averageRating' => round($averageRating, 1),
            'hasPaidForContact' => $hasPaidForContact,
            'instructorContactOriginalPrice' => 499.00,
            'instructorContactPayablePrice' => 199.00,
        ]);
    }

    public function events()
    {
        return view('frontend.events', [
            'title' => 'Events | TutorWale'
        ]);
    }

    public function product()
    {
        return view('frontend.product', [
            'title' => 'Products | TutorWale'
        ]);
    }

    /**
     * Display all blogs listing page
     */
    public function blog(Request $request)
    {
        $query = Blog::active()->published();
        
        // Search
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('short_description', 'like', '%' . $request->search . '%');
        }
        
        // Category filter (if you add categories later)
        if ($request->category) {
            $query->where('category', $request->category);
        }
        
        $blogs = $query->orderBy('published_date', 'desc')
                       ->paginate(9);
        
        return view('frontend.blog', [
            'title' => 'Blog | TutorWale',
            'blogs' => $blogs
        ]);
    }
    
    
    /**
     * Display single blog post
     */
    public function blogShow($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_active', true)
            ->where('published_date', '<=', now())
            ->firstOrFail();
        
        // Increment views
        $blog->increment('views');
        
        // Get related blogs (same category or latest)
        $relatedBlogs = Blog::where('id', '!=', $blog->id)
            ->where('is_active', true)
            ->where('published_date', '<=', now())
            ->orderBy('published_date', 'desc')
            ->limit(3)
            ->get();
        
        // Get next and previous blog
        $nextBlog = Blog::where('id', '>', $blog->id)
            ->where('is_active', true)
            ->where('published_date', '<=', now())
            ->orderBy('id', 'asc')
            ->first();
            
        $prevBlog = Blog::where('id', '<', $blog->id)
            ->where('is_active', true)
            ->where('published_date', '<=', now())
            ->orderBy('id', 'desc')
            ->first();
        
        return view('frontend.blog-details', [
            'title' => $blog->meta_title ?? $blog->title . ' | TutorWale',
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
            'nextBlog' => $nextBlog,
            'prevBlog' => $prevBlog
        ]);
    }

    public function contact()
    {
        return view('frontend.contact', [
            'title' => 'Contact Us | TutorWale'
        ]);
    }

    public function privacyPolicy()
    {
        return $this->showCmsPage('privacy-policy');
    }

    public function termsConditions()
    {
        return $this->showCmsPage('terms-conditions');
    }

    public function refundPolicy()
    {
        return $this->showCmsPage('refund-policy');
    }

    public function faq()
    {
        $page = CmsPage::active()->where('slug', 'faq')->firstOrFail();
        $faqItems = FaqItem::active()->ordered()->get();

        return view('frontend.faq', compact('page', 'faqItems'));
    }

    protected function showCmsPage(string $slug)
    {
        $page = CmsPage::active()->where('slug', $slug)->firstOrFail();

        return view('frontend.cms-page', compact('page'));
    }

    public function signUp()
    {
        return view('frontend.register', [
            'title' => 'Sign Up | TutorWale'
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        $categoryId = $request->get('category');
    
        if ($type == 'test_series' || $type == 'all') {
            $testSeries = TestSeries::where('status', true)
                ->where('is_public', true)
                ->when($query, function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->when($categoryId, function($q) use ($categoryId) {
                    $q->where('category_id', $categoryId);
                })
                ->limit(20)
                ->get();
        }
    
        if ($type == 'courses' || $type == 'all') {
            $courses = Course::where('status', true)
                ->where('is_public', true)
                ->when($query, function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->when($categoryId, function($q) use ($categoryId) {
                    $q->where('category_id', $categoryId);
                })
                ->limit(20)
                ->get();
        }
    
        return view('frontend.search-results', [
            'title' => 'Search Results | TutorWale',
            'query' => $query,
            'type' => $type,
            'testSeries' => $testSeries ?? collect(),
            'courses' => $courses ?? collect(),
        ]);
    }

}
