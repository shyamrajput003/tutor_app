@extends('admin.layouts.app')

@section('title', 'Add New Teacher')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <div class="page-header">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.teachers.index') }}">Teachers</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add New Teacher</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">Add New Teacher</h3>
                            <div>
                                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Create Form -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.teachers.store') }}" method="POST" id="createTeacherForm">
                                    @csrf
                                    
                                    <div class="row">
                                        <!-- Basic Information -->
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-4">Basic Information</h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Full Name *</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name') }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address *</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" name="email" value="{{ old('email') }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                                   id="phone" name="phone" value="{{ old('phone') }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label">Password *</label>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" name="password" required>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="password_confirmation" class="form-label">Confirm Password *</label>
                                            <input type="password" class="form-control" 
                                                   id="password_confirmation" name="password_confirmation" required>
                                        </div>
                                        
                                        <div class="col-md-3 mb-3">
                                            <label for="gender" class="form-label">Gender</label>
                                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-3 mb-3">
                                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                                   id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                            @error('date_of_birth')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Professional Information -->
                                        <div class="col-md-12 mt-4">
                                            <h5 class="border-bottom pb-2 mb-4">Professional Information</h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="qualification" class="form-label">Highest Qualification *</label>
                                            <input type="text" class="form-control @error('qualification') is-invalid @enderror" 
                                                   id="qualification" name="qualification" 
                                                   value="{{ old('qualification') }}" required>
                                            @error('qualification')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="specialization" class="form-label">Specialization *</label>
                                            <input type="text" class="form-control @error('specialization') is-invalid @enderror" 
                                                   id="specialization" name="specialization" 
                                                   value="{{ old('specialization') }}" required>
                                            @error('specialization')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="experience" class="form-label">Experience (Years) *</label>
                                            <input type="number" class="form-control @error('experience') is-invalid @enderror" 
                                                   id="experience" name="experience" 
                                                   value="{{ old('experience', 0) }}" min="0" max="50" required>
                                            @error('experience')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="hourly_rate" class="form-label">Hourly Rate ($)</label>
                                            <input type="number" class="form-control @error('hourly_rate') is-invalid @enderror" 
                                                   id="hourly_rate" name="hourly_rate" 
                                                   value="{{ old('hourly_rate') }}" min="0" step="0.01">
                                            @error('hourly_rate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="availability" class="form-label">Availability</label>
                                            <input type="text" class="form-control @error('availability') is-invalid @enderror" 
                                                   id="availability" name="availability" 
                                                   value="{{ old('availability') }}" placeholder="e.g., Weekdays 9-5">
                                            @error('availability')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="expertise" class="form-label">Areas of Expertise</label>
                                            <input type="text" class="form-control @error('expertise') is-invalid @enderror" 
                                                   id="expertise" name="expertise" 
                                                   value="{{ old('expertise') }}" 
                                                   placeholder="e.g., Mathematics, Physics, Chemistry (comma separated)">
                                            @error('expertise')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="languages" class="form-label">Languages Known</label>
                                            <input type="text" class="form-control @error('languages') is-invalid @enderror" 
                                                   id="languages" name="languages" 
                                                   value="{{ old('languages') }}" 
                                                   placeholder="e.g., English, Hindi, Spanish (comma separated)">
                                            @error('languages')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="bio" class="form-label">Bio / Introduction</label>
                                            <textarea class="form-control @error('bio') is-invalid @enderror" 
                                                      id="bio" name="bio" rows="3">{{ old('bio') }}</textarea>
                                            @error('bio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Contact Information -->
                                        <div class="col-md-12 mt-4">
                                            <h5 class="border-bottom pb-2 mb-4">Contact Information</h5>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                                      id="address" name="address" rows="2">{{ old('address') }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="city" class="form-label">City</label>
                                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                                   id="city" name="city" value="{{ old('city') }}">
                                            @error('city')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="state" class="form-label">State</label>
                                            <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                                   id="state" name="state" value="{{ old('state') }}">
                                            @error('state')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="country" class="form-label">Country</label>
                                            <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                                   id="country" name="country" value="{{ old('country') }}">
                                            @error('country')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="zip_code" class="form-label">ZIP Code</label>
                                            <input type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                                   id="zip_code" name="zip_code" value="{{ old('zip_code') }}">
                                            @error('zip_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Social Links -->
                                        <div class="col-md-12 mt-4">
                                            <h5 class="border-bottom pb-2 mb-4">Social Links (Optional)</h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="website" class="form-label">Website</label>
                                            <input type="url" class="form-control @error('website') is-invalid @enderror" 
                                                   id="website" name="website" value="{{ old('website') }}">
                                            @error('website')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="linkedin" class="form-label">LinkedIn Profile</label>
                                            <input type="url" class="form-control @error('linkedin') is-invalid @enderror" 
                                                   id="linkedin" name="linkedin" value="{{ old('linkedin') }}">
                                            @error('linkedin')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="twitter" class="form-label">Twitter Profile</label>
                                            <input type="url" class="form-control @error('twitter') is-invalid @enderror" 
                                                   id="twitter" name="twitter" value="{{ old('twitter') }}">
                                            @error('twitter')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="facebook" class="form-label">Facebook Profile</label>
                                            <input type="url" class="form-control @error('facebook') is-invalid @enderror" 
                                                   id="facebook" name="facebook" value="{{ old('facebook') }}">
                                            @error('facebook')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="youtube" class="form-label">YouTube Channel</label>
                                            <input type="url" class="form-control @error('youtube') is-invalid @enderror" 
                                                   id="youtube" name="youtube" value="{{ old('youtube') }}">
                                            @error('youtube')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Account Settings -->
                                        <div class="col-md-12 mt-4">
                                            <h5 class="border-bottom pb-2 mb-4">Account Settings</h5>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="is_active" class="form-label">Account Status</label>
                                            <select class="form-select @error('is_active') is-invalid @enderror" 
                                                    id="is_active" name="is_active" required>
                                                <option value="1" {{ old('is_active', 1) == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('is_active')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="is_approved" class="form-label">Approval Status</label>
                                            <select class="form-select @error('is_approved') is-invalid @enderror" 
                                                    id="is_approved" name="is_approved" required>
                                                <option value="1" {{ old('is_approved', 1) == '1' ? 'selected' : '' }}>Approved</option>
                                                <option value="0" {{ old('is_approved') == '0' ? 'selected' : '' }}>Pending</option>
                                            </select>
                                            @error('is_approved')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Submit Button -->
                                        <div class="col-md-12 mt-4">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                                                    Cancel
                                                </a>
                                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                                    <i class="fas fa-save me-1"></i> Create Teacher
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
$(document).ready(function() {
    // Form submission
    $('#createTeacherForm').submit(function(e) {
        const submitBtn = $('#submitBtn');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Creating...');
    });
    
    // Experience validation
    $('#experience').on('change', function() {
        const value = parseInt($(this).val());
        if (value < 0) $(this).val(0);
        if (value > 50) $(this).val(50);
    });
    
    // Hourly rate validation
    $('#hourly_rate').on('change', function() {
        const value = parseFloat($(this).val());
        if (value < 0) $(this).val('');
    });
});
</script>
@endsection