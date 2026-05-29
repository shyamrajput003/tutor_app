@extends('admin.layouts.app')

@section('title', 'Edit Requirement: ' . $requirement->name)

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
                            <li class="breadcrumb-item"><a href="{{ route('admin.requirements.index') }}">Requirements</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.requirements.show', $requirement->id) }}">#{{ $requirement->id }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Edit Requirement
                                <small class="text-muted">#{{ $requirement->id }} - {{ $requirement->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.requirements.show', $requirement->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Details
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
                                <form action="{{ route('admin.requirements.update', $requirement->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <!-- Basic Information -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-user me-2 text-primary"></i>Basic Information
                                            </h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Full Name *</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $requirement->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="mobile_no" class="form-label">Mobile Number *</label>
                                            <input type="text" class="form-control @error('mobile_no') is-invalid @enderror" 
                                                   id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $requirement->mobile_no) }}" required>
                                            @error('mobile_no')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" name="email" value="{{ old('email', $requirement->email) }}">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="gender_preference" class="form-label">Gender Preference</label>
                                            <select class="form-select @error('gender_preference') is-invalid @enderror" 
                                                    id="gender_preference" name="gender_preference">
                                                <option value="any" {{ old('gender_preference', $requirement->gender_preference) == 'any' ? 'selected' : '' }}>Any</option>
                                                <option value="male" {{ old('gender_preference', $requirement->gender_preference) == 'male' ? 'selected' : '' }}>Male</option>
                                                <option value="female" {{ old('gender_preference', $requirement->gender_preference) == 'female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                            @error('gender_preference')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Academic Details -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-graduation-cap me-2 text-primary"></i>Academic Details
                                            </h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="class_grade_course" class="form-label">Class/Grade/Course</label>
                                            <input type="text" class="form-control @error('class_grade_course') is-invalid @enderror" 
                                                   id="class_grade_course" name="class_grade_course" 
                                                   value="{{ old('class_grade_course', $requirement->class_grade_course) }}">
                                            @error('class_grade_course')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="subject" class="form-label">Subject</label>
                                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                                   id="subject" name="subject" value="{{ old('subject', $requirement->subject) }}">
                                            @error('subject')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="required_experience_slots" class="form-label">Required Experience</label>
                                            <input type="text" class="form-control @error('required_experience_slots') is-invalid @enderror" 
                                                   id="required_experience_slots" name="required_experience_slots" 
                                                   value="{{ old('required_experience_slots', $requirement->required_experience_slots) }}">
                                            @error('required_experience_slots')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Schedule & Fee -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-clock me-2 text-primary"></i>Schedule & Fee
                                            </h5>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="timings_slot" class="form-label">Timings Slot</label>
                                            <input type="text" class="form-control @error('timings_slot') is-invalid @enderror" 
                                                   id="timings_slot" name="timings_slot" 
                                                   value="{{ old('timings_slot', $requirement->timings_slot) }}">
                                            @error('timings_slot')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-3 mb-3">
                                            <label for="daily_hours" class="form-label">Daily Hours</label>
                                            <input type="text" class="form-control @error('daily_hours') is-invalid @enderror" 
                                                   id="daily_hours" name="daily_hours" 
                                                   value="{{ old('daily_hours', $requirement->daily_hours) }}">
                                            @error('daily_hours')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-3 mb-3">
                                            <label for="days_in_week" class="form-label">Days/Week</label>
                                            <input type="number" class="form-control @error('days_in_week') is-invalid @enderror" 
                                                   id="days_in_week" name="days_in_week" min="1" max="7"
                                                   value="{{ old('days_in_week', $requirement->days_in_week) }}">
                                            @error('days_in_week')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-3 mb-3">
                                            <label for="fee_range_min" class="form-label">Min Fee (₹)</label>
                                            <input type="number" class="form-control @error('fee_range_min') is-invalid @enderror" 
                                                   id="fee_range_min" name="fee_range_min" min="0"
                                                   value="{{ old('fee_range_min', $requirement->fee_range_min) }}">
                                            @error('fee_range_min')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-3 mb-3">
                                            <label for="fee_range_max" class="form-label">Max Fee (₹)</label>
                                            <input type="number" class="form-control @error('fee_range_max') is-invalid @enderror" 
                                                   id="fee_range_max" name="fee_range_max" min="0"
                                                   value="{{ old('fee_range_max', $requirement->fee_range_max) }}">
                                            @error('fee_range_max')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Mode Selection -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-map-marker-alt me-2 text-primary"></i>Mode of Teaching
                                            </h5>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <div class="d-flex gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="mode" 
                                                           id="modeOnline" value="online" 
                                                           {{ old('mode', $requirement->mode) == 'online' ? 'checked' : '' }}
                                                           onchange="toggleOfflineFields()">
                                                    <label class="form-check-label" for="modeOnline">
                                                        <i class="fas fa-video text-info"></i> Online
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="mode" 
                                                           id="modeOffline" value="offline" 
                                                           {{ old('mode', $requirement->mode) == 'offline' ? 'checked' : '' }}
                                                           onchange="toggleOfflineFields()">
                                                    <label class="form-check-label" for="modeOffline">
                                                        <i class="fas fa-map-marker-alt text-primary"></i> Offline
                                                    </label>
                                                </div>
                                            </div>
                                            @error('mode')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Offline Fields -->
                                    <div id="offlineFields" style="{{ old('mode', $requirement->mode) == 'offline' ? '' : 'display: none;' }}">
                                        <div class="row mb-4">
                                            <div class="col-md-12">
                                                <h5 class="border-bottom pb-2 mb-3">
                                                    <i class="fas fa-location-dot me-2 text-primary"></i>Location Details
                                                </h5>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="locality_name" class="form-label">Locality/Area</label>
                                                <input type="text" class="form-control @error('locality_name') is-invalid @enderror" 
                                                       id="locality_name" name="locality_name" 
                                                       value="{{ old('locality_name', $requirement->locality_name) }}">
                                                @error('locality_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="pincode" class="form-label">Pincode</label>
                                                <input type="text" class="form-control @error('pincode') is-invalid @enderror" 
                                                       id="pincode" name="pincode" 
                                                       value="{{ old('pincode', $requirement->pincode) }}">
                                                @error('pincode')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="city" class="form-label">City</label>
                                                <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                                       id="city" name="city" 
                                                       value="{{ old('city', $requirement->city) }}">
                                                @error('city')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="state" class="form-label">State</label>
                                                <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                                       id="state" name="state" 
                                                       value="{{ old('state', $requirement->state) }}">
                                                @error('state')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Message -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-envelope me-2 text-primary"></i>Requirement Details
                                            </h5>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="message" class="form-label">Message</label>
                                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                                      id="message" name="message" rows="4">{{ old('message', $requirement->message) }}</textarea>
                                            @error('message')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Admin Section -->
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <h5 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-shield-alt me-2 text-primary"></i>Admin Settings
                                            </h5>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-select @error('status') is-invalid @enderror" 
                                                    id="status" name="status">
                                                <option value="pending" {{ old('status', $requirement->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ old('status', $requirement->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ old('status', $requirement->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="is_featured" class="form-label">Featured</label>
                                            <select class="form-select @error('is_featured') is-invalid @enderror" 
                                                    id="is_featured" name="is_featured">
                                                <option value="0" {{ old('is_featured', $requirement->is_featured) == 0 ? 'selected' : '' }}>No</option>
                                                <option value="1" {{ old('is_featured', $requirement->is_featured) == 1 ? 'selected' : '' }}>Yes</option>
                                            </select>
                                            @error('is_featured')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="admin_notes" class="form-label">Admin Notes</label>
                                            <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                                                      id="admin_notes" name="admin_notes" rows="3">{{ old('admin_notes', $requirement->admin_notes) }}</textarea>
                                            @error('admin_notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Form Actions -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <a href="{{ route('admin.requirements.show', $requirement->id) }}" class="btn btn-secondary">
                                                    <i class="fas fa-times me-1"></i> Cancel
                                                </a>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i> Update Requirement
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
function toggleOfflineFields() {
    const offlineFields = document.getElementById('offlineFields');
    const modeOnline = document.getElementById('modeOnline');
    const modeOffline = document.getElementById('modeOffline');
    
    if (modeOffline.checked) {
        offlineFields.style.display = 'block';
    } else {
        offlineFields.style.display = 'none';
    }
}

// Form submission
$('form').submit(function() {
    $('button[type="submit"]').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
});
</script>

<style>
.breadcrumb {
    background: transparent;
    padding: 0;
}
.page-header {
    margin-bottom: 20px;
}
.card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.form-label {
    font-weight: 500;
    color: #495057;
}
</style>
@endsection