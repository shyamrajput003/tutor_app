@extends('frontend.layouts.app')
@section('title', 'Checkout - ' . $package->name)

@section('content')
<style>
.checkout-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 50px 0;
    margin-top: 76px;
}

.order-summary {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: sticky;
    top: 90px;
}

.payment-method-card {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 15px;
}

.payment-method-card:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.payment-method-card.active {
    border-color: #667eea;
    background: #f0f3ff;
}

.payment-method-card .radio {
    display: none;
}

.payment-method-card .icon {
    font-size: 30px;
    margin-right: 15px;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f8f9fa;
}

.secure-badge {
    background: #28a745;
    color: white;
    padding: 5px 15px;
    border-radius: 25px;
    font-size: 12px;
    display: inline-block;
}

.upi-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
}

.qr-code {
    background: white;
    padding: 20px;
    border-radius: 10px;
    display: inline-block;
    margin-bottom: 15px;
}

.price-breakdown {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    margin: 20px 0;
}

.price-breakdown .row {
    padding: 8px 0;
    border-bottom: 1px dashed #ddd;
}

.price-breakdown .row:last-child {
    border-bottom: none;
}
</style>

<div class="checkout-header">
    <div class="container">
        <h1 class="display-5 mb-3">Checkout</h1>
        <p class="lead mb-0">Complete your purchase securely</p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Checkout Form -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">1. Billing Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="{{ Auth::user()->phone }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Selected Package</label>
                            <input type="text" class="form-control" value="{{ $package->name }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">2. Payment Method</h5>
                </div>
                <div class="card-body">
                    <!-- UPI -->
                    <div class="payment-method-card active" data-method="upi">
                        <div class="d-flex align-items-center">
                            <div class="icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">UPI / QR Code</h6>
                                <small class="text-muted">Scan and pay instantly</small>
                            </div>
                            <span class="badge bg-success">Recommended</span>
                        </div>

                        <div class="upi-section" id="upiSection">
                            <div class="text-center">
                                <div class="qr-code" id="qrcode"></div>
                                <p class="mb-2">Scan QR Code to Pay</p>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" 
                                           value="tutorwale@upi" readonly>
                                    <button class="btn btn-outline-secondary" onclick="copyUpiId()">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <button class="btn btn-success w-100" onclick="simulatePayment()">
                                    <i class="fas fa-check-circle me-2"></i> I have Paid
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card Payment -->
                    <div class="payment-method-card" data-method="card">
                        <div class="d-flex align-items-center">
                            <div class="icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Credit / Debit Card</h6>
                                <small class="text-muted">Visa, Mastercard, RuPay</small>
                            </div>
                        </div>
                    </div>

                    <!-- Net Banking -->
                    <div class="payment-method-card" data-method="netbanking">
                        <div class="d-flex align-items-center">
                            <div class="icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Net Banking</h6>
                                <small class="text-muted">All major banks</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">3. Confirm & Pay</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="termsCheck">
                        <label class="form-check-label" for="termsCheck">
                            I agree to the <a href="#">Terms of Service</a>, 
                            <a href="#">Privacy Policy</a>, and <a href="#">Refund Policy</a>
                        </label>
                    </div>

                    <button class="btn btn-primary btn-lg w-100" id="payNowBtn" disabled>
                        <i class="fas fa-lock me-2"></i>
                        Pay ₹{{ number_format($selectedDuration ? $selectedDuration->pivot_discount_price : $package->final_price, 2) }} Securely
                    </button>

                    <p class="text-center text-muted small mt-3">
                        <i class="fas fa-shield-alt text-success me-1"></i>
                        256-bit SSL encrypted payment
                    </p>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="order-summary">
                <h5 class="mb-4">Order Summary</h5>

                <div class="d-flex align-items-center mb-4">
                    @if($package->package_type == 'test_series')
                        <div class="bg-primary text-white p-3 rounded me-3">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    @elseif($package->package_type == 'course')
                        <div class="bg-success text-white p-3 rounded me-3">
                            <i class="fas fa-book-open"></i>
                        </div>
                    @else
                        <div class="bg-warning text-white p-3 rounded me-3">
                            <i class="fas fa-cubes"></i>
                        </div>
                    @endif
                    <div>
                        <h6 class="mb-1">{{ Str::limit($package->name, 30) }}</h6>
                        <small class="text-muted">{{ $selectedDuration ? $selectedDuration->name : 'Standard' }}</small>
                    </div>
                </div>

                <div class="price-breakdown">
                    <div class="row">
                        <div class="col-7">Original Price:</div>
                        <div class="col-5 text-end">
                            ₹{{ number_format($selectedDuration ? $selectedDuration->pivot_actual_price : $package->price, 2) }}
                        </div>
                    </div>
                    @if($selectedDuration && $selectedDuration->pivot_actual_price > $selectedDuration->pivot_discount_price)
                    <div class="row text-success">
                        <div class="col-7">Discount:</div>
                        <div class="col-5 text-end">
                            - ₹{{ number_format($selectedDuration->pivot_actual_price - $selectedDuration->pivot_discount_price, 2) }}
                        </div>
                    </div>
                    @endif
                    <div class="row fw-bold fs-6">
                        <div class="col-7">Total Amount:</div>
                        <div class="col-5 text-end text-primary">
                            ₹{{ number_format($selectedDuration ? $selectedDuration->pivot_discount_price : $package->final_price, 2) }}
                        </div>
                    </div>
                </div>

                <div class="bg-light p-3 rounded">
                    <h6 class="mb-3">Package Includes:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            {{ $package->included_items_count }} items included
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            {{ $selectedDuration ? $selectedDuration->days : ($package->validity_days ?? 'Lifetime') }} days access
                        </li>
                        @if($package->trial_days > 0)
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            {{ $package->trial_days }} days free trial
                        </li>
                        @endif
                    </ul>
                </div>

                <div class="text-center mt-3">
                    <span class="secure-badge mb-2">
                        <i class="fas fa-shield-alt me-1"></i> 100% Secure
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
<script>
$(document).ready(function() {
    // Generate QR Code
    const qrData = "upi://pay?pa=tutorwale@upi&pn=TutorWale&am={{ $selectedDuration ? $selectedDuration->pivot_discount_price : $package->final_price }}&tn=Payment for {{ $package->name }}";
    new QRCode(document.getElementById("qrcode"), {
        text: qrData,
        width: 200,
        height: 200
    });

    // Payment method selection
    $('.payment-method-card').click(function() {
        $('.payment-method-card').removeClass('active');
        $(this).addClass('active');
    });

    // Terms checkbox
    $('#termsCheck').change(function() {
        $('#payNowBtn').prop('disabled', !$(this).is(':checked'));
    });
});

function copyUpiId() {
    navigator.clipboard.writeText('tutorwale@upi');
    alert('UPI ID copied to clipboard!');
}

function simulatePayment() {
    // In production, this would verify payment with server
    $.ajax({
        url: '{{ route("packages.purchase", $package->slug) }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            duration_id: '{{ $selectedDuration ? $selectedDuration->id : null }}',
            amount: {{ $selectedDuration ? $selectedDuration->pivot_discount_price : $package->final_price }},
            payment_method: 'upi'
        },
        success: function(response) {
            if (response.success) {
                window.location.href = response.data.redirect_url;
            }
        },
        error: function(xhr) {
            alert('Error: ' + (xhr.responseJSON?.message || 'Payment failed'));
        }
    });
}
</script>
@endsection