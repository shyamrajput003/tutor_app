@extends('student.layouts.app')

@section('title', 'Checkout - ' . $package->name)

@section('content')
<style>
    .checkout-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 0;
        margin-bottom: 30px;
    }
    
    .order-summary {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
    }
    
    .payment-method-card {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 15px;
    }
    
    .payment-method-card.active {
        border-color: #667eea;
        background: #f8f9ff;
    }
    
    .payment-method-card .radio {
        display: none;
    }
    
    .payment-method-card .icon {
        font-size: 24px;
        margin-right: 15px;
    }
    
    .secure-badge {
        background: #28a745;
        color: white;
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 12px;
        display: inline-block;
    }
</style>
<div class="page-body">
    <div class="checkout-header">
        <div class="container">
            <h2>Checkout</h2>
            <p class="mb-0">Complete your purchase securely</p>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <!-- Checkout Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">1. Billing Information</h5>
                    </div>
                    <div class="card-body">
                        <form id="checkoutForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="name" 
                                        value="{{ $user->name }}" readonly>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="email" 
                                        value="{{ $user->email }}" readonly>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" name="phone" 
                                        value="{{ $user->phone }}" readonly>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Billing Cycle</label>
                                    <input type="text" class="form-control" 
                                        value="{{ ucfirst(request('cycle', 'monthly')) }}" readonly>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">2. Payment Method</h5>
                    </div>
                    <div class="card-body">
                        @foreach($paymentMethods as $method)
                        <div class="payment-method-card" data-method="{{ $method['id'] }}">
                            <div class="d-flex align-items-center">
                                <div class="icon">
                                    <i class="{{ $method['icon'] }}"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $method['name'] }}</h6>
                                    <small class="text-muted">Secure & encrypted payment</small>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge bg-success">Recommended</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Order Summary (Mobile) -->
                <div class="card d-lg-none mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            @if($package->package_type == 'test_series')
                                <i class="fa fa-layer-group fa-2x text-primary me-3"></i>
                            @elseif($package->package_type == 'course')
                                <i class="fa fa-book-open fa-2x text-success me-3"></i>
                            @else
                                <i class="fa fa-cubes fa-2x text-warning me-3"></i>
                            @endif
                            <div>
                                <h6 class="mb-1">{{ $package->name }}</h6>
                                <small class="text-muted">{{ $package->billing_cycle_label }}</small>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>₹{{ number_format($package->price, 2) }}</span>
                        </div>
                        @if($package->discount_type)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount:</span>
                            <span>- ₹{{ number_format($package->price - $package->final_price, 2) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span class="text-primary">₹{{ number_format($package->final_price, 2) }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex align-items-center">
                            <i class="fa fa-shield-alt text-success me-2"></i>
                            <small>Secure SSL encrypted payment</small>
                        </div>
                    </div>
                </div>
                
                <!-- Terms & Submit -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#">Terms of Service</a>, 
                                <a href="#">Privacy Policy</a>, and 
                                <a href="#">Refund Policy</a>
                            </label>
                        </div>
                        
                        <button class="btn btn-primary btn-lg w-100" id="payNowBtn" disabled>
                            <i class="fa fa-lock me-2"></i>
                            Pay ₹{{ number_format($package->final_price, 2) }} Securely
                        </button>
                        
                        <p class="text-center text-muted small mt-3">
                            <i class="fa fa-lock me-1"></i>
                            Your payment information is encrypted and secure
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary (Desktop) -->
            <div class="col-lg-4 d-none d-lg-block">
                <div class="order-summary sticky-top" style="top: 100px;">
                    <h5 class="mb-4">Order Summary</h5>
                    
                    <div class="d-flex align-items-center mb-4">
                        @if($package->package_type == 'test_series')
                            <div class="bg-primary text-white p-3 rounded me-3">
                                <i class="fa fa-layer-group fa-2x"></i>
                            </div>
                        @elseif($package->package_type == 'course')
                            <div class="bg-success text-white p-3 rounded me-3">
                                <i class="fa fa-book-open fa-2x"></i>
                            </div>
                        @else
                            <div class="bg-warning text-white p-3 rounded me-3">
                                <i class="fa fa-cubes fa-2x"></i>
                            </div>
                        @endif
                        <div>
                            <h6 class="mb-1">{{ $package->name }}</h6>
                            <small class="text-muted">{{ $package->billing_cycle_label }}</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Original Price:</span>
                            <span>₹{{ number_format($package->price, 2) }}</span>
                        </div>
                        @if($package->discount_type)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount ({{ $package->discount_percentage }}%):</span>
                            <span>- ₹{{ number_format($package->price - $package->final_price, 2) }}</span>
                        </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span class="text-primary">₹{{ number_format($package->final_price, 2) }}</span>
                        </div>
                    </div>
                    
                    <div class="bg-light p-3 rounded mb-3">
                        <h6 class="mb-3">Package Includes:</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fa fa-check-circle text-success me-2"></i>
                                {{ $package->included_items_count }} items included
                            </li>
                            @if($package->trial_days > 0)
                            <li class="mb-2">
                                <i class="fa fa-check-circle text-success me-2"></i>
                                {{ $package->trial_days }} days free trial
                            </li>
                            @endif
                            <li class="mb-2">
                                <i class="fa fa-check-circle text-success me-2"></i>
                                24/7 Access
                            </li>
                        </ul>
                    </div>
                    
                    <div class="text-center">
                        <span class="secure-badge mb-2">
                            <i class="fa fa-shield-alt me-1"></i> 100% Secure
                        </span>
                        <div class="small text-muted mt-2">
                            <i class="fa fa-credit-card me-1"></i>
                            We accept Visa, Mastercard, UPI, NetBanking
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Terms checkbox
    $('#terms').change(function() {
        $('#payNowBtn').prop('disabled', !$(this).is(':checked'));
    });

    // Pay button click (PayU)
    $('#payNowBtn').click(function(e) {
        e.preventDefault();

        if (@json((bool) $package->has_durations)) {
            // Duration-based packages should be purchased from the package details page (duration selector).
            window.location.href = '{{ route("student.packages.show", $package->id) }}';
            return;
        }

        const phone = @json(auth()->user()->phone ?? '');
        if (!phone) {
            alert('Please update your phone number in profile before paying.');
            return;
        }

        $('#payNowBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i> Processing...');

        fetch(@json(route('packages.payment.payu.create-order')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token()),
            },
            body: JSON.stringify({
                package_id: {{ $package->id }},
                duration_id: null,
                name: @json(auth()->user()->name ?? ''),
                email: @json(auth()->user()->email ?? ''),
                phone: phone,
                context: 'student',
            })
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Unable to start payment.');
                return;
            }

            const payuForm = document.createElement('form');
            payuForm.method = 'POST';
            payuForm.action = data.action_url;
            Object.entries(data.params).forEach(([k, v]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = k;
                input.value = v ?? '';
                payuForm.appendChild(input);
            });
            document.body.appendChild(payuForm);
            payuForm.submit();
        })
        .catch(() => alert('Something went wrong. Please try again.'))
        .finally(() => {
            $('#payNowBtn').prop('disabled', false).html('<i class="fa fa-lock me-2"></i> Pay ₹{{ number_format($package->final_price, 2) }} Securely');
        });
    });
});
</script>
@endsection