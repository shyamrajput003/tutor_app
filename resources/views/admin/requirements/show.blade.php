@extends('admin.layouts.app')

@section('title', 'Requirement Details: ' . $requirement->name)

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
                            <li class="breadcrumb-item active" aria-current="page">#{{ $requirement->id }} - {{ $requirement->name }}</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title & Actions -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Requirement Details
                                <small class="text-muted">#{{ $requirement->id }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.requirements.index') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-arrow-left me-1"></i> Back to List
                                </a>
                                @if(!$requirement->trashed())
                                    <a href="{{ route('admin.requirements.edit', $requirement->id) }}" class="btn btn-primary me-2">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <button class="btn btn-danger delete-btn" data-id="{{ $requirement->id }}">
                                        <i class="fas fa-trash me-1"></i> Move to Trash
                                    </button>
                                @else
                                    <button class="btn btn-success restore-btn" data-id="{{ $requirement->id }}">
                                        <i class="fas fa-redo me-1"></i> Restore
                                    </button>
                                    <button class="btn btn-danger delete-btn" data-id="{{ $requirement->id }}" data-force="true">
                                        <i class="fas fa-trash-alt me-1"></i> Delete Permanently
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs - YAHAN PE LAGAYE (Page Title ke baad) -->
                <ul class="nav nav-tabs mb-4" id="requirementTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button">
                            <i class="fas fa-info-circle me-2"></i> Details
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments" type="button">
                            <i class="fas fa-credit-card me-2"></i> Payments 
                            <span class="badge bg-primary ms-1">{{ $requirement->completedPayments->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers" type="button">
                            <i class="fas fa-chalkboard-teacher me-2"></i> Interested Teachers
                            <span class="badge bg-info ms-1">{{ $requirement->interestedTeachers->count() }}</span>
                        </button>
                    </li>
                </ul>
                
                <!-- Tab Content -->
                <div class="tab-content" id="requirementTabsContent">
                    <!-- Details Tab -->
                    <div class="tab-pane fade show active" id="details" role="tabpanel">
                        <!-- Status Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-{{ $requirement->status_color }} text-white">
                                    <div class="card-body py-3">
                                        <h6 class="mb-1">Status</h6>
                                        <h4 class="mb-0">{{ ucfirst($requirement->status) }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body py-3">
                                        <h6 class="mb-1">Mode</h6>
                                        <h4 class="mb-0">{{ ucfirst($requirement->mode) }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body py-3">
                                        <h6 class="mb-1">Views</h6>
                                        <h4 class="mb-0">{{ $requirement->views }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body py-3">
                                        <h6 class="mb-1">Posted</h6>
                                        <h4 class="mb-0">{{ $requirement->created_at->format('d M, Y') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Main Details Card -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Requirement Information</h5>
                                @if($requirement->is_featured)
                                    <span class="badge bg-warning px-3 py-2">
                                        <i class="fas fa-star"></i> Featured Requirement
                                    </span>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Basic Info -->
                                    <div class="col-md-6 mb-4">
                                        <h6 class="text-primary border-bottom pb-2">Basic Information</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="140"><strong>Name:</strong></td>
                                                <td>{{ $requirement->name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Mobile:</strong></td>
                                                <td>
                                                    {{ $requirement->mobile_no }}
                                                    <a href="tel:{{ $requirement->mobile_no }}" class="ms-2 text-primary">
                                                        <i class="fas fa-phone-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @if($requirement->email)
                                            <tr>
                                                <td><strong>Email:</strong></td>
                                                <td>
                                                    {{ $requirement->email }}
                                                    <a href="mailto:{{ $requirement->email }}" class="ms-2 text-primary">
                                                        <i class="fas fa-envelope"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td><strong>Gender Pref:</strong></td>
                                                <td>
                                                    @if($requirement->gender_preference == 'male')
                                                        <span class="badge bg-info">Male</span>
                                                    @elseif($requirement->gender_preference == 'female')
                                                        <span class="badge bg-danger">Female</span>
                                                    @else
                                                        <span class="badge bg-secondary">Any</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    <!-- Academic Info -->
                                    <div class="col-md-6 mb-4">
                                        <h6 class="text-primary border-bottom pb-2">Academic Details</h6>
                                        <table class="table table-sm table-borderless">
                                            @if($requirement->class_grade_course)
                                            <tr>
                                                <td width="140"><strong>Class/Grade:</strong></td>
                                                <td>{{ $requirement->class_grade_course }}</td>
                                            </tr>
                                            @endif
                                            @if($requirement->subject)
                                            <tr>
                                                <td><strong>Subject:</strong></td>
                                                <td>{{ $requirement->subject }}</td>
                                            </tr>
                                            @endif
                                            @if($requirement->required_experience_slots)
                                            <tr>
                                                <td><strong>Experience:</strong></td>
                                                <td>{{ $requirement->required_experience_slots }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>

                                    <!-- Schedule & Fee -->
                                    <div class="col-md-6 mb-4">
                                        <h6 class="text-primary border-bottom pb-2">Schedule & Fee</h6>
                                        <table class="table table-sm table-borderless">
                                            @if($requirement->timings_slot)
                                            <tr>
                                                <td width="140"><strong>Timings:</strong></td>
                                                <td>{{ $requirement->timings_slot }}</td>
                                            </tr>
                                            @endif
                                            @if($requirement->daily_hours)
                                            <tr>
                                                <td><strong>Daily Hours:</strong></td>
                                                <td>{{ $requirement->daily_hours }}</td>
                                            </tr>
                                            @endif
                                            @if($requirement->days_in_week)
                                            <tr>
                                                <td><strong>Days/Week:</strong></td>
                                                <td>{{ $requirement->days_in_week }} days</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td><strong>Fee Range:</strong></td>
                                                <td class="fw-bold text-success">{{ $requirement->formatted_fee_range }}</td>
                                            </tr>
                                        </table>
                                    </div>

                                    <!-- Location -->
                                    <div class="col-md-6 mb-4">
                                        <h6 class="text-primary border-bottom pb-2">Location Details</h6>
                                        @if($requirement->mode == 'online')
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-video me-2"></i> Online Class
                                            </div>
                                        @else
                                            <table class="table table-sm table-borderless">
                                                @if($requirement->locality_name)
                                                <tr>
                                                    <td width="140"><strong>Locality:</strong></td>
                                                    <td>{{ $requirement->locality_name }}</td>
                                                </tr>
                                                @endif
                                                @if($requirement->city)
                                                <tr>
                                                    <td><strong>City:</strong></td>
                                                    <td>{{ $requirement->city }}</td>
                                                </tr>
                                                @endif
                                                @if($requirement->state)
                                                <tr>
                                                    <td><strong>State:</strong></td>
                                                    <td>{{ $requirement->state }}</td>
                                                </tr>
                                                @endif
                                                @if($requirement->pincode)
                                                <tr>
                                                    <td><strong>Pincode:</strong></td>
                                                    <td>{{ $requirement->pincode }}</td>
                                                </tr>
                                                @endif
                                            </table>
                                        @endif
                                    </div>

                                    <!-- Message -->
                                    <div class="col-12">
                                        <h6 class="text-primary border-bottom pb-2">Requirement Details</h6>
                                        <div class="p-3 bg-light rounded">
                                            <p class="mb-0">{{ $requirement->message ?: 'No additional details provided.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Admin Notes Card -->
                        @if($requirement->admin_notes || $requirement->reviewed_by)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Admin Notes</h5>
                            </div>
                            <div class="card-body">
                                @if($requirement->admin_notes)
                                    <p class="mb-3">{{ $requirement->admin_notes }}</p>
                                @endif
                                
                                @if($requirement->reviewed_by)
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>Reviewed by:</strong> {{ $requirement->reviewer->name ?? 'Admin' }} 
                                        on {{ $requirement->reviewed_at ? $requirement->reviewed_at->format('d M, Y h:i A') : 'N/A' }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Payments Tab -->
                    <div class="tab-pane fade" id="payments" role="tabpanel">
                        @include('admin.requirements.partials.payments-tab', ['requirement' => $requirement])
                    </div>
                    
                    <!-- Teachers Tab -->
                    <div class="tab-pane fade" id="teachers" role="tabpanel">
                        @include('admin.requirements.partials.teachers-tab', ['requirement' => $requirement])
                    </div>
                </div>

                <!-- Rest of the content (Right Column - Sidebar) will be inside Details Tab only -->
                <!-- Actually sidebar should be outside tabs since it's common for all tabs -->
            </div>
        </div>
        
        <!-- Right Column: Sidebar - YEH TABS KE BAHAR HONA CHAHIYE -->
        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <!-- Status Actions -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Actions</h5>
                    </div>
                    <div class="card-body">
                        @if($requirement->status == 'pending')
                            <div class="d-grid gap-2">
                                <button class="btn btn-success approve-btn" data-id="{{ $requirement->id }}">
                                    <i class="fas fa-check-circle me-2"></i> Approve Requirement
                                </button>
                                <button class="btn btn-danger reject-btn" data-id="{{ $requirement->id }}">
                                    <i class="fas fa-times-circle me-2"></i> Reject Requirement
                                </button>
                            </div>
                        @elseif($requirement->status == 'approved')
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i> Approved on 
                                {{ $requirement->reviewed_at ? $requirement->reviewed_at->format('d M, Y') : 'N/A' }}
                            </div>
                            <button class="btn btn-warning w-100 reject-btn" data-id="{{ $requirement->id }}">
                                <i class="fas fa-times-circle me-2"></i> Reject Instead
                            </button>
                        @elseif($requirement->status == 'rejected')
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle me-2"></i> Rejected on 
                                {{ $requirement->reviewed_at ? $requirement->reviewed_at->format('d M, Y') : 'N/A' }}
                            </div>
                            <button class="btn btn-success w-100 approve-btn" data-id="{{ $requirement->id }}">
                                <i class="fas fa-check-circle me-2"></i> Approve Instead
                            </button>
                        @endif

                        <hr>

                        <button class="btn btn-outline-warning w-100 featured-toggle" data-id="{{ $requirement->id }}">
                            @if($requirement->is_featured)
                                <i class="fas fa-star me-2"></i> Remove Featured
                            @else
                                <i class="far fa-star me-2"></i> Mark as Featured
                            @endif
                        </button>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-address-card me-2"></i>Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3">
                                <i class="fas fa-user fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">{{ $requirement->name }}</h6>
                                <small class="text-muted">Requester</small>
                            </div>
                        </div>
                        
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <i class="fas fa-phone-alt me-2 text-primary"></i>
                                <a href="tel:{{ $requirement->mobile_no }}">{{ $requirement->mobile_no }}</a>
                            </div>
                            @if($requirement->email)
                            <div class="list-group-item px-0">
                                <i class="fas fa-envelope me-2 text-primary"></i>
                                <a href="mailto:{{ $requirement->email }}">{{ $requirement->email }}</a>
                            </div>
                            @endif
                        </div>

                        <hr>

                        <div class="text-center">
                            <a href="tel:{{ $requirement->mobile_no }}" class="btn btn-success btn-sm">
                                <i class="fas fa-phone-alt me-1"></i> Call Now
                            </a>
                            @if($requirement->email)
                            <a href="mailto:{{ $requirement->email }}" class="btn btn-info btn-sm">
                                <i class="fas fa-envelope me-1"></i> Email
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Metadata -->
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Timeline</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-plus-circle text-success me-2"></i>
                                <strong>Created:</strong> 
                                <span class="float-end">{{ $requirement->created_at->format('d M, Y h:i A') }}</span>
                                <br>
                                <small class="text-muted ms-4">{{ $requirement->created_at->diffForHumans() }}</small>
                            </li>
                            
                            @if($requirement->reviewed_at)
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-info me-2"></i>
                                <strong>Reviewed:</strong> 
                                <span class="float-end">{{ $requirement->reviewed_at->format('d M, Y h:i A') }}</span>
                                <br>
                                <small class="text-muted ms-4">{{ $requirement->reviewed_at->diffForHumans() }}</small>
                            </li>
                            @endif
                            
                            @if($requirement->deleted_at)
                            <li class="mb-3">
                                <i class="fas fa-trash text-danger me-2"></i>
                                <strong>Deleted:</strong> 
                                <span class="float-end">{{ $requirement->deleted_at->format('d M, Y h:i A') }}</span>
                                <br>
                                <small class="text-muted ms-4">{{ $requirement->deleted_at->diffForHumans() }}</small>
                            </li>
                            @endif
                            
                            <li>
                                <i class="fas fa-eye text-warning me-2"></i>
                                <strong>Views:</strong> 
                                <span class="float-end">{{ $requirement->views }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Reason for Rejection *</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" 
                                  rows="4" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Requirement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let rejectRequirementId = {{ $requirement->id }};

    // Approve
    $('.approve-btn').click(function() {
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Approve Requirement?',
            text: 'This requirement will be visible on the website.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            confirmButtonText: 'Yes, approve',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.requirements.approve", ":id") }}'.replace(':id', id),
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Approved!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to approve requirement', 'error');
                    }
                });
            }
        });
    });

    // Reject - Show Modal
    $('.reject-btn').click(function() {
        rejectRequirementId = $(this).data('id');
        $('#rejectForm')[0].reset();
        $('#rejectModal').modal('show');
    });

    // Reject - Submit Form
    $('#rejectForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        
        $.ajax({
            url: '{{ route("admin.requirements.reject", ":id") }}'.replace(':id', rejectRequirementId),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#rejectModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Rejected!',
                        text: response.message,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('#rejection_reason').addClass('is-invalid');
                    $('#rejection_reason').next('.invalid-feedback').text(errors.rejection_reason[0]);
                } else {
                    Swal.fire('Error!', 'Failed to reject requirement', 'error');
                }
            }
        });
    });

    // Toggle Featured
    $('.featured-toggle').click(function() {
        const id = $(this).data('id');
        const currentState = $(this).text().includes('Remove');
        
        Swal.fire({
            title: currentState ? 'Remove Featured?' : 'Mark as Featured?',
            text: currentState ? 'This requirement will no longer be featured.' : 'This requirement will be highlighted.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: currentState ? '#dc3545' : '#ffc107',
            confirmButtonText: currentState ? 'Remove' : 'Mark Featured'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.requirements.toggle-featured", ":id") }}'.replace(':id', id),
                    type: 'PUT',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to update featured status', 'error');
                    }
                });
            }
        });
    });

    // Delete
    $('.delete-btn').click(function() {
        const id = $(this).data('id');
        const isForceDelete = $(this).data('force') || false;
        
        let title, text;
        
        if (isForceDelete) {
            title = 'Permanently Delete?';
            text = 'This will permanently delete the requirement. This action cannot be undone!';
        } else {
            title = 'Move to Trash?';
            text = 'The requirement will be moved to trash. You can restore it later.';
        }
        
        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: isForceDelete ? 'Delete Permanently' : 'Move to Trash'
        }).then((result) => {
            if (result.isConfirmed) {
                let url = isForceDelete 
                    ? '{{ route("admin.requirements.force-delete", ":id") }}'.replace(':id', id)
                    : '{{ route("admin.requirements.destroy", ":id") }}'.replace(':id', id);
                
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message,
                                    timer: 1500
                                }).then(() => {
                                    window.location.href = '{{ route("admin.requirements.index") }}';
                                });
                            }
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to delete requirement', 'error');
                    }
                });
            }
        });
    });

    // Restore
    $('.restore-btn').click(function() {
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Restore Requirement?',
            text: 'This requirement will be restored.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            confirmButtonText: 'Yes, restore'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.requirements.restore", ":id") }}'.replace(':id', id),
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Restored!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to restore requirement', 'error');
                    }
                });
            }
        });
    });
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
.table-borderless td {
    padding: 0.5rem 0;
}
</style>
@endsection