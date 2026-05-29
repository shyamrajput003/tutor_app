@extends('frontend.layouts.app')
@section('title', $title)

@if(!empty($structuredData))
@push('structured_data')
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endif

@section('content')
<style>
/* Hero Section */
.test-series-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 80px 0;
    color: white;
    margin-top: 163px;
    position: relative;
    overflow: hidden;
}

.test-series-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
    background-size: cover;
    background-position: bottom;
    opacity: 0.1;
}

.hero-title {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero-text {
    font-size: 18px;
    margin-bottom: 30px;
    opacity: 0.9;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: -50px;
    margin-bottom: 40px;
    position: relative;
    z-index: 10;
}

.stat-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: white;
    font-size: 24px;
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}

.stat-label {
    color: #6c757d;
    font-size: 14px;
    font-weight: 500;
}

/* Filter Section */
.filter-section {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}

.filter-title {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
}

.filter-title i {
    color: #667eea;
    margin-right: 8px;
}

.filter-group {
    margin-bottom: 20px;
}

.filter-label {
    font-size: 14px;
    font-weight: 500;
    color: #6c757d;
    margin-bottom: 8px;
    display: block;
}

.filter-select, .filter-input {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.filter-select:focus, .filter-input:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.filter-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-filter {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-apply {
    background: #667eea;
    color: white;
}

.btn-apply:hover {
    background: #5a67d8;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.btn-reset {
    background: #f8f9fa;
    color: #6c757d;
    border: 1px solid #e0e0e0;
}

.btn-reset:hover {
    background: #e9ecef;
    color: #495057;
}

/* Active Filters */
.active-filters {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}

.filter-tag {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 20px;
    padding: 5px 15px;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.filter-tag i {
    color: #dc3545;
    cursor: pointer;
}

.filter-tag span {
    color: #495057;
}

.clear-all {
    color: #667eea;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    margin-left: auto;
}

.clear-all:hover {
    text-decoration: underline;
}

/* Sort Bar */
.sort-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.result-count {
    color: #6c757d;
    font-size: 14px;
}

.result-count strong {
    color: #333;
}

.sort-select {
    padding: 8px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    color: #495057;
    cursor: pointer;
}

.sort-select:focus {
    border-color: #667eea;
    outline: none;
}

.creator-tabs {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px;
    background: #f1f3f5;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
}

.creator-tab {
    border: none;
    background: transparent;
    color: #495057;
    font-size: 14px;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.creator-tab:hover {
    color: #667eea;
}

.creator-tab.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.35);
}

.view-toggle {
    display: flex;
    gap: 5px;
}

.view-btn {
    width: 40px;
    height: 40px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: white;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.view-btn.active {
    background: #667eea;
    border-color: #667eea;
    color: white;
}

/* Test Series Card - Grid View */
.test-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.test-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.test-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
    border-color: #667eea;
}

.test-card.featured {
    border: 2px solid #ffc107;
    position: relative;
}

.test-card.featured::before {
    content: 'Featured';
    position: absolute;
    top: 15px;
    right: -30px;
    background: #ffc107;
    color: #333;
    padding: 5px 30px;
    font-size: 12px;
    font-weight: 600;
    transform: rotate(45deg);
    z-index: 10;
}

.test-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px;
    position: relative;
}

.test-header.free {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.test-header.paid {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.test-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255,255,255,0.2);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(5px);
}

.test-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.3;
    padding-right: 80px;
}

.test-meta {
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 13px;
    opacity: 0.9;
}

.test-meta i {
    margin-right: 5px;
}

.test-body {
    padding: 20px;
    flex: 1;
}

.test-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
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

.test-description {
    color: #6c757d;
    font-size: 14px;
    margin-bottom: 15px;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.test-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
}

.test-price {
    font-size: 24px;
    font-weight: 700;
    color: #28a745;
}

.test-price.paid {
    color: #667eea;
}

.test-price small {
    font-size: 14px;
    font-weight: 400;
    color: #6c757d;
    margin-left: 5px;
}

