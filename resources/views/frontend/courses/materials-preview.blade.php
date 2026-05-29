@extends('frontend.layouts.app')
@section('title', $title)

@section('content')
<style>
.materials-preview-container {
    min-height: 80vh;
    margin-top: 163px;
    padding: 40px 0 60px;
    background: #f8f9fa;
}

@media (max-width: 991px) {
    .materials-preview-container {
        margin-top: 120px;
        padding: 24px 0 40px;
    }
}

.materials-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
}

.materials-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    color: white;
    text-align: center;
}

.materials-header h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.materials-body {
    padding: 40px;
}

.material-item {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s ease;
}

.material-item:hover {
    border-color: #4CAF50;
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.1);
}

.material-icon {
    width: 60px;
    height: 60px;
    min-width: 60px;
    background: #dc3545;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 26px;
    box-shadow: 0 6px 14px rgba(220, 53, 69, 0.25);
}

.material-icon i {
    color: #fff;
    line-height: 1;
}

.material-info {
    flex: 1;
}

.material-info h5 {
    margin-bottom: 5px;
    color: #333;
}

.material-info p {
    color: #666;
    margin-bottom: 5px;
    font-size: 14px;
}

.material-size {
    color: #888;
    font-size: 13px;
}

.pricing-section {
    background: #f8fff9;
    border: 2px solid #4CAF50;
    border-radius: 10px;
    padding: 30px;
    margin: 30px 0;
}

.price-display {
    text-align: center;
    margin-bottom: 20px;
}

.original-price {
    font-size: 18px;
    color: #999;
    text-decoration: line-through;
    margin-right: 10px;
}

.final-price {
    font-size: 36px;
    font-weight: 700;
    color: #4CAF50;
}

.discount-badge {
    background: #FF5722;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    margin-left: 10px;
}

.payment-options {
    margin-top: 30px;
}

