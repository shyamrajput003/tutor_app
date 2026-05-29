@extends('student.layouts.app')
@section('title', 'Packages & Subscriptions')
@section('content')
<style>
    .package-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .package-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.15);
    }
    
    .package-card.popular {
        border: 2px solid #667eea;
        transform: scale(1.02);
    }
    
    .popular-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 32px;
    }
    
    .package-price {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #333;
    }
    
    .price-range {
        font-size: 20px;
        font-weight: 600;
        color: #667eea;
        margin-bottom: 5px;
    }
    
    .original-price {
        text-decoration: line-through;
        opacity: 0.7;
        font-size: 16px;
        color: #999;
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
    
    .package-body {
        padding: 25px;
    }
    
    .duration-badge {
        background: #e8f5e9;
        color: #28a745;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        margin: 5px;
    }
    
    .feature-list {
        list-style: none;
        padding: 0;
        margin: 15px 0;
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
        font-size: 14px;
    }
    
    .billing-toggle {
        display: flex;
        background: #f8f9fa;
        border-radius: 50px;
        padding: 5px;
        margin: 20px 0;
    }
    
    .billing-option {
        flex: 1;
        text-align: center;
        padding: 10px;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .billing-option.active {
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        color: #667eea;
    }
    
    .savings-badge {
        background: #e8f5e9;
        color: #28a745;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-number {
        font-size: 28px;
        font-weight: 700;
    }
    
    .stat-label {
        font-size: 13px;
        opacity: 0.9;
    }
    
    .subscription-badge {
        background: #28a745;
        color: white;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        margin-left: 10px;
    }
    
    .category-tab {
        padding: 10px 20px;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        border: 1px solid #dee2e6;
        margin-right: 10px;
    }
    
    .category-tab.active {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .category-tab:hover {
        background: #f8f9fa;
    }
    
    .category-tab.active:hover {
        background: #5a67d8;
    }
    
    .duration-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 15px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
    }
    
    .duration-item {
        flex: 1 1 calc(50% - 10px);
        padding: 10px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        text-align: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .duration-item:hover {
        border-color: #667eea;
        background: #f0f3ff;
    }
    
    .duration-item.selected {
        border-color: #667eea;
        background: #e8edff;
    }
    
    .duration-name {
        font-weight: 600;
        font-size: 14px;
    }
    
    .duration-price {
        color: #28a745;
        font-weight: 700;
        font-size: 16px;
    }
    
    .duration-original {
        text-decoration: line-through;
        color: #999;
        font-size: 12px;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Packages & Subscriptions</h3>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('student.dashboard') }}">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Packages</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(Auth::user()->hasActiveStudentTrial())
            <div class="alert alert-info border-0 shadow-sm">
                <strong>Free trial active.</strong>
                Enjoy premium test access until
                <strong>{{ Auth::user()->student_trial_ends_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</strong>
                ({{ Auth::user()->student_trial_ends_at->diffForHumans() }}).
                <a href="{{ route('student.packages.index') }}" class="alert-link">Subscribe to a package</a> anytime to keep access after trial.
            </div>
        @endif
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stat-item">
                        <div class="stat-number">{{ $stats['active_subscriptions'] }}</div>
                        <div class="stat-label">Active Subscriptions</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="stat-item">
                        <div class="stat-number">₹{{ number_format($stats['total_spent'], 0) }}</div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
                    <div class="stat-item">
                        <div class="stat-number">{{ $stats['tests_accessed'] }}</div>
                        <div class="stat-label">Tests Accessed</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #0dcaf0 100%);">
                    <div class="stat-item">
                        <div class="stat-number">{{ $stats['courses_accessed'] }}</div>
                        <div class="stat-label">Courses Accessed</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Tabs -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap">
                    <span class="category-tab active" data-category="all">All Packages</span>
                    <span class="category-tab" data-category="test_series">Test Series</span>
                    <span class="category-tab" data-category="course">Courses</span>
                    <span class="category-tab" data-category="bundle">Bundles</span>
                </div>
            </div>
        </div>

        <!-- Active Subscriptions Alert -->
        @if($userSubscriptions->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center">
                    <i class="fa fa-info-circle fa-2x me-3"></i>
                    <div>
                        <strong>You have {{ $userSubscriptions->count() }} active subscription(s)!</strong>
                        <p class="mb-0">Visit <a href="{{ route('student.packages.my-subscriptions') }}" class="alert-link">My Subscriptions</a> to manage them.</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Packages by Category -->
        @foreach($packages as $type => $typePackages)
        <div class="row mb-4 package-category" data-category="{{ $type }}">
            <div class="col-12">
                <h4 class="mb-3">
                    @if($type == 'test_series')
                        <i class="fa fa-layer-group text-primary me-2"></i>Test Series Packages
                    @elseif($type == 'course')
                        <i class="fa fa-book-open text-success me-2"></i>Course Packages
                    @elseif($type == 'bundle')
                        <i class="fa fa-cubes text-warning me-2"></i>Bundle Packages
                    @endif
                </h4>
            </div>
            
            @foreach($typePackages as $package)
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="package-card {{ $package->is_popular ? 'popular' : '' }}">
                    @if($package->is_popular)
                        <div class="popular-badge">
                            <i class="fa fa-star me-1"></i> Most Popular
                        </div>
                    @endif
                    
                    <div class="package-header">
                        <div class="package-icon">
                            @if($type == 'test_series')
                                <i class="fa fa-layer-group"></i>
                            @elseif($type == 'course')
                                <i class="fa fa-book-open"></i>
                            @else
                                <i class="fa fa-cubes"></i>
                            @endif
                        </div>
                        <h4>{{ $package->name }}</h4>
                        <p class="mb-0 small">{{ Str::limit($package->description, 60) }}</p>
                    </div>
                    
                    <div class="package-body">
                        <!-- Durations -->
                        @if($package->has_durations)
                            <div class="duration-container">
                                @foreach($package->durations_list->take(4) as $duration)
                                    <div class="duration-item" data-duration-id="{{ $duration->id }}">
                                        <div class="duration-name">{{ $duration->name }}</div>
                                        <div class="duration-price">
                                            ₹{{ number_format($duration->pivot_discount_price, 0) }}
                                        </div>
                                        @if($duration->pivot_actual_price > $duration->pivot_discount_price)
                                            <div class="duration-original">
                                                ₹{{ number_format($duration->pivot_actual_price, 0) }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="text-center mb-2">
                                <span class="badge bg-info">Starting ₹{{ number_format($package->min_price, 0) }}</span>
                            </div>
                        @else
                            <!-- Price (Legacy) -->
                            <div class="text-center mb-3">
                                @if($package->discounted_price)
                                    <span class="original-price">₹{{ number_format($package->price, 0) }}</span>
                                    <span class="package-price">₹{{ number_format($package->final_price, 0) }}</span>
                                    <span class="discount-badge">{{ $package->discount_percentage }}% OFF</span>
                                @else
                                    <span class="package-price">₹{{ number_format($package->price, 0) }}</span>
                                @endif
                                <div class="mt-1">
                                    <small class="text-muted">{{ $package->billing_cycle_label }}</small>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Features -->
                        <div class="feature-list">
                            @foreach($package->features_list->take(3) as $feature)
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    {{ $feature }}
                                </li>
                            @endforeach
                            <li>
                                <i class="fa fa-check-circle"></i>
                                {{ $package->included_items_count }} items included
                            </li>
                        </div>
                        
                        <!-- Action -->
                        <div class="d-grid">
                            @php
                                $hasActive = $userSubscriptions->contains('package_id', $package->id);
                            @endphp
                            
                            @if($hasActive)
                                <button class="btn btn-success" disabled>
                                    <i class="fa fa-check me-2"></i> Already Purchased
                                </button>
                            @else
                                <a href="{{ route('student.packages.show', $package->id) }}" class="btn btn-primary">
                                    <i class="fa fa-eye me-2"></i> View Details
                                </a>
                            @endif
                        </div>
                        
                        <!-- Stats -->
                        <div class="mt-3 text-center small text-muted">
                            <i class="fa fa-users me-1"></i> {{ $package->active_subscriptions_count }}+ students enrolled
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach

        <!-- Recommended Packages -->
        @if($recommendedPackages->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="mb-4">
                    <i class="fa fa-star text-warning me-2"></i>Recommended for You
                </h4>
            </div>
            
            @foreach($recommendedPackages as $package)
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="package-card">
                    <div class="package-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                        <div class="package-icon">
                            @if($package->package_type == 'test_series')
                                <i class="fa fa-layer-group"></i>
                            @elseif($package->package_type == 'course')
                                <i class="fa fa-book-open"></i>
                            @else
                                <i class="fa fa-cubes"></i>
                            @endif
                        </div>
                        <h5>{{ $package->name }}</h5>
                    </div>
                    
                    <div class="package-body">
                        <div class="text-center mb-3">
                            @if($package->has_durations)
                                <span class="price-range">From ₹{{ number_format($package->min_price, 0) }}</span>
                            @else
                                <span class="package-price">₹{{ number_format($package->final_price, 0) }}</span>
                            @endif
                        </div>
                        
                        <div class="d-grid">
                            <a href="{{ route('student.packages.show', $package->id) }}" class="btn btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Recent Purchases -->
        @if($recentPurchases->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Recent Purchases</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Duration</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Purchase Date</th>
                                        <th>Expiry</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPurchases as $purchase)
                                    <tr>
                                        <td>
                                            <strong>{{ $purchase->package_name }}</strong>
                                        </td>
                                        <td>
                                            @if($purchase->duration)
                                                <span class="badge bg-info">{{ $purchase->duration }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($purchase->billing_cycle) }}</span>
                                            @endif
                                        </td>
                                        <td>₹{{ number_format($purchase->amount_paid, 2) }}</td>
                                        <td>
                                            @if($purchase->status == 'active')
                                                <span class="badge badge-success">Active</span>
                                            @elseif($purchase->status == 'expired')
                                                <span class="badge badge-danger">Expired</span>
                                            @elseif($purchase->status == 'trial')
                                                <span class="badge badge-info">Trial</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($purchase->status) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $purchase->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($purchase->expires_at)
                                                {{ $purchase->expires_at->format('d M Y') }}
                                                @if($purchase->expires_at->isFuture())
                                                    <br><small class="text-success">{{ $purchase->expires_at->diffForHumans() }}</small>
                                                @endif
                                            @else
                                                Never
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('student.packages.view-subscription', $purchase->id) }}" class="btn btn-sm btn-info">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
$(document).ready(function() {
    // Category filtering
    $('.category-tab').click(function() {
        $('.category-tab').removeClass('active');
        $(this).addClass('active');
        
        var category = $(this).data('category');
        
        if (category === 'all') {
            $('.package-category').show();
        } else {
            $('.package-category').hide();
            $('.package-category[data-category="' + category + '"]').show();
        }
    });
});
</script>
@endsection