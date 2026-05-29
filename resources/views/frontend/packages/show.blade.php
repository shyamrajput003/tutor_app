@extends('frontend.layouts.app')
@section('title', $title)

@if(!empty($structuredData))
@push('structured_data')
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endif

@section('content')
<style>
.package-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 80px 0;
    color: white;
    margin-top: 163px;
    position: relative;
    overflow: hidden;
}

.package-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
}

.package-badge {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-right: 10px;
    margin-bottom: 10px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(5px);
    color: white;
}

.price-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    position: sticky;
    top: 90px;
}

.duration-option {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 10px;
    position: relative;
    overflow: hidden;
}

.duration-option:hover {
    border-color: #667eea;
    background: #f8f9ff;
    transform: translateY(-2px);
}

.duration-option.active {
    border-color: #667eea;
    background: #f0f3ff;
}

.duration-option .radio {
    display: none;
}

.duration-option .name {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5px;
}

.duration-option .price {
    font-size: 24px;
    font-weight: 700;
    color: #28a745;
}

.duration-option .original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
    margin-left: 8px;
}

.duration-option .saving-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #ff6b6b;
    color: white;
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
}

.duration-option .best-value {
    position: absolute;
    top: 0;
    right: 30px;
    background: #ff9800;
    color: white;
    padding: 3px 15px;
    border-radius: 0 0 10px 10px;
    font-size: 11px;
    font-weight: 600;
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

.feature-item {
    padding: 12px 0;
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
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 15px;
}

.included-item-card:hover {
    transform: translateX(5px);
    border-color: #667eea;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.included-item-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.included-item-icon.test-series {
    background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
    color: white;
}

.included-item-icon.course {
    background: linear-gradient(135deg, #ff6b6b 0%, #556270 100%);
    color: white;
}

.testimonial-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.testimonial-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 20px;
}

.similar-package-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.similar-package-card:hover {
    transform: translateX(5px);
    border-color: #667eea;
}

.guarantee-box {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    border: 2px dashed #28a745;
}

.guarantee-icon {
    font-size: 3rem;
    color: #28a745;
    margin-bottom: 10px;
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

.offer-tag {
    background: #ff9800;
    color: white;
    padding: 3px 10px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    margin-left: 10px;
}

/* Highlight animation for purchase card */
.highlight-pulse {
    animation: pulse 0.5s ease-in-out 3;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.5);
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
    }
    70% {
        transform: scale(1.02);
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
    }
}

/* Optional: Add gradient overlay for better visual */
.remaining-items-blurred {
    position: relative;
}

.remaining-items-blurred::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.3) 100%);
    pointer-events: none;
    border-radius: 12px;
}

/* Package payment modal (reuse eStore visual language) */
.payment-modal .modal-content {
    border-radius: 20px;
    overflow: hidden;
}

.payment-modal .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 20px 25px;
}

.payment-modal .modal-body {
    padding: 30px;
}

.payment-modal .form-control {
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    padding: 12px 15px;
}

.payment-modal .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.payment-summary {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
}

.payment-summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #dee2e6;
}

.payment-summary-item:last-child {
    border-bottom: none;
    font-weight: bold;
    font-size: 1.1rem;
    margin-top: 5px;
    padding-top: 15px;
}
</style>