.test-attempts {
    color: #6c757d;
    font-size: 13px;
}

.test-attempts i {
    color: #ffc107;
    margin-right: 5px;
}

.test-footer-actions {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #f0f0f0;
}

.btn-test {
    display: block;
    text-align: center;
    padding: 12px;
    background: white;
    border: 2px solid #667eea;
    border-radius: 8px;
    color: #667eea;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-test:hover {
    background: #667eea;
    color: white;
}

/* List View */
.test-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.test-list-item {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
    display: flex;
    transition: all 0.3s ease;
}

.test-list-item:hover {
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.1);
    border-color: #667eea;
}

.test-list-header {
    width: 250px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px;
    position: relative;
}

.test-list-header.free {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.test-list-content {
    flex: 1;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.test-list-info {
    flex: 1;
}

.test-list-stats {
    display: flex;
    gap: 30px;
    margin: 10px 0;
}

.test-list-stat {
    text-align: center;
}

.test-list-footer {
    min-width: 200px;
    text-align: right;
}

/* Pagination Styles */
.pagination-wrapper {
    margin-top: 50px;
    text-align: center;
}

.pagination {
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.page-item {
    margin: 0;
}

.page-link {
    border: none;
    padding: 12px 18px;
    border-radius: 10px !important;
    color: #667eea;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    min-width: 45px;
    text-align: center;
}

.page-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.page-item.disabled .page-link {
    background: #f8f9fa;
    color: #dee2e6;
    pointer-events: none;
    box-shadow: none;
}

.page-item:first-child .page-link,
.page-item:last-child .page-link {
    padding: 12px 16px;
}

.page-item:first-child .page-link i,
.page-item:last-child .page-link i {
    font-size: 12px;
}

.pagination-info {
    font-size: 14px;
}

.pagination-info p {
    background: #f8f9fa;
    padding: 10px 20px;
    border-radius: 30px;
    display: inline-block;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* Empty State */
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

/* Responsive */
@media (max-width: 1200px) {
    .test-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 992px) {
    .hero-title {
        font-size: 36px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-section {
        margin-bottom: 20px;
    }
    
    .test-list-item {
        flex-direction: column;
    }
    
    .test-list-header {
        width: 100%;
    }
}

@media (max-width: 768px) {
    .test-series-hero {
        padding: 50px 0;
    }
    
    .hero-title {
        font-size: 28px;
    }
    
    .test-grid {
        grid-template-columns: 1fr;
    }
    
    .sort-bar {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .filter-actions {
        flex-direction: column;
    }
}
</style>

<!-- Hero Section -->
<section class="test-series-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="hero-title">Test Series</h1>
                <p class="hero-text">Practice with our comprehensive test series designed by expert teachers. Track your progress, identify weak areas, and ace your exams.</p>
                
                <!-- Search Bar -->
                <form method="GET" action="{{ route('test-series.index') }}" class="mb-4" id="searchForm">
                    <input type="hidden" name="creator" value="{{ $filters['creator'] ?? 'team' }}">
                    <div class="input-group">
                        <input type="text" 
                               class="form-control form-control-lg" 
                               name="search" 
                               id="searchInput"
                               placeholder="Search test series by name, category..." 
                               value="{{ $filters['search'] ?? '' }}"
                               style="border-radius: 30px 0 0 30px; border: none; padding: 15px 25px;">
                        <button class="btn btn-light" type="submit" style="border-radius: 0 30px 30px 0; padding: 0 30px;">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                <div class="text-center">
                    <i class="fas fa-clipboard-list" style="font-size: 200px; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="container">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Test Series</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-gift"></i>
            </div>
            <div class="stat-number">{{ $stats['free'] }}</div>
            <div class="stat-label">Free Tests</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-number">{{ $stats['featured'] }}</div>
            <div class="stat-label">Featured Tests</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number">{{ number_format($testSeries->total()) }}+</div>
            <div class="stat-label">Total Attempts</div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="pb-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="filter-section">
                    <h4 class="filter-title">
                        <i class="fas fa-filter"></i> Filters
                    </h4>
                    
                    <form method="GET" action="{{ route('test-series.index') }}" id="filterForm">
                        <input type="hidden" name="creator" value="{{ $filters['creator'] ?? 'team' }}">
                        <!-- Category Filter -->
                        <div class="filter-group">
                            <label class="filter-label">Category</label>
                            {{-- class "ignore" skips global jquery nice-select (fixes change handlers + native dropdowns) --}}
                            <select name="category" class="filter-select ignore" id="categorySelect">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((int)($filters['category_id'] ?? 0) === (int)$category->id)>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sub Category Filter -->
                        <div class="filter-group">
                            <label class="filter-label">Sub Category</label>
                            <select name="subcategory" class="filter-select ignore" id="subcategorySelect">
                                <option value="">All SubCategories</option>
                                @if(!empty($filters['category_id']))
                                    @php $filterCategory = $categories->firstWhere('id', (int) $filters['category_id']); @endphp
                                    @if($filterCategory)
                                        @foreach($filterCategory->subcategories as $sub)
                                            <option value="{{ $sub->id }}" @selected((int)($filters['subcategory_id'] ?? 0) === (int)$sub->id)>{{ $sub->name }}</option>
                                        @endforeach
                                    @endif
                                @endif
                            </select>
                        </div>

                        <!-- Title Filter -->
                        <div class="filter-group">
                            <label class="filter-label">Title</label>
                            <select name="title" class="filter-select ignore" id="titleSelect">
                                <option value="">All Titles</option>
                                @if(!empty($filters['subcategory_id']))
                                    @foreach($allTitles as $seriesTitle)
                                        <option value="{{ $seriesTitle->id }}" @selected((int)($filters['title_id'] ?? 0) === (int)$seriesTitle->id)>{{ $seriesTitle->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- Type Filter -->
                        <div class="filter-group">
                            <label class="filter-label">Test Type</label>
                            <select name="type" class="filter-select ignore" id="typeSelect">
                                <option value="">All Types</option>
                                <option value="free" @selected(($filters['type'] ?? '') === 'free')>Free Tests</option>
                                <option value="paid" @selected(($filters['type'] ?? '') === 'paid')>Paid Tests</option>
                            </select>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn-filter btn-apply">
                                <i class="fas fa-check me-2"></i> Apply Filters
                            </button>
                            <a href="{{ route('test-series.index', ['creator' => $filters['creator'] ?? 'team']) }}" class="btn-filter btn-reset">
                                <i class="fas fa-redo me-2"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Test Series Listing -->
            <div class="col-lg-9">
                <!-- Active Filters -->
                @if(!empty($filters['category_id']) || !empty($filters['subcategory_id']) || !empty($filters['title_id']) || !empty($filters['type']))
                <div class="active-filters">
                    <i class="fas fa-sliders-h me-2"></i> Active Filters:
                    
                    @if(!empty($filters['category_id']))
                    @php $category = $categories->find($filters['category_id']); @endphp
                    @if($category)
                    <div class="filter-tag">
                        Category: {{ $category->name }}
                        <a href="{{ route('test-series.index', array_merge(request()->except('category', 'page'))) }}">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif
                    @endif

                    @if(!empty($filters['subcategory_id']))
                    <div class="filter-tag" id="activeSubcategoryTag">
                        Subcategory: {{ $activeSubcategoryName ?? '—' }}
                        <a href="{{ route('test-series.index', array_merge(request()->except('subcategory', 'page'))) }}">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif

                    @if(!empty($filters['title_id']))
                    <div class="filter-tag" id="activeTitleTag">
                        Title: {{ $activeTitleName ?? '—' }}
                        <a href="{{ route('test-series.index', array_merge(request()->except('title', 'page'))) }}">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif

                    @if(!empty($filters['type']))
                    <div class="filter-tag">
                        {{ ucfirst($filters['type']) }} Tests
                        <a href="{{ route('test-series.index', array_merge(request()->except('type', 'page'))) }}">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif

                    <a href="{{ route('test-series.index', ['creator' => $filters['creator'] ?? 'team']) }}" class="clear-all">
                        Clear All <i class="fas fa-times-circle ms-1"></i>
                    </a>
                </div>
                @endif

                <!-- Sort Bar -->
                <div class="sort-bar">
                    <div class="result-count">
                        Showing <strong>{{ $testSeries->firstItem() ?? 0 }}</strong> to 
                        <strong>{{ $testSeries->lastItem() ?? 0 }}</strong> of 
                        <strong>{{ $testSeries->total() }}</strong> test series
                    </div>
                    
                    <div class="d-flex align-items-center gap-3 flex-wrap justify-content-end">
                        <div class="creator-tabs" role="tablist" aria-label="Test series by creator">
                            <button type="button"
                                    class="creator-tab {{ ($filters['creator'] ?? 'team') === 'team' ? 'active' : '' }}"
                                    data-creator="team"
                                    role="tab"
                                    aria-selected="{{ ($filters['creator'] ?? 'team') === 'team' ? 'true' : 'false' }}">
                                <i class="fas fa-users me-1"></i> Team
                            </button>
                            <button type="button"
                                    class="creator-tab {{ ($filters['creator'] ?? 'team') === 'tutor' ? 'active' : '' }}"
                                    data-creator="tutor"
                                    role="tab"
                                    aria-selected="{{ ($filters['creator'] ?? 'team') === 'tutor' ? 'true' : 'false' }}">
                                <i class="fas fa-chalkboard-teacher me-1"></i> Tutor
                            </button>
                        </div>
                        <select name="sort" class="sort-select ignore" id="sortSelect" aria-label="Sort test series">
                            <option value="popular" {{ ($filters['sort'] ?? 'popular') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="newest" {{ ($filters['sort'] ?? '') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price-low" {{ ($filters['sort'] ?? '') == 'price-low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price-high" {{ ($filters['sort'] ?? '') == 'price-high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="title-asc" {{ ($filters['sort'] ?? '') == 'title-asc' ? 'selected' : '' }}>Name: A to Z</option>
                        </select>

                        <div class="view-toggle">
                            <button class="view-btn active" onclick="setView('grid')" id="gridViewBtn">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn" onclick="setView('list')" id="listViewBtn">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Test Series Grid View -->
                <div id="gridView" class="test-grid">
                    @forelse($testSeries as $test)
                    <div class="test-card {{ $test->is_featured ? 'featured' : '' }}">
                        <div class="test-header {{ $test->is_paid ? 'paid' : 'free' }}">
                            @if($test->category)
                            <div class="test-badge">
                                <i class="fas fa-folder me-1"></i> {{ $test->category->name }}
                            </div>
                            @endif
                            <h3 class="test-title">{{ $test->title }}</h3>
                            <div class="test-meta">
                                @if($test->teacher)
                                <span>
                                    <i class="fas fa-user"></i> {{ $test->teacher->name }}
                                </span>
                                @endif
                                <span>
                                    <i class="fas fa-clock"></i> {{ $test->duration ?? 0 }} mins
                                </span>
                            </div>
                        </div>
                        
                        <div class="test-body">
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
                                    <div class="test-stat-value">{{ $test->passing_marks ?? 0 }}</div>
                                    <div class="test-stat-label">Pass Marks</div>
                                </div>
                            </div>
                            
                            @if($test->description)
                            <p class="test-description">{{ Str::limit($test->description, 100) }}</p>
                            @endif
                            
                            <div class="test-footer">
                                <div class="test-price {{ $test->is_paid ? 'paid' : '' }}">
                                    @if($test->is_paid)
                                        ₹{{ number_format($test->price, 2) }}
                                        <small>(Paid)</small>
                                    @else
                                        FREE
                                        <small>Free Test</small>
                                    @endif
                                </div>
                                <div class="test-attempts">
                                    <i class="fas fa-users"></i> {{ $test->test_attempts_count ?? 0 }} attempts
                                </div>
                            </div>
                        </div>
                        
                        <div class="test-footer-actions">
                            <a href="{{ route('test-series.show', $test->slug) }}" class="btn-test">
                                View Details <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list"></i>
                            <h3>No Test Series Found</h3>
                            <p>We couldn't find any test series matching your criteria. Try adjusting your filters.</p>
                            <a href="{{ route('test-series.index') }}" class="btn btn-primary">
                                <i class="fas fa-redo me-2"></i> Reset Filters
                            </a>
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- List View -->
                <div id="listView" class="test-list" style="display: none;">
                    @forelse($testSeries as $test)
                    <div class="test-list-item">
                        <div class="test-list-header {{ $test->is_paid ? 'paid' : 'free' }}">
                            <h3 class="test-title" style="font-size: 18px;">{{ $test->title }}</h3>
                            <div class="test-meta">
                                @if($test->category)
                                <span>
                                    <i class="fas fa-folder"></i> {{ $test->category->name }}
                                </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="test-list-content">
                            <div class="test-list-info">
                                <div class="test-list-stats">
                                    <div class="test-list-stat">
                                        <div><strong>{{ $test->total_questions ?? 0 }}</strong></div>
                                        <small>Questions</small>
                                    </div>
                                    <div class="test-list-stat">
                                        <div><strong>{{ $test->total_marks ?? 0 }}</strong></div>
                                        <small>Marks</small>
                                    </div>
                                    <div class="test-list-stat">
                                        <div><strong>{{ $test->duration ?? 0 }}</strong></div>
                                        <small>Minutes</small>
                                    </div>
                                </div>
                                
                                @if($test->description)
                                <p class="text-muted mb-0">{{ Str::limit($test->description, 150) }}</p>
                                @endif
                            </div>
                            
                            <div class="test-list-footer">
                                <div class="test-price {{ $test->is_paid ? 'paid' : '' }} mb-2">
                                    @if($test->is_paid)
                                        ₹{{ number_format($test->price, 2) }}
                                    @else
                                        FREE
                                    @endif
                                </div>
                                <div class="test-attempts mb-3">
                                    <i class="fas fa-users"></i> {{ $test->test_attempts_count ?? 0 }} attempts
                                </div>
                                <a href="{{ route('test-series.show', $test->slug) }}" class="btn btn-outline-primary btn-sm">
                                    View Details <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list"></i>
                            <h3>No Test Series Found</h3>
                            <p>We couldn't find any test series matching your criteria.</p>
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($testSeries->hasPages())
                <div class="pagination-wrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            {{-- Previous Page Link --}}
                            @if($testSeries->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $testSeries->previousPageUrl() }}" rel="prev">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @php
                                $start = max(1, $testSeries->currentPage() - 2);
                                $end = min($testSeries->lastPage(), $testSeries->currentPage() + 2);
                                $showDotsStart = $start > 2;
                                $showDotsEnd = $end < $testSeries->lastPage() - 1;
                            @endphp

                            {{-- First Page Link --}}
                            @if($start > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $testSeries->url(1) }}">1</a>
                                </li>
                                @if($showDotsStart)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                            @endif

                            {{-- Page Links --}}
                            @for($page = $start; $page <= $end; $page++)
                                @if($page == $testSeries->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $testSeries->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor

                            {{-- Last Page Link --}}
                            @if($end < $testSeries->lastPage())
                                @if($showDotsEnd)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link" href="{{ $testSeries->url($testSeries->lastPage()) }}">{{ $testSeries->lastPage() }}</a>
                                </li>
                            @endif

                            {{-- Next Page Link --}}
                            @if($testSeries->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $testSeries->nextPageUrl() }}" rel="next">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    <div class="pagination-info text-center mt-3">
                        <p class="text-muted mb-0">
                            Showing <span class="fw-bold text-primary">{{ $testSeries->firstItem() ?? 0 }}</span>
                            to <span class="fw-bold text-primary">{{ $testSeries->lastItem() ?? 0 }}</span>
                            of <span class="fw-bold text-primary">{{ $testSeries->total() }}</span> test series
                        </p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
// View Toggle Function (kept global for existing onclick handlers)
function setView(view) {
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    const gridBtn = document.getElementById('gridViewBtn');
    const listBtn = document.getElementById('listViewBtn');

    if (view === 'grid') {
        gridView.style.display = 'grid';
        listView.style.display = 'none';
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
        localStorage.setItem('testSeriesView', 'grid');
    } else {
        gridView.style.display = 'none';
        listView.style.display = 'flex';
        gridBtn.classList.remove('active');
        listBtn.classList.add('active');
        localStorage.setItem('testSeriesView', 'list');
    }
}

$(function () {
    // Load saved view preference
    const savedView = localStorage.getItem('testSeriesView');
    if (savedView === 'list') setView('list');

    function syncQueryParamAndReload(key, value) {
        const params = new URLSearchParams(window.location.search);
        if (value === '' || value === null || value === undefined) {
            params.delete(key);
        } else {
            params.set(key, String(value));
        }
        params.delete('page');
        const q = params.toString();
        window.location.assign(window.location.pathname + (q ? '?' + q : ''));
    }

    document.querySelectorAll('.creator-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            const creator = this.getAttribute('data-creator');
            if (!creator) return;
            syncQueryParamAndReload('creator', creator);
        });
    });

    document.getElementById('sortSelect')?.addEventListener('change', function () {
        syncQueryParamAndReload('sort', this.value);
    });

    const filterData = @json($filterHierarchy ?? ['categories' => [], 'titlesBySubcategory' => []]);
    const categories = filterData.categories || [];
    const titlesBySubcategory = filterData.titlesBySubcategory || {};

    const initial = {
        category: @json(request('category')),
        subcategory: @json(request('subcategory')),
        title: @json(request('title')),
    };

    const categorySelect = document.getElementById('categorySelect');
    const subcategorySelect = document.getElementById('subcategorySelect');
    const titleSelect = document.getElementById('titleSelect');
    if (!categorySelect || !subcategorySelect || !titleSelect) return;

    function titlesForSubcategory(subcategoryId) {
        if (!subcategoryId) return [];
        const k = String(subcategoryId);
        const raw = titlesBySubcategory[k] !== undefined ? titlesBySubcategory[k] : titlesBySubcategory[subcategoryId];
        return Array.isArray(raw) ? raw : [];
    }

    function fillSubcategories(categoryId, selectedSubcategoryId) {
        subcategorySelect.innerHTML = '<option value=\"\">All SubCategories</option>';
        titleSelect.innerHTML = '<option value=\"\">All Titles</option>';
        if (!categoryId) return;

        const cat = categories.find(function (c) { return String(c.id) === String(categoryId); });
        if (!cat || !Array.isArray(cat.subcategories)) return;

        cat.subcategories.forEach(function (s) {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            if (selectedSubcategoryId != null && String(selectedSubcategoryId) === String(s.id)) {
                opt.selected = true;
            }
            subcategorySelect.appendChild(opt);
        });
    }

    function fillTitles(subcategoryId, selectedTitleId) {
        titleSelect.innerHTML = '<option value=\"\">All Titles</option>';
        if (!subcategoryId) return;

        titlesForSubcategory(subcategoryId).forEach(function (t) {
            const opt = document.createElement('option');
            opt.value = t.id;
            opt.textContent = t.title;
            if (selectedTitleId != null && String(selectedTitleId) === String(t.id)) {
                opt.selected = true;
            }
            titleSelect.appendChild(opt);
        });
    }

    categorySelect.addEventListener('change', function () {
        fillSubcategories(this.value, null);
    });

    subcategorySelect.addEventListener('change', function () {
        fillTitles(this.value, null);
    });

    if (initial.category) {
        fillSubcategories(initial.category, initial.subcategory || null);
        if (initial.subcategory) {
            fillTitles(initial.subcategory, initial.title || null);
        }
    } else if (initial.subcategory) {
        fillTitles(initial.subcategory, initial.title || null);
    }
});
</script>
@endpush
@endsection