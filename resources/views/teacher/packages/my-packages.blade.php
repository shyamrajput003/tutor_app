@extends('teacher.layouts.app')

@section('title', 'My Packages')

@section('content')
<style>
    .package-card {
        border: 1px solid #e0e0e0;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        position: relative;
        margin-bottom: 20px;
    }

    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
    }

    .package-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px 20px;
        text-align: center;
    }

    .package-header.green {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }

    .package-header.orange {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    }

    .package-header.red {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    }

    .package-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 24px;
    }

    .package-body {
        padding: 20px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge.active {
        background: #d4edda;
        color: #155724;
    }

    .status-badge.expired {
        background: #f8d7da;
        color: #721c24;
    }

    .status-badge.trial {
        background: #fff3cd;
        color: #856404;
    }

    .progress {
        height: 8px;
        border-radius: 4px;
        margin: 15px 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        border-left: 4px solid;
    }

    .stat-card.purple { border-left-color: #667eea; }
    .stat-card.green { border-left-color: #28a745; }
    .stat-card.blue { border-left-color: #17a2b8; }
    .stat-card.orange { border-left-color: #ffc107; }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 13px;
        color: #666;
        text-transform: uppercase;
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
                                <h4 class="card-title mb-1">My Packages</h4>
                                <p class="text-muted mb-0">Manage your purchased packages and subscriptions</p>
                            </div>
                            <a href="{{ route('teacher.packages.index') }}" class="btn btn-primary">
                                <i class="fas fa-store me-2"></i> Browse More Packages
                            </a>
                        </div>

                        <!-- Stats Cards -->
                        <div class="stats-grid">
                            <div class="stat-card purple">
                                <div class="stat-value">{{ $stats['active'] }}</div>
                                <div class="stat-label">Active Packages</div>
                            </div>
                            <div class="stat-card orange">
                                <div class="stat-value">{{ $stats['expired'] }}</div>
                                <div class="stat-label">Expired Packages</div>
                            </div>
                            <div class="stat-card green">
                                <div class="stat-value">₹{{ number_format($stats['total_spent'], 0) }}</div>
                                <div class="stat-label">Total Spent</div>
                            </div>
                            <div class="stat-card blue">
                                <div class="stat-value">{{ $packages->total() }}</div>
                                <div class="stat-label">Total Packages</div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="filter-section">
                            <form method="GET" action="{{ route('teacher.packages.my-packages') }}" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search packages..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="status">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                                        <option value="trial" {{ request('status') == 'trial' ? 'selected' : '' }}>Trial</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="billing_cycle">
                                        <option value="">All Billing</option>
                                        <option value="monthly" {{ request('billing_cycle') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                        <option value="yearly" {{ request('billing_cycle') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                        <option value="one_time" {{ request('billing_cycle') == 'one_time' ? 'selected' : '' }}>One Time</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-2"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Packages List -->
                        @if($packages->count() > 0)
                        <div class="row">
                            @foreach($packages as $package)
                            <div class="col-lg-4 col-md-6">
                                <div class="package-card">
                                    <div class="package-header @if($package->status == 'active') green @elseif($package->status == 'expired') red @else orange @endif">
                                        <div class="package-icon">
                                            <i class="fas fa-box"></i>
                                        </div>
                                        <h5 class="mb-1">{{ $package->package_name }}</h5>
                                        <p class="mb-0 small">₹{{ number_format($package->amount_paid ?? 0, 0) }}</p>
                                    </div>
                                    
                                    <div class="package-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="status-badge {{ $package->status }}">
                                                {{ ucfirst($package->status) }}
                                            </span>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                {{ $package->billing_cycle }}
                                            </small>
                                        </div>

                                        <div class="mb-2">
                                            <small class="text-muted d-block">
                                                <i class="fas fa-calendar-check me-1"></i>
                                                Purchased: {{ $package->created_at->format('d M Y') }}
                                            </small>
                                            @if($package->expires_at)
                                            <small class="text-muted d-block">
                                                <i class="fas fa-clock me-1"></i>
                                                Expires: {{ $package->expires_at->format('d M Y') }}
                                                @if($package->days_remaining > 0)
                                                    <span class="text-success">({{ $package->days_remaining }} days left)</span>
                                                @endif
                                            </small>
                                            @endif
                                        </div>

                                        @if($package->status == 'active' && $package->expires_at)
                                            @php
                                                $totalDays = $package->created_at->diffInDays($package->expires_at);
                                                $usedDays = $package->created_at->diffInDays(now());
                                                $percentage = $totalDays > 0 ? ($usedDays / $totalDays) * 100 : 0;
                                            @endphp
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: {{ $percentage }}%"></div>
                                            </div>
                                        @endif

                                        <hr>

                                        <div class="d-flex gap-2">
                                            <a href="{{ route('teacher.packages.view', $package->id) }}" 
                                               class="btn btn-primary btn-sm flex-grow-1">
                                                <i class="fas fa-eye me-1"></i> View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($packages->hasPages())
                        <div class="row mt-4">
                            <div class="col-12">
                                <nav aria-label="Page navigation">
                                    {{ $packages->links() }}
                                </nav>
                            </div>
                        </div>
                        @endif

                        @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <h5>No Packages Found</h5>
                            <p class="text-muted mb-4">You haven't purchased any packages yet.</p>
                            <a href="{{ route('teacher.packages.index') }}" class="btn btn-primary">
                                <i class="fas fa-store me-2"></i> Browse Packages
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
$(document).ready(function() {
    $('.toggle-renew').click(function() {
        let id = $(this).data('id');
        // Add AJAX call to toggle auto-renew
    });
});
</script>
@endsection