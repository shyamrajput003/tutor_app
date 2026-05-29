@extends('frontend.layouts.app')
@section('title', $title)
@section('content')

@if(config('app.debug'))
<div class="container mt-3">
    <div class="url-structure">
        <i class="fas fa-link me-2"></i>
        <strong>SEO URL:</strong>
        <a href="{{ requirement_show_url($requirement) }}" target="_blank">
            {{ requirement_show_url($requirement) }}
        </a>
    </div>
</div>
@endif

<style>
    .url-structure {
        background: #f8f9fa;
        padding: 12px 20px;
        border-radius: 8px;
        border-left: 4px solid #667eea;
        font-size: 14px;
        word-break: break-all;
        margin-bottom: 20px;
    }
    .url-structure i {
        color: #667eea;
    }
    .url-structure a {
        color: #495057;
        text-decoration: none;
    }
    .url-structure a:hover {
        color: #667eea;
        text-decoration: underline;
    }

    .page-header__inner {
        position: relative;
        display: block;
        padding: 160px 0 0px !important;
        z-index: 1;
    }
    
    .contact-mask {
        font-family: monospace;
        letter-spacing: 2px;
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 30px;
        display: inline-block;
        margin-bottom: 10px;
    }
    
    .unlock-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 30px 25px;
        text-align: center;
        margin-bottom: 25px;
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
    }
    
    .unlock-card h3 {
        font-size: 2.2rem;
        font-weight: 700;
        margin: 15px 0;
    }
    
    .unlock-card .btn-light {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        transition: all 0.3s;
    }
    
    .unlock-card .btn-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    }
    
    .contact-info-protected {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        border-left: 4px solid #667eea;
    }
    
    .protected-badge {
        background: #667eea;
        color: white;
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .locked-icon {
        color: #dc3545;
        margin-right: 5px;
    }
    
    .unlocked-icon {
        color: #28a745;
        margin-right: 5px;
    }
    
    .teacher-card {
        transition: all 0.3s;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .teacher-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.15);
        border-color: rgba(102, 126, 234, 0.2);
    }
    
    .unlock-teacher-btn {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border: none;
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .unlock-teacher-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
    }
    
    .url-structure {
        background: #f1f3f4;
        padding: 10px 15px;
        border-radius: 10px;
        font-size: 0.85rem;
        color: #5f6368;
        margin-bottom: 20px;
        word-break: break-all;
        border: 1px dashed #dadce0;
    }
    
    .url-structure i {
        color: #667eea;
    }
</style>

@php
    // Generate SEO-friendly URL structure
    $mode = $requirement->mode ?? 'requirement';
    $classGrade = $requirement->class_grade_course ? Str::slug($requirement->class_grade_course) : 'class';
    $subject = $requirement->subject ? Str::slug($requirement->subject) : 'subject';
    $locality = $requirement->locality_name ? Str::slug($requirement->locality_name) : 'locality';
    $city = $requirement->city ? Str::slug($requirement->city) : 'city';
    $state = $requirement->state ? Str::slug($requirement->state) : 'state';
    
    $seoUrl = $mode . '-' . $classGrade . '-' . $subject . '-in-' . $locality . '-' . $city . '-' . $state;
@endphp

<!-- Page Header Start -->
<section class="page-header mt-4" style="background-image: url({{ asset('assets/frontend/images/backgrounds/page-header-bg.jpg') }});">
    <div class="container">
        <div class="page-header__inner">
            <h2>Requirement Details</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><span>-</span></li>
                <li><a href="{{ route('requirements.index') }}">Requirements</a></li>
                <li><span>-</span></li>
                <li>Details</li>
            </ul>
        </div>
    </div>
</section>
<!-- Page Header End -->

<!-- SEO URL Display (Hidden in production, visible for development) -->
<!--<div class="container mt-3">-->
<!--    <div class="url-structure">-->
<!--        <i class="fas fa-link me-2"></i> -->
<!--        <strong>URL Structure:</strong> {{ route('requirements.show', $requirement->id) }}/{{ $seoUrl }}-->
<!--    </div>-->
<!--</div>-->

