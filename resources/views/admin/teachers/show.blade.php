@extends('admin.layouts.app')

@section('title', 'Teacher Details: ' . $teacher->name)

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
                            <li class="breadcrumb-item"><a href="{{ route('admin.teachers.index') }}">Teachers</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $teacher->name }}</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Teacher Details
                                <small class="text-muted">{{ $teacher->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to List
                                </a>
                                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit me-1"></i> Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Teacher Profile Card -->
                <div class="row">
                    <!-- Left Column: Profile Information -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <!-- Profile Header -->
                                <div class="text-center mb-4">
                                    <div class="avatar-upload mb-3">
                                        <div class="avatar-preview">
                                            <div id="imagePreview" style="background-image: url('{{ $teacher->getAvatarUrl() }}');"></div>
                                        </div>
                                    </div>
                                    <h4 class="mb-1">{{ $teacher->name }}</h4>
                                    <p class="text-muted mb-2">{{ $teacher->email }}</p>
                                    <div class="d-flex justify-content-center gap-2 mb-3">
                                        <span class="badge {{ $teacher->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $teacher->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <span class="badge {{ $teacher->is_approved ? 'bg-success' : 'bg-warning' }}">
                                            {{ $teacher->is_approved ? 'Approved' : 'Pending' }}
                                        </span>
                                        @if(!is_null($teacher->deleted_at))
                                            <span class="badge bg-danger">Trashed</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Quick Stats -->
                                <div class="row text-center mb-4">
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-primary">{{ $teacher->total_test_series ?? 0 }}</h5>
                                            <small class="text-muted">Test Series</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-success">{{ $teacher->active_test_series ?? 0 }}</h5>
                                            <small class="text-muted">Active</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-info">{{ $teacher->total_questions ?? 0 }}</h5>
                                            <small class="text-muted">Questions</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Personal Information -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Personal Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Phone:</div>
                                        <div class="col-7">{{ $teacher->phone ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Gender:</div>
                                        <div class="col-7">{{ $teacher->gender_label ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Date of Birth:</div>
                                        <div class="col-7">
                                            {{ $teacher->date_of_birth ? $teacher->date_of_birth->format('d M, Y') : 'N/A' }}
                                            @if($teacher->date_of_birth)
                                                <small class="text-muted">({{ $teacher->age }} years)</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Joined:</div>
                                        <div class="col-7">{{ $teacher->created_at->format('d M, Y') }}</div>
                                    </div>
                                    @if($teacher->approved_at)
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Approved:</div>
                                        <div class="col-7">{{ $teacher->approved_at->format('d M, Y') }}</div>
                                    </div>
                                    @endif
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Last Login:</div>
                                        <div class="col-7">
                                            @if($teacher->last_login_at)
                                                {{ $teacher->last_login_at->format('d M, Y h:i A') }}
                                            @else
                                                Never
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Professional Information -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Professional Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Qualification:</div>
                                        <div class="col-7">{{ $teacher->qualification ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Specialization:</div>
                                        <div class="col-7">{{ $teacher->specialization ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Experience:</div>
                                        <div class="col-7">{{ $teacher->experience ?? 0 }} years</div>
                                    </div>
                                    @if($teacher->hourly_rate)
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Hourly Rate:</div>
                                        <div class="col-7">{{ $teacher->formatted_hourly_rate }}</div>
                                    </div>
                                    @endif
                                    @if($teacher->availability)
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Availability:</div>
                                        <div class="col-7">{{ $teacher->availability }}</div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Expertise & Languages -->
                                @if($teacher->expertise || $teacher->languages)
                                <div class="mb-4">
                                    @if($teacher->expertise)
                                    <h6 class="border-bottom pb-2 mb-3">Expertise</h6>
                                    <div class="mb-3">
                                        @foreach($teacher->expertise_array as $expertise)
                                            <span class="badge bg-info me-1 mb-1">{{ $expertise }}</span>
                                        @endforeach
                                    </div>
                                    @endif
                                    
                                    @if($teacher->languages)
                                    <h6 class="border-bottom pb-2 mb-3">Languages</h6>
                                    <div>
                                        @foreach($teacher->languages_array as $language)
                                            <span class="badge bg-light text-dark me-1 mb-1">{{ $language }}</span>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                                @endif

                                <!-- Contact Information -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Contact Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Address:</div>
                                        <div class="col-7">{{ $teacher->address ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">City:</div>
                                        <div class="col-7">{{ $teacher->city ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">State:</div>
                                        <div class="col-7">{{ $teacher->state ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Country:</div>
                                        <div class="col-7">{{ $teacher->country ?? 'N/A' }}</div>
                                    </div>
                                </div>

                                <!-- Social Links -->
                                @if(count($teacher->social_links) > 0)
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Social Links</h6>
                                    <div class="d-flex gap-2">
                                        @if($teacher->website)
                                            <a href="{{ $teacher->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-globe"></i>
                                            </a>
                                        @endif
                                        @if($teacher->linkedin)
                                            <a href="{{ $teacher->linkedin }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fab fa-linkedin"></i>
                                            </a>
                                        @endif
                                        @if($teacher->twitter)
                                            <a href="{{ $teacher->twitter }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        @endif
                                        @if($teacher->facebook)
                                            <a href="{{ $teacher->facebook }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fab fa-facebook"></i>
                                            </a>
                                        @endif
                                        @if($teacher->youtube)
                                            <a href="{{ $teacher->youtube }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                <i class="fab fa-youtube"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                <!-- Quick Actions -->
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.teachers.test-series', $teacher->id) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-file-alt me-1"></i> View Test Series
                                    </a>
                                    <a href="{{ route('admin.teachers.profile', $teacher->id) }}" 
                                       class="btn btn-outline-info" target="_blank">
                                        <i class="fas fa-user me-1"></i> Public Profile
                                    </a>
                                    <button class="btn btn-outline-warning reset-password-btn" 
                                            data-id="{{ $teacher->id }}">
                                        <i class="fas fa-key me-1"></i> Reset Password
                                    </button>
                                    @if(!$teacher->is_approved)
                                        <button class="btn btn-success quick-approve-btn" data-id="{{ $teacher->id }}">
                                            <i class="fas fa-check me-1"></i> Quick Approve
                                        </button>
                                    @endif
                                    @if(!is_null($teacher->deleted_at))
                                        <button class="btn btn-success restore-btn" data-id="{{ $teacher->id }}">
                                            <i class="fas fa-redo me-1"></i> Restore Teacher
                                        </button>
                                    @else
                                        <button class="btn btn-danger delete-btn" data-id="{{ $teacher->id }}">
                                            <i class="fas fa-trash me-1"></i> Move to Trash
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Activity & Test Series -->
                    <div class="col-xl-8 col-lg-7">
                        <!-- Activity Overview Card -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Activity Overview (Last 30 Days)</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-light border-0">
                                            <div class="card-body text-center">
                                                <h1 class="display-4 text-primary">{{ $recentActivity->total_created ?? 0 }}</h1>
                                                <p class="text-muted mb-0">Test Series Created</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-light border-0">
                                            <div class="card-body text-center">
                                                <h1 class="display-4 text-success">{{ $recentActivity->active_series ?? 0 }}</h1>
                                                <p class="text-muted mb-0">Active Series</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-light border-0">
                                            <div class="card-body text-center">
                                                <h1 class="display-4 text-info">{{ $recentActivity->total_questions ?? 0 }}</h1>
                                                <p class="text-muted mb-0">Questions Added</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Activity Chart -->
                                <div class="mt-4">
                                    <canvas id="activityChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Test Series -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Recent Test Series</h5>
                                <a href="{{ route('admin.teachers.test-series', $teacher->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    View All <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                @if($recentTestSeries->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Test Series</th>
                                                    <th>Category</th>
                                                    <th>Questions</th>
                                                    <th>Status</th>
                                                    <th>Created</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentTestSeries as $series)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $series->title }}</strong>
                                                        <div class="small text-muted">{{ Str::limit($series->description, 50) }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="small">
                                                            <div>{{ $series->category->name ?? 'N/A' }}</div>
                                                            @if($series->subcategory)
                                                                <div class="text-muted">{{ $series->subcategory->name }}</div>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>{{ $series->question_count ?? 0 }}</td>
                                                    <td>
                                                        @if($series->is_active)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-warning">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $series->created_at->format('d M, Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.test-series.show', $series->id) }}" 
                                                           class="btn btn-sm btn-info" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                        <h5>No Test Series Created Yet</h5>
                                        <p class="text-muted">This teacher hasn't created any test series yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Test Series Statistics -->
                        @if($testSeriesStats->count() > 0)
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Test Series Statistics</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Test Series</th>
                                                <th>Category</th>
                                                <th>Questions</th>
                                                <th>Attempts</th>
                                                <th>Status</th>
                                                <th>Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($testSeriesStats as $series)
                                            <tr>
                                                <td>{{ $series->title }}</td>
                                                <td>{{ $series->category->name ?? 'N/A' }}</td>
                                                <td>{{ $series->question_count }}</td>
                                                <td>{{ $series->test_attempts_count ?? 0 }}</td>
                                                <td>
                                                    @if($series->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-warning">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $series->created_at->format('d M, Y') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="resetPasswordForm">
                <div class="modal-header">
                    <h5 class="modal-title">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password *</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="form-text">Minimum 8 characters</div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password *</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <input type="hidden" id="resetTeacherId" name="teacher_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="resetPasswordBtn">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.avatar-upload {
    position: relative;
    max-width: 150px;
    margin: 0 auto;
}
.avatar-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 4px solid #f8f9fa;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    overflow: hidden;
}
.avatar-preview #imagePreview {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Activity Chart
    const ctx = document.getElementById('activityChart').getContext('2d');
    const activityChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyActivity->pluck('month')) !!},
            datasets: [{
                label: 'Test Series Created',
                data: {!! json_encode($monthlyActivity->pluck('test_series_count')) !!},
                backgroundColor: '#4e54c8',
                borderColor: '#4e54c8',
                borderWidth: 1
            }, {
                label: 'Questions Added',
                data: {!! json_encode($monthlyActivity->pluck('total_questions')) !!},
                backgroundColor: '#8f94fb',
                borderColor: '#8f94fb',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Reset Password Modal
    $('.reset-password-btn').click(function() {
        const teacherId = $(this).data('id');
        $('#resetTeacherId').val(teacherId);
        $('#resetPasswordModal').modal('show');
    });

    // Reset Password Form Submission
    $('#resetPasswordForm').submit(function(e) {
        e.preventDefault();
        
        const teacherId = $('#resetTeacherId').val();
        const formData = $(this).serialize();
        
        $.ajax({
            url: '{{ route("admin.teachers.reset-password", ":id") }}'.replace(':id', teacherId),
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#resetPasswordBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Resetting...');
            },
            success: function(response) {
                if (response.success) {
                    $('#resetPasswordModal').modal('hide');
                    $('#resetPasswordForm')[0].reset();
                    showToast('success', response.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('.invalid-feedback').text('');
                    $('.form-control').removeClass('is-invalid');
                    $.each(errors, function(field, messages) {
                        $('#' + field).addClass('is-invalid');
                        $('#' + field).next('.invalid-feedback').text(messages[0]);
                    });
                } else {
                    showToast('error', 'Failed to reset password');
                }
            },
            complete: function() {
                $('#resetPasswordBtn').prop('disabled', false).html('Reset Password');
            }
        });
    });

    // Delete Teacher
    $('.delete-btn').click(function() {
        const teacherId = $(this).data('id');
        
        Swal.fire({
            title: 'Move to Trash?',
            text: 'This teacher will be moved to trash. You can restore them later.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, move to trash',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.teachers.destroy", ":id") }}'.replace(':id', teacherId),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            showToast('success', response.message);
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        }
                    },
                    error: function() {
                        showToast('error', 'Failed to delete teacher');
                    }
                });
            }
        });
    });

    // Restore Teacher
    $('.restore-btn').click(function() {
        const teacherId = $(this).data('id');
        
        Swal.fire({
            title: 'Restore Teacher?',
            text: 'This teacher will be restored to active status.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, restore'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.teachers.restore", ":id") }}'.replace(':id', teacherId),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            showToast('success', response.message);
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        }
                    },
                    error: function() {
                        showToast('error', 'Failed to restore teacher');
                    }
                });
            }
        });
    });

    // Quick Approve
    $('.quick-approve-btn').click(function() {
        const teacherId = $(this).data('id');
        
        Swal.fire({
            title: 'Approve Teacher?',
            text: 'This teacher will be approved immediately.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Approve'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.teachers.quick-approve", ":id") }}'.replace(':id', teacherId),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            showToast('success', response.message);
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        }
                    },
                    error: function() {
                        showToast('error', 'Failed to approve teacher');
                    }
                });
            }
        });
    });

    // Toast function
    function showToast(type, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
        
        Toast.fire({
            icon: type,
            title: message
        });
    }
});
</script>
@endsection