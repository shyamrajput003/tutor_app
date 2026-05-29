@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<style>
.course-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    height: 100%;
    position: relative;
}

.course-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}
 
.course-card__badge {
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 2;
}

.course-card__badge span {
    font-size: 11px;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
    text-transform: uppercase;
}

.course-card__image {
    height: 200px;
    overflow: hidden;
    position: relative;
}

.course-card__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.course-card:hover .course-card__image img {
    transform: scale(1.1);
}

.course-card__content {
    padding: 20px;
}

.course-card__category {
    font-size: 12px;
    color: #666;
    margin-bottom: 8px;
    display: block;
}

.course-card__title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 10px;
    line-height: 1.4;
    height: 50px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.course-card__description {
    color: #666;
    font-size: 14px;
    margin-bottom: 15px;
    line-height: 1.5;
    height: 63px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

.course-card__meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.course-card__instructor {
    display: flex;
    align-items: center;
    gap: 8px;
}

.course-card__instructor-img {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    overflow: hidden;
}

.course-card__instructor-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.course-card__instructor-name {
    font-size: 13px;
    font-weight: 600;
    color: #333;
}

.course-card__stats {
    display: flex;
    gap: 10px;
    font-size: 12px;
    color: #888;
}

.course-card__stats span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.course-card__footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.course-card__price {
    font-size: 20px;
    font-weight: 700;
    color: #4CAF50;
}

.course-card__price .original {
    font-size: 14px;
    color: #999;
    text-decoration: line-through;
    margin-right: 8px;
}

.course-card__price .discount {
    background: #FF5722;
    color: white;
    font-size: 12px;
    padding: 2px 8px;
    border-radius: 4px;
    margin-left: 8px;
}

.course-card__price .free {
    color: #2196F3;
    font-weight: 700;
}

.course-card__action {
    padding: 8px 20px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.course-card__action:hover {
    transform: translateY(-2px);
}

.filter-section {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.filter-section h4 {
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}

.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    padding: 20px;
    color: white;
    text-align: center;
    margin-bottom: 20px;
}

.stats-card__value {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 5px;
    display: block;
}

.stats-card__label {
    font-size: 14px;
    opacity: 0.9;
}

.pagination-container {
    margin-top: 40px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.pdf-badge {
    background: #dc3545;
    color: white;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
</style>

<!-- Page Header -->
<div class="page-header mt-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 0;margin-top: 163px !important;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="text-white mb-3">Discover Your Perfect Course</h1>
                <p class="text-light mb-0">Browse through our collection of professional courses taught by industry experts</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="stats-grid">
                    <div class="stats-card">
                        <span class="stats-card__value">{{ $stats['total'] }}</span>
                        <span class="stats-card__label">Total Courses</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Courses Section -->
<section class="courses-section py-5">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar - Filters -->
            <div class="col-lg-3 mb-4">
                <div class="filter-section">
                    <h4>Filters</h4>
                    
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label">Search Courses</label>
                        <form action="{{ route('courses.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       value="{{ request('search') }}" placeholder="Search...">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Filter -->
                    <div class="mb-4">
                        <label class="form-label">Course Type</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="type" id="typeAll" value="" 
                                   {{ !request('type') ? 'checked' : '' }}>
                            <label class="form-check-label" for="typeAll">
                                All Courses
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="type" id="typeFree" value="free"
                                   {{ request('type') == 'free' ? 'checked' : '' }}>
                            <label class="form-check-label" for="typeFree">
                                Free Courses
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="typePaid" value="paid"
                                   {{ request('type') == 'paid' ? 'checked' : '' }}>
                            <label class="form-check-label" for="typePaid">
                                Paid Courses
                            </label>
                        </div>
                    </div>

                    <!-- Level Filter -->
                    <div class="mb-4">
                        <label class="form-label">Difficulty Level</label>
                        <select class="form-select" id="levelFilter">
                            <option value="">All Levels</option>
                            <option value="beginner" {{ request('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ request('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ request('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                            <option value="expert" {{ request('level') == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                    </div>

                    <!-- PDF Filter -->
                    <div class="mb-4">
                        <label class="form-label">Course Material</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="has_materials" id="materialsAll" value=""
                                {{ !request('has_materials') ? 'checked' : '' }}>
                            <label class="form-check-label" for="materialsAll">
                                All Courses
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="has_materials" id="materialsYes" value="yes"
                                {{ request('has_materials') == 'yes' ? 'checked' : '' }}>
                            <label class="form-check-label" for="materialsYes">
                                With PDF Material
                            </label>
                        </div>
                    </div>

                    <!-- Apply Filters Button -->
                    <button class="btn btn-primary w-100" id="applyFilters">
                        <i class="fas fa-filter me-2"></i> Apply Filters
                    </button>

                    <!-- Clear Filters -->
                    @if(request()->hasAny(['search', 'category', 'type', 'level', 'has_pdf']))
                    <div class="mt-3">
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-2"></i> Clear Filters
                        </a>
                    </div>
                    @endif

                    <!-- Quick Stats -->
                    <div class="mt-4 pt-4 border-top">
                        <h5 class="mb-3">Quick Stats</h5>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-light rounded p-3 text-center">
                                    <div class="text-primary fw-bold">{{ $stats['free'] }}</div>
                                    <div class="text-muted small">Free Courses</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-3 text-center">
                                    <div class="text-success fw-bold">{{ $stats['paid'] }}</div>
                                    <div class="text-muted small">Paid Courses</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-3 text-center">
                                    <div class="text-danger fw-bold">{{ $stats['with_materials'] }}</div>
                                    <div class="text-muted small">With PDF</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-3 text-center">
                                    <div class="text-warning fw-bold">{{ $stats['total'] }}</div>
                                    <div class="text-muted small">Total</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Course List -->
            <div class="col-lg-9">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="mb-1">All Courses</h3>
                        <p class="text-muted mb-0">Showing {{ $courses->count() }} of {{ $courses->total() }} courses</p>
                    </div>
                    <div class="d-flex gap-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-sort me-2"></i> Sort By
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}">Latest</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}">Price: Low to High</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}">Price: High to Low</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'rating']) }}">Highest Rated</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}">Most Popular</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Course Grid -->
                @if($courses->count() > 0)
                    <div class="row g-4">
                        @foreach($courses as $course)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="course-card">
                                <!-- Badges -->
                                <div class="course-card__badge">
                                    @if($course->is_free)
                                        <span class="bg-success text-white">Free</span>
                                    @elseif($course->discount_price)
                                        <span class="bg-danger text-white">{{ $course->discount_percentage }}% OFF</span>
                                    @endif
                                    @if($course->is_featured)
                                        <span class="bg-primary text-white mt-1 d-block">Featured</span>
                                    @endif
                                </div>

                                <div class="course-card__image">
                                    <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}">
                                    @if($course->has_materials)
                                        <div class="position-absolute bottom-0 end-0 m-3">
                                            <span class="pdf-badge">
                                                <i class="fas fa-file-pdf"></i> {{ $course->materials_count }} PDFs
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="course-card__content">
                                    <span class="course-card__category">{{ $course->category->name }}</span>
                                    <h3 class="course-card__title">
                                        <a href="{{ route('courses.show', $course->slug) }}" class="text-dark">
                                            {{ $course->title }}
                                        </a>
                                    </h3>
                                    <p class="course-card__description">{{ $course->short_description }}</p>

                                    <!-- Meta Info -->
                                    <div class="course-card__meta">
                                        @if($course->instructor)
                                        <div class="course-card__instructor">
                                            <div class="course-card__instructor-img">
                                                <img src="{{ $course->instructor->avatar_url ?? asset('assets/admin/images/default-avatar.jpg') }}"
                                                     alt="{{ $course->instructor->name }}">
                                            </div>
                                            <span class="course-card__instructor-name">{{ $course->instructor->name }}</span>
                                        </div>
                                        @endif
                                        <div class="course-card__stats">
                                            <span><i class="fas fa-play-circle"></i> {{ $course->total_lessons }}</span>
                                            <span><i class="fas fa-clock"></i> {{ $course->duration }}</span>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="course-card__footer">
                                        <div class="course-card__price">
                                            @if($course->is_free)
                                                <span class="free">FREE</span>
                                            @else
                                                @if($course->discount_price)
                                                    <span class="original">₹{{ number_format($course->price, 2) }}</span>
                                                @endif
                                                <span>₹{{ number_format($course->final_price, 2) }}</span>
                                                @if($course->discount_price)
                                                    <span class="discount">{{ $course->discount_percentage }}% OFF</span>
                                                @endif
                                            @endif
                                        </div>
                                        <a href="{{ route('courses.show', $course->slug) }}" 
                                           class="course-card__action btn btn-primary">
                                            View Details
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($courses->hasPages())
                    <div class="pagination-container">
                        {{ $courses->links() }}
                    </div>
                    @endif
                @else
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h4 class="mb-3">No Courses Found</h4>
                        <p class="text-muted mb-4">
                            {{ request()->hasAny(['search', 'category', 'type', 'level', 'has_pdf']) 
                                ? 'No courses match your filters. Try adjusting your search criteria.' 
                                : 'No courses available at the moment.' }}
                        </p>
                        @if(request()->hasAny(['search', 'category', 'type', 'level', 'has_pdf']))
                            <a href="{{ route('courses.index') }}" class="btn btn-primary">
                                <i class="fas fa-times me-2"></i> Clear Filters
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="mb-3">Ready to Start Learning?</h3>
                <p class="text-muted mb-0">Join thousands of students who have transformed their careers with our courses.</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('courses.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket me-2"></i> Browse All Courses
                </a>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Filter handling
    $('#applyFilters').click(function() {
        const params = new URLSearchParams();
        
        // Get search value
        const search = $('input[name="search"]').val();
        if (search) params.set('search', search);
        
        // Get category
        const category = $('#categoryFilter').val();
        if (category) params.set('category', category);
        
        // Get type
        const type = $('input[name="type"]:checked').val();
        if (type) params.set('type', type);
        
        // Get level
        const level = $('#levelFilter').val();
        if (level) params.set('level', level);
        
        // Get materials filter
        const hasMaterials = $('input[name="has_materials"]:checked').val();
        if (hasMaterials) params.set('has_materials', hasMaterials);
        
        // Redirect with filters
        window.location.href = '{{ route("courses.index") }}?' + params.toString();
    });
    
    // Enter key in search
    $('input[name="search"]').keypress(function(e) {
        if (e.which === 13) {
            $('#applyFilters').click();
        }
    });
});
</script>
@endsection