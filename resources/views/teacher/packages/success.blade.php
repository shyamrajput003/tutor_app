{{-- resources/views/teacher/packages/success.blade.php --}}
@extends('teacher.layouts.app')

@section('title', 'Purchase Successful')

@section('content')
<style>
    .success-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 60px 0;
        text-align: center;
        border-radius: 0 0 50px 50px;
        margin-bottom: 40px;
    }
    
    .success-icon {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 50px;
        color: #28a745;
    }
    
    .detail-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .action-btn {
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
    }
</style>

<div class="success-header">
    <div class="container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h1 class="display-4 mb-3">Purchase Successful!</h1>
        <p class="lead mb-0">Your teacher package has been activated</p>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="detail-card">
                <div class="text-center mb-4">
                    <span class="badge bg-success px-4 py-2" style="font-size: 16px;">
                        Subscription #{{ $subscription->subscription_number ?? $subscription->id }}
                    </span>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Package:</strong> {{ $subscription->package_name }}</p>
                        <p><strong>Plan:</strong> {{ ucfirst($subscription->billing_cycle) }}</p>
                        <p><strong>Amount Paid:</strong> ₹{{ number_format((float) $subscription->amount_paid, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Valid From:</strong> {{ $subscription->starts_at ? $subscription->starts_at->format('d M Y') : $subscription->created_at->format('d M Y') }}</p>
                        <p><strong>Valid Until:</strong> 
                            @if($subscription->expires_at)
                                {{ $subscription->expires_at->format('d M Y') }}
                            @else
                                Lifetime
                            @endif
                        </p>
                    </div>
                </div>
                
                <hr>
                
                <div class="text-center">
                    <h5 class="mb-3">What would you like to do next?</h5>
                    <a href="{{ route('teacher.packages.view', $subscription->id) }}" class="btn btn-primary action-btn mx-2">
                        <i class="fas fa-eye me-2"></i> View Package
                    </a>
                    <a href="{{ route('teacher.test-series.create') }}" class="btn btn-success action-btn mx-2">
                        <i class="fas fa-plus me-2"></i> Create Test Series
                    </a>
                    <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-secondary action-btn mx-2">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection