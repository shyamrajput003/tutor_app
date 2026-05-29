@extends('teacher.layouts.app')

@section('title', 'My Courses')

@section('content')
<style>
    .course-card {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
    }

    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-color: #667eea;
    }

    .course-thumbnail {
        height: 200px;
        overflow: hidden;
        position: relative;
        background: #f5f5f5;
    }

    .course-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .course-card:hover .course-thumbnail img {
        transform: scale(1.05);
    }

    .course-badges {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .course-content {
        padding: 20px;
    }

    .course-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .course-description {
        color: #666;
        font-size: 13px;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .course-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding: 10px 0;
        border-top: 1px solid #f0f0f0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
    }

    .course-meta-item {
        color: #666;
    }

    .course-footer {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
    }

    .stats-cards {
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        border-left: 4px solid;
    }

    .stat-card.total { border-left-color: #667eea; }
    .stat-card.active { border-left-color: #10b981; }
    .stat-card.paid { border-left-color: #f59e0b; }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 10px 0;
    }

    .stat-label {
        font-size: 13px;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
        background: white;
        border-radius: 12px;
        border: 2px dashed #ddd;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
    }

    .badge-status {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 4px;
        text-transform: uppercase;
        font-weight: 600;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    .badge-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .badge-featured {
        background: #fff3cd;
        color: #856404;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">My Courses</h4>
                                <p class="text-muted mb-0">Manage and organize your courses</p>
                            </div>
                            <a href="{{ route('teacher.courses.create') }}" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i> Create New Course
                            </a>
                        </div>

                        <!-- Quick Stats -->
                        <div class="row stats-cards">
                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="stat-card total">
                                    <div>Total Courses</div>
                                    <div class="stat-value">{{ $courses->total() }}</div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="stat-card active">
                                    <div>Active Courses</div>
                                    <div class="stat-value">{{ $courses->where('status', true)->count() }}</div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="stat-card paid">
                                    <div>Free Courses</div>
                                    <div class="stat-value">{{ $courses->where('is_free', true)->count() }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="filter-section">
                            <form method="GET" action="{{ route('teacher.courses.index') }}" class="row g-3">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search courses..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="category_id">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="status">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-2"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Courses Grid -->
                        @if($courses->count() > 0)
                        <div class="row">
                            @foreach($courses as $course)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="course-card">
                                    <!-- Thumbnail -->
                                    <div class="course-thumbnail">
                                        @if($course->thumbnail)
                                            <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->title }}">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                                <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                            </div>
                                        @endif
                                        <div class="course-badges">
                                            @if($course->is_featured)
                                                <span class="badge badge-featured">
                                                    <i class="fas fa-star me-1"></i> Featured
                                                </span>
                                            @endif
                                            <span class="badge {{ $course->status ? 'badge-active' : 'badge-inactive' }}">
                                                {{ $course->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="course-content">
                                        <h5 class="course-title" title="{{ $course->title }}">
                                            {{ Str::limit($course->title, 40) }}
                                        </h5>
                                        
                                        <p class="course-description">
                                            {{ Str::limit($course->short_description, 60) }}
                                        </p>

                                        <div class="course-meta">
                                            <span class="course-meta-item">
                                                <i class="fas fa-layer-group me-1"></i> {{ $course->level }}
                                            </span>
                                            <span class="course-meta-item">
                                                <i class="fas fa-clock me-1"></i> {{ $course->duration }}
                                            </span>
                                        </div>

                                        <div class="course-meta">
                                            <span class="course-meta-item">
                                                <i class="fas fa-book me-1"></i> {{ $course->total_lessons }} Lessons
                                            </span>
                                            <span class="course-meta-item">
                                                <i class="fas fa-question-circle me-1"></i> {{ $course->total_quizzes }} Quizzes
                                            </span>
                                        </div>

                                        @if($course->is_free)
                                            <div class="alert alert-info py-2 px-3 mb-3" style="font-size: 12px;">
                                                <i class="fas fa-unlock-alt me-1"></i> Free Course
                                            </div>
                                        @else
                                            <div class="alert alert-warning py-2 px-3 mb-3" style="font-size: 12px;">
                                                <i class="fas fa-rupee-sign me-1"></i> 
                                                {{ number_format($course->price, 2) }} 
                                                @if($course->discount_price)
                                                    <span class="ms-2" style="text-decoration: line-through;">
                                                        {{ number_format($course->discount_price, 2) }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Actions -->
                                    <div style="padding: 15px 20px; border-top: 1px solid #f0f0f0;">
                                        <div class="course-footer">
                                            <a href="{{ route('teacher.courses.show', $course->id) }}" 
                                               class="btn btn-sm btn-info flex-grow-1">
                                                <i class="fas fa-eye me-1"></i> View
                                            </a>
                                            <a href="{{ route('teacher.courses.edit', $course->id) }}" 
                                               class="btn btn-sm btn-warning flex-grow-1">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <!-- <form action="{{ route('teacher.courses.destroy', $course->id) }}" 
                                                  method="POST" style="display: inline;"
                                                  onsubmit="return confirm('Are you sure you want to delete this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger flex-grow-1">
                                                    <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                            </form> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($courses->hasPages())
                        <div class="row mt-4">
                            <div class="col-12">
                                <nav aria-label="Page navigation">
                                    {{ $courses->links() }}
                                </nav>
                            </div>
                        </div>
                        @endif

                        @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h5>No Courses Found</h5>
                            <p class="text-muted mb-4">
                                You haven't created any courses yet. Start by creating your first course.
                            </p>
                            <a href="{{ route('teacher.courses.create') }}" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i> Create Your First Course
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
