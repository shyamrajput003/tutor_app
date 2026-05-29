@extends('frontend.layouts.app')
@section('title', 'Search Results | TutorWale')

@section('content')
<style>
.search-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 60px 0;
    color: white;
    margin-top: 163px;
}

.search-stats {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.result-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}

.result-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(102,126,234,0.1);
    border-color: #667eea;
}

.result-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.badge-test {
    background: #e3f2fd;
    color: #1976d2;
}

.badge-course {
    background: #e8f5e9;
    color: #388e3c;
}

.result-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #333;
}

.result-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.result-title a:hover {
    color: #667eea;
}

.result-description {
    color: #6c757d;
    margin-bottom: 15px;
    line-height: 1.6;
}

.result-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    font-size: 13px;
    color: #999;
}

.result-meta i {
    margin-right: 5px;
    color: #667eea;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: #f8f9fa;
    border-radius: 15px;
}

.empty-state i {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #495057;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 20px;
}
</style>

<!-- Hero Section -->
<div class="search-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3">Search Results</h1>
                <p class="lead mb-0">
                    @if($query)
                        Showing results for: <strong>"{{ $query }}"</strong>
                    @else
                        Browse all available content
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-12">
            <!-- Search Stats -->
            <div class="search-stats">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h4 class="mb-0 text-primary">{{ $testSeries->count() }}</h4>
                        <small class="text-muted">Test Series Found</small>
                    </div>
                    <div class="col-md-4">
                        <h4 class="mb-0 text-primary">{{ $courses->count() }}</h4>
                        <small class="text-muted">Courses Found</small>
                    </div>
                    <div class="col-md-4">
                        <h4 class="mb-0 text-primary">{{ $testSeries->count() + $courses->count() }}</h4>
                        <small class="text-muted">Total Results</small>
                    </div>
                </div>
            </div>

            <!-- Test Series Results -->
            @if($testSeries->count() > 0)
                <h3 class="mb-4">
                    <i class="fas fa-clipboard-list text-primary me-2"></i>
                    Test Series ({{ $testSeries->count() }})
                </h3>
                
                @foreach($testSeries as $test)
                <div class="result-card">
                    <span class="result-badge badge-test">
                        <i class="fas fa-layer-group me-1"></i> Test Series
                    </span>
                    <h4 class="result-title">
                        <a href="{{ route('test-series.show', $test->slug) }}">{{ $test->title }}</a>
                    </h4>
                    @if($test->description)
                        <p class="result-description">{{ Str::limit($test->description, 150) }}</p>
                    @endif
                    <div class="result-meta">
                        @if($test->category)
                            <span><i class="fas fa-folder"></i> {{ $test->category->name }}</span>
                        @endif
                        @if($test->teacher)
                            <span><i class="fas fa-user"></i> {{ $test->teacher->name }}</span>
                        @endif
                        <span><i class="fas fa-question-circle"></i> {{ $test->total_questions ?? 0 }} Questions</span>
                        <span><i class="fas fa-clock"></i> {{ $test->duration ?? 0 }} mins</span>
                        <span><i class="fas fa-rupee-sign"></i> {{ $test->is_paid ? '₹' . number_format($test->price, 2) : 'Free' }}</span>
                    </div>
                </div>
                @endforeach
            @endif

            <!-- Courses Results -->
            @if($courses->count() > 0)
                <h3 class="mb-4 mt-5">
                    <i class="fas fa-book-open text-primary me-2"></i>
                    Courses ({{ $courses->count() }})
                </h3>
                
                @foreach($courses as $course)
                <div class="result-card">
                    <span class="result-badge badge-course">
                        <i class="fas fa-graduation-cap me-1"></i> Course
                    </span>
                    <h4 class="result-title">
                        <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                    </h4>
                    @if($course->description)
                        <p class="result-description">{{ Str::limit($course->description, 150) }}</p>
                    @endif
                    <div class="result-meta">
                        @if($course->category)
                            <span><i class="fas fa-folder"></i> {{ $course->category->name }}</span>
                        @endif
                        @if($course->teacher)
                            <span><i class="fas fa-user"></i> {{ $course->teacher->name }}</span>
                        @endif
                        <span><i class="fas fa-play-circle"></i> {{ $course->lessons_count ?? 0 }} Lessons</span>
                        <span><i class="fas fa-rupee-sign"></i> {{ $course->is_paid ? '₹' . number_format($course->price, 2) : 'Free' }}</span>
                    </div>
                </div>
                @endforeach
            @endif

            <!-- Empty State -->
            @if($testSeries->isEmpty() && $courses->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>No results found</h3>
                    <p>We couldn't find any test series or courses matching "{{ $query }}"</p>
                    <a href="{{ route('test-series.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i> Browse All Test Series
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection