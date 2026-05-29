@extends('teacher.layouts.app')

@section('title', 'Post New Requirement')

@section('content')
<style>
    .form-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #667eea;
        display: inline-block;
    }
    
    .required-field::after {
        content: "*";
        color: red;
        margin-left: 4px;
    }
    
    .help-text {
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    .preview-box {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Post New Requirement</h4>
                                <p class="text-muted mb-0">Fill in the details to find the right teacher for your needs</p>
                            </div>
                            <a href="{{ route('teacher.requirements.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back
                            </a>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('teacher.requirements.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Student Information -->
                            <div class="form-card">
                                <h5 class="form-section-title">Student Information</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Student Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Mobile Number</label>
                                        <input type="text" class="form-control @error('mobile_no') is-invalid @enderror" 
                                               name="mobile_no" value="{{ old('mobile_no', Auth::user()->phone) }}" required>
                                        @error('mobile_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email (Optional)</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               name="email" value="{{ old('email', Auth::user()->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Course Details -->
                            <div class="form-card">
                                <h5 class="form-section-title">Course Details</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Class/Grade/Course</label>
                                        <input type="text" class="form-control @error('class_grade_course') is-invalid @enderror" 
                                               name="class_grade_course" value="{{ old('class_grade_course') }}" 
                                               placeholder="e.g., 10th Grade, B.Tech, IELTS" required>
                                        @error('class_grade_course')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Subject/Topic</label>
                                        <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                               name="subject" value="{{ old('subject') }}" 
                                               placeholder="e.g., Mathematics, Physics, English" required>
                                        @error('subject')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Required Experience</label>
                                        <input type="text" class="form-control @error('required_experience_slots') is-invalid @enderror" 
                                               name="required_experience_slots" value="{{ old('required_experience_slots') }}" 
                                               placeholder="e.g., 2+ years, Experienced, Fresher welcome">
                                        @error('required_experience_slots')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Teaching Mode & Location -->
                            <div class="form-card">
                                <h5 class="form-section-title">Teaching Mode & Location</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Mode of Teaching</label>
                                        <select class="form-select @error('mode') is-invalid @enderror" name="mode" id="mode" required>
                                            <option value="">Select Mode</option>
                                            <option value="online" {{ old('mode') == 'online' ? 'selected' : '' }}>Online</option>
                                            <option value="offline" {{ old('mode') == 'offline' ? 'selected' : '' }}>Offline (Home Tuition)</option>
                                        </select>
                                        @error('mode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3 offline-fields" style="display: {{ old('mode') == 'offline' ? 'block' : 'none' }};">
                                        <label class="form-label required-field">Location</label>
                                        <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                               name="location" value="{{ old('location') }}" 
                                               placeholder="e.g., Sector 62, Noida">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="help-text">For offline classes, provide complete address/locality</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                               name="city" value="{{ old('city') }}" placeholder="e.g., Mumbai, Delhi">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" class="form-control @error('pincode') is-invalid @enderror" 
                                               name="pincode" value="{{ old('pincode') }}">
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Schedule & Fee -->
                            <div class="form-card">
                                <h5 class="form-section-title">Schedule & Fee</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Preferred Timings</label>
                                        <input type="text" class="form-control @error('timings_slot') is-invalid @enderror" 
                                               name="timings_slot" value="{{ old('timings_slot') }}" 
                                               placeholder="e.g., Evening 5-7 PM, Flexible">
                                        @error('timings_slot')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Daily Hours</label>
                                        <input type="text" class="form-control @error('daily_hours') is-invalid @enderror" 
                                               name="daily_hours" value="{{ old('daily_hours') }}" 
                                               placeholder="e.g., 1 hour, 2 hours">
                                        @error('daily_hours')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Days per Week</label>
                                        <select class="form-select @error('days_in_week') is-invalid @enderror" name="days_in_week">
                                            <option value="">Select days</option>
                                            @for($i = 1; $i <= 7; $i++)
                                                <option value="{{ $i }}" {{ old('days_in_week') == $i ? 'selected' : '' }}>{{ $i }} {{ $i == 1 ? 'day' : 'days' }}</option>
                                            @endfor
                                        </select>
                                        @error('days_in_week')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Gender Preference</label>
                                        <select class="form-select @error('gender_preference') is-invalid @enderror" name="gender_preference" required>
                                            <option value="">Select Gender Preference</option>
                                            <option value="any" {{ old('gender_preference') == 'any' ? 'selected' : '' }}>Any</option>
                                            <option value="male" {{ old('gender_preference') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender_preference') == 'female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                        @error('gender_preference')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Minimum Fee (₹)</label>
                                        <input type="number" class="form-control @error('fee_range_min') is-invalid @enderror" 
                                               name="fee_range_min" value="{{ old('fee_range_min') }}" 
                                               placeholder="e.g., 500" required>
                                        @error('fee_range_min')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Maximum Fee (₹)</label>
                                        <input type="number" class="form-control @error('fee_range_max') is-invalid @enderror" 
                                               name="fee_range_max" value="{{ old('fee_range_max') }}" 
                                               placeholder="e.g., 1000">
                                        @error('fee_range_max')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Details -->
                            <div class="form-card">
                                <h5 class="form-section-title">Additional Details</h5>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Message / Requirements (Optional)</label>
                                        <textarea class="form-control @error('message') is-invalid @enderror" 
                                                  name="message" rows="4" 
                                                  placeholder="Any specific requirements, teaching style preference, etc.">{{ old('message') }}</textarea>
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Preview Section -->
                            <div class="form-card">
                                <h5 class="form-section-title">Preview</h5>
                                <div class="preview-box" id="previewBox">
                                    <p class="text-muted mb-0">Fill the form to see a preview of how your requirement will appear.</p>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <a href="{{ route('teacher.requirements.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-paper-plane me-2"></i> Post Requirement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
// Toggle offline fields based on mode selection
document.getElementById('mode').addEventListener('change', function() {
    const offlineFields = document.querySelector('.offline-fields');
    if (this.value === 'offline') {
        offlineFields.style.display = 'block';
    } else {
        offlineFields.style.display = 'none';
    }
});

// Live Preview (optional enhancement)
document.querySelectorAll('input, select, textarea').forEach(element => {
    element.addEventListener('input', updatePreview);
});

function updatePreview() {
    const previewHtml = `
        <div class="requirement-preview">
            <h6 class="fw-bold">${document.querySelector('[name="subject"]')?.value || 'Subject'}</h6>
            <p><strong>Class:</strong> ${document.querySelector('[name="class_grade_course"]')?.value || 'Not specified'}</p>
            <p><strong>Mode:</strong> ${document.querySelector('[name="mode"]')?.value === 'online' ? 'Online' : 'Offline'}</p>
            <p><strong>Fee:</strong> ₹${document.querySelector('[name="fee_range_min"]')?.value || '0'} - ${document.querySelector('[name="fee_range_max"]')?.value || 'Negotiable'}</p>
            <p><strong>Timings:</strong> ${document.querySelector('[name="timings_slot"]')?.value || 'Flexible'}</p>
        </div>
    `;
    document.getElementById('previewBox').innerHTML = previewHtml || '<p class="text-muted">Fill the form to see a preview.</p>';
}
</script>
@endsection