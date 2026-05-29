@extends('teacher.layouts.app')

@section('title', 'Available Requirements')

@section('content')
<style>
    .requirement-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        border-left: 4px solid #667eea;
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
        border-left: 4px solid;
    }

    .stats-card.available { border-left-color: #667eea; }
    .stats-card.interested { border-left-color: #10b981; }
    .stats-card.earned { border-left-color: #f59e0b; }
    .stats-card.students { border-left-color: #ef4444; }

    .badge-subject {
        background: #eef2ff;
        color: #4338ca;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-location {
        background: #f3f4f6;
        color: #374151;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .interest-btn {
        transition: all 0.3s ease;
    }

    .interest-btn.active {
        background: #10b981;
        color: white;
        border-color: #10b981;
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
                                <h4 class="card-title mb-1">Available Requirements</h4>
                                <p class="text-muted mb-0">Find teaching opportunities matching your profile</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('teacher.requirements.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus-circle me-2"></i> Post New Requirement
                                </a>
                                <a href="{{ route('teacher.requirements.my-interests') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-heart me-2"></i> My Interests
                                </a>
                                <a href="{{ route('teacher.requirements.earnings') }}" class="btn btn-outline-success">
                                    <i class="fas fa-rupee-sign me-2"></i> My Earnings
                                </a>
                            </div>
                        </div>

                        <!-- Stats Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stats-card available">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="text-muted mb-1">Available</p>
                                            <h3 class="mb-0">{{ $stats['total_available'] }}</h3>
                                        </div>
                                        <div class="icon-circle bg-primary-soft">
                                            <i class="fas fa-clipboard-list text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card interested">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="text-muted mb-1">Interested</p>
                                            <h3 class="mb-0">{{ $stats['interested'] }}</h3>
                                        </div>
                                        <div class="icon-circle bg-success-soft">
                                            <i class="fas fa-heart text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="stats-card earned">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="text-muted mb-1">Total Earned</p>
                                            <h3 class="mb-0">₹{{ number_format($stats['total_earned'], 2) }}</h3>
                                        </div>
                                        <div class="icon-circle bg-warning-soft">
                                            <i class="fas fa-rupee-sign text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="stats-card students">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="text-muted mb-1">Students</p>
                                            <h3 class="mb-0">{{ $stats['total_students'] }}</h3>
                                        </div>
                                        <div class="icon-circle bg-danger-soft">
                                            <i class="fas fa-users text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Add this stats card -->
                            <div class="col-md-2">
                                <div class="stats-card posted">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="text-muted mb-1">My Posted</p>
                                            <h3 class="mb-0">{{ $stats['my_posted'] }}</h3>
                                        </div>
                                        <div class="icon-circle bg-info-soft">
                                            <i class="fas fa-clipboard-list text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="filter-section mb-4">
                            <form method="GET" action="{{ route('teacher.requirements.index') }}" class="row g-3">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search subject, location..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="gender">
                                        <option value="">All Genders</option>
                                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="any" {{ request('gender') == 'any' ? 'selected' : '' }}>Any</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="mode">
                                        <option value="">All Modes</option>
                                        <option value="online" {{ request('mode') == 'online' ? 'selected' : '' }}>Online</option>
                                        <option value="offline" {{ request('mode') == 'offline' ? 'selected' : '' }}>Offline</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-2"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Requirements List -->
                        @forelse($requirements as $requirement)
                        <div class="requirement-card">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <h5 class="mb-0">{{ $requirement->subject ?? 'General' }}</h5>
                                        <span class="badge-subject">{{ $requirement->class_grade_course ?? 'All Classes' }}</span>
                                        @if(in_array($requirement->id, $interestedIds))
                                            <span class="badge bg-success">Interested</span>
                                        @endif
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
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-users me-2"></i> 
                                                {{ $requirement->total_interested }} interested teachers
                                            </p>
                                        </div>
                                    </div>

                                    <p class="text-muted mb-0">
                                        {{ Str::limit($requirement->message, 100) }}
                                    </p>
                                </div>

                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2 h-100 justify-content-center">
                                        <a href="{{ route('teacher.requirements.show', $requirement->id) }}" 
                                           class="btn btn-outline-primary w-100">
                                            <i class="fas fa-eye me-2"></i> View Details
                                        </a>
                                        
                                        @if(in_array($requirement->id, $interestedIds))
                                            <button class="btn btn-success w-100 interest-btn active" 
                                                    onclick="toggleInterest({{ $requirement->id }})"
                                                    data-interest="true">
                                                <i class="fas fa-heart me-2"></i> Interested
                                            </button>
                                        @else
                                            <button class="btn btn-outline-success w-100 interest-btn" 
                                                    onclick="toggleInterest({{ $requirement->id }})"
                                                    data-interest="false">
                                                <i class="far fa-heart me-2"></i> Express Interest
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
                            <h5>No Requirements Found</h5>
                            <p class="text-muted mb-4">
                                There are no requirements matching your profile right now.
                            </p>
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

                        <!-- My Posted Requirements Section -->
                        @if($myRequirements->count() > 0)
                        <div class="mt-5">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold">My Posted Requirements</h5>
                                <a href="{{ route('teacher.requirements.my-posts') }}" class="btn btn-sm btn-outline-primary">View All →</a>
                            </div>
                            
                            @foreach($myRequirements as $requirement)
                            <div class="requirement-card my-requirement-card">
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
                                    </div>
                        
                                    <div class="col-md-4">
                                        <div class="d-flex flex-column gap-2 h-100 justify-content-center">
                                            <a href="{{ route('teacher.requirements.show', $requirement->id) }}" 
                                               class="btn btn-outline-primary w-100">
                                                <i class="fas fa-eye me-2"></i> View Details
                                            </a>
                                            @if($requirement->status == 'pending')
                                                <button class="btn btn-outline-warning w-100" disabled>
                                                    <i class="fas fa-hourglass-half me-2"></i> Awaiting Approval
                                                </button>
                                            @endif
                                            <a href="{{ route('teacher.requirements.edit', $requirement->id) }}" 
                                               class="btn btn-outline-secondary w-100">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                        </div>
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
function toggleInterest(requirementId) {
    const button = event.target.closest('button');
    const isInterested = button.dataset.interest === 'true';
    
    const url = isInterested 
        ? '{{ route("teacher.requirements.remove-interest", ":id") }}'.replace(':id', requirementId)
        : '{{ route("teacher.requirements.express-interest", ":id") }}'.replace(':id', requirementId);
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (isInterested) {
                button.classList.remove('btn-success', 'active');
                button.classList.add('btn-outline-success');
                button.innerHTML = '<i class="far fa-heart me-2"></i> Express Interest';
                button.dataset.interest = 'false';
            } else {
                button.classList.remove('btn-outline-success');
                button.classList.add('btn-success', 'active');
                button.innerHTML = '<i class="fas fa-heart me-2"></i> Interested';
                button.dataset.interest = 'true';
            }
            
            // Show success message
            alert(data.message);
        }
    })
    .catch(error => {
        alert('Something went wrong. Please try again.');
    });
}
</script>

<style>
.icon-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.bg-primary-soft { background: rgba(102, 126, 234, 0.1); }
.bg-success-soft { background: rgba(16, 185, 129, 0.1); }
.bg-warning-soft { background: rgba(245, 158, 11, 0.1); }
.bg-danger-soft { background: rgba(239, 68, 68, 0.1); }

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
@endsection