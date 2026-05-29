{{-- resources/views/student/packages/success.blade.php --}}
@extends('student.layouts.app')

@section('title', 'Purchase Successful')

@section('content')
<style>
    .success-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
        text-align: center;
    }
    
    .success-icon {
        width: 120px;
        height: 120px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 60px;
        color: #28a745;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        animation: scaleIn 0.5s ease;
    }
    
    @keyframes scaleIn {
        0% { transform: scale(0); }
        70% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .success-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        overflow: hidden;
    }
    
    .success-card-header {
        background: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .success-card-header h5 {
        margin: 0;
        color: #333;
    }
    
    .success-card-body {
        padding: 30px;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px dashed #e0e0e0;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        color: #666;
        font-weight: 500;
    }
    
    .detail-value {
        color: #333;
        font-weight: 600;
    }
    
    .action-btn {
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .info-box {
        background: #e8f5e9;
        border-left: 5px solid #28a745;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    
    .info-box i {
        color: #28a745;
        font-size: 24px;
        margin-right: 15px;
    }
    
    .confetti {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
    }
</style>
<div class="page-body">
    <div class="confetti" id="confetti"></div>

    <div class="success-header">
        <div class="container">
            <div class="success-icon">
                <i class="fa fa-check"></i>
            </div>
            <h1 class="display-4 mb-3">Payment Successful!</h1>
            <p class="lead mb-0">Thank you for your purchase. Your transaction has been completed successfully.</p>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message Card -->
                <div class="success-card">
                    <div class="success-card-header">
                        <h5>
                            <i class="fa fa-check-circle text-success me-2"></i>
                            Purchase Confirmation
                        </h5>
                    </div>
                    <div class="success-card-body">
                        <div class="info-box d-flex align-items-center">
                            <i class="fa fa-info-circle"></i>
                            <div>
                                <strong>We've sent a confirmation email to {{ $subscription->user->email }}</strong>
                                <p class="mb-0 mt-1">Please check your email for invoice and further instructions.</p>
                            </div>
                        </div>
                        
                        <div class="text-center mb-4">
                            <span class="badge bg-success px-4 py-2" style="font-size: 16px;">
                                <i class="fa fa-check-circle me-2"></i>
                                Order #{{ $subscription->subscription_number }}
                            </span>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-row">
                                    <span class="detail-label">Package Name:</span>
                                    <span class="detail-value">{{ $subscription->package_name }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Billing Cycle:</span>
                                    <span class="detail-value">{{ ucfirst($subscription->billing_cycle) }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Amount Paid:</span>
                                    <span class="detail-value text-success">₹{{ number_format($subscription->amount_paid, 2) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-row">
                                    <span class="detail-label">Purchase Date:</span>
                                    <span class="detail-value">{{ $subscription->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Valid Until:</span>
                                    <span class="detail-value">
                                        @if($subscription->expires_at)
                                            {{ $subscription->expires_at->format('d M Y') }}
                                            <small class="text-muted">({{ $subscription->expires_at->diffForHumans() }})</small>
                                        @else
                                            Lifetime
                                        @endif
                                    </span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Payment Method:</span>
                                    <span class="detail-value">{{ ucfirst($subscription->payment_method) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        @if($subscription->auto_renew)
                        <div class="alert alert-info mt-4 mb-0">
                            <i class="fa fa-refresh me-2"></i>
                            <strong>Auto-renewal is enabled.</strong> Your subscription will automatically renew on {{ $subscription->expires_at->format('d M Y') }}.
                            <a href="{{ route('student.packages.view-subscription', $subscription->id) }}" class="alert-link">Manage</a>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- What's Next Card -->
                <div class="success-card">
                    <div class="success-card-header">
                        <h5>
                            <i class="fa fa-rocket text-primary me-2"></i>
                            What's Next?
                        </h5>
                    </div>
                    <div class="success-card-body">
                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <div class="p-3">
                                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fa fa-eye fa-2x"></i>
                                    </div>
                                    <h6>Explore Content</h6>
                                    <p class="small text-muted">Start exploring your purchased content</p>
                                    <a href="{{ route('student.packages.my-access') }}" class="btn btn-outline-primary btn-sm">View Access</a>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="p-3">
                                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fa fa-play-circle fa-2x"></i>
                                    </div>
                                    <h6>Start Learning</h6>
                                    <p class="small text-muted">Begin your learning journey today</p>
                                    <a href="{{ route('student.tests.index') }}" class="btn btn-outline-success btn-sm">Start Now</a>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="p-3">
                                    <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fa fa-download fa-2x"></i>
                                    </div>
                                    <h6>Download Invoice</h6>
                                    <p class="small text-muted">Get your invoice for records</p>
                                    <a href="#" class="btn btn-outline-warning btn-sm">Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="text-center mb-5">
                    <a href="{{ route('student.packages.view-subscription', $subscription->id) }}" class="btn btn-primary action-btn mx-2">
                        <i class="fa fa-eye me-2"></i> View Subscription
                    </a>
                    <a href="{{ route('student.packages.index') }}" class="btn btn-outline-primary action-btn mx-2">
                        <i class="fa fa-shopping-bag me-2"></i> Browse More Packages
                    </a>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary action-btn mx-2">
                        <i class="fa fa-home me-2"></i> Go to Dashboard
                    </a>
                </div>
                
                <!-- Share This -->
                <div class="text-center mb-5">
                    <p class="text-muted mb-2">Share your achievement:</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Simple confetti effect
document.addEventListener('DOMContentLoaded', function() {
    const confettiContainer = document.getElementById('confetti');
    
    for (let i = 0; i < 50; i++) {
        const confetti = document.createElement('div');
        confetti.style.position = 'absolute';
        confetti.style.width = Math.random() * 10 + 'px';
        confetti.style.height = Math.random() * 10 + 'px';
        confetti.style.background = `hsl(${Math.random() * 360}, 100%, 50%)`;
        confetti.style.left = Math.random() * 100 + '%';
        confetti.style.top = '-10px';
        confetti.style.opacity = Math.random();
        confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
        confetti.style.animation = `fall ${Math.random() * 3 + 2}s linear infinite`;
        confetti.style.animationDelay = Math.random() * 2 + 's';
        confettiContainer.appendChild(confetti);
    }
});

// Add keyframes for confetti animation
const style = document.createElement('style');
style.innerHTML = `
    @keyframes fall {
        to {
            transform: translateY(100vh) rotate(360deg);
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection