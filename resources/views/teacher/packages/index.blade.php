@extends('teacher.layouts.app')

@section('title', 'Packages & Subscriptions')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 25px; 
        color: white;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .stat-card.green {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }

    .stat-card.orange {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    }

    .stat-card.blue {
        background: linear-gradient(135deg, #17a2b8 0%, #0dcaf0 100%);
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }

    .package-card {
        border: 1px solid #e0e0e0;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        position: relative;
    }

    .package-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
        border-color: #667eea;
    }

    .package-card.popular {
        border: 2px solid #667eea;
    }

    .popular-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #667eea;
        color: white;
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 600;
        z-index: 2;
    }

    .package-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 20px;
        text-align: center;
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
    }

    .package-price {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .package-price small {
        font-size: 14px;
        font-weight: 400;
        opacity: 0.8;
    }

    .package-body {
        padding: 25px;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
    }

    .feature-list li {
        padding: 8px 0;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #555;
        font-size: 14px;
    }

    .feature-list li i {
        color: #28a745;
        font-size: 16px;
    }

    .badge-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    .badge-expired {
        background: #f8d7da;
        color: #721c24;
    }

    .content-stats {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .content-stat-item {
        text-align: center;
        padding: 10px;
    }

    .content-stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #667eea;
    }

    .content-stat-label {
        font-size: 12px;
        color: #666;
    }

    .purchased-tag {
        background: #28a745;
        color: white;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        display: inline-block;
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
                                <h4 class="card-title mb-1">Packages & Subscriptions</h4>
                                <p class="text-muted mb-0">Manage your teaching packages and subscriptions</p>
                            </div>
                            <a href="{{ route('teacher.packages.analytics') }}" class="btn btn-info">
                                <i class="fas fa-chart-line me-2"></i> View Analytics
                            </a>
                        </div>

                        <!-- Stats Cards -->
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">{{ $stats['total_packages'] }}</div>
                                <div class="stat-label">Total Packages Available</div>
                            </div>
                            <div class="stat-card green">
                                <div class="stat-value">{{ $stats['my_packages'] }}</div>
                                <div class="stat-label">My Purchased Packages</div>
                            </div>
                            <div class="stat-card orange">
                                <div class="stat-value">{{ $stats['total_students'] }}</div>
                                <div class="stat-label">Total Students</div>
                            </div>
                            <div class="stat-card blue">
                                <div class="stat-value">₹{{ number_format($stats['total_revenue'], 0) }}</div>
                                <div class="stat-label">Total Revenue</div>
                            </div>
                        </div>

                        <!-- My Content Stats -->
                        <div class="content-stats">
                            <div class="row">
                                <div class="col-md-3 col-6">
                                    <div class="content-stat-item">
                                        <div class="content-stat-value">{{ $contentStats['test_series'] }}</div>
                                        <div class="content-stat-label">My Test Series</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="content-stat-item">
                                        <div class="content-stat-value">{{ $contentStats['courses'] }}</div>
                                        <div class="content-stat-label">My Courses</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-end h-100">
                                        <a href="{{ route('teacher.test-series.create') }}" class="btn btn-sm btn-outline-primary me-2">
                                            <i class="fas fa-plus me-1"></i> New Test Series
                                        </a>
                                        <a href="{{ route('teacher.courses.create') }}" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-plus me-1"></i> New Course
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- My Purchased Packages -->
                        @if($teacherPackages->count() > 0)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    My Purchased Packages
                                </h5>
                            </div>
                            @foreach($teacherPackages as $tp)
                            <div class="col-md-4 mb-3">
                                <div class="package-card">
                                    <div class="package-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                                        <div class="package-icon">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                        <h5>{{ $tp->package_name }}</h5>
                                        <p class="mb-0">₹{{ number_format((float) ($tp->amount_paid ?? 0), 0) }}</p>
                                    </div>
                                    <div class="package-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="badge-status badge-active">
                                                <i class="fas fa-circle me-1"></i> {{ ucfirst($tp->status) }}
                                            </span>
                                            <small class="text-muted">
                                                @if($tp->expires_at)
                                                    Expires: {{ $tp->expires_at->format('d M Y') }}
                                                @else
                                                    Lifetime
                                                @endif
                                            </small>
                                        </div>
                                        <p class="small text-muted mb-3">
                                            Purchased on: {{ $tp->created_at->format('d M Y') }}
                                        </p>
                                        <a href="{{ route('teacher.packages.view', $tp->id) }}" class="btn btn-primary w-100">
                                            <i class="fas fa-eye me-2"></i> View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Available Packages -->
                        <h5 class="mb-3">
                            <i class="fas fa-gift text-primary me-2"></i>
                            Available Packages
                        </h5>

                        @foreach($packages as $type => $typePackages)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    @if($type == 'test_series')
                                        <i class="fas fa-layer-group text-primary me-2"></i>Test Series Packages
                                    @elseif($type == 'course')
                                        <i class="fas fa-book-open text-success me-2"></i>Course Packages
                                    @elseif($type == 'bundle')
                                        <i class="fas fa-cubes text-warning me-2"></i>Teacher Bundles
                                    @endif
                                </h6>
                            </div>
                            
                            @foreach($typePackages as $package)
                            <div class="col-xl-3 col-md-4 mb-4">
                                <div class="package-card {{ $package->is_popular ? 'popular' : '' }}">
                                    @if($package->is_popular)
                                        <div class="popular-badge">
                                            <i class="fas fa-star me-1"></i> Popular
                                        </div>
                                    @endif
                                    
                                    <div class="package-header">
                                        <div class="package-icon">
                                            @if($type == 'test_series')
                                                <i class="fas fa-layer-group"></i>
                                            @elseif($type == 'course')
                                                <i class="fas fa-book-open"></i>
                                            @else
                                                <i class="fas fa-cubes"></i>
                                            @endif
                                        </div>
                                        <h5>{{ $package->name }}</h5>
                                        <div class="package-price">
                                            @if($package->has_durations)
                                                ₹{{ number_format($package->min_price, 0) }} - ₹{{ number_format($package->max_price, 0) }}
                                                <small>/package</small>
                                            @else
                                                ₹{{ number_format($package->final_price, 0) }}
                                                <small>/{{ $package->billing_cycle }}</small>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="package-body">
                                        @if($package->has_durations)
                                            <div class="mb-2">
                                                @foreach($package->durations_list->take(3) as $duration)
                                                    <span class="badge bg-light text-dark me-1 mb-1">
                                                        {{ $duration->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                        
                                        <ul class="feature-list">
                                            @foreach(collect($package->features_list ?? [])->take(4) as $feature)
                                                <li>
                                                    <i class="fas fa-check-circle"></i>
                                                    {{ $feature }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        
                                        @php
                                            $hasPackage = $teacherPackages->contains('package_id', $package->id);
                                        @endphp
                                        
                                        @if($hasPackage)
                                            <span class="purchased-tag mb-3 d-inline-block">
                                                <i class="fas fa-check me-1"></i> Purchased
                                            </span>
                                            <a href="{{ route('teacher.packages.view', $teacherPackages->firstWhere('package_id', $package->id)->id) }}" 
                                            class="btn btn-outline-primary w-100">
                                                View Package
                                            </a>
                                        @else
                                            <a href="{{ route('teacher.packages.show', $package->id) }}" 
                                            class="btn btn-primary w-100">
                                                View Details
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection