@extends('student.layouts.app')

@section('title', 'My Subscriptions')

@section('content')
<style>
    .subscription-card {
        border: 1px solid #e0e0e0;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .subscription-card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .subscription-card.active {
        border-left: 5px solid #28a745;
    }
    
    .subscription-card.expiring {
        border-left: 5px solid #ffc107;
    }
    
    .subscription-card.expired {
        border-left: 5px solid #dc3545;
        opacity: 0.8;
    }
    
    .progress {
        height: 8px;
        border-radius: 4px;
    }
    
    .days-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .days-badge.green {
        background: #e8f5e9;
        color: #28a745;
    }
    
    .days-badge.yellow {
        background: #fff3cd;
        color: #856404;
    }
    
    .days-badge.red {
        background: #f8d7da;
        color: #721c24;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>My Subscriptions</h3>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('student.dashboard') }}">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active">My Subscriptions</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h2 class="mb-0">{{ $stats['active'] }}</h2>
                        <p class="mb-0">Active Subscriptions</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h2 class="mb-0">₹{{ number_format($stats['total_spent'], 0) }}</h2>
                        <p class="mb-0">Total Spent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h2 class="mb-0">{{ $stats['expired'] }}</h2>
                        <p class="mb-0">Expired</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h2 class="mb-0">
                            @if($stats['next_billing'])
                                {{ \Carbon\Carbon::parse($stats['next_billing'])->diffInDays(now()) }} days
                            @else
                                N/A
                            @endif
                        </h2>
                        <p class="mb-0">Next Billing</p>
                    </div>
                </div>
            </div>
        </div>

        @if(Auth::user()->hasActiveStudentTrial())
            <div class="alert alert-info border-0 shadow-sm mb-4">
                <strong><i class="fa fa-gift me-1"></i> Dashboard free trial</strong> — premium test access until
                {{ Auth::user()->student_trial_ends_at->timezone(config('app.timezone'))->format('M j, Y') }}.
                Purchased packages appear below separately and continue as usual after payment.
            </div>
        @endif

        <!-- Subscriptions List -->
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#all">All</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#active">Active</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#expired">Expired</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <!-- All Subscriptions -->
                    <div class="tab-pane fade show active" id="all">
                        @forelse($subscriptions as $subscription)
                        <div class="subscription-card {{ $subscription->status }}">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center">
                                        @if($subscription->package->package_type == 'test_series')
                                            <div class="bg-primary text-white p-3 rounded me-3">
                                                <i class="fa fa-layer-group"></i>
                                            </div>
                                        @elseif($subscription->package->package_type == 'course')
                                            <div class="bg-success text-white p-3 rounded me-3">
                                                <i class="fa fa-book-open"></i>
                                            </div>
                                        @else
                                            <div class="bg-warning text-white p-3 rounded me-3">
                                                <i class="fa fa-cubes"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h5 class="mb-1">{{ $subscription->package_name }}</h5>
                                            <small class="text-muted">
                                                <i class="fa fa-hashtag"></i> 
                                                {{ $subscription->subscription_number }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="fw-bold">₹{{ number_format($subscription->amount_paid, 2) }}</div>
                                    <small class="text-muted">{{ ucfirst($subscription->billing_cycle) }}</small>
                                </div>
                                <div class="col-md-3">
                                    @php
                                        $daysLeft = $subscription->expires_at ? now()->diffInDays($subscription->expires_at, false) : null;
                                    @endphp
                                    
                                    @if($subscription->status == 'active')
                                        @if($daysLeft > 7)
                                            <span class="days-badge green">
                                                <i class="fa fa-clock-o me-1"></i> {{ floor($daysLeft) }} days left
                                            </span>
                                        @elseif($daysLeft > 0)
                                            <span class="days-badge yellow">
                                                <i class="fa fa-exclamation-triangle me-1"></i> Expiring in {{ floor($daysLeft) }} days
                                            </span>
                                        @else
                                            <span class="days-badge red">
                                                <i class="fa fa-times-circle me-1"></i> Expired
                                            </span>
                                        @endif
                                    @elseif($subscription->status == 'trial')
                                        <span class="days-badge yellow">
                                            <i class="fa fa-star me-1"></i> Trial
                                        </span>
                                    @else
                                        <span class="days-badge red">
                                            <i class="fa fa-ban me-1"></i> {{ ucfirst($subscription->status) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="{{ route('student.packages.view-subscription', $subscription->id) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye me-1"></i> View
                                    </a>
                                </div>
                            </div>
                            
                            @if($subscription->status == 'active' && $daysLeft && $daysLeft < 30)
                            <div class="progress mt-3">
                                @php
                                    $totalDays = $subscription->created_at->diffInDays($subscription->expires_at);
                                    $usedDays = $subscription->created_at->diffInDays(now());
                                    $percentage = ($usedDays / $totalDays) * 100;
                                @endphp
                                <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                            </div>
                            @endif
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="fa fa-box-open fa-4x text-muted mb-3"></i>
                            <h5>No subscriptions found</h5>
                            <p class="text-muted">You haven't purchased any packages yet.</p>
                            <a href="{{ route('student.packages.index') }}" class="btn btn-primary">
                                Browse Packages
                            </a>
                        </div>
                        @endforelse
                        
                        <div class="mt-4">
                            {{ $subscriptions->links() }}
                        </div>
                    </div>
                    
                    <!-- Active Tab -->
                    <div class="tab-pane fade" id="active">
                        <!-- Similar structure filtered for active -->
                    </div>
                    
                    <!-- Expired Tab -->
                    <div class="tab-pane fade" id="expired">
                        <!-- Similar structure filtered for expired -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection