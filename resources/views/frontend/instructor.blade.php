@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<style>
/* Teacher Profile Styles */
.teacher-profile-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 60px 0 100px;
    color: white;
    margin-top: 163px;
    position: relative;
}

.teacher-profile-hero::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 80px;
    background: linear-gradient(to bottom right, transparent 49%, #f8f9fa 50%);
}

.teacher-avatar-large {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    border: 5px solid white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    object-fit: cover;
}

.teacher-stats-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-top: -50px;
    position: relative;
    z-index: 10;
}

/* Instructor Contact Unlock */
.contact-unlock-card {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
}

.blurred-contact {
    filter: blur(6px);
    user-select: none;
    pointer-events: none;
}

.contact-line {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px dashed #f0f0f0;
}

.contact-line:last-child {
    border-bottom: none;
}

.stat-item {
    text-align: center;
    padding: 20px;
    border-right: 1px solid #e0e0e0;
}

.stat-item:last-child {
    border-right: none;
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 5px;
}

.stat-label {
    color: #6c757d;
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.teacher-bio-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    height: 100%;
}

.social-links {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.social-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: #667eea;
    color: white;
    transform: translateY(-3px);
}

/* Section Tabs */
.section-tabs {
    background: white;
    border-radius: 50px;
    padding: 5px;
    display: inline-flex;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 40px;
}

.section-tab {
    padding: 12px 30px;
    border-radius: 50px;
    cursor: pointer;
    font-weight: 600;
    color: #6c757d;
    transition: all 0.3s ease;
}

.section-tab.active {
    background: #667eea;
    color: white;
}

.section-tab i {
    margin-right: 8px;
}

/* Course Card */
.course-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
}

.course-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
}

.course-image {
    height: 200px;
    position: relative;
    overflow: hidden;
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.course-card:hover .course-image img {
    transform: scale(1.1);
}

.course-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    z-index: 2;
}

.course-badge.free {
    background: #28a745;
    color: white;
}

.course-badge.paid {
    background: #ffc107;
    color: #333;
}

.course-content {
    padding: 20px;
}

.course-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #333;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.course-meta {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
    color: #6c757d;
    font-size: 13px;
}

.course-meta i {
    color: #667eea;
    margin-right: 5px;
}

.course-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

.course-price {
    font-size: 20px;
    font-weight: 700;
    color: #667eea;
}

.course-price.free {
    color: #28a745;
}

.btn-course {
    padding: 8px 20px;
    border-radius: 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-course:hover {
    transform: translateX(5px);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

/* Test Series Card */
.test-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid #f0f0f0;
}

.test-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
    border-color: #667eea;
}

.test-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.test-header::after {
    content: '\f080';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    right: -10px;
    bottom: -10px;
    font-size: 80px;
    opacity: 0.1;
    color: white;
}

.test-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 5px;
    position: relative;
    z-index: 2;
}

.test-category {
    font-size: 13px;
    opacity: 0.9;
    position: relative;
    z-index: 2;
}

.test-body {
    padding: 20px;
}

.test-stats {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px dashed #f0f0f0;
}

.test-stat {
    text-align: center;
}

.test-stat-value {
    font-size: 18px;
    font-weight: 700;
    color: #333;
}

.test-stat-label {
    font-size: 11px;
    color: #6c757d;
    text-transform: uppercase;
}

.popularity-badge {
    background: #ffc107;
    color: #333;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 15px;
}

.popularity-badge i {
    color: #dc3545;
}

.test-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.test-price {
    font-size: 18px;
    font-weight: 700;
    color: #28a745;
}

.test-price.paid {
    color: #667eea;
}

.attempts-count {
    color: #6c757d;
    font-size: 13px;
}

.attempts-count i {
    color: #ffc107;
    margin-right: 5px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 15px;
}

.empty-state i {
    font-size: 60px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h4 {
    color: #495057;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 0;
}

/* Pagination */
.pagination-wrapper {
    margin-top: 40px;
}

.pagination {
    justify-content: center;
    gap: 5px;
}

.page-link {
    border: none;
    padding: 10px 18px;
    border-radius: 8px !important;
    color: #667eea;
    font-weight: 500;
    transition: all 0.3s ease;
}

.page-link:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: #667eea;
    color: white;
}

.page-item.disabled .page-link {
    background: #f8f9fa;
    color: #dee2e6;
}

/* Responsive */
@media (max-width: 768px) {
    .teacher-avatar-large {
        width: 150px;
        height: 150px;
    }
    
    .stat-item {
        border-right: none;
        border-bottom: 1px solid #e0e0e0;
        padding: 15px;
    }
    
    .stat-item:last-child {
        border-bottom: none;
    }
    
    .section-tabs {
        flex-direction: column;
        border-radius: 15px;
        width: 100%;
    }
    
    .section-tab {
        text-align: center;
    }
}
</style>

<!-- Teacher Profile Hero Section -->
<section class="teacher-profile-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3 text-center text-lg-start mb-4 mb-lg-0">
                <img src="{{ $teacher->profile_image_url }}" alt="{{ $teacher->first_name }}" 
                     class="teacher-avatar-large">
            </div>
            <div class="col-lg-9 text-center text-lg-start">
                <h1 class="display-5 fw-bold mb-3">{{ $teacher->first_name }}</h1>
                <p class="lead mb-3">
                    @if($teacher->specialization)
                        <i class="fas fa-chalkboard-teacher me-2"></i>{{ $teacher->specialization }}
                    @endif
                    @if($teacher->experience)
                        <span class="mx-3">|</span>
                        <i class="fas fa-briefcase me-2"></i>{{ $teacher->experience }}+ Years Experience
                    @endif
                </p>
                <div class="d-flex justify-content-center justify-content-lg-start gap-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-star text-warning me-2"></i>
                        <span>{{ $averageRating }} ({{ $totalReviews }} reviews)</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users text-info me-2"></i>
                        <span>{{ $totalStudents }}+ Students</span>
                    </div>
                </div>
                @if($teacher->qualification)
                <p class="lead mb-0 mt-3">
                    <i class="fas fa-graduation-cap me-2"></i>
                    <strong>Qualification:</strong> {{ $teacher->qualification }}
                </p>
                @endif

                @php
                    $localityParts = array_filter([
                        $teacher->address,
                        $teacher->city,
                        $teacher->state,
                        $teacher->country,
                    ]);
                @endphp
                @if(!empty($localityParts) || !empty($teacher->zip_code))
                <p class="lead mb-0 mt-3">
                    @if(!empty($localityParts))
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <strong>Locality:</strong> {{ implode(', ', $localityParts) }}
                    @endif
                    @if(!empty($teacher->zip_code))
                        @if(!empty($localityParts))
                            <span class="mx-3">|</span>
                        @endif
                        <i class="fas fa-map-pin me-2"></i>
                        <strong>Pincode:</strong> {{ $teacher->zip_code }}
                    @endif
                </p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Teacher Stats Section -->
<section class="container">
    <div class="teacher-stats-card">
        <div class="row g-0">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalCourses }}</div>
                    <div class="stat-label">Courses</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalTestSeries }}</div>
                    <div class="stat-label">Test Series</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalStudents }}+</div>
                    <div class="stat-label">Students</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalReviews }}</div>
                    <div class="stat-label">Reviews</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Instructor Contact Details (PayU unlock) -->
<section class="container mt-4">
    <div class="contact-unlock-card">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h5 class="mb-2 fw-bold">Instructor Contact Details</h5>
                <p class="text-muted mb-3">Pay now if you need details.</p>

                <div class="{{ $hasPaidForContact ? '' : 'blurred-contact' }}">
                    <div class="contact-line">
                        <i class="fas fa-envelope text-primary"></i>
                        <div>
                            <div class="small text-muted">Email</div>
                            <div class="fw-semibold">{{ $teacher->email ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="contact-line">
                        <i class="fas fa-phone-alt text-success"></i>
                        <div>
                            <div class="small text-muted">Phone</div>
                            <div class="fw-semibold">{{ $teacher->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                @if($hasPaidForContact)
                    <span class="badge bg-success px-3 py-2">Unlocked</span>
                @else
                    <div class="mb-2">
                        <span class="text-muted text-decoration-line-through">
                            ₹{{ number_format($instructorContactOriginalPrice, 2) }}
                        </span>
                        <span class="ms-2 fw-bold text-primary" style="font-size: 22px;">
                            ₹{{ number_format($instructorContactPayablePrice, 2) }}
                        </span>
                    </div>

                    <button type="button" class="btn btn-success btn-lg" id="instructorPayNowBtn">
                        <i class="fas fa-rupee-sign me-2"></i> Pay Now
                    </button>
                    <div class="text-muted small mt-2">Secure payment powered by PayU</div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Teacher Bio Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="teacher-bio-card">
                    <h4 class="mb-4">About <span class="text-primary">{{ $teacher->first_name }}</span></h4>
                    
                    @if($teacher->bio)
                        <p class="mb-4">{{ $teacher->bio }}</p>
                    @else
                        <p class="mb-4">Experienced educator dedicated to helping students achieve their academic goals through comprehensive courses and test series.</p>
                    @endif

                    @if($teacher->expertise)
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="fas fa-trophy text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Expertise</h6>
                                    <p class="text-muted mb-0">{{ $teacher->expertise }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="social-links">
                        @if($teacher->facebook)
                        <a href="{{ $teacher->facebook }}" class="social-link" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        @endif
                        @if($teacher->twitter)
                        <a href="{{ $teacher->twitter }}" class="social-link" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                        @endif
                        @if($teacher->linkedin)
                        <a href="{{ $teacher->linkedin }}" class="social-link" target="_blank">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        @endif
                        @if($teacher->youtube)
                        <a href="{{ $teacher->youtube }}" class="social-link" target="_blank">
                            <i class="fab fa-youtube"></i>
                        </a>
                        @endif
                        @if($teacher->website)
                        <a href="{{ $teacher->website }}" class="social-link" target="_blank">
                            <i class="fas fa-globe"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Teacher Content Section -->
<section class="pb-5">
    <div class="container">
        <!-- Section Tabs -->
        <div class="text-center mb-5">
            <div class="section-tabs">
                <div class="section-tab active" data-section="courses" onclick="showSection('courses', this)">
                    <i class="fas fa-book-open"></i> Courses ({{ $totalCourses }})
                </div>
                <div class="section-tab" data-section="testseries" onclick="showSection('testseries', this)">
                    <i class="fas fa-clipboard-list"></i> Test Series ({{ $totalTestSeries }})
                </div>
                <div class="section-tab" data-section="estore" onclick="showSection('estore', this)">
                    <i class="fas fa-store"></i> E-Store ({{ $totalEstoreProducts }})
                </div>
            </div>
        </div>

        <!-- Courses Section -->
        <div id="courses-section" class="content-section">
            @if($courses->count() > 0)
                <div class="row g-4">
                    @foreach($courses as $course)
                    <div class="col-lg-4 col-md-6">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}">
                                <div class="course-badge {{ $course->is_free ? 'free' : 'paid' }}">
                                    {{ $course->is_free ? 'Free' : 'Paid' }}
                                </div>
                            </div>
                            <div class="course-content">
                                <h3 class="course-title">{{ $course->title }}</h3>
                                
                                <div class="course-meta">
                                    <span title="Lessons">
                                        <i class="fas fa-play-circle"></i> {{ $course->total_lessons ?? 0 }} Lessons
                                    </span>
                                    <span title="Students">
                                        <i class="fas fa-users"></i> {{ $course->enrollments_count ?? 0 }} Students
                                    </span>
                                </div>

                                @if($course->short_description)
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($course->short_description, 80) }}
                                </p>
                                @endif

                                <div class="course-footer">
                                    <div class="course-price {{ $course->is_free ? 'free' : '' }}">
                                        @if($course->is_free)
                                            FREE
                                        @else
                                            ₹{{ number_format($course->final_price, 2) }}
                                            @if($course->discount_price)
                                            <small class="text-muted text-decoration-line-through ms-2">
                                                ₹{{ number_format($course->price, 2) }}
                                            </small>
                                            @endif
                                        @endif
                                    </div>
                                    <a href="{{ route('courses.show', $course->slug) }}" class="btn-course">
                                        View Course <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Courses Pagination -->
                @if($courses->hasPages())
                <div class="pagination-wrapper">
                    {{ $courses->withQueryString()->fragment('courses')->links() }}
                </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <h4>No Courses Available</h4>
                    <p>This instructor hasn't created any courses yet.</p>
                </div>
            @endif
        </div>

        <!-- Test Series Section (Initially Hidden) -->
        <div id="testseries-section" class="content-section" style="display: none;">
            @if($testSeries->count() > 0)
                <div class="row g-4">
                    @foreach($testSeries as $test)
                    <div class="col-lg-4 col-md-6">
                        <div class="test-card">
                            <div class="test-header">
                                <div class="test-title">{{ $test->title }}</div>
                                @if($test->category)
                                <div class="test-category">
                                    <i class="fas fa-folder me-1"></i> {{ $test->category->name }}
                                </div>
                                @endif
                            </div>
                            <div class="test-body">
                                <!-- Popularity Indicator -->
                                @if($test->test_attempts_count > 0)
                                <div class="popularity-badge">
                                    <i class="fas fa-fire"></i>
                                    {{ $test->test_attempts_count }} {{ Str::plural('attempt', $test->test_attempts_count) }}
                                </div>
                                @endif

                                <div class="test-stats">
                                    <div class="test-stat">
                                        <div class="test-stat-value">{{ $test->total_questions ?? 0 }}</div>
                                        <div class="test-stat-label">Questions</div>
                                    </div>
                                    <div class="test-stat">
                                        <div class="test-stat-value">{{ $test->total_marks ?? 0 }}</div>
                                        <div class="test-stat-label">Marks</div>
                                    </div>
                                    <div class="test-stat">
                                        <div class="test-stat-value">{{ $test->duration ?? 0 }}</div>
                                        <div class="test-stat-label">Minutes</div>
                                    </div>
                                </div>

                                @if($test->description)
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($test->description, 80) }}
                                </p>
                                @endif

                                <div class="test-footer">
                                    <div class="test-price {{ $test->is_paid ? 'paid' : '' }}">
                                        @if($test->is_paid)
                                            ₹{{ number_format($test->price, 2) }}
                                        @else
                                            <i class="fas fa-gift me-1"></i> FREE
                                        @endif
                                    </div>
                                    <div class="attempts-count">
                                        <i class="fas fa-users"></i> {{ $test->test_attempts_count ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 border-top">
                                <a href="{{ route('test-series.show', $test->slug) }}" class="btn btn-outline-primary w-100">
                                    View Test Series <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Test Series Pagination -->
                @if($testSeries->hasPages())
                <div class="pagination-wrapper">
                    {{ $testSeries->withQueryString()->fragment('testseries')->links() }}
                </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fas fa-clipboard-list"></i>
                    <h4>No Test Series Available</h4>
                    <p>This instructor hasn't created any test series yet.</p>
                </div>
            @endif
        </div>

        <!-- E-Store Section -->
        <div id="estore-section" class="content-section" style="display: none;">
            @if($estoreProducts->count() > 0)
                <div class="row g-4">
                    @foreach($estoreProducts as $product)
                    <div class="col-lg-4 col-md-6">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ $product->first_image_url }}"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';"
                                     alt="{{ $product->title }}">
                                <div class="course-badge {{ $product->pricing_type === 'free' ? 'free' : 'paid' }}">
                                    {{ $product->pricing_type === 'free' ? 'Free' : 'Paid' }}
                                </div>
                            </div>
                            <div class="course-content">
                                <h3 class="course-title">{{ Str::limit($product->title, 60) }}</h3>
                                <div class="course-meta">
                                    @if($product->class)
                                    <span title="Class">
                                        <i class="fas fa-graduation-cap"></i> {{ $product->class }}
                                    </span>
                                    @endif
                                    @if($product->subject)
                                    <span title="Subject">
                                        <i class="fas fa-book"></i> {{ $product->subject }}
                                    </span>
                                    @endif
                                </div>
                                @if($product->description)
                                <p class="text-muted small mb-3">
                                    {{ Str::limit(strip_tags($product->description), 80) }}
                                </p>
                                @endif
                                <div class="course-footer">
                                    <div class="course-price {{ $product->pricing_type === 'free' ? 'free' : '' }}">
                                        @if($product->pricing_type === 'free')
                                            FREE
                                        @else
                                            ₹{{ number_format($product->price, 2) }}
                                        @endif
                                    </div>
                                    <a href="{{ estore_show_url($product) }}" class="btn-course">
                                        View Product <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($estoreProducts->hasPages())
                <div class="pagination-wrapper">
                    {{ $estoreProducts->withQueryString()->fragment('estore')->links() }}
                </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fas fa-store"></i>
                    <h4>No E-Store Products</h4>
                    <p>This instructor hasn't added any e-store products yet.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<script>
function showSection(section, tabEl) {
    document.querySelectorAll('.section-tab').forEach(tab => tab.classList.remove('active'));

    if (tabEl) {
        tabEl.classList.add('active');
    } else {
        document.querySelector(`.section-tab[data-section="${section}"]`)?.classList.add('active');
    }

    ['courses', 'testseries', 'estore'].forEach(name => {
        const el = document.getElementById(`${name}-section`);
        if (el) {
            el.style.display = name === section ? 'block' : 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash.replace('#', '');
    if (hash === 'testseries' || hash === 'estore') {
        showSection(hash);
    }
});
</script>
@endsection

@push('modals')
@if(!$hasPaidForContact)
<div class="modal fade payment-modal" id="instructorPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff;">
                <h5 class="modal-title">
                    <i class="fas fa-lock-open me-2"></i> Unlock Contact Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <form id="instructorPaymentForm">
                            @csrf
                            <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required
                                       value="{{ old('name', auth()->user()->name ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" required
                                       value="{{ old('email', auth()->user()->email ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone" required
                                       value="{{ old('phone', auth()->user()->phone ?? '') }}">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="payment-summary p-3 bg-light rounded">
                            <h6 class="mb-3 fw-bold">Order Summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Contact details: {{ $teacher->first_name }}</span>
                                <span>₹{{ number_format($instructorContactPayablePrice, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax</span>
                                <span>₹0.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span class="text-success">₹{{ number_format($instructorContactPayablePrice, 2) }}</span>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <p class="text-muted small mb-0">Secure payment powered by PayU</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="instructorProceedPaymentBtn">
                    <i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($instructorContactPayablePrice, 2) }}
                </button>
            </div>
        </div>
    </div>
</div>
@endif
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const instructorIsLoggedIn = @json(auth()->check());
const instructorBuyUrl = @json(route('instructor.buy', ['teacher' => instructor_public_slug($teacher)]));

$(function () {
    $('#instructorPayNowBtn').on('click', function () {
        if (!instructorIsLoggedIn) {
            window.location.href = instructorBuyUrl;
            return;
        }
        $('#instructorPaymentModal').modal('show');
    });

    // If redirected back after login, open modal automatically
    const params = new URLSearchParams(window.location.search);
    if (params.get('buy') === '1') {
        if ($('#instructorPaymentModal').length) {
            $('#instructorPaymentModal').modal('show');
        }
    }

    $('#instructorProceedPaymentBtn').on('click', function () {
        const form = $('#instructorPaymentForm');
        let isValid = true;

        form.find('[required]').each(function () {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            alert('Please fill all required fields.');
            return;
        }

        const formData = new FormData(form[0]);
        const payload = {
            teacher_id: {{ $teacher->id }},
            name: formData.get('name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
        };

        $('#instructorProceedPaymentBtn').prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

        fetch(@json(route('payment.instructor.payu.create-order')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify(payload)
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Unable to start payment.');
                return;
            }

            const payuForm = document.createElement('form');
            payuForm.method = 'POST';
            payuForm.action = data.action_url;
            Object.entries(data.params).forEach(([k, v]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = k;
                input.value = v ?? '';
                payuForm.appendChild(input);
            });
            document.body.appendChild(payuForm);
            payuForm.submit();
        })
        .catch(() => alert('Something went wrong. Please try again.'))
        .finally(() => {
            $('#instructorProceedPaymentBtn').prop('disabled', false)
                .html('<i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($instructorContactPayablePrice, 2) }}');
        });
    });
});
</script>
@endpush