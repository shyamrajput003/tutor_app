@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<style>
.package-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    height: 100%;
    position: relative;
    border: 1px solid #f0f0f0;
}

.package-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
    border-color: #667eea;
}

.package-card.popular {
    border: 2px solid #ff9800;
}

.popular-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ff9800;
    color: white;
    padding: 5px 15px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
    z-index: 2;
    box-shadow: 0 4px 10px rgba(255,152,0,0.3);
}

.package-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px 20px;
    text-align: center;
    position: relative;
}

.package-header.test-series {
    background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
}

.package-header.course {
    background: linear-gradient(135deg, #ff6b6b 0%, #556270 100%);
}

.package-header.bundle {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.package-icon {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 30px;
    backdrop-filter: blur(5px);
}

.package-badge {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    font-size: 11px;
    margin-top: 10px;
    backdrop-filter: blur(5px);
}

.package-body {
    padding: 25px;
}

.package-price {
    font-size: 28px;
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}

.price-range {
    font-size: 22px;
    font-weight: 600;
    color: #667eea;
}

.original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
    margin-left: 8px;
}

.discount-badge {
    background: #ff6b6b;
    color: white;
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 10px;
}

.duration-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 15px 0;
}

.duration-pill {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 12px;
    color: #666;
    transition: all 0.2s ease;
}

.duration-pill:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.duration-pill .price {
    font-weight: 600;
    color: #28a745;
    margin-left: 5px;
}

.duration-pill:hover .price {
    color: white;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 15px 0;
}

.feature-list li {
    padding: 6px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #555;
    font-size: 13px;
}

.feature-list li i {
    color: #28a745;
    font-size: 14px;
}

.enroll-count {
    color: #666;
    font-size: 13px;
    margin-top: 10px;
}

.enroll-count i {
    color: #ff9800;
    margin-right: 5px;
}

.filter-section {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 20px;
    color: white;
    text-align: center;
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(102,126,234,0.3);
}

.stats-card__value {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 5px;
    display: block;
}

.stats-card__label {
    font-size: 13px;
    opacity: 0.9;
}

.popular-package-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}

.popular-package-card:hover {
    transform: translateX(5px);
    border-color: #ff9800;
}

.popular-package-card .title {
    font-weight: 600;
    margin-bottom: 5px;
}

.popular-package-card .price {
    color: #28a745;
    font-weight: 600;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}
</style>

<!-- Page Header -->
<div class="page-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 0; margin-top: 163px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="text-white mb-3 display-4">Learning Packages</h1>
                <p class="text-light lead mb-0">Choose the perfect package for your learning journey</p>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <span class="stats-card__value">{{ $stats['total'] }}+</span>
                    <span class="stats-card__label">Active Learners</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Packages Section -->
<section class="packages-section py-5">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar - Filters -->
            <div class="col-lg-3 mb-4">
                <div class="filter-section">
                    <h4 class="mb-4">Filter Packages</h4>
                    
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Search</label>
                        <form action="{{ route('packages.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       value="{{ request('search') }}" placeholder="Search packages...">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Package Type -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Package Type</label>
                        <select class="form-select" id="packageType">
                            <option value="">All Types</option>
                            <option value="test_series" {{ request('package_type') == 'test_series' ? 'selected' : '' }}>Test Series</option>
                            <option value="course" {{ request('package_type') == 'course' ? 'selected' : '' }}>Courses</option>
                            <option value="bundle" {{ request('package_type') == 'bundle' ? 'selected' : '' }}>Bundles</option>
                        </select>
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Category</label>
                        <select class="form-select" id="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" class="form-control" id="minPrice" 
                                       placeholder="Min" value="{{ request('min_price') }}">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control" id="maxPrice" 
                                       placeholder="Max" value="{{ request('max_price') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Popular Only -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="popularOnly" 
                                   {{ request('popular') ? 'checked' : '' }}>
                            <label class="form-check-label" for="popularOnly">
                                Show popular packages only
                            </label>
                        </div>
                    </div>

                    <!-- Apply Filters -->
                    <button class="btn btn-primary w-100 mb-2" id="applyFilters">
                        <i class="fas fa-filter me-2"></i> Apply Filters
                    </button>

                    <!-- Clear Filters -->
                    @if(request()->hasAny(['search', 'package_type', 'category', 'min_price', 'max_price', 'popular']))
                        <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-2"></i> Clear Filters
                        </a>
                    @endif
                </div>

                <!-- Popular Packages Sidebar -->
                @if($popularPackages->count() > 0)
                <div class="filter-section mt-4">
                    <h5 class="mb-3">
                        <i class="fas fa-star text-warning me-2"></i>
                        Popular Packages
                    </h5>
                    @foreach($popularPackages as $popular)
                    <a href="{{ route('packages.show', $popular->slug) }}" class="text-decoration-none">
                        <div class="popular-package-card">
                            <div class="title">{{ Str::limit($popular->name, 35) }}</div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">
                                    @if($popular->has_durations)
                                        From ₹{{ number_format($popular->min_price, 0) }}
                                    @else
                                        ₹{{ number_format($popular->final_price, 0) }}
                                    @endif
                                </span>
                                <small class="text-muted">
                                    <i class="fas fa-users"></i> {{ $popular->active_subscriptions_count }}
                                </small>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @endif

                <!-- Quick Stats -->
                <div class="filter-section mt-4">
                    <h5 class="mb-3">Quick Stats</h5>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="bg-light rounded p-3 text-center">
                                <div class="fw-bold text-primary">{{ $stats['test_series'] }}</div>
                                <small>Test Series</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded p-3 text-center">
                                <div class="fw-bold text-success">{{ $stats['courses'] }}</div>
                                <small>Courses</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-light rounded p-3 text-center">
                                <div class="fw-bold text-warning">{{ $stats['bundles'] }}</div>
                                <small>Bundles</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Package Grid -->
            <div class="col-lg-9">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="mb-1">All Packages</h3>
                        <p class="text-muted mb-0">Showing {{ $packages->count() }} of {{ $packages->total() }} packages</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sort me-2"></i> Sort By
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}">Latest</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}">Price: Low to High</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}">Price: High to Low</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}">Most Popular</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Package Grid -->
                @if($packages->count() > 0)
                    <div class="row g-4">
                        @foreach($packages as $package)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="package-card {{ $package->is_popular ? 'popular' : '' }}">
                                @if($package->is_popular)
                                    <div class="popular-badge">
                                        <i class="fas fa-crown me-1"></i> Popular
                                    </div>
                                @endif
                
                                <!-- Header -->
                                <div class="package-header {{ $package->package_type }}">
                                    <div class="package-icon">
                                        @if($package->package_type == 'test_series')
                                            <i class="fas fa-layer-group"></i>
                                        @elseif($package->package_type == 'course')
                                            <i class="fas fa-book-open"></i>
                                        @else
                                            <i class="fas fa-cubes"></i>
                                        @endif
                                    </div>
                                    <h5>{{ Str::limit($package->name, 30) }}</h5>
                                    <span class="package-badge">
                                        {{ ucfirst(str_replace('_', ' ', $package->package_type)) }}
                                    </span>
                                </div>
                
                                <!-- Body -->
                                <div class="package-body">
                                    <!-- Price -->
                                    <div class="text-center mb-3">
                                        @if($package->has_durations)
                                            <span class="price-range">
                                                ₹{{ number_format($package->min_price, 0) }} - ₹{{ number_format($package->max_price, 0) }}
                                            </span>
                                            <div>
                                                <small class="text-muted">Multiple duration options</small>
                                            </div>
                                        @else
                                            @if($package->discounted_price)
                                                <span class="original-price">₹{{ number_format($package->price, 0) }}</span>
                                            @endif
                                            <span class="package-price">₹{{ number_format($package->final_price, 0) }}</span>
                                            @if($package->discount_percentage > 0)
                                                <span class="discount-badge">{{ $package->discount_percentage }}% OFF</span>
                                            @endif
                                        @endif
                                    </div>
                
                                    <!-- Duration Pills - SAFE VERSION -->
                                    @if($package->has_durations)
                                        @php
                                            $durationsList = $package->durations_list;
                                            $displayDurations = $durationsList->take(3);
                                        @endphp
                                        <div class="duration-pills">
                                            @foreach($displayDurations as $duration)
                                                <span class="duration-pill">
                                                    {{ $duration->name }}
                                                    <span class="price">₹{{ number_format($duration->pivot_discount_price ?? 0, 0) }}</span>
                                                </span>
                                            @endforeach
                                            @if($durationsList->count() > 3)
                                                <span class="duration-pill">+{{ $durationsList->count() - 3 }} more</span>
                                            @endif
                                        </div>
                                    @endif
                
                                    <!-- Features - SAFE VERSION -->
                                    @php
                                        $featuresList = $package->features_list;
                                        $displayFeatures = $featuresList->take(3);
                                    @endphp
                                    <ul class="feature-list">
                                        @foreach($displayFeatures as $feature)
                                            <li>
                                                <i class="fas fa-check-circle"></i>
                                                {{ Str::limit($feature, 35) }}
                                            </li>
                                        @endforeach
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            {{ $package->included_items_count }} items included
                                        </li>
                                    </ul>
                
                                    <!-- Enroll Count -->
                                    <div class="enroll-count">
                                        <i class="fas fa-users"></i>
                                        {{ $package->active_subscriptions_count }}+ students enrolled
                                    </div>
                
                                    <!-- Action -->
                                    <a href="{{ route('packages.show', $package->slug) }}" 
                                       class="btn btn-primary w-100 mt-3">
                                        View Details <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h4 class="mb-3">No Packages Found</h4>
                        <p class="text-muted mb-4">
                            @if(request()->hasAny(['search', 'package_type', 'category', 'min_price', 'max_price']))
                                No packages match your filters. Try adjusting your search criteria.
                            @else
                                No packages available at the moment.
                            @endif
                        </p>
                        @if(request()->hasAny(['search', 'package_type', 'category', 'min_price', 'max_price']))
                            <a href="{{ route('packages.index') }}" class="btn btn-primary">
                                <i class="fas fa-times me-2"></i> Clear Filters
                            </a>
                        @endif
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-infinity fa-3x text-primary"></i>
                    </div>
                    <h5>Lifetime Access</h5>
                    <p class="text-muted">Learn at your own pace</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-mobile-alt fa-3x text-primary"></i>
                    </div>
                    <h5>Any Device</h5>
                    <p class="text-muted">Access on mobile & desktop</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-certificate fa-3x text-primary"></i>
                    </div>
                    <h5>Certificate</h5>
                    <p class="text-muted">Get certified on completion</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-headset fa-3x text-primary"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">We're here to help</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="mb-3">Ready to start your learning journey?</h3>
                <p class="text-muted mb-0">Join thousands of students who have already enrolled in our packages.</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="#top" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-up me-2"></i> Browse Packages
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
        
        // Search
        const search = $('input[name="search"]').val();
        if (search) params.set('search', search);
        
        // Package type
        const packageType = $('#packageType').val();
        if (packageType) params.set('package_type', packageType);
        
        // Category
        const category = $('#category').val();
        if (category) params.set('category', category);
        
        // Price range
        const minPrice = $('#minPrice').val();
        if (minPrice) params.set('min_price', minPrice);
        
        const maxPrice = $('#maxPrice').val();
        if (maxPrice) params.set('max_price', maxPrice);
        
        // Popular only
        if ($('#popularOnly').is(':checked')) {
            params.set('popular', '1');
        }
        
        // Redirect
        window.location.href = '{{ route("packages.index") }}?' + params.toString();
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