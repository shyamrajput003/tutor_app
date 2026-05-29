@extends('student.layouts.app')
@section('title', $package->name)
@section('content')

<style>
    .package-detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 50px 0;
        border-radius: 0 0 50px 50px;
        margin-bottom: 30px;
    }
    
    .package-detail-icon {
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin-bottom: 20px;
    }
    
    .price-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .price-amount {
        font-size: 48px;
        font-weight: 700;
        color: #333;
    }
    
    .duration-selector {
        margin: 20px 0;
    }
    
    .duration-option-card {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 10px;
    }
    
    .duration-option-card.active {
        border-color: #667eea;
        background: #f8f9ff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
    }
    
    .duration-option-card .radio {
        display: none;
    }
    
    .duration-option-card .name {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .duration-option-card .price {
        font-size: 24px;
        font-weight: 700;
        color: #28a745;
    }
    
    .duration-option-card .original-price {
        text-decoration: line-through;
        color: #999;
        font-size: 14px;
        margin-left: 8px;
    }
    
    .duration-option-card .saving {
        font-size: 12px;
        color: #28a745;
        font-weight: 600;
        margin-top: 5px;
    }
    
    .feature-item {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .feature-item:last-child {
        border-bottom: none;
    }
    
    .feature-icon {
        width: 40px;
        height: 40px;
        background: #e8f5e9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #28a745;
    }
    
    .included-item-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 15px;
        transition: all 0.3s ease;
        margin-bottom: 15px;
    }
    
    .included-item-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .testimonial-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .testimonial-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #667eea;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 20px;
    }
    
    .timer-badge {
        background: #ff6b6b;
        color: white;
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        display: inline-block;
    }
    
    .savings-tag {
        background: #e8f5e9;
        color: #28a745;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
</style>

<div class="page-body">
    <div class="package-detail-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="package-detail-icon">
                        @if($package->package_type == 'test_series')
                            <i class="fa fa-layer-group"></i>
                        @elseif($package->package_type == 'course')
                            <i class="fa fa-book-open"></i>
                        @else
                            <i class="fa fa-cubes"></i>
                        @endif
                    </div>
                    <h1 class="display-4">{{ $package->name }}</h1>
                    <p class="lead">{{ $package->description }}</p>
                    
                    <div class="mt-4">
                        <span class="badge bg-light text-dark me-2">
                            <i class="fa fa-users me-1"></i> {{ $package->active_subscriptions_count }}+ enrolled
                        </span>
                        @if($package->is_popular)
                            <span class="badge bg-warning text-dark me-2">
                                <i class="fa fa-star me-1"></i> Most Popular
                            </span>
                        @endif
                        @if($package->is_featured)
                            <span class="badge bg-info me-2">
                                <i class="fa fa-crown me-1"></i> Featured
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- What's Included -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fa fa-gift text-primary me-2"></i>
                            What's Included ({{ $includedItems->count() }} items)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @forelse($includedItems as $item)
                            <div class="col-md-6">
                                <div class="included-item-card">
                                    <div class="d-flex align-items-center mb-2">
                                        @if($item['type'] == 'test_series')
                                            <div class="bg-primary text-white p-2 rounded me-2">
                                                <i class="fa fa-layer-group"></i>
                                            </div>
                                        @else
                                            <div class="bg-success text-white p-2 rounded me-2">
                                                <i class="fa fa-book-open"></i>
                                            </div>
                                        @endif
                                        <h6 class="mb-0">{{ $item['title'] }}</h6>
                                    </div>
                                    <p class="small text-muted mb-2">{{ Str::limit($item['description'], 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small">
                                            @if($item['type'] == 'test_series')
                                                <i class="fa fa-question-circle me-1"></i> {{ $item['questions'] }} questions
                                            @else
                                                <i class="fa fa-play-circle me-1"></i> {{ $item['lessons'] }} lessons
                                            @endif
                                        </span>
                                        <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                            Preview <i class="fa fa-external-link ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-4">
                                <i class="fa fa-box-open fa-3x text-muted mb-3"></i>
                                <p>No items details available</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <!-- Features -->
                @if($package->features && count($package->features) > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fa fa-list-check text-primary me-2"></i>
                            Features & Benefits
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($package->features as $feature)
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fa fa-check"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">{{ $feature }}</h6>
                                <p class="small text-muted mb-0">Included in this package</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Testimonials -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fa fa-comments text-primary me-2"></i>
                            What Students Say
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="testimonial-card">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="testimonial-avatar me-3">R</div>
                                        <div>
                                            <h6 class="mb-0">Rahul Sharma</h6>
                                            <small class="text-muted">JEE Aspirant</small>
                                        </div>
                                    </div>
                                    <p class="mb-0">"This package helped me crack JEE with 98.5 percentile. The test series are amazing!"</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="testimonial-card">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="testimonial-avatar me-3">P</div>
                                        <div>
                                            <h6 class="mb-0">Priya Patel</h6>
                                            <small class="text-muted">NEET Aspirant</small>
                                        </div>
                                    </div>
                                    <p class="mb-0">"The detailed analysis and question quality is superb. Worth every penny!"</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar - Pricing & Purchase -->
            <div class="col-lg-4">
                <!-- Price Card -->
                <div class="price-card">
                    @if($existingSubscription)
                        <div class="alert alert-success mb-4">
                            <i class="fa fa-check-circle me-2"></i>
                            You already have this package!
                            <br>
                            <small>Valid until {{ $existingSubscription->expires_at->format('d M Y') }}</small>
                        </div>
                    @endif
                    
                    <h5 class="mb-3">Choose Duration</h5>
                    
                    <!-- Durations Selection -->
                    @if($package->has_durations)
                        <div class="duration-selector">
                            @foreach($package->durations_list as $duration)
                                @php
                                    $discountPercent = $duration->pivot_actual_price > 0 ? 
                                        round((($duration->pivot_actual_price - $duration->pivot_discount_price) / $duration->pivot_actual_price) * 100) : 0;
                                @endphp
                                <div class="duration-option-card mb-3" 
                                     data-duration-id="{{ $duration->id }}"
                                     data-name="{{ $duration->name }}"
                                     data-days="{{ $duration->days }}"
                                     data-actual="{{ $duration->pivot_actual_price }}"
                                     data-price="{{ $duration->pivot_discount_price }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-start">
                                            <div class="name">{{ $duration->name }}</div>
                                            <div class="small text-muted">{{ $duration->days }} days access</div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">
                                                ₹{{ number_format($duration->pivot_discount_price, 0) }}
                                                @if($discountPercent > 0)
                                                    <span class="original-price">₹{{ number_format($duration->pivot_actual_price, 0) }}</span>
                                                @endif
                                            </div>
                                            @if($discountPercent > 0)
                                                <div class="saving">
                                                    <span class="savings-tag">Save {{ $discountPercent }}%</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Legacy single price -->
                        <div class="duration-option-card mb-3 active" 
                             data-duration-id="0"
                             data-name="Standard"
                             data-days="{{ $package->validity_days ?? 365 }}"
                             data-actual="{{ $package->price }}"
                             data-price="{{ $package->final_price }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-start">
                                    <div class="name">{{ $package->billing_cycle_label }}</div>
                                    <div class="small text-muted">{{ $package->validity_days ?? 'Lifetime' }} days access</div>
                                </div>
                                <div class="text-end">
                                    <div class="price">
                                        ₹{{ number_format($package->final_price, 0) }}
                                        @if($package->discount_percentage > 0)
                                            <span class="original-price">₹{{ number_format($package->price, 0) }}</span>
                                        @endif
                                    </div>
                                    @if($package->discount_percentage > 0)
                                        <div class="saving">
                                            <span class="savings-tag">Save {{ $package->discount_percentage }}%</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($package->trial_days > 0)
                    <div class="alert alert-info text-center mb-4">
                        <i class="fa fa-clock-o me-2"></i>
                        <strong>{{ $package->trial_days }} days free trial!</strong>
                        <br>
                        <small>Cancel anytime during trial period</small>
                    </div>
                    @endif
                    
                    <hr>
                    
                    <!-- Price Summary -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Selected Plan:</span>
                            <span class="fw-bold selected-duration-name">Not selected</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Original Price:</span>
                            <span class="selected-original-price">₹0</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span class="text-primary selected-final-price">₹0</span>
                        </div>
                    </div>
                    
                    <!-- Purchase Button -->
                    @if($existingSubscription)
                        <a href="{{ route('student.packages.view-subscription', $existingSubscription->id) }}" 
                           class="btn btn-success btn-lg w-100 mb-3">
                            <i class="fa fa-eye me-2"></i> View Subscription
                        </a>
                    @elseif($canPurchase)
                        <button class="btn btn-primary btn-lg w-100 mb-3" id="purchaseBtn" disabled>
                            <i class="fa fa-shopping-cart me-2"></i> Purchase Now
                        </button>
                    @else
                        <button class="btn btn-secondary btn-lg w-100 mb-3" disabled>
                            <i class="fa fa-ban me-2"></i> Not Available
                        </button>
                    @endif
                    
                    <!-- Guarantee -->
                    <div class="text-center small text-muted">
                        <i class="fa fa-shield-alt text-success me-1"></i>
                        100% Secure Payment
                        <br>
                        <i class="fa fa-undo text-success me-1"></i>
                        7-day money-back guarantee
                    </div>
                </div>
                
                <!-- Similar Packages -->
                @if($similarPackages->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Similar Packages</h5>
                    </div>
                    <div class="card-body">
                        @foreach($similarPackages as $similar)
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <div>
                                <h6 class="mb-1">{{ $similar->name }}</h6>
                                <small class="text-muted">
                                    @if($similar->has_durations)
                                        From ₹{{ number_format($similar->min_price, 0) }}
                                    @else
                                        ₹{{ number_format($similar->final_price, 0) }}
                                    @endif
                                </small>
                            </div>
                            <a href="{{ route('student.packages.show', $similar->id) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Purchase Modal (same style as frontend /packages) -->
<div class="modal fade payment-modal" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff;">
                <h5 class="modal-title">
                    <i class="fas fa-shopping-cart me-2"></i> Complete Your Purchase
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <form id="packagePaymentForm">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package->id }}">
                            <input type="hidden" name="duration_id" id="selectedDurationId" value="">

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

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                <label class="form-check-label" for="termsCheck">
                                    I agree to the <a href="#" target="_blank">Terms & Conditions</a> and <a href="#" target="_blank">Refund Policy</a>
                                </label>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="payment-summary p-3 bg-light rounded">
                            <h6 class="mb-3 fw-bold">Order Summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ \Illuminate\Support\Str::limit($package->name, 30) }}</span>
                                <span class="modal-amount">₹0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Duration</span>
                                <span class="fw-semibold modal-duration-name">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Access</span>
                                <span class="modal-duration-days">-</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span class="text-success modal-amount fw-bold">₹0</span>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <img src="https://test.payu.in/images/logo/payu_money.png" alt="PayU" height="35" class="mb-2">
                            <p class="text-muted small mb-0">Secure payment powered by PayU</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmPurchase" disabled>
                    <i class="fas fa-rupee-sign me-2"></i> Proceed to Payment
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    let selectedDuration = null;
    let selectedData = {};
    
    // Duration selection
    $('.duration-option-card').click(function() {
        $('.duration-option-card').removeClass('active');
        $(this).addClass('active');
        
        selectedDuration = $(this).data('duration-id');
        selectedData = {
            id: $(this).data('duration-id'),
            name: $(this).data('name'),
            days: $(this).data('days'),
            actual_price: $(this).data('actual'),
            price: $(this).data('price')
        };
        
        // Update summary
        $('.selected-duration-name').text(selectedData.name);
        $('.selected-original-price').text('₹' + selectedData.actual_price.toLocaleString());
        $('.selected-final-price').text('₹' + selectedData.price.toLocaleString());
        
        // Enable purchase button
        $('#purchaseBtn').prop('disabled', false);

        // keep hidden field in sync (for PayU create-order)
        $('#selectedDurationId').val(selectedData.id || '');
    });
    
    // Purchase button click
    $('#purchaseBtn').click(function() {
        if (!selectedDuration) {
            alert('Please select a duration');
            return;
        }
        
        // Update modal
        $('.modal-duration-name').text(selectedData.name);
        $('.modal-duration-days').text(selectedData.days + ' days');
        $('.modal-amount').text('₹' + Number(selectedData.price || 0).toLocaleString());
        
        $('#purchaseModal').modal('show');
    });
    
    // Terms checkbox
    $('#termsCheck').change(function() {
        $('#confirmPurchase').prop('disabled', !$(this).is(':checked'));
    });
    
    // Confirm purchase
    $('#confirmPurchase').click(function() {
        const form = $('#packagePaymentForm');
        let isValid = true;

        form.find('[required]').each(function() {
            if ($(this).attr('type') === 'checkbox') {
                if (!$(this).is(':checked')) {
                    isValid = false;
                }
                return;
            }
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            alert('Please fill all required fields and accept terms.');
            return;
        }

        const name = $('#packagePaymentForm [name="name"]').val();
        const email = $('#packagePaymentForm [name="email"]').val();
        const phone = $('#packagePaymentForm [name="phone"]').val();

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert('Please enter a valid email address.');
            return;
        }

        if (!/^\d{10}$/.test(phone)) {
            alert('Please enter a valid 10-digit phone number.');
            return;
        }

        $('#confirmPurchase').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

        fetch(@json(route('packages.payment.payu.create-order')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token()),
            },
            body: JSON.stringify({
                package_id: {{ $package->id }},
                duration_id: selectedData.id || null,
                name: name,
                email: email,
                phone: phone,
                context: 'student',
            })
        })
        .then(async (response) => {
            const data = await response.json().catch(() => ({}));
            if (!response.ok) throw data;
            return data;
        })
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
        .catch(err => {
            const msg = err?.message || err?.error || 'Something went wrong. Please try again.';
            alert(msg);
        })
        .finally(() => {
            $('#confirmPurchase').prop('disabled', !$('#termsCheck').is(':checked'))
                .html('<i class="fas fa-rupee-sign me-2"></i> Proceed to Payment');
        });
    });
    
    // Auto-select first duration if available
    @if($package->has_durations && $package->durations_list->count() > 0)
        $('.duration-option-card:first').trigger('click');
    @endif
});
</script>
@endsection