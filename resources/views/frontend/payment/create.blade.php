@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-lock me-2"></i> Secure Payment</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-shopping-cart fa-4x text-primary mb-3"></i>
                        <h3>Complete Your Purchase</h3>
                        <p class="text-muted">You're one step away from accessing the course</p>
                    </div>
                    
                    <div class="payment-summary mb-4">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div>
                                <h5 class="mb-1">{{ $course->title }}</h5>
                                <small class="text-muted">Course Enrollment</small>
                            </div>
                            <div class="text-end">
                                <h4 class="text-primary mb-0">₹{{ number_format($course->final_price, 2) }}</h4>
                                @if($course->discount_price)
                                    <small class="text-muted text-decoration-line-through">₹{{ number_format($course->price, 2) }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- PayU Payment -->
                    <div class="payu-form">
                        <div class="alert alert-success">
                            <i class="fas fa-shield-alt me-2"></i>
                            Secure payment powered by PayU.
                        </div>

                        <form action="{{ $actionUrl }}" method="POST" id="payuForm">
                            @foreach($payuParams as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-success btn-lg" id="payNowBtn">
                                    <i class="fas fa-credit-card me-2"></i> Pay ₹{{ number_format($course->final_price, 2) }}
                                </button>

                                <div class="mt-3">
                                    <a href="{{ route('courses.show', $course->slug) }}" class="text-decoration-none">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Course
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="payment-security mt-5 pt-4 border-top">
                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-shield-alt fa-2x text-success mb-2"></i>
                                <h6>Secure Payment</h6>
                                <small class="text-muted">256-bit SSL encryption</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-sync-alt fa-2x text-primary mb-2"></i>
                                <h6>Money Back Guarantee</h6>
                                <small class="text-muted">30-day refund policy</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-headset fa-2x text-warning mb-2"></i>
                                <h6>24/7 Support</h6>
                                <small class="text-muted">Dedicated customer support</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('payuForm');
    const btn = document.getElementById('payNowBtn');
    if (form && btn) {
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Redirecting to PayU...';
        });
    }
});
</script>
@endsection