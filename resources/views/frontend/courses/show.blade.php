@extends('frontend.layouts.app')
@section('title', $title)

@if(!empty($structuredData))
@push('structured_data')
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endif

@section('content')
<style>
.course-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 80px 0;
    color: white;
    margin-top: 163px;
}

.course-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    margin-right: 10px;
    margin-bottom: 10px;
}

.course-meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.course-meta-item i {
    width: 20px;
    color: #4CAF50;
}

.course-sidebar {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    position: sticky;
    top: 20px;
}

.enroll-btn {
    width: 100%;
    padding: 15px;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 15px;
}

.course-tabs {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.nav-tabs {
    border-bottom: 2px solid #f0f0f0;
    padding: 0 20px;
}

.nav-tabs .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    padding: 15px 20px;
    font-weight: 600;
    color: #666;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link:hover {
    color: #4CAF50;
}

.nav-tabs .nav-link.active {
    color: #4CAF50;
    border-bottom-color: #4CAF50;
    background: none;
}

.tab-content {
    padding: 30px;
}

.section-card {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    margin-bottom: 15px;
    overflow: hidden;
}

.section-header {
    background: #f8f9fa;
    padding: 15px 20px;
    border-bottom: 1px solid #e0e0e0;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-content {
    padding: 20px;
}

.lesson-item {
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 15px;
}

.lesson-item:last-child {
    border-bottom: none;
}

.lesson-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
}

