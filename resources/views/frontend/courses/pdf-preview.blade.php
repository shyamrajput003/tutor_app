@extends('frontend.layouts.app')
@section('title', $title)

@section('styles')
<style>
.pdf-preview-container {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 0;
}

.pdf-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    padding: 40px;
    text-align: center;
    max-width: 500px;
    width: 100%;
}

.pdf-icon {
    font-size: 5rem;
    color: #dc3545;
    margin-bottom: 20px;
}

.qr-container {
    background: white;
    border: 2px dashed #ddd;
    border-radius: 10px;
    padding: 20px;
    margin: 30px auto;
    max-width: 300px;
}

.payment-details {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin: 20px 0;
}

.payment-details-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e9ecef;
}

.payment-details-item:last-child {
    border-bottom: none;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
</style>
@endsection

@section('content')
<div class="pdf-preview-container">
    <div class="pdf-card">
        <div class="pdf-icon">
            <i class="fas fa-file-pdf"></i>
        </div>
        
        <h3 class="mb-3">Access Course Material</h3>
        <p class="text-muted mb-4">
            Complete the payment to download the course material for<br>
            <strong>{{ $course->title }}</strong>
        </p>
        
        @if($course->pdf_description)
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle me-2"></i>
            {{ $course->pdf_description }}
        </div>
        @endif
        
        <div class="payment-details">
            <div class="payment-details-item">
                <span>Course Price:</span>
                <strong>₹{{ number_format($course->final_price, 2) }}</strong>
            </div>
            @if($course->discount_price)
            <div class="payment-details-item">
                <span>Discount:</span>
                <strong class="text-success">-₹{{ number_format($course->price - $course->discount_price, 2) }}</strong>
            </div>
            @endif
            <div class="payment-details-item">
                <span>Payable Amount:</span>
                <strong class="text-primary">₹{{ number_format($course->final_price, 2) }}</strong>
            </div>
        </div>
        
        <div class="qr-container">
            <div id="qrcode"></div>
            <p class="mt-3 mb-2 text-muted">Scan QR Code to Pay</p>
            <div class="input-group mb-3">
                <input type="text" class="form-control text-center" value="{{ $course->final_price }}" readonly>
                <span class="input-group-text">₹</span>
            </div>
        </div>
        
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>
            After payment, the PDF will automatically download.
        </div>
        
        <div class="row g-3">
            <div class="col-md-6">
                <button class="btn btn-success w-100" onclick="verifyPayment()">
                    <i class="fas fa-check-circle me-2"></i> I have Paid
                </button>
            </div>
            <div class="col-md-6">
                <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i> Back to Course
                </a>
            </div>
        </div>
        
        <div class="mt-4">
            <small class="text-muted">
                <i class="fas fa-shield-alt me-1"></i>
                Secure payment powered by Razorpay
            </small>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay" style="display: none;">
    <div class="text-center">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h5>Verifying Payment...</h5>
        <p class="text-muted">Please wait while we verify your payment.</p>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
<script>
$(document).ready(function() {
    // Generate QR Code for UPI payment
    const upiId = "{{ config('services.payment.upi_id', 'tutorwale@upi') }}";
    const amount = {{ $course->final_price }};
    const courseName = "{{ addslashes($course->title) }}";
    
    const qrData = `upi://pay?pa=${upiId}&pn=TutorWale&am=${amount}&tn=Payment for ${courseName}`;
    
    new QRCode(document.getElementById("qrcode"), {
        text: qrData,
        width: 200,
        height: 200,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
});

function verifyPayment() {
    // Show loading overlay
    $('#loadingOverlay').show();
    
    // In production, this would call your payment verification API
    // For demo, we'll simulate payment verification
    
    setTimeout(function() {
        // Create form for payment verification
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '#';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add payment details (in production, these would come from Razorpay)
        const paymentId = document.createElement('input');
        paymentId.type = 'hidden';
        paymentId.name = 'razorpay_payment_id';
        paymentId.value = 'pay_' + Math.random().toString(36).substr(2, 9);
        form.appendChild(paymentId);
        
        const orderId = document.createElement('input');
        orderId.type = 'hidden';
        orderId.name = 'razorpay_order_id';
        orderId.value = 'order_' + Math.random().toString(36).substr(2, 9);
        form.appendChild(orderId);
        
        const signature = document.createElement('input');
        signature.type = 'hidden';
        signature.name = 'razorpay_signature';
        signature.value = 'sig_' + Math.random().toString(36).substr(2, 9);
        form.appendChild(signature);
        
        // Add course and enrollment data
        const courseId = document.createElement('input');
        courseId.type = 'hidden';
        courseId.name = 'course_id';
        courseId.value = '{{ $course->id }}';
        form.appendChild(courseId);
        
        // Submit the form
        document.body.appendChild(form);
        form.submit();
        
    }, 2000); // Simulate 2 second delay for payment processing
}

// Auto-refresh QR code every 60 seconds to prevent caching
setInterval(function() {
    document.getElementById('qrcode').innerHTML = '';
    const upiId = "{{ config('services.payment.upi_id', 'tutorwale@upi') }}";
    const amount = {{ $course->final_price }};
    const courseName = "{{ addslashes($course->title) }}";
    const timestamp = new Date().getTime();
    
    const qrData = `upi://pay?pa=${upiId}&pn=TutorWale&am=${amount}&tn=Payment for ${courseName}&ref=${timestamp}`;
    
    new QRCode(document.getElementById("qrcode"), {
        text: qrData,
        width: 200,
        height: 200,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
}, 60000);
</script>
@endsection