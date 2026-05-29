@extends('admin.layouts.app')

@section('title', 'Edit Student: ' . $student->name)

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
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Students</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.show', $student->id) }}">{{ $student->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Edit Student Profile
                                <small class="text-muted">{{ $student->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <form action="{{ route('admin.students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <!-- Basic Information -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">Basic Information</h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Full Name *</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $student->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address *</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" name="email" value="{{ old('email', $student->email) }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                                   id="phone" name="phone" value="{{ old('phone', $student->phone) }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                                   id="date_of_birth" name="date_of_birth" 
                                                   value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
                                            @error('date_of_birth')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gender</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="gender" 
                                                           id="gender_male" value="male" 
                                                           {{ old('gender', $student->gender) == 'male' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_male">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="gender" 
                                                           id="gender_female" value="female" 
                                                           {{ old('gender', $student->gender) == 'female' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_female">Female</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="gender" 
                                                           id="gender_other" value="other" 
                                                           {{ old('gender', $student->gender) == 'other' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_other">Other</label>
                                                </div>
                                            </div>
                                            @error('gender')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Status</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_active" 
                                                           id="status_active" value="1" 
                                                           {{ old('is_active', $student->is_active) ? 'checked' : '' }}>
                                                    <label class="form-check-label text-success" for="status_active">Active</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_active" 
                                                           id="status_inactive" value="0" 
                                                           {{ !old('is_active', $student->is_active) ? 'checked' : '' }}>
                                                    <label class="form-check-label text-danger" for="status_inactive">Inactive</label>
                                                </div>
                                            </div>
                                            @error('is_active')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Academic Information -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">Academic Information</h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="grade" class="form-label">Grade/Class</label>
                                            <input type="text" class="form-control @error('grade') is-invalid @enderror" 
                                                   id="grade" name="grade" value="{{ old('grade', $student->grade) }}">
                                            @error('grade')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="school" class="form-label">School/Institution</label>
                                            <input type="text" class="form-control @error('school') is-invalid @enderror" 
                                                   id="school" name="school" value="{{ old('school', $student->school) }}">
                                            @error('school')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Parent Information -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">Parent/Guardian Information</h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="parent_name" class="form-label">Parent/Guardian Name</label>
                                            <input type="text" class="form-control @error('parent_name') is-invalid @enderror" 
                                                   id="parent_name" name="parent_name" value="{{ old('parent_name', $student->parent_name) }}">
                                            @error('parent_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="parent_phone" class="form-label">Parent Phone</label>
                                            <input type="text" class="form-control @error('parent_phone') is-invalid @enderror" 
                                                   id="parent_phone" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}">
                                            @error('parent_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="parent_email" class="form-label">Parent Email</label>
                                            <input type="email" class="form-control @error('parent_email') is-invalid @enderror" 
                                                   id="parent_email" name="parent_email" value="{{ old('parent_email', $student->parent_email) }}">
                                            @error('parent_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Address Information -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">Address Information</h5>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="address" class="form-label">Full Address</label>
                                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                                      id="address" name="address" rows="2">{{ old('address', $student->address) }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="city" class="form-label">City</label>
                                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                                   id="city" name="city" value="{{ old('city', $student->city) }}">
                                            @error('city')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="state" class="form-label">State</label>
                                            <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                                   id="state" name="state" value="{{ old('state', $student->state) }}">
                                            @error('state')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="country" class="form-label">Country</label>
                                            <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                                   id="country" name="country" value="{{ old('country', $student->country) }}">
                                            @error('country')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="zip_code" class="form-label">Zip Code</label>
                                            <input type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                                   id="zip_code" name="zip_code" value="{{ old('zip_code', $student->zip_code) }}">
                                            @error('zip_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Additional Information -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">Additional Information</h5>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="bio" class="form-label">Bio/About</label>
                                            <textarea class="form-control @error('bio') is-invalid @enderror" 
                                                      id="bio" name="bio" rows="3">{{ old('bio', $student->bio) }}</textarea>
                                            @error('bio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Profile Image -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">Profile Image</h5>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <div class="avatar-upload mb-3">
                                                    <div class="avatar-preview">
                                                        <div id="imagePreview" style="background-image: url('{{ $student->getAvatarUrl() }}');"></div>
                                                    </div>
                                                </div>
                                                <label for="profile_image" class="form-label">Upload New Profile Image</label>
                                                <input type="file" class="form-control @error('profile_image') is-invalid @enderror" 
                                                       id="profile_image" name="profile_image" accept="image/*">
                                                @error('profile_image')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Recommended size: 500x500 pixels. Max size: 2MB</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Form Actions -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-secondary">
                                                    <i class="fas fa-times me-1"></i> Cancel
                                                </a>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i> Update Profile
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

<style>
.avatar-upload {
    position: relative;
    max-width: 150px;
}
.avatar-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 4px solid #f8f9fa;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    overflow: hidden;
}
.avatar-preview #imagePreview {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}
.form-check-inline {
    margin-right: 1.5rem;
}
</style>

<script>
$(document).ready(function() {
    // Preview profile image before upload
    $('#profile_image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
            }
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    $('form').submit(function() {
        $('button[type="submit"]').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
    });
});
</script>
@endsection