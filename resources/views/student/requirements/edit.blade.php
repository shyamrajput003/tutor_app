@extends('student.layouts.app')
@section('title', $title)
@section('content')

<style>
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .section-title {
        border-left: 4px solid #667eea;
        padding-left: 15px;
        margin-bottom: 20px;
    }
    
    .section-title h5 {
        margin-bottom: 0;
        color: #333;
        font-weight: 600;
    }
    
    .info-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .alert-warning {
        background: #fff3e0;
        border-color: #ffe0b2;
        color: #ef6c00;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Edit Requirement</h3>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('student.dashboard') }}">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('student.requirements.index') }}">My Requirements</a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <!-- Alert for Status -->
                @if($requirement->status == 'rejected')
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    <strong>Note:</strong> This requirement was rejected. Please update it and resubmit for approval.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                <form action="{{ route('student.requirements.update', $requirement->id) }}" method="POST" id="requirementForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="form-section">
                        <div class="section-title">
                            <h5>Basic Information</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $requirement->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile_no" class="form-control @error('mobile_no') is-invalid @enderror" 
                                       value="{{ old('mobile_no', $requirement->mobile_no) }}" required>
                                @error('mobile_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label">Email Address (Optional)</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $requirement->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Academic Details -->
                    <div class="form-section">
                        <div class="section-title">
                            <h5>Academic Details</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Class/Grade/Course</label>
                                <input type="text" name="class_grade_course" class="form-control @error('class_grade_course') is-invalid @enderror" 
                                       value="{{ old('class_grade_course', $requirement->class_grade_course) }}" placeholder="e.g., Class 10, B.Com, etc.">
                                @error('class_grade_course')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" 
                                       value="{{ old('subject', $requirement->subject) }}" placeholder="e.g., Mathematics, Physics">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Teacher Requirements -->
                    <div class="form-section">
                        <div class="section-title">
                            <h5>Teacher Requirements</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Required Experience</label>
                                <input type="text" name="required_experience_slots" class="form-control @error('required_experience_slots') is-invalid @enderror" 
                                       value="{{ old('required_experience_slots', $requirement->required_experience_slots) }}" placeholder="e.g., 3+ years">
                                @error('required_experience_slots')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Gender Preference</label>
                                <select name="gender_preference" class="form-select @error('gender_preference') is-invalid @enderror">
                                    <option value="any" {{ old('gender_preference', $requirement->gender_preference) == 'any' ? 'selected' : '' }}>Any</option>
                                    <option value="male" {{ old('gender_preference', $requirement->gender_preference) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender_preference', $requirement->gender_preference) == 'female' ? 'selected' : '' }}>Female</option>
                                </select>
                                @error('gender_preference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Schedule & Fees -->
                    <div class="form-section">
                        <div class="section-title">
                            <h5>Schedule & Fees</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Timings Slot</label>
                                <input type="text" name="timings_slot" class="form-control @error('timings_slot') is-invalid @enderror" 
                                       value="{{ old('timings_slot', $requirement->timings_slot) }}" placeholder="e.g., Evening 6-8 PM">
                                @error('timings_slot')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Daily Hours</label>
                                <input type="text" name="daily_hours" class="form-control @error('daily_hours') is-invalid @enderror" 
                                       value="{{ old('daily_hours', $requirement->daily_hours) }}" placeholder="e.g., 1-2 hours">
                                @error('daily_hours')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Days/Week</label>
                                <input type="number" name="days_in_week" class="form-control @error('days_in_week') is-invalid @enderror" 
                                       value="{{ old('days_in_week', $requirement->days_in_week) }}" min="1" max="7">
                                @error('days_in_week')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Minimum Fee (₹)</label>
                                <input type="number" name="fee_range_min" class="form-control @error('fee_range_min') is-invalid @enderror" 
                                       value="{{ old('fee_range_min', $requirement->fee_range_min) }}" min="0">
                                @error('fee_range_min')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Maximum Fee (₹)</label>
                                <input type="number" name="fee_range_max" class="form-control @error('fee_range_max') is-invalid @enderror" 
                                       value="{{ old('fee_range_max', $requirement->fee_range_max) }}" min="0">
                                @error('fee_range_max')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Mode Selection -->
                    <div class="form-section">
                        <div class="section-title">
                            <h5>Mode of Teaching</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="mode" id="modeOnline" 
                                               value="online" {{ old('mode', $requirement->mode) == 'online' ? 'checked' : '' }} 
                                               onchange="toggleOfflineFields()">
                                        <label class="form-check-label" for="modeOnline">
                                            <i class="fa fa-video me-1"></i> Online
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="mode" id="modeOffline" 
                                               value="offline" {{ old('mode', $requirement->mode) == 'offline' ? 'checked' : '' }} 
                                               onchange="toggleOfflineFields()">
                                        <label class="form-check-label" for="modeOffline">
                                            <i class="fa fa-map-marker-alt me-1"></i> Offline
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Offline Fields -->
                    <div id="offlineFields" class="form-section" style="{{ old('mode', $requirement->mode) == 'offline' ? '' : 'display: none;' }}">
                        <div class="section-title">
                            <h5>Location Details</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Locality/Area <span class="text-danger" id="localityRequired">*</span></label>
                                <input type="text" name="locality_name" class="form-control @error('locality_name') is-invalid @enderror" 
                                       value="{{ old('locality_name', $requirement->locality_name) }}">
                                @error('locality_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Pincode <span class="text-danger" id="pincodeRequired">*</span></label>
                                <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror" 
                                       value="{{ old('pincode', $requirement->pincode) }}">
                                @error('pincode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">City <span class="text-danger" id="cityRequired">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city', $requirement->city) }}">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">State <span class="text-danger" id="stateRequired">*</span></label>
                                <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" 
                                       value="{{ old('state', $requirement->state) }}">
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Additional Message -->
                    <div class="form-section">
                        <div class="section-title">
                            <h5>Additional Requirements</h5>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Tell us more about your requirements</label>
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                          rows="4" placeholder="Describe your specific requirements, goals, expectations...">{{ old('message', $requirement->message) }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-submit text-white">
                            <i class="fa fa-save me-2"></i> Update Requirement
                        </button>
                        <a href="{{ route('student.requirements.index') }}" class="btn btn-secondary ms-2">
                            <i class="fa fa-times me-2"></i> Cancel
                        </a>
                    </div>
                    
                    <p class="text-muted text-center mt-3 small">
                        After updating, your requirement will be sent for admin approval again.
                    </p>
                </form>
            </div>
            
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div class="info-card">
                    <h5 class="mb-3">
                        <i class="fa fa-info-circle me-2"></i> Edit Guidelines
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Update only if necessary</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Be specific about your requirements</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Keep contact details accurate</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Changes will be reviewed by admin</li>
                    </ul>
                </div>
                
                <div class="info-card">
                    <h5 class="mb-3">
                        <i class="fa fa-calendar me-2"></i> Current Status
                    </h5>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-{{ $requirement->status }} mt-1">
                            {{ ucfirst($requirement->status) }}
                        </span>
                    </p>
                    <p><strong>Posted:</strong> {{ $requirement->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Views:</strong> {{ $requirement->views }} views</p>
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
        document.querySelectorAll('#offlineFields input').forEach(input => {
            input.setAttribute('required', true);
        });
        
        // Update required indicators
        document.getElementById('localityRequired').style.display = 'inline';
        document.getElementById('pincodeRequired').style.display = 'inline';
        document.getElementById('cityRequired').style.display = 'inline';
        document.getElementById('stateRequired').style.display = 'inline';
    } else {
        offlineFields.style.display = 'none';
        document.querySelectorAll('#offlineFields input').forEach(input => {
            input.removeAttribute('required');
        });
        
        // Hide required indicators
        document.getElementById('localityRequired').style.display = 'none';
        document.getElementById('pincodeRequired').style.display = 'none';
        document.getElementById('cityRequired').style.display = 'none';
        document.getElementById('stateRequired').style.display = 'none';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleOfflineFields();
});
</script>

@endsection