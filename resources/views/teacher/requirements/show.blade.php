@extends('teacher.layouts.app')

@section('title', 'Requirement Details')

@section('content')
<style>
    .detail-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #666;
    }

    .detail-value {
        color: #333;
    }

    .student-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        border-left: 4px solid #10b981;
    }

    .student-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 20px;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-online {
        background: #d4edda;
        color: #155724;
    }

    .badge-offline {
        background: #fff3cd;
        color: #856404;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Requirement Details</h4>
                        <p class="text-muted mb-0">View complete requirement information</p>
                    </div>
                    <div class="d-flex gap-2">
                        @if($isInterested)
                            <button class="btn btn-danger" onclick="removeInterest({{ $requirement->id }})">
                                <i class="fas fa-heart-broken me-2"></i> Remove Interest
                            </button>
                        @else
                            <button class="btn btn-success" onclick="expressInterest({{ $requirement->id }})">
                                <i class="fas fa-heart me-2"></i> Express Interest
                            </button>
                        @endif
                        <a href="{{ route('teacher.requirements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <!-- Main Details -->
                        <div class="detail-card">
                            <h5 class="mb-4">{{ $requirement->subject ?? 'Requirement' }}</h5>
                            
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <span class="detail-label">Student Name:</span>
                                        <span class="detail-value">{{ $requirement->name }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Mobile:</span>
                                        <span class="detail-value">{{ $requirement->mobile_no }}</span>
                                    </div>
                                    @if($requirement->email)
                                    <div class="detail-row">
                                        <span class="detail-label">Email:</span>
                                        <span class="detail-value">{{ $requirement->email }}</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <span class="detail-label">Class/Grade:</span>
                                        <span class="detail-value">{{ $requirement->class_grade_course ?? 'N/A' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Subject:</span>
                                        <span class="detail-value">{{ $requirement->subject ?? 'N/A' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Experience Required:</span>
                                        <span class="detail-value">{{ $requirement->required_experience_slots ?? 'Not specified' }}</span>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <span class="detail-label">Mode:</span>
                                        <span class="detail-value">
                                            @if($requirement->mode == 'online')
                                                <span class="badge-status badge-online">Online</span>
                                            @else
                                                <span class="badge-status badge-offline">Offline</span>
                                            @endif
                                        </span>
                                    </div>
                                    @if($requirement->mode == 'offline')
                                    <div class="detail-row">
                                        <span class="detail-label">Location:</span>
                                        <span class="detail-value">{{ $requirement->location }}</span>
                                    </div>
                                    @endif
                                    <div class="detail-row">
                                        <span class="detail-label">Gender Preference:</span>
                                        <span class="detail-value">{{ ucfirst($requirement->gender_preference) }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <span class="detail-label">Timings:</span>
                                        <span class="detail-value">{{ $requirement->timings_slot ?? 'Flexible' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Daily Hours:</span>
                                        <span class="detail-value">{{ $requirement->daily_hours ?? 'N/A' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Days/Week:</span>
                                        <span class="detail-value">{{ $requirement->days_in_week ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-12">
                                    <div class="detail-row">
                                        <span class="detail-label">Fee Range:</span>
                                        <span class="detail-value fw-bold text-success fs-5">{{ $requirement->formatted_fee_range }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($requirement->message)
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="mb-3">Additional Requirements:</h6>
                                    <p class="text-muted">{{ $requirement->message }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- Posted Info -->
                        <div class="detail-card">
                            <h5 class="mb-3">Requirement Info</h5>
                            <div class="detail-row">
                                <span class="detail-label">Posted:</span>
                                <span class="detail-value">{{ $requirement->created_at->format('d M, Y') }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Views:</span>
                                <span class="detail-value">{{ $requirement->views }}</span>
                            </div>
                            @if($requirement->is_featured)
                            <div class="detail-row">
                                <span class="detail-label">Featured:</span>
                                <span class="badge bg-warning">Yes</span>
                            </div>
                            @endif
                        </div>

                        <!-- Students Who Paid -->
                        @if($paidStudents->count() > 0)
                        <div class="detail-card">
                            <h5 class="mb-3">Students Who Paid ({{ $paidStudents->count() }})</h5>
                            @foreach($paidStudents as $payment)
                            <div class="student-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="student-avatar">
                                        {{ substr($payment->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="mb-1 fw-bold">{{ $payment->user->name }}</p>
                                        <p class="mb-1 small text-muted">
                                            <i class="fas fa-phone me-1"></i> {{ $payment->user->phone ?? 'N/A' }}
                                        </p>
                                        <p class="mb-0 small text-muted">
                                            <i class="fas fa-envelope me-1"></i> {{ $payment->user->email }}
                                        </p>
                                        <p class="mb-0 small text-success mt-1">
                                            Paid: ₹{{ number_format($payment->amount, 2) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
function expressInterest(requirementId) {
    fetch('{{ route("teacher.requirements.express-interest", ":id") }}'.replace(':id', requirementId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        alert('Failed to express interest. Please try again.');
    });
}

function removeInterest(requirementId) {
    if (!confirm('Are you sure you want to remove your interest?')) {
        return;
    }
    
    fetch('{{ route("teacher.requirements.remove-interest", ":id") }}'.replace(':id', requirementId), {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        alert('Failed to remove interest. Please try again.');
    });
}
</script>
@endsection