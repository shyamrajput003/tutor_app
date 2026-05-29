@extends('admin.layouts.app')

@section('title', 'Course Details: ' . $course->title)

@section('content')
<style>
.course-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 30px;
    color: white;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

.course-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
}

.course-header-content {
    position: relative;
    z-index: 1;
}

.course-thumbnail-large {
    width: 200px;
    height: 120px;
    border-radius: 8px;
    overflow: hidden;
    border: 3px solid white;
}

.course-thumbnail-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.stats-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.stats-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.stats-value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.stats-label {
    font-size: 14px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-card {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    margin-bottom: 20px;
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
    background: white;
}

.lesson-item, .quiz-item {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 15px;
}

.lesson-item:last-child, .quiz-item:last-child {
    border-bottom: none;
}

.lesson-icon, .quiz-icon {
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
.quiz-icon { background: #FF5722; }

.lesson-content, .quiz-content {
    flex: 1;
}

.preview-badge {
    background: #FF9800;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
    margin-left: 10px;
}

.quick-actions .btn {
    padding: 8px 20px;
    font-weight: 500;
}

.activity-timeline {
    position: relative;
    padding-left: 30px;
}

.activity-timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e0e0e0;
}

.timeline-item {
    position: relative;
    margin-bottom: 25px;
}

.timeline-dot {
    position: absolute;
    left: -30px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #4CAF50;
    border: 2px solid white;
}

.timeline-content {
    background: white;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <!-- Course Header -->
        <div class="course-header">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <div class="course-thumbnail-large">
                        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="course-header-content">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <h2 class="text-white mb-0">{{ $course->title }}</h2>
                            {!! $course->status_badge !!}
                            {!! $course->featured_badge !!}
                            {!! $course->popular_badge !!}
                        </div>
                        <p class="text-light mb-2">{{ $course->short_description }}</p>
                        <div class="d-flex align-items-center gap-3 text-light">
                            <span><i class="fas fa-user-graduate me-1"></i> {{ $course->instructor->name ?? 'Platform' }}</span>
                            <span><i class="fas fa-layer-group me-1"></i> {{ $course->category->name ?? 'N/A' }}</span>
                            <span><i class="fas fa-signal me-1"></i> {{ ucfirst($course->level) }}</span>
                            <span><i class="fas fa-clock me-1"></i> {{ $course->duration }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 text-end">
                    <div class="quick-actions">
                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-light mb-2">
                            <i class="fas fa-edit me-2"></i> Edit
                        </a>
                        <a href="{{ route('admin.courses.sections.index', $course->id) }}" class="btn btn-warning mb-2">
                            <i class="fas fa-list me-2"></i> Manage Content
                        </a>
                        <a href="{{ route('admin.courses.duplicate', $course->id) }}" class="btn btn-info mb-2">
                            <i class="fas fa-copy me-2"></i> Duplicate
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon text-primary">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <div class="stats-value">{{ $stats['total_lessons'] }}</div>
                    <div class="stats-label">Total Lessons</div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon text-warning">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="stats-value">{{ $stats['total_quizzes'] }}</div>
                    <div class="stats-label">Quizzes</div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon text-success">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-value">{{ $stats['total_students'] }}</div>
                    <div class="stats-label">Students</div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon text-info">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stats-value">{{ number_format($stats['average_rating'], 1) }}/5</div>
                    <div class="stats-label">Rating</div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon text-danger">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stats-value">{{ $stats['total_reviews'] }}</div>
                    <div class="stats-label">Reviews</div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon" style="color: #9C27B0;">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="stats-value">
                        @if($course->is_free)
                            FREE
                        @else
                            ₹{{ number_format($course->final_price, 2) }}
                        @endif
                    </div>
                    <div class="stats-label">Price</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Column - Course Content -->
            <div class="col-lg-8 mb-4">
                <!-- Course Sections -->
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Course Content</h5>
                        <a href="{{ route('admin.courses.sections.index', $course->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Content
                        </a>
                    </div>
                    <div class="card-body">
                        @if($course->sections->count() > 0)
                            @foreach($course->sections as $section)
                            <div class="section-card">
                                <div class="section-header" data-bs-toggle="collapse" data-bs-target="#section{{ $section->id }}">
                                    <div>
                                        <h6 class="mb-0">{{ $section->title }}</h6>
                                        <small class="text-muted">{{ $section->total_lessons }} lessons • {{ $section->total_quizzes }} quizzes</small>
                                    </div>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                                <div class="collapse" id="section{{ $section->id }}">
                                    <div class="section-content">
                                        <!-- Lessons -->
                                        @if($section->lessons->count() > 0)
                                            <h6 class="mb-3">Lessons</h6>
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
                                                <div class="lesson-content">
                                                    <h6 class="mb-1">{{ $lesson->title }}
                                                        @if($lesson->is_preview)
                                                            <span class="preview-badge">Preview</span>
                                                        @endif
                                                    </h6>
                                                    <p class="text-muted mb-0 small">{{ $lesson->description }}</p>
                                                </div>
                                                <div class="lesson-meta">
                                                    <small class="text-muted">{{ $lesson->formatted_duration }}</small>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif

                                        <!-- Quizzes -->
                                        @if($section->quizzes->count() > 0)
                                            <h6 class="mb-3 mt-4">Quizzes</h6>
                                            @foreach($section->quizzes as $quiz)
                                            <div class="quiz-item">
                                                <div class="quiz-icon">
                                                    <i class="fas fa-question-circle"></i>
                                                </div>
                                                <div class="quiz-content">
                                                    <h6 class="mb-1">{{ $quiz->title }}</h6>
                                                    <p class="text-muted mb-0 small">{{ $quiz->description }}</p>
                                                    <div class="mt-2">
                                                        <small class="me-3"><i class="fas fa-clock"></i> {{ $quiz->duration }} mins</small>
                                                        <small class="me-3"><i class="fas fa-question"></i> {{ $quiz->total_questions }} questions</small>
                                                        <small><i class="fas fa-percentage"></i> {{ $quiz->passing_percentage }}% passing</small>
                                                    </div>
                                                </div>
                                                <div class="quiz-meta">
                                                    {!! $quiz->status_badge !!}
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                <h5>No Content Added Yet</h5>
                                <p class="text-muted">Start by adding sections, lessons, and quizzes to your course.</p>
                                <a href="{{ route('admin.courses.sections.index', $course->id) }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i> Add Content
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="col-lg-4 mb-4">
                <!-- Course Details -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted">Category</label>
                            <p class="mb-0">{{ $course->category->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Subcategory</label>
                            <p class="mb-0">{{ $course->subcategory->name ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Instructor</label>
                            <p class="mb-0">{{ $course->instructor->name ?? 'Platform (no instructor assigned)' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Difficulty Level</label>
                            <p class="mb-0">{{ ucfirst($course->level) }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Course Type</label>
                            <p class="mb-0">
                                @if($course->is_free)
                                    <span class="badge bg-success">Free</span>
                                @else
                                    <span class="badge bg-warning">Paid</span>
                                @endif
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Certificate</label>
                            <p class="mb-0">
                                @if($course->certificate_available)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-secondary">Not Available</span>
                                @endif
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Access</label>
                            <p class="mb-0">
                                @if($course->lifetime_access)
                                    <span class="badge bg-info">Lifetime Access</span>
                                @else
                                    <span class="badge bg-warning">{{ $course->access_duration_days }} Days</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Recent Enrollments -->
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Enrollments</h5>
                        <a href="{{ route('admin.courses.enrollments.index', $course->id) }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        @if($recentEnrollments->count() > 0)
                            @foreach($recentEnrollments as $enrollment)
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <img src="{{ $enrollment->user->avatar_url ?? asset('assets/admin/images/default-avatar.png') }}" 
                                         alt="{{ $enrollment->user->name }}" class="rounded-circle" width="40" height="40">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0">{{ $enrollment->user->name }}</h6>
                                    <small class="text-muted">{{ $enrollment->enrolled_at->format('d M Y') }}</small>
                                </div>
                                <div>
                                    {!! $enrollment->enrollment_status_badge !!}
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center mb-0">No enrollments yet</p>
                        @endif
                    </div>
                </div>
                
                
                <!-- Course PDF Section -->
                @if($course->has_course_pdf)
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Course Material</h5>
                        {!! $course->pdf_access_badge !!}
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-file-pdf fa-3x text-danger"></i>
                        </div>
                        <h6 class="text-center">{{ $course->course_pdf_name }}</h6>
                        
                        @if($course->pdf_description)
                        <p class="text-muted small">{{ $course->pdf_description }}</p>
                        @endif
                        
                        <div class="text-center text-muted small mb-3">
                            <i class="fas fa-file me-1"></i> Size: {{ $course->course_pdf_size_formatted }}
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ $course->course_pdf_url }}" target="_blank" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-2"></i> View PDF
                            </a>
                            <a href="{{ route('admin.courses.download-pdf', $course->id) }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="fas fa-download me-2"></i> Download PDF
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Recent Reviews -->
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Reviews</h5>
                        <a href="{{ route('admin.courses.reviews.index', $course->id) }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        @if($recentReviews->count() > 0)
                            @foreach($recentReviews as $review)
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-center mb-2">
                                    <img src="{{ $review->user->avatar_url ?? asset('assets/admin/images/default-avatar.png') }}" 
                                         alt="{{ $review->user->name }}" class="rounded-circle" width="30" height="30">
                                    <div class="ms-2">
                                        <h6 class="mb-0">{{ $review->user->name }}</h6>
                                        <div class="text-warning">
                                            {!! $review->rating_stars !!}
                                        </div>
                                    </div>
                                </div>
                                <p class="mb-2">{{ Str::limit($review->review, 100) }}</p>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                                    {!! $review->status_badge !!}
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center mb-0">No reviews yet</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
$(document).ready(function() {
    // Toggle section collapse
    $('.section-header').click(function() {
        $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
    });
});
</script>
@endsection