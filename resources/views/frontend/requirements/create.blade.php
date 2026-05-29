@extends('frontend.layouts.app')
@section('title', $title)
@section('content')

<style>
    .page-header__inner {
        position: relative;
        display: block;
        padding: 160px 0 0px !important;
        z-index: 1;
    }
    
    .user-type-card {
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 15px;
    }
    
    .user-type-card:hover {
        border-color: #667eea;
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.1);
    }
    
    .user-type-card.selected {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    }
    
    .user-type-card i {
        font-size: 48px;
        margin-bottom: 15px;
        color: #667eea;
    }
    
    .user-type-card h5 {
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .user-type-card p {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 0;
    }
    
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .section-title {
        border-left: 4px solid #667eea;
        padding-left: 15px;
        margin-bottom: 20px;
    }
    
    .section-title h5 {
        margin-bottom: 0;
        font-weight: 600;
    }
</style>

<!-- Page Header Start -->
<section class="page-header mt-4" style="background-image: url({{ asset('assets/frontend/images/backgrounds/page-header-bg.jpg') }});">
    <div class="container">
        <div class="page-header__inner">
            <h2>Post Your Requirement</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><span>-</span></li>
                <li><a href="{{ route('requirements.index') }}">Requirements</a></li>
                <li><span>-</span></li>
                <li>Post Requirement</li>
            </ul>
        </div>
    </div>
</section>
<!-- Page Header End -->

<!-- Post Requirement Form Start -->
<section class="post-requirement py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="mb-4">Post Your Requirement</h3>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('requirements.store') }}" method="POST" id="requirementForm">
                            @csrf
                            
                            <!-- User Type Selection -->
                            <div class="section-title mb-4">
                                <h5 class="border-bottom pb-2">I am a</h5>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="user-type-card" data-type="student">
                                        <i class="fas fa-user-graduate"></i>
                                        <h5>Student</h5>
                                        <p>Looking for a tutor</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="user-type-card" data-type="parent">
                                        <i class="fas fa-users"></i>
                                        <h5>Parent</h5>
                                        <p>For my child</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="user-type-card" data-type="school">
                                        <i class="fas fa-school"></i>
                                        <h5>School</h5>
                                        <p>Educational institution</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="user-type-card" data-type="institute">
                                        <i class="fas fa-university"></i>
                                        <h5>Institute</h5>
                                        <p>Coaching/training center</p>
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" name="user_type" id="user_type" value="student">
                            
                            <!-- Basic Personal Details -->
                            <div class="section-title mb-4">
                                <h5 class="border-bottom pb-2">Personal Details</h5>
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="mobile_no" class="form-control @error('mobile_no') is-invalid @enderror" value="{{ old('mobile_no') }}" required>
                                    @error('mobile_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-12">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    <small class="text-muted">This will be used to login to your account</small>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Account Password -->
                            <div class="section-title mb-4">
                                <h5 class="border-bottom pb-2">Account Setup</h5>
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                    <small class="text-muted">Create a password for your account (minimum 6 characters)</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-12">
                                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <!-- Brief Message (Optional) -->
                            <div class="section-title mb-4">
                                <h5 class="border-bottom pb-2">Brief Message (Optional)</h5>
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">Tell us what you're looking for</label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" placeholder="e.g., Looking for a Mathematics tutor for Class 10...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="thm-btn-two">
                                    <span>Post Requirement & Create Account</span>
                                    <i class="icon-angles-right"></i>
                                </button>
                            </div>
                            
                            <p class="text-muted text-center mt-3 small">
                                By posting, you agree to our <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Why Post Here?</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Get connected with qualified teachers</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> 100% free to post requirements</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Browse teacher profiles</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Compare multiple options</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Secure and verified</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Need Help?</h5>
                        <p class="card-text">Contact our support team</p>
                        <p class="mb-1"><i class="fas fa-phone-alt me-2 text-primary"></i> +91 1234567890</p>
                        <p><i class="fas fa-envelope me-2 text-primary"></i> support@tutorwale.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
// User Type Selection
document.querySelectorAll('.user-type-card').forEach(card => {
    card.addEventListener('click', function() {
        // Remove selected class from all
        document.querySelectorAll('.user-type-card').forEach(c => c.classList.remove('selected'));
        // Add selected class to current
        this.classList.add('selected');
        
        const userType = this.dataset.type;
        document.getElementById('user_type').value = userType;
    });
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set default selected user type
    document.querySelector('.user-type-card[data-type="student"]').classList.add('selected');
});
</script>
@endsection