<!-- Requirement Details Start -->
<section class="requirement-details py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Main Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h3 class="mb-1">{{ $requirement->subject ?? 'Requirement' }}</h3>
                                <p class="text-muted mb-2">
                                    <i class="far fa-clock me-1"></i> Posted {{ $requirement->created_at->diffForHumans() }}
                                    <span class="mx-2">|</span>
                                    <i class="far fa-eye me-1"></i> {{ $requirement->views }} views
                                </p>
                            </div>
                            @if($requirement->is_featured)
                                <span class="badge bg-warning text-dark px-3 py-2">Featured</span>
                            @endif
                        </div>

                        <!-- Title with SEO Keywords -->
                        <h1 class="h5 text-primary mb-4">
                            {{ ucfirst($requirement->mode) }} {{ $requirement->class_grade_course }} {{ $requirement->subject }} 
                            @if($requirement->mode == 'offline')
                                in {{ $requirement->locality_name }}, {{ $requirement->city }}, {{ $requirement->state }}
                            @endif
                        </h1>

                        <div class="row g-4 mb-4">
                            <!-- Name (Visible) -->
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Name</label>
                                    <p class="fw-bold mb-0">
                                        @auth
                                            @php
                                                $hasPaidForThisRequirement = \App\Models\RequirementPayment::where([
                                                    'requirement_id' => $requirement->id,
                                                    'user_id' => auth()->id(),
                                                    'status' => 'completed'
                                                ])->exists();
                                            @endphp
                                            
                                            @if($hasPaidForThisRequirement || auth()->user()->id == $requirement->user_id)
                                                {{ $requirement->name }}
                                            @else
                                                <i class="fas fa-user me-1"></i>
                                                {{ maskName($requirement->name) }}
                                                <span class="badge bg-warning ms-2 small">Locked</span>
                                                <br><small class="text-muted">Unlock to view full name</small>
                                            @endif
                                        @else
                                            <i class="fas fa-user me-1"></i>
                                            {{ maskName($requirement->name) }}
                                            <span class="badge bg-warning ms-2 small">Locked</span>
                                            <br><small class="text-muted">Login to unlock</small>
                                        @endauth
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Class/Grade/Course (Visible) -->
                            @if($requirement->class_grade_course)
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Class/Grade/Course</label>
                                    <p class="fw-bold mb-0">{{ $requirement->class_grade_course }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Subject (Visible) -->
                            @if($requirement->subject)
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Subject</label>
                                    <p class="fw-bold mb-0">{{ $requirement->subject }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Mode (Visible) -->
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Mode</label>
                                    <p class="fw-bold mb-0">
                                        @if($requirement->mode == 'online')
                                            <span class="badge bg-info">Online</span>
                                        @else
                                            <span class="badge bg-success">Offline</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <!-- Location Details (Visible for offline) -->
                            @if($requirement->mode == 'offline')
                            <div class="col-12">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Location</label>
                                    <p class="fw-bold mb-0">
                                        {{ $requirement->locality_name }}, {{ $requirement->city }}, {{ $requirement->state }}
                                        @if($requirement->pincode)
                                            <br><small class="text-muted">Pincode: {{ $requirement->pincode }}</small>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endif

                            <!-- Other visible fields -->
                            @if($requirement->timings_slot)
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Preferred Timings</label>
                                    <p class="fw-bold mb-0">{{ $requirement->timings_slot }}</p>
                                </div>
                            </div>
                            @endif

                            @if($requirement->daily_hours || $requirement->days_in_week)
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Schedule</label>
                                    <p class="fw-bold mb-0">
                                        @if($requirement->daily_hours) {{ $requirement->daily_hours }}/day @endif
                                        @if($requirement->days_in_week) , {{ $requirement->days_in_week }} days/week @endif
                                    </p>
                                </div>
                            </div>
                            @endif

                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Fee Range</label>
                                    <p class="fw-bold mb-0 text-primary fs-5">{{ $requirement->formatted_fee_range }}</p>
                                </div>
                            </div>

                            @if($requirement->required_experience_slots)
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Required Experience</label>
                                    <p class="fw-bold mb-0">{{ $requirement->required_experience_slots }}</p>
                                </div>
                            </div>
                            @endif

                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Gender Preference</label>
                                    <p class="fw-bold mb-0">{{ ucfirst($requirement->gender_preference) }}</p>
                                </div>
                            </div>

                            @if($requirement->message)
                            <div class="col-12">
                                <div class="detail-item">
                                    <label class="text-muted mb-1">Additional Requirements</label>
                                    <p class="mb-0">{{ $requirement->message }}</p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Contact Information Section (Masked) -->
                        <div class="contact-info-protected">
                            <div class="d-flex align-items-center mb-3">
                                <div class="protected-badge">
                                    <i class="fas fa-lock"></i> Protected Contact Information
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted mb-1">Mobile Number</label>
                                    <div class="contact-mask">
                                        @php
                                            $mobile = $requirement->mobile_no;
                                            $maskedMobile = substr($mobile, 0, 2) . '*****' . substr($mobile, -4);
                                        @endphp
                                        <i class="fas fa-phone-alt me-2 text-primary"></i>
                                        {{ $maskedMobile }}
                                        <span class="badge bg-warning ms-2">Locked</span>
                                    </div>
                                </div>
                                
                                @if($requirement->email)
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted mb-1">Email Address</label>
                                    <div class="contact-mask">
                                        @php
                                            $email = $requirement->email;
                                            $parts = explode('@', $email);
                                            $name = $parts[0];
                                            $domain = $parts[1] ?? '';
                                            $maskedEmail = substr($name, 0, 2) . '****@' . $domain;
                                        @endphp
                                        <i class="fas fa-envelope me-2 text-primary"></i>
                                        {{ $maskedEmail }}
                                        <span class="badge bg-warning ms-2">Locked</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                            <p class="small text-muted mt-2 mb-0">
                                <i class="fas fa-info-circle me-1"></i> 
                                Contact details are hidden. Make a payment to unlock full contact information.
                            </p>
                        </div>

                        <!-- Unlock Card -->
                        <div class="unlock-card">
                            <i class="fas fa-lock-open fa-3x mb-3 opacity-75"></i>
                            <h4>Unlock Contact Details</h4>
                            <h3>₹{{ number_format((float)($requirement->unlock_amount ?? 99), 2) }} only</h3>
                            <p class="mb-4">Get full name, phone number and email address instantly</p>
                            <button type="button" class="btn btn-light" onclick="unlockRequirementHero()">
                                <i class="fas fa-credit-card me-2"></i> Unlock Now
                            </button>
                            <p class="small mt-3 mb-0 opacity-75">Payments use PayU (same as the student dashboard). Choose a teacher on the right if prompted.</p>
                        </div>

                        <hr>

                        <!-- View Available Teachers Button -->
                        <div class="text-center mt-4">
                            <a href="{{ route('requirements.teachers', $requirement->id) }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-chalkboard-teacher me-2"></i>
                                View Available Teachers
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Similar Requirements -->
                @if(isset($similarRequirements) && $similarRequirements->count() > 0)
                <div class="similar-requirements mt-5">
                    <h4 class="mb-4">Similar Requirements</h4>
                    <div class="row">
                        @foreach($similarRequirements as $similar)
                        <div class="col-md-6 mb-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $similar->subject ?? 'Requirement' }}</h6>
                                    <p class="text-muted small mb-2">
                                        <i class="far fa-clock me-1"></i> {{ $similar->created_at->diffForHumans() }}
                                    </p>
                                    <p class="mb-2">{{ $similar->formatted_fee_range }}</p>
                                    <a href="{{ requirement_show_url($similar) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Recommended Teachers Card -->
                <div class="card border-0 shadow-sm mb-4" id="recommended-teachers-sidebar">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
                            Recommended Teachers
                        </h5>
                        <p class="text-muted small mb-3">Teachers matching your requirement</p>
                        
                        @if(isset($recommendedTeachers) && $recommendedTeachers->count() > 0)
                            @foreach($recommendedTeachers as $teacher)
                            <div class="teacher-card p-3 mb-2 border rounded">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="teacher-avatar me-2">
                                        <i class="fas fa-user-circle fa-2x text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $teacher->name }}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-star text-warning"></i> {{ $teacher->experience ?? 'Experience not specified' }}
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-rupee-sign"></i> {{ $teacher->expected_fee ?? 'Negotiable' }}
                                    </small>
                                    @auth
                                        @php
                                            $hasPaid = \App\Models\RequirementPayment::where([
                                                'requirement_id' => $requirement->id,
                                                'teacher_id' => $teacher->id,
                                                'user_id' => auth()->id(),
                                                'status' => 'completed'
                                            ])->exists();
                                        @endphp
                                        @if($hasPaid)
                                            <button type="button" class="btn btn-sm btn-success" onclick="showRequirementTeacherContact({{ $teacher->id }})">
                                                <i class="fas fa-eye"></i> View Contact
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm unlock-teacher-btn"
                                                    data-teacher-id="{{ $teacher->id }}"
                                                    onclick="unlockRequirementTeacher({{ $teacher->id }})">
                                                <i class="fas fa-lock"></i> Unlock ₹{{ number_format((float)($teacher->unlock_amount ?? 99), 2) }}
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-sign-in-alt"></i> Login to unlock
                                        </a>
                                    @endauth
                                </div>
                            </div>
                            @endforeach
                            
                            <div class="text-center mt-3">
                                <a href="{{ route('requirements.teachers', $requirement->id) }}" class="btn btn-outline-primary btn-sm">
                                    View All Teachers <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        @else
                            <p class="text-muted text-center py-3">No teachers available yet</p>
                        @endif
                    </div>
                </div>

                <!-- Safety Tips -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-shield-alt text-success me-2"></i>
                            Safety Tips
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Verify before payment</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Meet in public places</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Don't share OTP</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Check credentials</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Use secure payment methods</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Requirement Details End -->

@auth
    @include('requirements.partials.payu-teacher-unlock', ['requirement' => $requirement, 'payuSource' => 'public'])
@endauth

@push('scripts')
<script>
function unlockRequirementHero() {
    @guest
    window.location.href = "{{ route('login') }}?redirect=" + encodeURIComponent(window.location.href);
    return;
    @endguest
    const btn = document.querySelector('#recommended-teachers-sidebar .unlock-teacher-btn[data-teacher-id]');
    if (btn && typeof window.unlockRequirementTeacher === 'function') {
        window.unlockRequirementTeacher(parseInt(btn.getAttribute('data-teacher-id'), 10));
        document.getElementById('recommended-teachers-sidebar')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        return;
    }
    document.getElementById('recommended-teachers-sidebar')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    alert('Please log in and pick a teacher above to unlock contact details with PayU.');
}
</script>
@endpush

@endsection