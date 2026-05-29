@extends('student.layouts.app')
@section('title', $title)
@section('content')

<style>
    .page-header__inner {
        position: relative;
        display: block;
        padding: 20px 0 0px !important;
        z-index: 1;
    }
    
    .requirement-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        margin-bottom: 20px;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .requirement-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }
    
    .status-approved { background: #e8f5e9; color: #2e7d32; }
    .status-pending { background: #fff3e0; color: #ef6c00; }
    .status-rejected { background: #ffebee; color: #c62828; }
    
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        color: white;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .stat-number {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }
    
    .mode-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
    }
    
    .mode-online { background: #e3f2fd; color: #1976d2; }
    .mode-offline { background: #e8f5e9; color: #2e7d32; }
    
    .fee-badge {
        background: #f5f5f5;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
    
    .btn-sm-custom {
        padding: 5px 12px;
        font-size: 12px;
        border-radius: 6px;
    }
    
    .requirement-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .requirement-meta {
        font-size: 12px;
        color: #6c757d;
    }
    
    .requirement-details {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-12">
                    <h3>My Requirements</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stats-card">
                    <div class="stat-number">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Requirements</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="stat-number">{{ $stats['approved'] }}</div>
                    <div class="stat-label">Approved</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card" style="background: linear-gradient(135deg, #ff9800 0%, #fb8c00 100%);">
                    <div class="stat-number">{{ $stats['pending'] }}</div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <div class="stat-number">{{ $stats['rejected'] }}</div>
                    <div class="stat-label">Rejected</div>
                </div>
            </div>
        </div>

        <!-- Post New Button -->
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('student.requirements.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus me-2"></i> Post New Requirement
                </a>
            </div>
        </div>

        <!-- Requirements List -->
        @if($requirements->count() > 0)
            @foreach($requirements as $requirement)
            <div class="requirement-card">
                <div class="card-body p-4">
                    <div class="row align-items-start">
                        <div class="col-md-8">
                            <!-- Title and Status -->
                            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                <h5 class="requirement-title mb-0">
                                    {{ $requirement->subject ?? 'Requirement' }}
                                    @if($requirement->class_grade_course)
                                        <span class="text-muted fs-6">({{ $requirement->class_grade_course }})</span>
                                    @endif
                                </h5>
                                <span class="status-badge status-{{ $requirement->status }}">
                                    {{ ucfirst($requirement->status) }}
                                </span>
                            </div>
                            
                            <!-- Meta Info -->
                            <div class="requirement-meta mb-2">
                                <i class="far fa-clock me-1"></i> Posted {{ $requirement->created_at->diffForHumans() }}
                                <span class="mx-2">|</span>
                                <i class="far fa-eye me-1"></i> {{ $requirement->views }} views
                            </div>
                            
                            <!-- Details -->
                            <div class="requirement-details">
                                @if($requirement->mode == 'online')
                                    <span class="mode-badge mode-online">
                                        <i class="fas fa-video me-1"></i> Online
                                    </span>
                                @else
                                    <span class="mode-badge mode-offline">
                                        <i class="fas fa-map-marker-alt me-1"></i> {{ $requirement->city ?? 'Offline' }}
                                    </span>
                                @endif
                                
                                @if($requirement->fee_range_min || $requirement->fee_range_max)
                                    <span class="fee-badge">
                                        <i class="fas fa-rupee-sign me-1"></i> 
                                        @if($requirement->fee_range_min && $requirement->fee_range_max)
                                            {{ number_format($requirement->fee_range_min) }} - {{ number_format($requirement->fee_range_max) }}
                                        @elseif($requirement->fee_range_min)
                                            From {{ number_format($requirement->fee_range_min) }}
                                        @elseif($requirement->fee_range_max)
                                            Upto {{ number_format($requirement->fee_range_max) }}
                                        @endif
                                    </span>
                                @endif
                                
                                @if($requirement->timings_slot)
                                    <span class="fee-badge">
                                        <i class="far fa-clock me-1"></i> {{ $requirement->timings_slot }}
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Message Preview -->
                            @if($requirement->message)
                                <div class="mt-3 text-muted small">
                                    <i class="fas fa-quote-left me-1"></i> 
                                    {{ Str::limit($requirement->message, 100) }}
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="action-buttons">
                                <a href="{{ route('student.requirements.show', $requirement->id) }}" 
                                   class="btn btn-sm btn-info btn-sm-custom" title="View Details">
                                    <i class="fa fa-eye"></i> View
                                </a>
                                @if(in_array($requirement->status, ['pending', 'rejected']))
                                    <a href="{{ route('student.requirements.edit', $requirement->id) }}" 
                                       class="btn btn-sm btn-warning btn-sm-custom" title="Edit">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-sm-custom" 
                                            onclick="deleteRequirement({{ $requirement->id }})" title="Delete">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            
            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12">
                    {{ $requirements->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fa fa-inbox fa-4x text-muted mb-3"></i>
                <h5>No requirements found</h5>
                <p class="text-muted">You haven't posted any requirements yet.</p>
                <a href="{{ route('student.requirements.create') }}" class="btn btn-primary mt-3">
                    <i class="fa fa-plus me-2"></i> Post Your First Requirement
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function deleteRequirement(id) {
    if (confirm('Are you sure you want to delete this requirement? This action cannot be undone.')) {
        fetch('{{ url("student/requirements") }}/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Failed to delete requirement.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Something went wrong. Please try again.');
        });
    }
}
</script>

@endsection