@extends('student.layouts.app')
@section('title', $title)
@section('content')

<style>
    .requirement-detail-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .detail-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    
    .detail-value {
        font-size: 16px;
        font-weight: 500;
        color: #333;
    }
    
    .status-badge {
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
    }
    
    .status-approved { background: #d4edda; color: #155724; }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-rejected { background: #f8d7da; color: #721c24; }
    
    .teacher-card {
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
    }
    
    .teacher-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #667eea;
    }
    
    .teacher-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }
    
    .unlock-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        padding: 5px 15px;
        border-radius: 20px;
        color: white;
        font-size: 12px;
        transition: all 0.3s;
    }
    
    .unlock-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .contact-info {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-top: 15px;
    }
    
    .contact-mask {
        font-family: monospace;
        background: white;
        padding: 8px 15px;
        border-radius: 8px;
        display: inline-block;
        border: 1px solid #e0e0e0;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Requirement Details</h3>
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
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <!-- Main Requirement Card -->
                <div class="requirement-detail-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4 class="mb-1">{{ $requirement->subject ?? 'Requirement' }}</h4>
                            <p class="text-muted small mb-0">
                                <i class="fa fa-calendar me-1"></i> Posted {{ $requirement->created_at->format('d M Y') }}
                                <span class="mx-2">|</span>
                                <i class="fa fa-eye me-1"></i> {{ $requirement->views }} views
                            </p>
                        </div>
                        <div>
                            <span class="status-badge status-{{ $requirement->status }}">
                                {{ ucfirst($requirement->status) }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Requirement Details Grid -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="detail-label">Name</div>
                            <div class="detail-value">{{ $requirement->name }}</div>
                        </div>
                        
                        @if($requirement->class_grade_course)
                        <div class="col-md-6">
                            <div class="detail-label">Class/Grade/Course</div>
                            <div class="detail-value">{{ $requirement->class_grade_course }}</div>
                        </div>
                        @endif
                        
                        @if($requirement->subject)
                        <div class="col-md-6">
                            <div class="detail-label">Subject</div>
                            <div class="detail-value">{{ $requirement->subject }}</div>
                        </div>
                        @endif
                        
                        <div class="col-md-6">
                            <div class="detail-label">Mode</div>
                            <div class="detail-value">
                                @if($requirement->mode == 'online')
                                    <span class="badge bg-info">Online</span>
                                @else
                                    <span class="badge bg-success">Offline</span>
                                @endif
                            </div>
                        </div>
                        
                        @if($requirement->mode == 'offline')
                        <div class="col-12">
                            <div class="detail-label">Location</div>
                            <div class="detail-value">
                                {{ $requirement->locality_name }}, {{ $requirement->city }}, {{ $requirement->state }}
                                @if($requirement->pincode)
                                    <br><small class="text-muted">Pincode: {{ $requirement->pincode }}</small>
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        @if($requirement->timings_slot)
                        <div class="col-md-6">
                            <div class="detail-label">Preferred Timings</div>
                            <div class="detail-value">{{ $requirement->timings_slot }}</div>
                        </div>
                        @endif
                        
                        @if($requirement->daily_hours || $requirement->days_in_week)
                        <div class="col-md-6">
                            <div class="detail-label">Schedule</div>
                            <div class="detail-value">
                                @if($requirement->daily_hours) {{ $requirement->daily_hours }}/day @endif
                                @if($requirement->days_in_week) , {{ $requirement->days_in_week }} days/week @endif
                            </div>
                        </div>
                        @endif
                        
                        <div class="col-md-6">
                            <div class="detail-label">Fee Range</div>
                            <div class="detail-value text-primary fs-5">{{ $requirement->formatted_fee_range }}</div>
                        </div>
                        
                        @if($requirement->required_experience_slots)
                        <div class="col-md-6">
                            <div class="detail-label">Required Experience</div>
                            <div class="detail-value">{{ $requirement->required_experience_slots }}</div>
                        </div>
                        @endif
                        
                        <div class="col-md-6">
                            <div class="detail-label">Gender Preference</div>
                            <div class="detail-value">{{ ucfirst($requirement->gender_preference) }}</div>
                        </div>
                        
                        @if($requirement->message)
                        <div class="col-12">
                            <div class="detail-label">Additional Requirements</div>
                            <div class="detail-value">{{ $requirement->message }}</div>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="contact-info">
                        <h6 class="mb-3">
                            <i class="fa fa-lock me-2 text-warning"></i> Your Contact Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <strong>Mobile Number:</strong>
                                <div class="contact-mask">
                                    {{ substr($requirement->mobile_no, 0, 2) . '*****' . substr($requirement->mobile_no, -4) }}
                                </div>
                                <small class="text-muted">(Hidden from public, shown to teachers after payment)</small>
                            </div>
                            @if($requirement->email)
                            <div class="col-md-6 mb-2">
                                <strong>Email:</strong>
                                <div class="contact-mask">
                                    @php
                                        $parts = explode('@', $requirement->email);
                                        $masked = substr($parts[0], 0, 2) . '****@' . $parts[1];
                                    @endphp
                                    {{ $masked }}
                                </div>
                                <small class="text-muted">(Hidden from public, shown to teachers after payment)</small>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Similar Requirements (if any) -->
                @if(isset($similarRequirements) && $similarRequirements->count() > 0)
                <div class="requirement-detail-card">
                    <h5 class="mb-3">Similar Requirements</h5>
                    <div class="row">
                        @foreach($similarRequirements as $similar)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <h6>{{ $similar->subject ?? 'Requirement' }}</h6>
                                <p class="text-muted small mb-2">{{ $similar->formatted_fee_range }}</p>
                                <a href="{{ route('student.requirements.show', $similar->id) }}" class="btn btn-sm btn-outline-primary">
                                    View Details
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <div class="col-lg-4">
                <!-- Recommended Teachers -->
                <div class="requirement-detail-card">
                    <h5 class="mb-3">
                        <i class="fa fa-chalkboard-teacher text-primary me-2"></i>
                        Recommended Teachers
                    </h5>
                    <p class="text-muted small mb-3">Teachers matching your requirement</p>
                    
                    @if($recommendedTeachers && $recommendedTeachers->count() > 0)
                        @foreach($recommendedTeachers as $teacher)
                        <div class="teacher-card">
                            <div class="d-flex align-items-center mb-3">
                                <div class="teacher-avatar me-3">
                                    <i class="fa fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $teacher->name }}</h6>
                                    <small class="text-muted">
                                        <i class="fa fa-star text-warning"></i> 
                                        {{ $teacher->experience ?? 'Experience not specified' }}
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fa fa-rupee-sign"></i> 
                                    {{ $teacher->expected_fee ?? 'Negotiable' }}
                                </small>
                                @if($teacher->has_paid)
                                    <button class="btn btn-sm btn-success" onclick="showTeacherContact({{ $teacher->id }})">
                                        <i class="fa fa-eye"></i> View Contact
                                    </button>
                                @else
                                    <button class="btn btn-sm unlock-btn" onclick="unlockTeacher({{ $teacher->id }})">
                                        <i class="fa fa-lock"></i> Unlock ₹{{ $teacher->unlock_amount }}
                                    </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('student.requirements.teachers', $requirement->id) }}" class="btn btn-outline-primary btn-sm">
                                View All Teachers <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fa fa-users fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No teachers available yet</p>
                            <p class="small text-muted">Check back later or modify your requirements</p>
                        </div>
                    @endif
                </div>
                
                <!-- Safety Tips -->
                <div class="requirement-detail-card">
                    <h5 class="mb-3">
                        <i class="fa fa-shield-alt text-success me-2"></i>
                        Safety Tips
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Verify teacher credentials before payment</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Meet in public places for first session</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Don't share OTP or bank details</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Use secure payment methods</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Report any suspicious activity</li>
                    </ul>
                </div>
                
                <!-- Quick Actions -->
                @if(in_array($requirement->status, ['pending', 'rejected']))
                <div class="requirement-detail-card">
                    <h5 class="mb-3">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('student.requirements.edit', $requirement->id) }}" class="btn btn-warning">
                            <i class="fa fa-edit me-2"></i> Edit Requirement
                        </a>
                        <button type="button" class="btn btn-danger" onclick="deleteRequirement({{ $requirement->id }})">
                            <i class="fa fa-trash me-2"></i> Delete Requirement
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('requirements.partials.payu-teacher-unlock', ['requirement' => $requirement, 'payuSource' => 'student'])

<script>
function deleteRequirement(id) {
    if (confirm('Are you sure you want to delete this requirement? This action cannot be undone.')) {
        fetch('{{ url("student/requirements") }}/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        }).then(response => response.json())
          .then(data => {
              if (data.success) {
                  window.location.href = '{{ route("student.requirements.index") }}';
              } else {
                  alert('Failed to delete requirement.');
              }
          });
    }
}
</script>

@endsection