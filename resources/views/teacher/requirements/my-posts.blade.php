@extends('teacher.layouts.app')

@section('title', 'My Posted Requirements')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">My Posted Requirements</h4>
                                <p class="text-muted mb-0">Manage all the requirements you have posted</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('teacher.requirements.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus-circle me-2"></i> Post New
                                </a>
                                <a href="{{ route('teacher.requirements.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </a>
                            </div>
                        </div>

                        @forelse($requirements as $requirement)
                        <div class="requirement-card mb-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <h5 class="mb-0">{{ $requirement->subject ?? 'General' }}</h5>
                                        <span class="badge-subject">{{ $requirement->class_grade_course ?? 'All Classes' }}</span>
                                        <span class="badge {{ $requirement->status == 'approved' ? 'bg-success' : ($requirement->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                            {{ ucfirst($requirement->status) }}
                                        </span>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-map-marker-alt me-2"></i> 
                                                {{ $requirement->mode == 'online' ? 'Online' : $requirement->location }}
                                            </p>
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-clock me-2"></i> {{ $requirement->timings_slot ?? 'Flexible' }}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-rupee-sign me-2"></i> 
                                                <strong class="text-success">{{ $requirement->formatted_fee_range }}</strong>
                                            </p>
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-users me-2"></i> 
                                                {{ $requirement->interested_teachers_count ?? 0 }} teachers interested
                                            </p>
                                        </div>
                                    </div>

                                    @if($requirement->status == 'rejected' && $requirement->admin_notes)
                                    <div class="alert alert-warning mt-2">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Rejection Reason:</strong> {{ $requirement->admin_notes }}
                                    </div>
                                    @endif
                                </div>

                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2 h-100 justify-content-center">
                                        <a href="{{ route('teacher.requirements.show', $requirement->id) }}" 
                                           class="btn btn-outline-primary w-100">
                                            <i class="fas fa-eye me-2"></i> View Details
                                        </a>
                                        
                                        @if(in_array($requirement->status, ['pending', 'rejected']))
                                            <a href="{{ route('teacher.requirements.edit', $requirement->id) }}" 
                                               class="btn btn-outline-secondary w-100">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger w-100"
                                                    onclick="deleteRequirement({{ $requirement->id }})">
                                                <i class="fas fa-trash me-2"></i> Delete
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h5>No Requirements Posted Yet</h5>
                            <p class="text-muted mb-4">
                                You haven't posted any requirements yet.
                            </p>
                            <a href="{{ route('teacher.requirements.create') }}" class="btn btn-primary">
                                Post Your First Requirement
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
function deleteRequirement(id) {
    if (confirm('Are you sure you want to delete this requirement? This action cannot be undone.')) {
        fetch(`{{ url('teacher/requirements') }}/${id}`, {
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
                alert(data.message || 'Failed to delete requirement');
            }
        })
        .catch(error => {
            alert('Something went wrong. Please try again.');
        });
    }
}
</script>
@endsection