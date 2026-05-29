@extends('frontend.layouts.app')
@section('title', $title)
@section('content')

<style>
    .page-header__inner {
        position: relative;
        display: block;
        padding: 160px 0 0px !important;
        z-index: 1;
    }
    
    .course-grid {
        position: relative;
        display: block;
        background: linear-gradient(180deg, #FFFFFF 0%, #F6F8FF 18%, #F6F8FF 100%);
        padding: 0px 0 110px !important;
        margin-bottom: 100px;
        z-index: 1;
    }
</style>

<!-- Page Header Start -->
<section class="page-header mt-4" style="background-image: url({{ asset('assets/frontend/images/backgrounds/page-header-bg.jpg') }});">
    <div class="container">
        <div class="page-header__inner">
            <h2>📚 Find Teachers & Requirements</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><span>-</span></li>
                <li>Requirements</li>
            </ul>
        </div>
    </div>
</section>
<!-- Page Header End -->

<!-- Stats Cards - Redesigned -->
<section class="stats-section py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card-modern">
                    <div class="stat-icon bg-primary-soft">
                        <i class="fas fa-clipboard-list text-primary"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['total'] }}</h3>
                        <p class="stat-label">Total Requirements</p>
                    </div>
                    <div class="stat-trend">
                        <span class="badge bg-light text-primary">+12%</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card-modern">
                    <div class="stat-icon bg-success-soft">
                        <i class="fas fa-video text-success"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['online'] }}</h3>
                        <p class="stat-label">Online</p>
                    </div>
                    <div class="stat-trend">
                        <span class="badge bg-light text-success">Online Classes</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card-modern">
                    <div class="stat-icon bg-info-soft">
                        <i class="fas fa-map-marker-alt text-info"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['offline'] }}</h3>
                        <p class="stat-label">Offline</p>
                    </div>
                    <div class="stat-trend">
                        <span class="badge bg-light text-info">Home Tuition</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card-modern">
                    <div class="stat-icon bg-warning-soft">
                        <i class="fas fa-calendar-day text-warning"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['today'] }}</h3>
                        <p class="stat-label">Posted Today</p>
                    </div>
                    <div class="stat-trend">
                        <span class="badge bg-light text-warning">New</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modern Filter Bar - Moved below stats cards -->
        <div class="filter-bar-modern mt-4">
            <div class="filter-bar-header">
                <div class="filter-title">
                    <i class="fas fa-sliders-h me-2"></i>
                    <span>Filter Requirements</span>
                </div>
                @if(count(request()->all()) > 0)
                    <a href="{{ route('requirements.index') }}" class="clear-filters">
                        <i class="fas fa-times"></i> Clear All
                    </a>
                @endif
            </div>
            
            <form action="{{ route('requirements.index') }}" method="GET" id="filterForm" class="filter-form">
                <div class="filter-row">
                    <!-- Search Box -->
                    <div class="filter-item search-item">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="search" name="search" class="form-control border-start-0 ps-0" 
                                   placeholder="Search by subject, location, name..." value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Mode Filter - Toggle Buttons -->
                    <div class="filter-item mode-item">
                        <div class="mode-toggle">
                            <div class="form-check form-check-inline">
                                <input class="btn-check" type="radio" name="mode" id="modeAll" value="" 
                                       {{ !request('mode') ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="btn btn-outline-secondary" for="modeAll">All</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="btn-check" type="radio" name="mode" id="modeOnline" value="online" 
                                       {{ request('mode') == 'online' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="btn btn-outline-success" for="modeOnline">
                                    <i class="fas fa-video me-1"></i>Online
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="btn-check" type="radio" name="mode" id="modeOffline" value="offline" 
                                       {{ request('mode') == 'offline' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="btn btn-outline-info" for="modeOffline">
                                    <i class="fas fa-map-marker-alt me-1"></i>Offline
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- City Filter -->
                    @if(!empty($cities))
                    <div class="filter-item city-item">
                        <select name="city" class="form-select filter-select" onchange="this.form.submit()">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <!-- Class/Grade Filter -->
                    @if(!empty($classes))
                    <div class="filter-item class-item">
                        <select name="class" class="form-select filter-select" onchange="this.form.submit()">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class }}" {{ request('class') == $class ? 'selected' : '' }}>
                                    {{ $class }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <!-- Gender Preference -->
                    <div class="filter-item gender-item">
                        <select name="gender" class="form-select filter-select" onchange="this.form.submit()">
                            <option value="">Any Gender</option>
                            <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    <!-- Fee Range -->
                    <div class="filter-item fee-item">
                        <div class="fee-range-dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-rupee-sign me-1"></i> Fee Range
                            </button>
                            <div class="dropdown-menu p-3" style="min-width: 250px;">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label small">Min (₹)</label>
                                        <input type="number" name="min_fee" class="form-control form-control-sm" 
                                               value="{{ request('min_fee') }}" placeholder="Min">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small">Max (₹)</label>
                                        <input type="number" name="max_fee" class="form-control form-control-sm" 
                                               value="{{ request('max_fee') }}" placeholder="Max">
                                    </div>
                                    <div class="col-12 mt-2">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Toggle -->
                    <div class="filter-item featured-item">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="featured" 
                                   id="featuredSwitch" value="1" {{ request('featured') ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label" for="featuredSwitch">
                                <i class="fas fa-star text-warning me-1"></i> Featured
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Mobile Expandable Filters -->
                <div class="mobile-filters-toggle d-none">
                    <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#mobileFilters">
                        <i class="fas fa-filter me-2"></i>Show Filters
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!--Requirements Grid Start-->
<section class="course-grid">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar - Removed filters from here, now only Quick Post CTA -->
            <div class="col-xl-4 col-lg-5">
                <div class="course-grid__left">
                    <!-- Quick Post CTA - Redesigned -->
                    <div class="post-cta-card">
                        <div class="cta-content">
                            <h4>Need a Teacher?</h4>
                            <p>Post your requirement and get connected with qualified teachers instantly!</p>
                            <div class="cta-features">
                                <div class="feature-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Free posting</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Verified teachers</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Quick response</span>
                                </div>
                            </div>
                            <a href="{{ route('requirements.create') }}" class="btn btn-light w-100 mt-3">
                                <i class="fas fa-plus-circle me-2"></i>Post Your Requirement
                            </a>
                        </div>
                    </div>

                    <!-- Popular Tags/Categories (Optional) -->
                    <div class="popular-tags mt-4">
                        <h5 class="tags-title"><i class="fas fa-tags me-2"></i>Popular Subjects</h5>
                        <div class="tags-cloud">
                            <a href="{{ route('requirements.index', ['subject' => 'Mathematics']) }}" class="tag-link">Mathematics</a>
                            <a href="{{ route('requirements.index', ['subject' => 'Physics']) }}" class="tag-link">Physics</a>
                            <a href="{{ route('requirements.index', ['subject' => 'Chemistry']) }}" class="tag-link">Chemistry</a>
                            <a href="{{ route('requirements.index', ['subject' => 'Biology']) }}" class="tag-link">Biology</a>
                            <a href="{{ route('requirements.index', ['subject' => 'English']) }}" class="tag-link">English</a>
                            <a href="{{ route('requirements.index', ['subject' => 'Hindi']) }}" class="tag-link">Hindi</a>
                            <a href="{{ route('requirements.index', ['subject' => 'Sanskrit']) }}" class="tag-link">Sanskrit</a>
                            <a href="{{ route('requirements.index', ['subject' => 'Computer Science']) }}" class="tag-link">Computer Science</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Requirements List (Redesigned Cards) -->
            <div class="col-xl-8 col-lg-7">
                <div class="course-grid__right">
                    <!-- Sorting Bar -->
                    <div class="sorting-bar">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <p class="results-count mb-md-0">
                                    <i class="fas fa-list-ul me-2 text-primary"></i>
                                    Showing <strong>{{ $requirements->firstItem() ?? 0 }}</strong> 
                                    - <strong>{{ $requirements->lastItem() ?? 0 }}</strong> 
                                    of <strong>{{ $requirements->total() }}</strong> requirements
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="sort-wrapper">
                                    <label class="me-2 text-muted">Sort by:</label>
                                    <select class="sort-select" onchange="window.location.href=this.value">
                                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" 
                                                {{ request('sort') == 'latest' ? 'selected' : '' }}>
                                            📅 Latest
                                        </option>
                                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" 
                                                {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                            📅 Oldest
                                        </option>
                                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}" 
                                                {{ request('sort') == 'popular' ? 'selected' : '' }}>
                                            👁️ Most Viewed
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Requirements Grid -->
<div class="requirements-grid mt-4">
    @if($requirements->count() > 0)
        <div class="row g-4">
            @foreach($requirements as $requirement)
            <div class="col-xl-6 col-md-6">
                <div class="requirement-card-modern">
                    <!-- Card Header with Masked Name -->
                    <div class="card-header-custom">
                        <div class="user-info">
                            <div class="user-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="user-details">
                                <h5 class="user-name mb-1">
                                    <i class="fas fa-user me-1 text-primary"></i>
                                    {{ maskName($requirement->name) }}
                                </h5>
                                <div class="meta-info">
                                    <span class="meta-item">
                                        <i class="far fa-clock"></i>
                                        {{ $requirement->created_at->diffForHumans() }}
                                    </span>
                                    <span class="meta-item">
                                        <i class="far fa-eye"></i>
                                        {{ $requirement->views }} views
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if($requirement->is_featured)
                            <span class="featured-badge">
                                <i class="fas fa-star"></i> Featured
                            </span>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="card-body-custom">
                        <!-- Tags -->
                        <div class="tags-container">
                            @if($requirement->class_grade_course)
                                <span class="tag tag-primary">
                                    <i class="fas fa-graduation-cap"></i>
                                    {{ $requirement->class_grade_course }}
                                </span>
                            @endif
                            
                            @if($requirement->subject)
                                <span class="tag tag-info">
                                    <i class="fas fa-book"></i>
                                    {{ Str::limit($requirement->subject, 20) }}
                                </span>
                            @endif
                        </div>

                        <!-- Location/Badge -->
                        <div class="location-row">
                            @if($requirement->mode == 'online')
                                <span class="mode-badge online">
                                    <i class="fas fa-video"></i> Online
                                </span>
                            @else
                                <span class="mode-badge offline">
                                    <i class="fas fa-map-marker-alt"></i> Offline
                                </span>
                                <span class="location-text">
                                    {{ $requirement->location }}
                                </span>
                            @endif
                        </div>

                        <!-- Fee & Timing -->
                        <div class="details-row">
                            <div class="detail-item">
                                <i class="fas fa-rupee-sign text-success"></i>
                                <span class="detail-value">{{ $requirement->formatted_fee_range }}</span>
                            </div>
                            @if($requirement->timings_slot)
                                <div class="detail-item">
                                    <i class="far fa-clock text-primary"></i>
                                    <span class="detail-value">{{ $requirement->timings_slot }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Message Preview -->
                        <div class="message-preview">
                            <p class="message-text">
                                "{{ Str::limit($requirement->message, 80) }}"
                            </p>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer-custom">
                        <span class="status-badge status-{{ $requirement->status }}">
                            {{ ucfirst($requirement->status) }}
                        </span>
                        <a href="{{ requirement_show_url($requirement) }}" 
                           class="btn-view-details">
                            View Details 
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($requirements->hasPages())
        <div class="pagination-wrapper mt-5">
            {{ $requirements->withQueryString()->links() }}
        </div>
        @endif
    @else
        <div class="empty-state">
            <img src="{{ asset('assets/frontend/images/no-data.svg') }}" alt="No requirements">
            <h4>No Requirements Found</h4>
            <p class="text-muted">Be the first to post your requirement and find the perfect teacher!</p>
            <a href="{{ route('requirements.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i>Post Your Requirement
            </a>
        </div>
    @endif
</div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Requirements Grid End-->

<style>
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --success-color: #28a745;
    --info-color: #17a2b8;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
}

/* Modern Stats Cards */
.stat-card-modern {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.bg-primary-soft { background: rgba(102, 126, 234, 0.1); }
.bg-success-soft { background: rgba(40, 167, 69, 0.1); }
.bg-info-soft { background: rgba(23, 162, 184, 0.1); }
.bg-warning-soft { background: rgba(255, 193, 7, 0.1); }

.stat-content { flex: 1; }
.stat-number { font-size: 2rem; font-weight: 700; margin: 0; line-height: 1.2; }
.stat-label { margin: 0; color: #6c757d; font-size: 0.9rem; }

.stat-trend .badge {
    padding: 0.5rem 0.8rem;
    border-radius: 20px;
    font-weight: 500;
}

/* Modern Filter Bar */
.filter-bar-modern {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.05);
}

.filter-bar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e0e0e0;
}

.filter-title {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #333;
    font-size: 1.1rem;
}

.clear-filters {
    color: #dc3545;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    background: rgba(220, 53, 69, 0.1);
}

.clear-filters:hover {
    background: rgba(220, 53, 69, 0.2);
    color: #c82333;
    text-decoration: none;
}

.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
}

.filter-item {
    flex: 1 1 auto;
    min-width: 180px;
}

.search-item {
    flex: 2 1 300px;
}

.mode-item {
    min-width: 250px;
}

.mode-toggle {
    display: flex;
    gap: 0.3rem;
    flex-wrap: wrap;
}

.mode-toggle .btn-outline-secondary,
.mode-toggle .btn-outline-success,
.mode-toggle .btn-outline-info {
    border-radius: 30px;
    padding: 0.4rem 1.2rem;
    font-size: 0.9rem;
}

.mode-toggle .btn-check:checked + .btn {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.filter-select {
    border-radius: 30px;
    padding: 0.5rem 1rem;
    border: 1px solid #e0e0e0;
    color: #495057;
    cursor: pointer;
    background-color: white;
}

.filter-select:hover {
    border-color: var(--primary-color);
}

.fee-range-dropdown .btn {
    border-radius: 30px;
    padding: 0.5rem 1.2rem;
    border: 1px solid #e0e0e0;
    color: #495057;
    background: white;
}

.fee-range-dropdown .btn:hover {
    background: #f8f9fa;
    border-color: var(--primary-color);
}

.featured-item .form-switch {
    padding-left: 2.5rem;
    margin-bottom: 0;
}

.featured-item .form-check-input {
    width: 2.5rem;
    cursor: pointer;
}

.featured-item .form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

/* Post CTA Card */
.post-cta-card {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 20px;
    padding: 2rem 1.5rem;
    color: white;
    position: relative;
    overflow: hidden;
}

.post-cta-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
}

.cta-content {
    position: relative;
    z-index: 1;
}

.cta-content h4 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.cta-content p {
    opacity: 0.9;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

.cta-features {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
}

.feature-item i {
    font-size: 1rem;
}

.cta-content .btn-light {
    border-radius: 30px;
    padding: 0.8rem;
    font-weight: 500;
    transition: all 0.3s;
}

.cta-content .btn-light:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

/* Popular Tags */
.popular-tags {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.05);
}

.tags-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #333;
}

.tags-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag-link {
    padding: 0.4rem 1rem;
    background: #f8f9fa;
    border-radius: 30px;
    color: #495057;
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.3s;
    border: 1px solid transparent;
}

.tag-link:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Modern Requirement Cards */
.requirement-card-modern {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.requirement-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.12);
    border-color: rgba(102, 126, 234, 0.2);
}

.card-header-custom {
    padding: 1.5rem 1.5rem 0.5rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.user-info {
    display: flex;
    gap: 1rem;
}

.user-avatar i {
    font-size: 2.5rem;
    color: var(--primary-color);
    opacity: 0.8;
}

.user-details h5 {
    margin: 0 0 0.3rem 0;
    font-weight: 600;
    color: #333;
}

.meta-info {
    display: flex;
    gap: 1rem;
    font-size: 0.8rem;
    color: #6c757d;
}

.meta-item i {
    margin-right: 0.3rem;
    font-size: 0.7rem;
}

.featured-badge {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
    box-shadow: 0 3px 10px rgba(255, 193, 7, 0.3);
}

.card-body-custom {
    padding: 1rem 1.5rem;
    flex: 1;
}

.tags-container {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.tag {
    padding: 0.3rem 1rem;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
    background: #f8f9fa;
    color: #495057;
}

.tag i { margin-right: 0.3rem; }

.tag-primary {
    background: rgba(102, 126, 234, 0.1);
    color: var(--primary-color);
}

.tag-info {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.location-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px dashed #e0e0e0;
}

.mode-badge {
    padding: 0.3rem 1rem;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
}

.mode-badge.online {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.mode-badge.offline {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.location-text {
    font-size: 0.9rem;
    color: #6c757d;
}

.details-row {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.detail-item i { font-size: 1rem; }
.detail-value { font-weight: 500; color: #333; }

.message-preview {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 12px;
    margin-top: 0.5rem;
}

.message-text {
    margin: 0;
    font-style: italic;
    color: #495057;
    font-size: 0.9rem;
    line-height: 1.5;
}

.card-footer-custom {
    padding: 1rem 1.5rem 1.5rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #f0f0f0;
}

.status-badge {
    padding: 0.3rem 1rem;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-approved {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.status-rejected {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.btn-view-details {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-view-details:hover {
    color: var(--secondary-color);
    transform: translateX(5px);
}

/* Sorting Bar */
.sorting-bar {
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    margin-bottom: 1rem;
}

.sort-wrapper {
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

.sort-select {
    padding: 0.5rem 2rem 0.5rem 1rem;
    border: 1px solid #e0e0e0;
    border-radius: 30px;
    background: white;
    color: #333;
    font-size: 0.9rem;
    cursor: pointer;
    outline: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.7rem center;
    background-size: 16px;
}

.sort-select:hover {
    border-color: var(--primary-color);
}

.results-count {
    color: #6c757d;
    font-size: 0.95rem;
}

.results-count strong {
    color: var(--primary-color);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.02);
}

.empty-state img {
    max-width: 200px;
    margin-bottom: 2rem;
    opacity: 0.7;
}

.empty-state h4 {
    color: #333;
    margin-bottom: 0.5rem;
}

.empty-state .btn-primary {
    border-radius: 30px;
    padding: 0.8rem 2rem;
    margin-top: 1rem;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
    transition: all 0.3s;
}

.empty-state .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

/* Responsive */
@media (max-width: 992px) {
    .filter-row {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-item {
        width: 100%;
    }
    
    .mode-toggle {
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .stat-card-modern { padding: 1rem; }
    .stat-icon { width: 50px; height: 50px; font-size: 1.5rem; }
    .stat-number { font-size: 1.5rem; }
    
    .sort-wrapper {
        justify-content: flex-start;
        margin-top: 0.5rem;
    }
    
    .card-header-custom {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .featured-badge {
        align-self: flex-start;
    }
    
    .details-row {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .filter-bar-header {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start;
    }
}
</style>
@endsection