.payment-option {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option:hover {
    border-color: #4CAF50;
    background: #f8fff9;
}

.payment-option.selected {
    border-color: #4CAF50;
    background: #f8fff9;
}

.qr-container {
    background: white;
    border: 2px dashed #ddd;
    border-radius: 10px;
    padding: 20px;
    margin: 20px auto;
    max-width: 300px;
    text-align: center;
}

.guarantee-banner {
    background: #fff5f5;
    border: 2px solid #dc3545;
    border-radius: 10px;
    padding: 20px;
    margin-top: 30px;
    text-align: center;
}

.guarantee-banner i {
    font-size: 3rem;
    color: #dc3545;
    margin-bottom: 15px;
}

.materials-card .badge {
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 20px;
}

.materials-header h1 {
    color: #fff;
    font-weight: 700;
}

.materials-header p {
    color: rgba(255,255,255,0.9);
}

.material-item .material-info h5 {
    font-size: 17px;
    font-weight: 600;
}

@media (max-width: 575px) {
    .materials-header { padding: 28px 20px; }
    .materials-header h1 { font-size: 1.7rem; }
    .materials-body { padding: 24px 18px; }
    .material-item { flex-direction: column; align-items: flex-start; text-align: left; }
}
</style>
@php
    $materialsPayReturnPath = '/courses/' . $course->slug . '/materials?buy=1';
@endphp
<div class="materials-preview-container">
    <div class="container">
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="materials-card">
                    <!-- Header -->
                    <div class="materials-header">
                        <h1>Course Materials</h1>
                        <p class="lead mb-0">Complete package for {{ $course->title }}</p>
                    </div>
                    
                    <!-- Body -->
                    <div class="materials-body">
                        <!-- Course Info -->
                        <div class="mb-4 text-center">
                            <h3 class="mb-3">{{ $course->title }}</h3>
                            <p class="text-muted">Access all study materials with one-time purchase</p>
                        </div>
                        
                        <!-- Materials List -->
                        <h4 class="mb-3">What's Included:</h4>
                        @foreach($materials as $material)
                        <div class="material-item">
                            <div class="material-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="material-info">
                                <h5>{{ $material->title }}</h5>
                                @if($material->description)
                                    <p>{{ $material->description }}</p>
                                @endif
                                <div class="material-size">
                                    <i class="fas fa-database me-1"></i>
                                    {{ $material->file_size_formatted }}
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-download me-1"></i>
                                    {{ $material->download_count }} downloads
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <!-- Pricing -->
                        <div class="pricing-section">
                            <div class="price-display">
                                @if($course->discount_price)
                                    <span class="original-price">₹{{ number_format($course->price, 2) }}</span>
                                @endif
                                <span class="final-price">₹{{ number_format($course->final_price, 2) }}</span>
                                @if($course->discount_price)
                                    <span class="discount-badge">{{ $course->discount_percentage }}% OFF</span>
                                @endif
                            </div>
                            
                            <div class="text-center mb-4">
                                <p class="text-muted mb-2">One-time payment for all {{ count($materials) }} materials</p>
                                <div class="d-flex justify-content-center gap-3">
                                    <span class="badge bg-primary">
                                        <i class="fas fa-file-pdf me-1"></i> {{ count($materials) }} PDFs
                                    </span>
                                    <span class="badge bg-success">
                                        <i class="fas fa-infinity me-1"></i> Lifetime Access
                                    </span>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-download me-1"></i> Instant Download
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Enrollment / purchase -->
                            @if(Auth::check())
                                @if($isEnrolled)
                                    <div class="alert alert-success text-center">
                                        <i class="fas fa-check-circle me-2"></i>
                                        You have access to these materials.
                                    </div>
                                    <a href="{{ route('courses.materials.preview', $course->slug) }}" class="btn btn-success w-100 btn-lg">
                                        <i class="fas fa-folder-open me-2"></i> Open downloads
                                    </a>
                                @else
                                    @if($course->is_free)
                                        <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                                <i class="fas fa-user-plus me-2"></i> Enroll for Free
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-primary w-100 btn-lg" id="materialsPurchaseBtn">
                                            <i class="fas fa-shopping-cart me-2"></i> Purchase Now
                                        </button>
                                        <p class="text-muted small text-center mt-3 mb-0">
                                            Secure checkout with PayU — you will be redirected to complete payment.
                                        </p>
                                    @endif
                                @endif
                            @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Please login to purchase these materials.
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <a href="{{ route('login', ['redirect' => $materialsPayReturnPath]) }}" class="btn btn-primary w-100">
                                            <i class="fas fa-sign-in-alt me-2"></i> Login
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-user-plus me-2"></i> Register
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Guarantee -->
                        <div class="guarantee-banner">
                            <i class="fas fa-shield-alt"></i>
                            <h5>100% Satisfaction Guarantee</h5>
                            <p class="mb-0">30-day money-back guarantee if you're not satisfied with the materials.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Back to Course -->
                <div class="text-center mt-4">
                    <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Course Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if(!$course->is_free)
@push('modals')
<div class="modal fade payment-modal" id="materialsPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff;">
                <h5 class="modal-title">
                    <i class="fas fa-shopping-cart me-2"></i> Complete your purchase
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <form id="materialsPaymentForm">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required
                                       value="{{ old('name', auth()->user()->name ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" required
                                       value="{{ old('email', auth()->user()->email ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone" required
                                       value="{{ old('phone', auth()->user()->phone ?? '') }}">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="payment-summary p-3 bg-light rounded">
                            <h6 class="mb-3 fw-bold">Order summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ \Illuminate\Support\Str::limit($course->title, 28) }}</span>
                                <span>₹{{ number_format($course->final_price, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span class="text-success">₹{{ number_format($course->final_price, 2) }}</span>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <p class="text-muted small mb-0">Secure payment powered by PayU</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="materialsProceedPaymentBtn">
                    <i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($course->final_price, 2) }}
                </button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
const materialsIsLoggedIn = @json(auth()->check());
const materialsLoginUrl = @json(route('login', ['redirect' => $materialsPayReturnPath]));

$(function () {
    $('#materialsPurchaseBtn').on('click', function () {
        if (!materialsIsLoggedIn) {
            window.location.href = materialsLoginUrl;
            return;
        }
        $('#materialsPaymentModal').modal('show');
    });

    const params = new URLSearchParams(window.location.search);
    if (params.get('buy') === '1') {
        $('#materialsPaymentModal').modal('show');
    }

    $('#materialsProceedPaymentBtn').on('click', function () {
        const form = $('#materialsPaymentForm');
        let isValid = true;

        form.find('[required]').each(function () {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            alert('Please fill all required fields.');
            return;
        }

        const formData = new FormData(form[0]);
        const payload = {
            course_id: {{ $course->id }},
            name: formData.get('name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            success_redirect: 'materials',
        };

        $('#materialsProceedPaymentBtn').prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

        fetch(@json(route('payment.course.payu.create-order')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify(payload)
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
            $('#materialsProceedPaymentBtn').prop('disabled', false)
                .html('<i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($course->final_price, 2) }}');
        });
    });
});
</script>
@endpush
@endif