.lesson-icon.video { background: #4CAF50; }
.lesson-icon.article { background: #2196F3; }
.lesson-icon.quiz { background: #FF9800; }
.lesson-icon.assignment { background: #9C27B0; }

.preview-badge {
    background: #FF9800;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 11px;
    margin-left: 10px;
}

.instructor-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 25px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.instructor-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #f0f0f0;
}

.instructor-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.rating-stars {
    color: #FFC107;
}

.review-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.pdf-access-card {
    background: #fff5f5;
    border: 2px solid #dc3545;
    border-radius: 10px;
    padding: 25px;
    text-align: center;
    margin-top: 20px;
}

.pdf-icon {
    font-size: 4rem;
    color: #dc3545;
    margin-bottom: 15px;
}

.qr-code-container {
    background: white;
    border: 2px dashed #ddd;
    border-radius: 10px;
    padding: 20px;
    margin: 20px auto;
    max-width: 300px;
}

.payment-options {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-top: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.payment-option {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option:hover {
    border-color: #4CAF50;
    background: #f8fff9;
}

.payment-option.selected {
    border-color: #4CAF50;
    background: #f8fff9;
}

.similar-course-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
}

.similar-course-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.similar-course-image {
    height: 150px;
    overflow: hidden;
}

.similar-course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.similar-course-card:hover .similar-course-image img {
    transform: scale(1.1);
}

.similar-course-content {
    padding: 15px;
}

.course-preview-wrap {
    display: flex;
    justify-content: flex-start;
    margin-bottom: 1rem;
}

.course-preview-video {
    position: relative;
    width: 100%;
    max-width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    background: #000;
}

.course-preview-video.is-short {
    width: 280px;
    max-width: 100%;
    height: 420px;
    aspect-ratio: auto;
}

.course-preview-video iframe,
.course-preview-video video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
    object-fit: cover;
}

@media (max-width: 575px) {
    .course-preview-video.is-short {
        width: 100%;
        height: 360px;
    }
}
</style>

<!-- Course Hero Section -->
<div class="course-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="mb-4">
                    @if($course->is_free)
                        <span class="course-badge bg-success">Free Course</span>
                    @else
                        <span class="course-badge bg-warning">Paid Course</span>
                    @endif
                    @if($course->is_featured)
                        <span class="course-badge bg-primary">Featured</span>
                    @endif
                    @if($course->has_course_pdf)
                        <span class="course-badge bg-danger">
                            <i class="fas fa-file-pdf me-1"></i> PDF Material
                        </span>
                    @endif
                </div>
                
                <h1 class="display-5 fw-bold mb-4">{{ $course->title }}</h1>
                <p class="lead mb-4">{{ $course->short_description }}</p>
                
                <div class="row">
                    <div class="col-md-6">
                        @if($course->instructor)
                        <div class="course-meta-item">
                            <i class="fas fa-user-graduate"></i>
                            <span>Instructor: {{ $course->instructor->name }}</span>
                        </div>
                        @endif
                        <div class="course-meta-item">
                            <i class="fas fa-layer-group"></i>
                            <span>Category: {{ $course->category->name ?? 'N/A' }}</span>
                        </div>
                        <div class="course-meta-item">
                            <i class="fas fa-signal"></i>
                            <span>Level: {{ ucfirst($course->level) }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="course-meta-item">
                            <i class="fas fa-play-circle"></i>
                            <span>{{ $totalLessons }} Lessons</span>
                        </div>
                        <div class="course-meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Duration: {{ $totalDuration }}</span>
                        </div>
                        <div class="course-meta-item">
                            <i class="fas fa-star"></i>
                            <span>Rating: {{ $averageRating }}/5 ({{ $totalReviews }} reviews)</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="text-center">
                    <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" 
                         class="img-fluid rounded shadow" style="max-height: 250px;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course Content -->
<div class="container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8 mb-5">
            <!-- Course Tabs -->
            <div class="course-tabs">
                <ul class="nav nav-tabs" id="courseTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" 
                                data-bs-target="#overview" type="button">Overview</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="curriculum-tab" data-bs-toggle="tab" 
                                data-bs-target="#curriculum" type="button">Curriculum</button>
                    </li>
                    @if($course->has_materials)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="materials-tab" data-bs-toggle="tab" 
                                data-bs-target="#materials" type="button">
                            Materials <span class="badge bg-danger ms-1">{{ $course->materials_count }}</span>
                        </button>
                    </li>
                    @endif
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="instructor-tab" data-bs-toggle="tab" 
                                data-bs-target="#instructor" type="button">Instructor</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                                data-bs-target="#reviews" type="button">Reviews</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="courseTabContent">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        @if($course->video_preview_url)
                        <div class="mb-4">
                            <h3 class="mb-3">Course Preview</h3>
                            @include('frontend.courses.partials.video-preview')
                        </div>
                        @endif

                        <h3 class="mb-4">Course Overview</h3>
                        <div class="mb-4">
                            {!! $course->description !!}
                        </div>
                        
                        @if($course->requirements)
                        <div class="mb-4">
                            <h4>Requirements</h4>
                            <p>{{ $course->requirements }}</p>
                        </div>
                        @endif
                        
                        @if($course->learning_outcomes)
                        <div class="mb-4">
                            <h4>What You'll Learn</h4>
                            <p>{{ $course->learning_outcomes }}</p>
                        </div>
                        @endif
                        
                        @if($course->has_course_pdf)
                        <div class="pdf-access-card">
                            <div class="pdf-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <h4>Course Material Available</h4>
                            <p class="mb-3">{{ $course->pdf_description ?? 'Download comprehensive study material for this course.' }}</p>
                            
                            @if($isEnrolled)
                                <a href="{{ $course->course_pdf_url }}" target="_blank" class="btn btn-success">
                                    <i class="fas fa-download me-2"></i> Download PDF
                                </a>
                            @else
                                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#pdfAccessModal">
                                    <i class="fas fa-lock me-2"></i> Access PDF Material
                                </button>
                                <p class="text-muted mt-2 mb-0">
                                    @if($course->is_free)
                                        Enroll in this free course to access the PDF.
                                    @else
                                        Enroll and complete payment to access the PDF material.
                                    @endif
                                </p>
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    <!-- Curriculum Tab -->
                    <div class="tab-pane fade" id="curriculum" role="tabpanel">
                        <h3 class="mb-4">Course Curriculum</h3>
                        
                        @if($course->sections->count() > 0)
                            @foreach($course->sections as $section)
                            <div class="section-card">
                                <div class="section-header" data-bs-toggle="collapse" 
                                     data-bs-target="#section{{ $section->id }}">
                                    <div>
                                        <h5 class="mb-1">{{ $section->title }}</h5>
                                        <small class="text-muted">
                                            {{ $section->lessons->count() }} lessons • 
                                            {{ floor($section->lessons->sum('video_duration') / 60) }} min
                                        </small>
                                    </div>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                                <div class="collapse" id="section{{ $section->id }}">
                                    <div class="section-content">
                                        @if($section->lessons->count() > 0)
                                            @foreach($section->lessons as $lesson)
                                            <div class="lesson-item">
                                                <div class="lesson-icon {{ $lesson->lesson_type }}">
                                                    @if($lesson->lesson_type == 'video')
                                                        <i class="fas fa-play"></i>
                                                    @elseif($lesson->lesson_type == 'article')
                                                        <i class="fas fa-file-alt"></i>
                                                    @elseif($lesson->lesson_type == 'quiz')
                                                        <i class="fas fa-question-circle"></i>
                                                    @else
                                                        <i class="fas fa-tasks"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">
                                                        {{ $lesson->title }}
                                                        @if($lesson->is_preview && !$isEnrolled)
                                                            <span class="preview-badge">Preview</span>
                                                        @endif
                                                    </h6>
                                                    @if($lesson->description)
                                                        <p class="text-muted mb-0 small">{{ $lesson->description }}</p>
                                                    @endif
                                                </div>
                                                <div class="text-muted">
                                                    <small>{{ floor($lesson->video_duration / 60) }} min</small>
                                                </div>
                                            </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted text-center mb-0">No lessons in this section yet.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                <h5>No Curriculum Added Yet</h5>
                                <p class="text-muted">Course content will be added soon.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Materials Tab -->
                    @if($course->has_materials)
                    <div class="tab-pane fade" id="materials" role="tabpanel">
                        <h3 class="mb-4">Course Materials</h3>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h4 class="mb-1">All Course Materials</h4>
                                        <p class="text-muted mb-0">Complete package with {{ $course->materials_count }} PDFs</p>
                                    </div>
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-file-pdf me-1"></i> {{ $course->materials_count }} PDFs
                                    </span>
                                </div>
                                
                                @if($isEnrolled)
                                    <div class="alert alert-success mb-4">
                                        <i class="fas fa-check-circle me-2"></i>
                                        You have full access to all course materials.
                                    </div>
                                    
                                    <!-- Download All -->
                                    <div class="text-center mb-4 p-4 bg-light rounded">
                                        <i class="fas fa-file-archive fa-3x text-primary mb-3"></i>
                                        <h5>Download All Materials</h5>
                                        <p class="text-muted mb-3">Get all {{ $course->materials_count }} PDFs in a single ZIP file</p>
                                        <a href="{{ route('courses.materials.download.all', $course->slug) }}" 
                                        class="btn btn-primary btn-lg">
                                            <i class="fas fa-download me-2"></i> Download All (ZIP)
                                        </a>
                                    </div>
                                    
                                    <!-- Individual Materials List -->
                                    <h5 class="mb-3">Individual Materials:</h5>
                                    @foreach($materials as $material)
                                    <div class="material-item mb-3 p-3 border rounded">
                                        <div class="d-flex align-items-center">
                                            <div class="material-icon" style="background: #dc3545; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px; flex-shrink: 0;">
                                                <i class="fas fa-file-pdf"></i>
                                            </div>
                                            <div class="ms-3 flex-grow-1">
                                                <h6 class="mb-1">{{ $material->title }}</h6>
                                                @if($material->description)
                                                    <p class="text-muted mb-1 small">{{ $material->description }}</p>
                                                @endif
                                                <div class="d-flex gap-3">
                                                    <small class="text-muted">
                                                        <i class="fas fa-database me-1"></i> {{ $material->file_size_formatted }}
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="fas fa-download me-1"></i> {{ $material->download_count }} downloads
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="btn-group">
                                                <a href="{{ route('courses.materials.download', ['slug' => $course->slug, 'material' => $material->id]) }}" 
                                                class="btn btn-sm btn-success">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <a href="{{ route('courses.materials.view', ['slug' => $course->slug, 'material' => $material->id]) }}" 
                                                class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="alert alert-warning mb-4">
                                        <i class="fas fa-lock me-2"></i>
                                        Enroll in this course to access all {{ $course->materials_count }} PDF materials.
                                    </div>
                                    
                                    <!-- Preview Materials -->
                                    <div class="text-center mb-4 p-4 bg-light rounded">
                                        <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                        <h5>Preview Materials</h5>
                                        <p class="text-muted mb-3">See what's included before you enroll</p>
                                        <a href="{{ route('courses.materials.preview', $course->slug) }}" 
                                        class="btn btn-danger">
                                            <i class="fas fa-eye me-2"></i> Preview Materials
                                        </a>
                                    </div>
                                    
                                    <!-- Enroll Button -->
                                    <div class="text-center">
                                        @if($course->is_free)
                                            <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-user-plus me-2"></i> Enroll for Free
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-primary btn-lg" id="coursePurchaseBtn">
                                                <i class="fas fa-shopping-cart me-2"></i> Purchase Now
                                            </button>
                                        @endif
                                        <p class="text-muted mt-2">
                                            Get instant access to all {{ $course->materials_count }} materials
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Instructor Tab -->
                    <div class="tab-pane fade" id="instructor" role="tabpanel">
                        @if($course->instructor)
                        <div class="instructor-card">
                            <div class="instructor-avatar">
                                <img src="{{ $course->instructor->avatar_url ?? asset('assets/admin/images/default-avatar.jpg') }}"
                                     alt="{{ $course->instructor->name }}">
                            </div>
                            <div class="instructor-info">
                                <h3>{{ $course->instructor->name }}</h3>
                                <p class="text-muted mb-3">{{ $course->instructor->designation ?? 'Professional Instructor' }}</p>

                                @if($course->instructor->bio)
                                    <p class="mb-3">{{ $course->instructor->bio }}</p>
                                @endif

                                <div class="d-flex gap-3">
                                    <div>
                                        <h5 class="mb-0">10</h5>
                                        <small class="text-muted">Courses</small>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">{{ $course->instructor->total_students ?? 0 }}</h5>
                                        <small class="text-muted">Students</small>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">{{ $course->instructor->average_rating ?? '5.0' }}</h5>
                                        <small class="text-muted">Rating</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-user-slash fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">This course is offered directly by the platform and is not tied to a specific instructor.</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Reviews Tab -->
                    <div class="tab-pane fade" id="reviews" role="tabpanel">
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <div class="text-center p-4 bg-light rounded">
                                    <h1 class="display-4 fw-bold text-primary">{{ $averageRating }}</h1>
                                    <div class="rating-stars mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($averageRating))
                                                <i class="fas fa-star"></i>
                                            @elseif($i - 0.5 <= $averageRating)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <p class="text-muted mb-0">{{ $totalReviews }} Reviews</p>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <!-- Rating distribution can be added here -->
                            </div>
                        </div>
                        
                        @if($course->reviews->count() > 0)
                            @foreach($course->reviews->where('is_approved', true)->take(5) as $review)
                            <div class="review-card">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="{{ $review->user->avatar_url ?? asset('assets/admin/images/default-avatar.jpg') }}" 
                                         alt="{{ $review->user->name }}" class="rounded-circle me-3" width="50" height="50">
                                    <div>
                                        <h6 class="mb-0">{{ $review->user->name }}</h6>
                                        <div class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="ms-auto text-muted">
                                        <small>{{ $review->created_at->format('d M, Y') }}</small>
                                    </div>
                                </div>
                                @if($review->review)
                                    <p class="mb-0">{{ $review->review }}</p>
                                @endif
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <h5>No Reviews Yet</h5>
                                <p class="text-muted">Be the first to review this course.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Similar Courses -->
            @if($similarCourses->count() > 0)
            <div class="mt-5">
                <h3 class="mb-4">Similar Courses</h3>
                <div class="row g-4">
                    @foreach($similarCourses as $similar)
                    <div class="col-md-6">
                        <a href="{{ route('courses.show', $similar->slug) }}" class="text-decoration-none">
                            <div class="similar-course-card">
                                <div class="similar-course-image">
                                    <img src="{{ $similar->thumbnail_url }}" alt="{{ $similar->title }}">
                                </div>
                                <div class="similar-course-content">
                                    <h6 class="mb-2">{{ Str::limit($similar->title, 40) }}</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            @if($similar->is_free)
                                                <span class="badge bg-success">Free</span>
                                            @else
                                                <span class="text-primary fw-bold">₹{{ number_format($similar->final_price, 2) }}</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-play-circle"></i> {{ $similar->total_lessons }} lessons
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4 mb-5">
            <div class="course-sidebar">
                <!-- Price & Enrollment -->
                <div class="text-center mb-4">
                    @if($course->is_free)
                        <h1 class="text-success mb-3">FREE</h1>
                    @else
                        <div class="mb-3">
                            @if($course->discount_price)
                                <div class="text-muted text-decoration-line-through">₹{{ number_format($course->price, 2) }}</div>
                            @endif
                            <h1 class="text-primary">₹{{ number_format($course->final_price, 2) }}</h1>
                            @if($course->discount_price)
                                <span class="badge bg-danger">{{ $course->discount_percentage }}% OFF</span>
                            @endif
                        </div>
                    @endif
                    
                    @if($isEnrolled)
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            You are enrolled in this course
                        </div>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-success enroll-btn">
                            <i class="fas fa-play-circle me-2"></i> Continue Learning
                        </a>
                    @else
                        <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary enroll-btn">
                                @if($course->is_free)
                                    <i class="fas fa-user-plus me-2"></i> Enroll for Free
                                @else
                                    <i class="fas fa-shopping-cart me-2"></i> Enroll Now
                                @endif
                            </button>
                        </form>
                    @endif
                </div>
                
                <!-- Course Info -->
                <div class="mb-4">
                    <h5 class="mb-3">This Course Includes:</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-play-circle text-success me-2"></i>
                            {{ $totalLessons }} on-demand video lessons
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock text-info me-2"></i>
                            {{ $totalDuration }} total duration
                        </li>
                        @if($course->has_course_pdf)
                        <li class="mb-2">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            Downloadable PDF resources
                        </li>
                        @endif
                        @if($course->certificate_available)
                        <li class="mb-2">
                            <i class="fas fa-certificate text-warning me-2"></i>
                            Certificate of completion
                        </li>
                        @endif
                        @if($course->lifetime_access)
                        <li class="mb-2">
                            <i class="fas fa-infinity text-primary me-2"></i>
                            Lifetime access
                        </li>
                        @elseif($course->access_duration_days)
                        <li class="mb-2">
                            <i class="fas fa-calendar-alt text-secondary me-2"></i>
                            {{ $course->access_duration_days }} days access
                        </li>
                        @endif
                        <li class="mb-2">
                            <i class="fas fa-mobile-alt text-dark me-2"></i>
                            Access on mobile and desktop
                        </li>
                    </ul>
                </div>
                
                <!-- Share Course -->
                <div class="mb-4">
                    <h5 class="mb-3">Share this course:</h5>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-sm">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-dark btn-sm">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Guarantee -->
                <div class="alert alert-light border">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-shield-alt text-success fa-2x me-3"></i>
                        <div>
                            <h6 class="mb-0">30-Day Money-Back Guarantee</h6>
                            <small class="text-muted">Full refund if you're not satisfied</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PDF Access Modal -->
<div class="modal fade" id="pdfAccessModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Access Course Material</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                    <h4>{{ $course->course_pdf_name ?? 'Course Material' }}</h4>
                    @if($course->pdf_description)
                        <p class="text-muted">{{ $course->pdf_description }}</p>
                    @endif
                </div>
                
                @if($course->is_free)
                    <!-- Free Course PDF Access -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        This is a free course. Enroll now to access the PDF material.
                    </div>
                    <form action="{{ route('courses.enroll', $course->id) }}" method="POST" class="text-center">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus me-2"></i> Enroll for Free
                        </button>
                    </form>
                @else
                    <!-- Paid Course PDF Access -->
                    <div class="alert alert-warning">
                        <i class="fas fa-lock me-2"></i>
                        This course material is available for enrolled students only.
                    </div>
                    
                    <div class="payment-options">
                        <h5 class="mb-3">Complete Payment to Access</h5>
                        
                        <div class="mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-pdf fa-2x text-danger me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Course Material</h6>
                                            <small class="text-muted">Includes study notes and resources</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <h4 class="text-primary mb-0">₹{{ number_format($course->final_price, 2) }}</h4>
                                    @if($course->discount_price)
                                        <small class="text-muted text-decoration-line-through">₹{{ number_format($course->price, 2) }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Methods -->
                        <h6 class="mb-3">Choose Payment Method:</h6>
                        <div class="mb-3">
                            <div class="payment-option" onclick="selectPayment('upi')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="upi" checked>
                                    <label class="form-check-label w-100" for="upi">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-qrcode fa-2x text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-0">UPI / QR Code</h6>
                                                <small class="text-muted">Scan to pay instantly</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="payment-option" onclick="selectPayment('card')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="card">
                                    <label class="form-check-label w-100" for="card">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-credit-card fa-2x text-success me-3"></i>
                                            <div>
                                                <h6 class="mb-0">Credit/Debit Card</h6>
                                                <small class="text-muted">Pay with your card</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="payment-option" onclick="selectPayment('netbanking')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="netbanking">
                                    <label class="form-check-label w-100" for="netbanking">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-university fa-2x text-info me-3"></i>
                                            <div>
                                                <h6 class="mb-0">Net Banking</h6>
                                                <small class="text-muted">All major banks supported</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- QR Code Container -->
                        <div id="upiSection">
                            <div class="qr-code-container">
                                <div id="qrcode"></div>
                                <p class="mt-3 mb-2 text-muted">Scan QR Code to Pay</p>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" value="{{ $course->final_price }}" readonly>
                                    <span class="input-group-text">₹</span>
                                </div>
                                <button class="btn btn-success w-100" onclick="simulatePayment()">
                                    <i class="fas fa-check-circle me-2"></i> I have Paid
                                </button>
                            </div>
                        </div>
                        
                        <!-- Card Payment Form (Hidden by default) -->
                        <div id="cardSection" style="display: none;">
                            <div class="p-3 border rounded">
                                <!-- Card payment form would go here -->
                                <p class="text-center text-muted">Card payment integration will be added here.</p>
                            </div>
                        </div>
                        
                        <!-- Net Banking (Hidden by default) -->
                        <div id="netbankingSection" style="display: none;">
                            <div class="p-3 border rounded">
                                <!-- Net banking form would go here -->
                                <p class="text-center text-muted">Net banking integration will be added here.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-light border mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shield-alt text-success fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-0">Secure Payment</h6>
                                <small class="text-muted">Your payment is secured with 256-bit SSL encryption</small>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
    // Generate QR Code
    @if(!$course->is_free)
    const qrData = "upi://pay?pa=tutorwale@upi&pn=TutorWale&am={{ $course->final_price }}&tn=Payment for {{ $course->title }}";
    new QRCode(document.getElementById("qrcode"), {
        text: qrData,
        width: 200,
        height: 200
    });
    @endif
    
    // Toggle section collapse
    $('.section-header').click(function() {
        $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
    });
});

function selectPayment(method) {
    // Hide all sections
    $('#upiSection').hide();
    $('#cardSection').hide();
    $('#netbankingSection').hide();
    
    // Show selected section
    $('#' + method + 'Section').show();
}

function simulatePayment() {
    // In real implementation, this would verify payment with server
    // For demo, we'll simulate success
    $('#pdfAccessModal').modal('hide');
    
    // Show loading
    const enrollBtn = $('#pdfAccessModal').find('form button[type="submit"]');
    enrollBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
    
    // Simulate API call
    setTimeout(function() {
        // Submit enrollment form
        $('#pdfAccessModal').find('form').submit();
    }, 2000);
}

// Handle payment method selection
$('.payment-option').click(function() {
    $('.payment-option').removeClass('selected');
    $(this).addClass('selected');
});
</script>
@endsection

@push('modals')
@if(!$course->is_free)
<!-- Course Payment Modal (PayU) -->
<div class="modal fade payment-modal" id="coursePaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff;">
                <h5 class="modal-title">
                    <i class="fas fa-shopping-cart me-2"></i> Complete Your Purchase
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <form id="coursePaymentForm">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">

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
                                <span>{{ \Illuminate\Support\Str::limit($course->title, 28) }}</span>
                                <span>₹{{ number_format($course->final_price, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax</span>
                                <span>₹0.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span class="text-success">₹{{ number_format($course->final_price, 2) }}</span>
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
                <button type="button" class="btn btn-success" id="courseProceedPaymentBtn">
                    <i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($course->final_price, 2) }}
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
const courseIsLoggedIn = @json(auth()->check());
const courseBuyUrl = @json(route('courses.buy', ['slug' => $course->slug]));

$(function () {
    // Click Purchase Now -> login check -> open modal
    $('#coursePurchaseBtn').on('click', function () {
        if (!courseIsLoggedIn) {
            window.location.href = courseBuyUrl;
            return;
        }
        $('#coursePaymentModal').modal('show');
    });

    // If redirected back after login, open modal automatically
    const params = new URLSearchParams(window.location.search);
    if (params.get('buy') === '1') {
        $('#coursePaymentModal').modal('show');
    }

    $('#courseProceedPaymentBtn').on('click', function () {
        const form = $('#coursePaymentForm');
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
            course_id: {{ $course->id }},
            name: formData.get('name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
        };

        $('#courseProceedPaymentBtn').prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

        fetch(@json(route('payment.course.payu.create-order')), {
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
            $('#courseProceedPaymentBtn').prop('disabled', false)
                .html('<i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($course->final_price, 2) }}');
        });
    });
});
</script>
@endpush