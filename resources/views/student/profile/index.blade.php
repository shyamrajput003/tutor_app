@extends('student.layouts.app')
@section('content')
<style>
    .profile-avatar-container {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 20px;
    }
    
    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #f8f9fa;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .profile-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .avatar-upload-btn {
        position: absolute;
        bottom: 10px;
        right: 10px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #7366ff;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 3px solid white;
        transition: all 0.3s ease;
    }
    
    .avatar-upload-btn:hover {
        background: #5a4dff;
        transform: scale(1.1);
    }
    
    .profile-info-card {
        background: linear-gradient(135deg, #0f1326ff 0%, #764ba2 100%);
        color: #000000;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .profile-stats {
        display: flex;
        justify-content: space-around;
        text-align: center;
        padding: 20px 0;
        background: rgba(255,255,255,0.1);
    }
    
    .stat-item {
        padding: 0 15px;
    }
    
    .stat-value {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }
    
    .info-item {
        display: flex;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        width: 40px;
        text-align: center;
        margin-right: 15px;
        font-size: 18px;
    }
    
    .info-content {
        flex: 1;
    }
    
    .info-label {
        font-size: 12px;
        opacity: 0.8;
        margin-bottom: 2px;
    }
    
    .info-value {
        font-weight: 500;
    }
    
    .tab-content {
        padding: 20px 0;
    }
    
    .form-section {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #f1f1f1;
    }
    
    .form-section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #7366ff;
        color: #333;
        display: flex;
        align-items: center;
    }
    
    .form-section-title i {
        margin-right: 10px;
        color: #7366ff;
    }
    
    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        font-weight: 500;
        color: #555;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-control, .form-select {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #7366ff;
        box-shadow: 0 0 0 0.2rem rgba(115, 102, 255, 0.25);
    }
    
    .btn-save {
        background: linear-gradient(135deg, #7366ff 0%, #5a4dff 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(115, 102, 255, 0.3);
    }
    
    .btn-cancel {
        background: #f8f9fa;
        border: 1px solid #ddd;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        color: #666;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background: #e9ecef;
        color: #333;
    }
    
    .nav-tabs {
        border-bottom: 2px solid #f1f1f1;
        margin-bottom: 30px;
    }
    
    .nav-tabs .nav-link {
        border: none;
        color: #666;
        font-weight: 500;
        padding: 12px 25px;
        border-radius: 8px 8px 0 0;
        margin-right: 5px;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link:hover {
        color: #7366ff;
        background: rgba(115, 102, 255, 0.05);
    }
    
    .nav-tabs .nav-link.active {
        color: #7366ff;
        background: white;
        border-bottom: 3px solid #7366ff;
    }
    
    .profile-completion {
        margin-top: 20px;
    }
    
    .progress {
        height: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
    }
    
    .completion-text {
        font-size: 14px;
        color: #666;
        display: flex;
        justify-content: space-between;
    }
    
    .badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-success {
        background: rgba(84, 186, 74, 0.1);
        color: #54ba4a;
    }
    
    .badge-warning {
        background: rgba(255, 170, 5, 0.1);
        color: #ffaa05;
    }
    
    .last-login {
        font-size: 12px;
        color: #999;
        margin-top: 5px;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title"> 
            <div class="row">
                <div class="col-12">
                    <h3>My Profile</h3>
                    <ol class="breadcrumb"> 
                        <li class="breadcrumb-item">
                            <a href="{{ url('student/dashboard') }}">
                                <i class="fa fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-triangle me-2"></i>
                Please check the form for errors.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Left Sidebar - Profile Overview -->
            <div class="col-xl-4 col-lg-4">
                <div class="card profile-info-card">
                    <div class="card-body text-center">
                        <div class="profile-avatar-container">
                            <img src="{{ $user->getAvatarUrl() }}" 
                                 alt="{{ $user->name }}" 
                                 class="profile-avatar"
                                 id="profileAvatar">
                            <label for="avatarInput" class="avatar-upload-btn" title="Change Photo">
                                <i class="fa fa-camera"></i>
                            </label>
                            <input type="file" id="avatarInput" accept="image/*" class="d-none">
                        </div>
                        
                        <h3 class="mb-1">{{ $user->name }}</h3>
                        <p class="text-black mb-3">
                            <i class="fa fa-graduation-cap me-2"></i>Student
                            <span class="ms-3">
                                <i class="fa fa-circle text-success me-1" style="font-size: 8px;"></i>
                                Active
                            </span>
                        </p>
                        
                        <div class="profile-stats">
                            <div class="stat-item">
                                <div class="stat-value">05</div>
                                <div class="stat-label">Courses</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">12h</div>
                                <div class="stat-label">This Week</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">85%</div>
                                <div class="stat-label">Avg. Score</div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="info-content text-start">
                                    <div class="info-label">Email</div>
                                    <div class="info-value">{{ $user->email }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-phone"></i>
                                </div>
                                <div class="info-content text-start">
                                    <div class="info-label">Phone</div>
                                    <div class="info-value">{{ $user->phone ?? 'Not set' }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-graduation-cap"></i>
                                </div>
                                <div class="info-content text-start">
                                    <div class="info-label">Grade</div>
                                    <div class="info-value">{{ $user->grade ?? 'Not set' }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-school"></i>
                                </div>
                                <div class="info-content text-start">
                                    <div class="info-label">School</div>
                                    <div class="info-value">{{ $user->school ?? 'Not set' }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <div class="info-content text-start">
                                    <div class="info-label">Member Since</div>
                                    <div class="info-value">{{ $user->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-sign-in"></i>
                                </div>
                                <div class="info-content text-start">
                                    <div class="info-label">Last Login</div>
                                    <div class="info-value">
                                        {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Profile Completion -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="mb-3">Profile Completion</h6>
                        @php
                            $completion = 0;
                            $totalFields = 10;
                            $filledFields = 0;
                            
                            $fields = ['phone', 'address', 'date_of_birth', 'gender', 'bio', 
                                      'parent_name', 'grade', 'school', 'city', 'country'];
                            
                            foreach($fields as $field) {
                                if(!empty($user->$field)) $filledFields++;
                            }
                            
                            $completion = ($filledFields / $totalFields) * 100;
                        @endphp
                        
                        <div class="progress">
                            <div class="progress-bar bg-success" 
                                 role="progressbar" 
                                 style="width: {{ $completion }}%"
                                 aria-valuenow="{{ $completion }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <div class="completion-text">
                            <span>{{ round($completion) }}% Complete</span>
                            <span>{{ $filledFields }}/{{ $totalFields }} fields filled</span>
                        </div>
                        
                        @if($completion < 100)
                            <div class="alert alert-info mt-3 mb-0 p-2">
                                <i class="fa fa-info-circle me-2"></i>
                                Complete your profile to unlock all features!
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Right Content - Edit Profile -->
            <div class="col-xl-8 col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" 
                                        data-bs-target="#basic" type="button" role="tab">
                                    <i class="fa fa-user me-2"></i>Basic Info
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="education-tab" data-bs-toggle="tab" 
                                        data-bs-target="#education" type="button" role="tab">
                                    <i class="fa fa-graduation-cap me-2"></i>Education
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="security-tab" data-bs-toggle="tab" 
                                        data-bs-target="#security" type="button" role="tab">
                                    <i class="fa fa-lock me-2"></i>Security
                                </button>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="card-body">
                        <div class="tab-content" id="profileTabsContent">
                            <!-- Basic Info Tab -->
                            <div class="tab-pane fade show active" id="basic" role="tabpanel">
                                <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-id-card"></i> Personal Information
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Full Name *</label>
                                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                           name="name" value="{{ old('name', $user->name) }}" required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Email Address *</label>
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                           name="email" value="{{ old('email', $user->email) }}" required>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Phone Number</label>
                                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                                           name="phone" value="{{ old('phone', $user->phone) }}">
                                                    @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Date of Birth</label>
                                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                                           name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth) }}">
                                                    @error('date_of_birth')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Gender</label>
                                                    <select class="form-select @error('gender') is-invalid @enderror" name="gender">
                                                        <option value="">Select Gender</option>
                                                        <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                                        <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                                        <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                                    </select>
                                                    @error('gender')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Profile Photo</label>
                                                    <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                                           name="avatar" accept="image/*">
                                                    <small class="text-muted">Max size: 2MB. Allowed: jpg, png, gif</small>
                                                    @error('avatar')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-map-marker"></i> Address Information
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label class="form-label">Address</label>
                                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                                              name="address" rows="3">{{ old('address', $user->address) }}</textarea>
                                                    @error('address')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">City</label>
                                                    <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                                           name="city" value="{{ old('city', $user->city) }}">
                                                    @error('city')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">State</label>
                                                    <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                                           name="state" value="{{ old('state', $user->state) }}">
                                                    @error('state')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Country</label>
                                                    <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                                           name="country" value="{{ old('country', $user->country) }}">
                                                    @error('country')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">ZIP Code</label>
                                                    <input type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                                           name="zip_code" value="{{ old('zip_code', $user->zip_code) }}">
                                                    @error('zip_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-info-circle"></i> About Me
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Bio</label>
                                            <textarea class="form-control @error('bio') is-invalid @enderror" 
                                                      name="bio" rows="4" 
                                                      placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                            @error('bio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('student.dashboard') }}" class="btn btn-cancel">Cancel</a>
                                        <button type="submit" class="btn btn-save">
                                            <i class="fa fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Education Tab -->
                            <div class="tab-pane fade" id="education" role="tabpanel">
                                <form method="POST" action="{{ route('student.profile.update') }}">
                                    @csrf
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-user-friends"></i> Parent Information
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="form-label">Parent/Guardian Name</label>
                                                    <input type="text" class="form-control @error('parent_name') is-invalid @enderror" 
                                                           name="parent_name" value="{{ old('parent_name', $user->parent_name) }}">
                                                    @error('parent_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-school"></i> Academic Information
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Current Grade/Class</label>
                                                    <input type="text" class="form-control @error('grade') is-invalid @enderror" 
                                                           name="grade" value="{{ old('grade', $user->grade) }}"
                                                           placeholder="e.g., 10th Grade">
                                                    @error('grade')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">School Name</label>
                                                    <input type="text" class="form-control @error('school') is-invalid @enderror" 
                                                           name="school" value="{{ old('school', $user->school) }}"
                                                           placeholder="e.g., TutorWale">
                                                    @error('school')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="reset" class="btn btn-cancel">Reset</button>
                                        <button type="submit" class="btn btn-save">
                                            <i class="fa fa-save me-2"></i>Save Education Info
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Security Tab -->
                            <div class="tab-pane fade" id="security" role="tabpanel">
                                <form method="POST" action="{{ route('student.profile.update') }}">
                                    @csrf
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-key"></i> Change Password
                                        </div>
                                        
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle me-2"></i>
                                            For security reasons, please verify your current password to change it.
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Current Password *</label>
                                                    <div class="position-relative">
                                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                                               name="current_password" id="currentPassword">
                                                        <span class="password-toggle" onclick="togglePassword('currentPassword')">
                                                            <i class="fa fa-eye"></i>
                                                        </span>
                                                        @error('current_password')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">New Password</label>
                                                    <div class="position-relative">
                                                        <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                                               name="new_password" id="newPassword">
                                                        <span class="password-toggle" onclick="togglePassword('newPassword')">
                                                            <i class="fa fa-eye"></i>
                                                        </span>
                                                        @error('new_password')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <small class="text-muted">Minimum 8 characters</small>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Confirm New Password</label>
                                                    <div class="position-relative">
                                                        <input type="password" class="form-control @error('new_password_confirmation') is-invalid @enderror" 
                                                               name="new_password_confirmation" id="confirmPassword">
                                                        <span class="password-toggle" onclick="togglePassword('confirmPassword')">
                                                            <i class="fa fa-eye"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fa fa-shield"></i> Account Security
                                        </div>
                                        
                                        <div class="alert alert-warning">
                                            <i class="fa fa-exclamation-triangle me-2"></i>
                                            <strong>Important:</strong> Your account was last accessed from 
                                            <strong>{{ $user->last_login_ip ?? 'Unknown' }}</strong> on 
                                            <strong>{{ $user->last_login_at ? $user->last_login_at->format('M d, Y h:i A') : 'Never' }}</strong>
                                        </div>
                                        
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="twoFactorSwitch">
                                            <label class="form-check-label" for="twoFactorSwitch">
                                                Enable Two-Factor Authentication
                                            </label>
                                            <small class="text-muted d-block">Add an extra layer of security to your account</small>
                                        </div>
                                        
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="loginAlertsSwitch" checked>
                                            <label class="form-check-label" for="loginAlertsSwitch">
                                                Login Alerts
                                            </label>
                                            <small class="text-muted d-block">Get notified about new sign-ins</small>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="reset" class="btn btn-cancel">Cancel</button>
                                        <button type="submit" class="btn btn-save">
                                            <i class="fa fa-save me-2"></i>Update Security Settings
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Danger Zone -->
                <div class="card mt-4 border-danger">
                    <div class="card-header bg-danger text-white">
                        <i class="fa fa-exclamation-triangle me-2"></i> Danger Zone
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Once you delete your account, there is no going back. Please be certain.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Delete Account</h6>
                                <p class="text-muted mb-0">Permanently remove your account and all associated data</p>
                            </div>
                            <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                <i class="fa fa-trash me-2"></i>Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fa fa-exclamation-triangle me-2"></i>Delete Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                <div class="alert alert-danger">
                    <i class="fa fa-warning me-2"></i>
                    <strong>Warning:</strong> This will permanently delete:
                    <ul class="mb-0 mt-2">
                        <li>Your profile information</li>
                        <li>All course enrollments</li>
                        <li>Progress and certificates</li>
                        <li>Assignment submissions</li>
                    </ul>
                </div>
                <div class="form-group mt-3">
                    <label for="confirmDelete" class="form-label">
                        Type <strong>"DELETE"</strong> to confirm:
                    </label>
                    <input type="text" class="form-control" id="confirmDelete" placeholder="Type DELETE here">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                    Delete My Account
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Password toggle functionality
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = input.nextElementSibling.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    // Avatar upload preview
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileAvatar').src = e.target.result;
                
                // Auto upload avatar using AJAX
                const formData = new FormData();
                formData.append('avatar', document.getElementById('avatarInput').files[0]);
                formData.append('_token', '{{ csrf_token() }}');
                
                fetch('{{ route("student.profile.avatar.update") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('success', 'Profile picture updated successfully!');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('error', 'Failed to upload profile picture');
                });
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
    
    // Delete account confirmation
    document.getElementById('confirmDelete').addEventListener('input', function() {
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        confirmBtn.disabled = this.value !== 'DELETE';
    });
    
    // Toast notification function
    function showToast(type, message) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.top = '20px';
        toast.style.right = '20px';
        toast.style.zIndex = '9999';
        toast.style.minWidth = '300px';
        toast.innerHTML = `
            <i class="fa fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
    
    // Form validation enhancement
    document.addEventListener('DOMContentLoaded', function() {
        // Add Bootstrap validation styling
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
        
        // Tab persistence
        const profileTabs = document.querySelectorAll('#profileTabs button[data-bs-toggle="tab"]');
        profileTabs.forEach(tab => {
            tab.addEventListener('shown.bs.tab', function(event) {
                localStorage.setItem('activeProfileTab', event.target.id);
            });
        });
        
        // Restore active tab
        const activeTab = localStorage.getItem('activeProfileTab');
        if (activeTab) {
            const tabElement = document.getElementById(activeTab);
            if (tabElement) {
                new bootstrap.Tab(tabElement).show();
            }
        }
    });
</script>
@endsection