<!-- Hero Section -->
<div class="package-hero">
    <div class="container position-relative">
        <div class="row">
            <div class="col-lg-8">
                <!-- Badges -->
                <div class="mb-4">
                    @if($package->package_type == 'test_series')
                        <span class="package-badge"><i class="fas fa-layer-group me-2"></i>Test Series Package</span>
                    @elseif($package->package_type == 'course')
                        <span class="package-badge"><i class="fas fa-book-open me-2"></i>Course Package</span>
                    @else
                        <span class="package-badge"><i class="fas fa-cubes me-2"></i>Bundle Package</span>
                    @endif
                    
                    @if($package->is_popular)
                        <span class="package-badge" style="background: #ff9800;"><i class="fas fa-crown me-2"></i>Most Popular</span>
                    @endif
                    
                    @if($package->is_featured)
                        <span class="package-badge" style="background: #28a745;"><i class="fas fa-star me-2"></i>Featured</span>
                    @endif
                </div>

                <h1 class="display-4 fw-bold mb-4">{{ $package->name }}</h1>
                <p class="lead mb-4">{{ $package->description }}</p>

                <!-- Quick Stats -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users fa-2x me-3"></i>
                            <div>
                                <h4 class="mb-0">{{ $package->active_subscriptions_count }}+</h4>
                                <small>Enrolled Students</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-box fa-2x me-3"></i>
                            <div>
                                <h4 class="mb-0">{{ $package->included_items_count }}</h4>
                                <small>Items Included</small>
                            </div>
                        </div>
                    </div>
                    @if($maxSaving > 0)
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-tag fa-2x me-3"></i>
                            <div>
                                <h4 class="mb-0">₹{{ number_format($maxSaving, 0) }}</h4>
                                <small>Max Savings</small>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row">
        <!-- Left Column - Details -->
        <div class="col-lg-8">
            <!-- Package Features -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-gem text-primary me-2"></i>
                        Package Features
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $featuresList = $package->features_list;
                    @endphp
                    @foreach($featuresList as $feature)
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $feature }}</h6>
                            <p class="small text-muted mb-0">Included in this package</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- What's Included -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-gift text-primary me-2"></i>
                        What's Included ({{ count($includedItems) }} items)
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($includedItems) > 0)
                        {{-- Show only first item normally --}}
                        @php
                            $firstItem = $includedItems[0];
                            $remainingItems = array_slice($includedItems, 1);
                        @endphp
                        
                        {{-- First Item (Visible) --}}
                        <div class="included-item-card mb-3">
                            <div class="included-item-icon {{ $firstItem['type'] }}">
                                @if($firstItem['type'] == 'test_series')
                                    <i class="fas fa-layer-group"></i>
                                @else
                                    <i class="fas fa-book-open"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $firstItem['title'] }}</h6>
                                <p class="small text-muted mb-1">{!! Str::limit($firstItem['description'], 80) !!}</p>
                                <div class="d-flex gap-3">
                                    @if($firstItem['type'] == 'test_series')
                                        <small class="text-muted">
                                            <i class="fas fa-question-circle"></i> {{ $firstItem['questions'] }} questions
                                        </small>
                                    @else
                                        <small class="text-muted">
                                            <i class="fas fa-play-circle"></i> {{ $firstItem['lessons'] }} lessons
                                        </small>
                                    @endif
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $firstItem['duration'] }}
                                    </small>
                                </div>
                            </div>
                            <a href="{{ $firstItem['url'] }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                Preview <i class="fas fa-external-link-alt ms-1"></i>
                            </a>
                        </div>
                        
                        {{-- Remaining Items (Blurred with overlay) --}}
                        @if(count($remainingItems) > 0)
                            <div class="position-relative mt-4">
                                {{-- Blurred container for remaining items --}}
                                <div class="remaining-items-blurred" style="filter: blur(4px); opacity: 0.7; pointer-events: none;">
                                    @foreach($remainingItems as $item)
                                    <div class="included-item-card mb-3">
                                        <div class="included-item-icon {{ $item['type'] }}">
                                            @if($item['type'] == 'test_series')
                                                <i class="fas fa-layer-group"></i>
                                            @else
                                                <i class="fas fa-book-open"></i>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $item['title'] }}</h6>
                                            <p class="small text-muted mb-1">{!! Str::limit($item['description'], 80) !!}</p>
                                            <div class="d-flex gap-3">
                                                @if($item['type'] == 'test_series')
                                                    <small class="text-muted">
                                                        <i class="fas fa-question-circle"></i> {{ $item['questions'] }} questions
                                                    </small>
                                                @else
                                                    <small class="text-muted">
                                                        <i class="fas fa-play-circle"></i> {{ $item['lessons'] }} lessons
                                                    </small>
                                                @endif
                                                <small class="text-muted">
                                                    <i class="fas fa-clock"></i> {{ $item['duration'] }}
                                                </small>
                                            </div>
                                        </div>
                                        <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                            Preview <i class="fas fa-external-link-alt ms-1"></i>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                                
                                {{-- Purchase Overlay --}}
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                                     style="background: rgba(255, 255, 255, 0.95); z-index: 10; border-radius: 12px;">
                                    <div class="text-center p-4">
                                        <div class="mb-3">
                                            <i class="fas fa-lock fa-3x text-primary mb-2"></i>
                                            <h5 class="mb-2">Unlock All {{ count($remainingItems) }} More Items</h5>
                                            <p class="text-muted mb-3">Purchase this package to access all included materials</p>
                                        </div>
                                        @if(!$isEnrolled)
                                            <button class="btn btn-primary btn-lg" onclick="scrollToPurchase()">
                                                <i class="fas fa-shopping-cart me-2"></i> Purchase Now
                                            </button>
                                        @else
                                            <button class="btn btn-success btn-lg" onclick="window.location.href='{{ route('student.packages.view-subscription', $existingSubscription->id) }}'">
                                                <i class="fas fa-eye me-2"></i> View My Package
                                            </button>
                                        @endif
                                        <p class="small text-muted mt-3">
                                            <i class="fas fa-gift me-1"></i> 
                                            {{ count($remainingItems) }} more item(s) including practice tests, study materials & more
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center py-4">No items details available</p>
                    @endif
                </div>
            </div>

            <!-- Testimonials -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-comments text-primary me-2"></i>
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

        <!-- Right Column - Purchase Sidebar -->
        <div class="col-lg-4">
            <div class="price-card">
                @if($isEnrolled)
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle me-2"></i>
                        You already have this package!
                        <br>
                        <small>Valid until {{ $existingSubscription->expires_at ? $existingSubscription->expires_at->format('d M Y') : 'Lifetime' }}</small>
                    </div>
                    <a href="{{ route('student.packages.view-subscription', $existingSubscription->id) }}" 
                       class="btn btn-success w-100 mb-3">
                        <i class="fas fa-eye me-2"></i> View My Package
                    </a>
                @else
                    <h5 class="mb-3">Choose Duration</h5>

                    <!-- Duration Selection - FIXED -->
                    <div class="duration-selector mb-4">
                        @if($package->has_durations)
                            @php
                                $durationsList = $package->durations_list;
                            @endphp
                            @foreach($durationsList as $index => $duration)
                                @php
                                    $discountPercent = $duration->pivot_actual_price > 0 ? 
                                        round((($duration->pivot_actual_price - $duration->pivot_discount_price) / $duration->pivot_actual_price) * 100) : 0;
                                    $isBestValue = ($index == 1) || ($discountPercent > 20);
                                @endphp
                                <div class="duration-option {{ $index == 0 ? 'active' : '' }}" 
                                     data-duration-id="{{ $duration->id }}"
                                     data-name="{{ $duration->name }}"
                                     data-days="{{ $duration->days }}"
                                     data-actual="{{ $duration->pivot_actual_price }}"
                                     data-price="{{ $duration->pivot_discount_price }}">
                                    @if($discountPercent > 0)
                                        <span class="saving-badge">Save {{ $discountPercent }}%</span>
                                    @endif
                                    @if($isBestValue)
                                        <span class="best-value">Best Value</span>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="name">{{ $duration->name }}</div>
                                            <small class="text-muted">{{ $duration->days }} days access</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">
                                                ₹{{ number_format($duration->pivot_discount_price, 0) }}
                                                @if($discountPercent > 0)
                                                    <span class="original-price">₹{{ number_format($duration->pivot_actual_price, 0) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Legacy single price -->
                            <div class="duration-option active" 
                                 data-duration-id="0"
                                 data-name="Standard"
                                 data-days="{{ $package->validity_days ?? 365 }}"
                                 data-actual="{{ $package->price }}"
                                 data-price="{{ $package->final_price }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="name">{{ $package->billing_cycle_label }}</div>
                                        <small class="text-muted">{{ $package->validity_days ?? 'Lifetime' }} days access</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="price">
                                            ₹{{ number_format($package->final_price, 0) }}
                                            @if($package->discount_percentage > 0)
                                                <span class="original-price">₹{{ number_format($package->price, 0) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($package->trial_days > 0)
                    <div class="alert alert-info text-center mb-4">
                        <i class="fas fa-clock me-2"></i>
                        <strong>{{ $package->trial_days }} days free trial!</strong>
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
                            <span>Access Period:</span>
                            <span class="selected-duration-days">-</span>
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

                    <button class="btn btn-primary w-100 mb-3" id="purchaseBtn" disabled>
                        <i class="fas fa-shopping-cart me-2"></i> Purchase Now
                    </button>
                @endif

                <!-- Guarantee -->
                <div class="guarantee-box">
                    <div class="guarantee-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h6 class="mb-2">100% Secure Payment</h6>
                    <p class="small text-muted mb-0">30-day money-back guarantee</p>
                </div>
            </div>

            <!-- Similar Packages -->
            @if($similarPackages->count() > 0)
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tags text-primary me-2"></i>
                        Similar Packages
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($similarPackages as $similar)
                    <a href="{{ route('packages.show', $similar->slug) }}" class="text-decoration-none">
                        <div class="similar-package-card">
                            <div>
                                <h6 class="mb-1">{{ Str::limit($similar->name, 30) }}</h6>
                                <small class="text-muted">
                                    @if($similar->has_durations)
                                        From ₹{{ number_format($similar->min_price, 0) }}
                                    @else
                                        ₹{{ number_format($similar->final_price, 0) }}
                                    @endif
                                </small>
                            </div>
                            <i class="fas fa-chevron-right text-primary"></i>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Purchase Modal -->
<div class="modal fade payment-modal" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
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
                                    I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Refund Policy</a>
                                </label>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="payment-summary">
                            <h6 class="mb-3 fw-bold">Order Summary</h6>
                            <div class="payment-summary-item">
                                <span>{{ \Illuminate\Support\Str::limit($package->name, 30) }}</span>
                                <span class="modal-amount">₹0</span>
                            </div>
                            <div class="payment-summary-item">
                                <span>Duration</span>
                                <span class="fw-semibold modal-duration-name">-</span>
                            </div>
                            <div class="payment-summary-item">
                                <span>Access</span>
                                <span class="modal-duration-days">-</span>
                            </div>
                            <div class="payment-summary-item">
                                <span>Total</span>
                                <span class="text-success modal-amount fw-bold">₹0</span>
                            </div>
                        </div>
                        <div class="text-center">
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
    const isLoggedIn = @json(auth()->check());
    const buyUrlBase = @json(route('packages.buy', ['slug' => $package->slug]));

    // Duration selection
    $('.duration-option').click(function() {
        $('.duration-option').removeClass('active');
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
        $('.selected-duration-days').text(selectedData.days + ' days');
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

        if (!isLoggedIn) {
            // Go through auth-protected buy route to return with ?buy=1 and re-open modal.
            const url = new URL(buyUrlBase, window.location.origin);
            if (selectedData.id) url.searchParams.set('duration', selectedData.id);
            window.location.href = url.toString();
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

    // Confirm purchase -> create PayU order -> auto submit PayU form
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

        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

        const payload = {
            package_id: {{ $package->id }},
            duration_id: selectedData.id || null,
            name: $('#packagePaymentForm [name="name"]').val(),
            email: email,
            phone: phone,
        };

        fetch('{{ route("packages.payment.payu.create-order") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(async (response) => {
            const data = await response.json().catch(() => ({}));
            if (!response.ok) throw data;
            return data;
        })
        .then(data => {
            if (data.success) {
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
            } else {
                alert(data.message || 'Failed to create payment order.');
            }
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

    // Auto-select first duration - FIXED
    @if($package->has_durations)
        @if($package->durations_list->count() > 0)
            $('.duration-option:first').trigger('click');
        @endif
    @else
        $('.duration-option:first').trigger('click');
    @endif

    // Safety net: if (for any reason) click didn't fire, enable using first option.
    setTimeout(function () {
        if ($('#purchaseBtn').is(':disabled') && $('.duration-option').length) {
            $('.duration-option:first').trigger('click');
        }
    }, 0);

    // If redirected back after login, open modal automatically (same UX as eStore)
    const params = new URLSearchParams(window.location.search);
    if (params.get('duration')) {
        const durationId = params.get('duration');
        const el = $('.duration-option[data-duration-id="' + durationId + '"]');
        if (el.length) el.trigger('click');
    }
    if (params.get('buy') === '1' && isLoggedIn) {
        // Ensure summary is updated before opening.
        if (!selectedDuration) $('.duration-option:first').trigger('click');
        $('.modal-duration-name').text(selectedData.name || '-');
        $('.modal-duration-days').text((selectedData.days ? selectedData.days + ' days' : '-'));
        $('.modal-amount').text('₹' + Number(selectedData.price || 0).toLocaleString());
        $('#purchaseModal').modal('show');
    }
});

// Function to scroll to purchase section
function scrollToPurchase() {
    $('html, body').animate({
        scrollTop: $('.price-card').offset().top - 100
    }, 800);
    
    // Highlight the purchase card
    $('.price-card').addClass('highlight-pulse');
    setTimeout(function() {
        $('.price-card').removeClass('highlight-pulse');
    }, 1500);
}
</script>
@endsection