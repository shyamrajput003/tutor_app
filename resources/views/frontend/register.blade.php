@extends('frontend.layouts.app')
@section('title', 'Register - Multi Role System')
@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;margin-top: 163px;">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-10 col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="row g-0">
                    <!-- Left Side - Branding -->
                    <div class="col-md-5 d-none d-md-flex bg-primary text-white p-5">
                        <div class="d-flex flex-column justify-content-center">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-graduate fa-4x mb-3"></i>
                                <h2 class="fw-bold">Welcome!</h2>
                                <p class="lead">Join our learning community</p>
                            </div>
                            <div class="mt-4">
                                <h5><i class="fas fa-check-circle me-2"></i> Role-Based Access</h5>
                                <h5><i class="fas fa-check-circle me-2"></i> Personalized Dashboard</h5>
                                <h5><i class="fas fa-check-circle me-2"></i> Secure & Private</h5>
                                <h5><i class="fas fa-check-circle me-2"></i> 24/7 Support</h5>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Side - Form -->
                    <div class="col-md-7 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-primary">Create Account</h3>
                            <p class="text-muted">Choose your role and fill your details</p>
                        </div>

                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}" id="registerForm">
                            @csrf
                            
                            <!-- Step 1: Choose Role -->
                            <div class="step step1">
                                <h5 class="mb-4 text-center">Select Your Role</h5>
                                <div class="row g-3 mb-4">
                                    @foreach([
                                        'student' => ['icon' => 'graduation-cap', 'title' => 'Student', 'desc' => 'Join courses and learn'],
                                        'teacher' => ['icon' => 'chalkboard-teacher', 'title' => 'Teacher/Tutor', 'desc' => 'Teach and mentor students'],
                                        'parent' => ['icon' => 'users', 'title' => 'Parent', 'desc' => 'Track child progress'],
                                        'school' => ['icon' => 'building', 'title' => 'School/Institute', 'desc' => 'Manage educational institution']
                                    ] as $type => $info)
                                    <div class="col-md-3">
                                        <input type="radio" name="type" id="type_{{ $type }}" 
                                               value="{{ $type }}" class="d-none role-radio" 
                                               {{ old('type') == $type ? 'checked' : '' }}>
                                        <label for="type_{{ $type }}" class="role-card">
                                            <div class="role-icon">
                                                <i class="fas fa-{{ $info['icon'] }} fa-2x"></i>
                                            </div>
                                            <h6 class="mt-3 mb-2">{{ $info['title'] }}</h6>
                                            <p class="text-muted small">{{ $info['desc'] }}</p>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Common Fields (Always Visible) -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="{{ old('name') }}" required placeholder="John Doe">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="{{ old('email') }}" required placeholder="john@example.com">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="{{ old('phone') }}" required placeholder="+91 9876543210">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">Minimum 8 characters</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirm Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="password_confirmation" 
                                               name="password_confirmation" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Dynamic Fields based on Role -->
                            <div id="dynamicFields">
                                <!-- Student Fields -->
                                <div class="role-fields" id="studentFields" style="display: none;">
                                    <h6 class="mt-4 mb-3 text-primary"><i class="fas fa-graduation-cap me-2"></i>Student Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="parent_name" class="form-label">Parent/Guardian Name</label>
                                            <input type="text" class="form-control" id="parent_name" name="parent_name" 
                                                   value="{{ old('parent_name') }}" placeholder="Parent name">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="grade" class="form-label">Grade/Class</label>
                                            <input type="text" class="form-control" id="grade" name="grade" 
                                                   value="{{ old('grade') }}" placeholder="e.g., 10th Grade">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="school" class="form-label">School/Institute</label>
                                            <input type="text" class="form-control" id="school" name="school" 
                                                   value="{{ old('school') }}" placeholder="School name">
                                        </div>
                                    </div>
                                </div>

                                <!-- Teacher Fields -->
                                <div class="role-fields" id="teacherFields" style="display: none;">
                                    <h6 class="mt-4 mb-3 text-primary"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="qualification" class="form-label">Qualification *</label>
                                            <input type="text" class="form-control" id="qualification" name="qualification" 
                                                   value="{{ old('qualification') }}" placeholder="e.g., M.Tech, B.Ed">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="experience" class="form-label">Experience</label>
                                            <input type="text" class="form-control" id="experience" name="experience" 
                                                   value="{{ old('experience') }}" placeholder="e.g., 5 years">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="specialization" class="form-label">Specialization *</label>
                                            <input type="text" class="form-control" id="specialization" name="specialization" 
                                                   value="{{ old('specialization') }}" placeholder="e.g., Mathematics, Physics">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="bio" class="form-label">Bio/Introduction</label>
                                            <textarea class="form-control" id="bio" name="bio" rows="2" 
                                                      placeholder="Tell us about yourself">{{ old('bio') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Parent Fields -->
                                <div class="role-fields" id="parentFields" style="display: none;">
                                    <h6 class="mt-4 mb-3 text-primary"><i class="fas fa-users me-2"></i>Parent Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="parent_name" class="form-label">Your Name (as Parent)</label>
                                            <input type="text" class="form-control" id="parent_name" name="parent_name" 
                                                   value="{{ old('parent_name') }}" placeholder="Your full name">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="bio" class="form-label">Additional Information</label>
                                            <textarea class="form-control" id="bio" name="bio" rows="2" 
                                                      placeholder="Any additional information">{{ old('bio') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- School/Institute Fields -->
                                <div class="role-fields" id="schoolFields" style="display: none;">
                                    <h6 class="mt-4 mb-3 text-primary"><i class="fas fa-building me-2"></i>School/Institute Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="institute_name" class="form-label">Institute Name *</label>
                                            <input type="text" class="form-control" id="institute_name" name="institute_name" 
                                                   value="{{ old('institute_name') }}" placeholder="Enter school/institute name">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="institute_type" class="form-label">Institute Type *</label>
                                            <select class="form-select" id="institute_type" name="institute_type">
                                                <option value="">Select type</option>
                                                <option value="school" {{ old('institute_type') == 'school' ? 'selected' : '' }}>School</option>
                                                <option value="college" {{ old('institute_type') == 'college' ? 'selected' : '' }}>College</option>
                                                <option value="university" {{ old('institute_type') == 'university' ? 'selected' : '' }}>University</option>
                                                <option value="coaching" {{ old('institute_type') == 'coaching' ? 'selected' : '' }}>Coaching Center</option>
                                                <option value="training" {{ old('institute_type') == 'training' ? 'selected' : '' }}>Training Institute</option>
                                                <option value="other" {{ old('institute_type') == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="registration_number" class="form-label">Registration Number</label>
                                            <input type="text" class="form-control" id="registration_number" name="registration_number" 
                                                   value="{{ old('registration_number') }}" placeholder="Institute registration number">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="established_year" class="form-label">Established Year</label>
                                            <input type="number" class="form-control" id="established_year" name="established_year" 
                                                   value="{{ old('established_year') }}" placeholder="YYYY" min="1900" max="{{ date('Y') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="affiliation" class="form-label">Affiliation/Board</label>
                                            <input type="text" class="form-control" id="affiliation" name="affiliation" 
                                                   value="{{ old('affiliation') }}" placeholder="e.g., CBSE, ICSE, State Board">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="website" class="form-label">Institute Website</label>
                                            <input type="url" class="form-control" id="website" name="website" 
                                                   value="{{ old('website') }}" placeholder="https://example.com">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Address Fields (Common for all) -->
                            <div class="mt-4">
                                <h6 class="mb-3 text-primary"><i class="fas fa-home me-2"></i>Address Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-control" id="address" name="address" 
                                                  rows="2" placeholder="Full address">{{ old('address') }}</textarea>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" class="form-control" id="city" name="city" 
                                               value="{{ old('city') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="state" class="form-label">State</label>
                                        <input type="text" class="form-control" id="state" name="state" 
                                               value="{{ old('state') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="country" class="form-label">Country</label>
                                        <input type="text" class="form-control" id="country" name="country" 
                                               value="{{ old('country') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="zip_code" class="form-label">Pincode</label>
                                        <input type="text" class="form-control" id="zip_code" name="zip_code"
                                               value="{{ old('zip_code') }}" placeholder="e.g. 110001"
                                               inputmode="numeric" maxlength="10">
                                    </div>
                                </div>
                            </div>

                            <!-- Terms and Submit -->
                            <div class="mt-4">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-primary">Terms & Conditions</a> and <a href="#" class="text-primary">Privacy Policy</a>
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-2">Already have an account? 
                                <a href="{{ route('login') }}" class="text-primary fw-bold">Login Here</a>
                            </p>
                            <div class="social-login mt-3">
                                <p class="text-muted mb-2">Or sign up with</p>
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="{{ route('auth.google.redirect') }}" class="btn btn-outline-primary">
                                        <i class="fab fa-google me-2"></i>Google
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.role-card {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.role-card:hover {
    border-color: #4e54c8;
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.role-radio:checked + .role-card {
    border-color: #4e54c8;
    background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
}

.role-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-bottom: 15px;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 10px 15px;
}

.form-control:focus, .form-select:focus {
    border-color: #4e54c8;
    box-shadow: 0 0 0 0.2rem rgba(78, 84, 200, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
    border: none;
    border-radius: 8px;
    font-weight: 600;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(78, 84, 200, 0.4);
}

.bg-primary {
    background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%) !important;
}

.role-fields {
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Show/hide role-specific fields
    const roleRadios = document.querySelectorAll('.role-radio');
    const roleFields = document.querySelectorAll('.role-fields');
    
    function showRoleFields(role) {
        // Hide all role fields first
        roleFields.forEach(field => {
            field.style.display = 'none';
        });
        
        // Show selected role fields
        const selectedField = document.getElementById(role + 'Fields');
        if (selectedField) {
            selectedField.style.display = 'block';
        }
        
        // Mark required fields
        updateRequiredFields(role);
    }
    
    function updateRequiredFields(role) {
        // Reset all fields first
        document.querySelectorAll('[data-required]').forEach(field => {
            field.required = false;
        });
        
        // Set required fields based on role
        if (role === 'teacher') {
            document.getElementById('qualification').required = true;
            document.getElementById('specialization').required = true;
        }
        
        if (role === 'school') {
            document.getElementById('institute_name').required = true;
            document.getElementById('institute_type').required = true;
        }
    }
    
    // Add event listeners to role radios
    roleRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            showRoleFields(this.value);
        });
        
        // Show fields for pre-selected role
        if (radio.checked) {
            showRoleFields(radio.value);
        }
    });
    
    // Form validation
    const form = document.getElementById('registerForm');
    form.addEventListener('submit', function(e) {
        const selectedRole = document.querySelector('.role-radio:checked');
        if (!selectedRole) {
            e.preventDefault();
            alert('Please select a role (Student, Teacher, or Parent)');
            return false;
        }
        
        // Validate passwords match
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
        
        // Validate password strength
        if (password.length < 8) {
            e.preventDefault();
            alert('Password must be at least 8 characters long');
            return false;
        }
    });
});
</script>
@endsection