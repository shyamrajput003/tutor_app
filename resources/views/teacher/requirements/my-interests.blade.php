@extends('teacher.layouts.app')

@section('title', 'My Interested Requirements')

@section('content')
<style>
    .requirement-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        border-left: 4px solid #10b981;
        transition: all 0.3s ease;
    }

    .requirement-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        border-left: 4px solid #667eea;
    }

    .badge-subject {
        background: #eef2ff;
        color: #4338ca;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #667eea;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 16px;
    }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
        background: white;
        border-radius: 12px;
        border: 2px dashed #ddd;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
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
                                <h4 class="card-title mb-1">My Interested Requirements</h4>
                                <p class="text-muted mb-0">Requirements you've shown interest in</p>
                            </div>
                            <a href="{{ route('teacher.requirements.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i> Browse All
                            </a>
                        </div>

                        <!-- Requirements List -->
                        @forelse($requirements as $requirement)
                        <div class="requirement-card">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <h5 class="mb-0">{{ $requirement->subject ?? 'General' }}</h5>
                                        <span class="badge-subject">{{ $requirement->class_grade_course ?? 'All Classes' }}</span>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-user me-2"></i> {{ $requirement->name }}
                                            </p>
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-map-marker-alt me-2"></i> 
                                                {{ $requirement->mode == 'online' ? 'Online' : $requirement->location }}
                                            </p>
                                            @if($requirement->timings_slot)
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-clock me-2"></i> {{ $requirement->timings_slot }}
                                            </p>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-rupee-sign me-2"></i> 
                                                <strong class="text-success">{{ $requirement->formatted_fee_range }}</strong>
                                            </p>
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-venus-mars me-2"></i> 
                                                {{ ucfirst($requirement->gender_preference) }}
                                            </p>
                                        </div>
                                    </div>

                                    <p class="text-muted mb-0">
                                        {{ Str::limit($requirement->message, 100) }}
                                    </p>

                                    <!-- Students who paid -->
                                    @if($requirement->payments->where('status', 'completed')->count() > 0)
                                    <div class="mt-3 pt-3 border-top">
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-users me-1"></i> 
                                            {{ $requirement->payments->where('status', 'completed')->count() }} student(s) paid to view your details:
                                        </p>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($requirement->payments->where('status', 'completed')->take(3) as $payment)
                                            <div class="d-flex align-items-center gap-2 bg-light p-2 rounded">
                                                <div class="student-avatar">
                                                    {{ substr($payment->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="mb-0 fw-bold">{{ $payment->user->name }}</p>
                                                    <p class="mb-0 small text-muted">
                                                        Paid: ₹{{ number_format($payment->amount, 2) }}
                                                    </p>
                                                </div>
                                            </div>
                                            @endforeach
                                            @if($requirement->payments->where('status', 'completed')->count() > 3)
                                            <div class="bg-light p-2 rounded d-flex align-items-center">
                                                +{{ $requirement->payments->where('status', 'completed')->count() - 3 }} more
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2 h-100 justify-content-center">
                                        <a href="{{ route('teacher.requirements.show', $requirement->id) }}" 
                                           class="btn btn-outline-primary w-100">
                                            <i class="fas fa-eye me-2"></i> View Details
                                        </a>
                                        
                                        <button class="btn btn-outline-danger w-100" 
                                                onclick="removeInterest({{ $requirement->id }})">
                                            <i class="fas fa-heart-broken me-2"></i> Remove Interest
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h5>No Interested Requirements</h5>
                            <p class="text-muted mb-4">
                                You haven't shown interest in any requirements yet.
                            </p>
                            <a href="{{ route('teacher.requirements.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i> Browse Requirements
                            </a>
                        </div>
                        @endforelse

                        <!-- Pagination -->
                        @if($requirements->hasPages())
                        <div class="row mt-4">
                            <div class="col-12">
                                {{ $requirements->links() }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
function removeInterest(requirementId) {
    if (!confirm('Are you sure you want to remove your interest from this requirement?')) {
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