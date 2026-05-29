@extends('admin.layouts.app')

@section('title', 'Student Details: ' . $student->name)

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
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Students</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $student->name }}</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Student Details
                                <small class="text-muted">{{ $student->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to List
                                </a>
                                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit me-1"></i> Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Profile Card -->
                <div class="row">
                    <!-- Left Column: Profile Information -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <!-- Profile Header -->
                                <div class="text-center mb-4">
                                    <div class="avatar-upload mb-3">
                                        <div class="avatar-preview">
                                            <div id="imagePreview" style="background-image: url('{{ $student->getAvatarUrl() }}');"></div>
                                        </div>
                                    </div>
                                    <h4 class="mb-1">{{ $student->name }}</h4>
                                    <p class="text-muted mb-2">{{ $student->email }}</p>
                                    <div class="d-flex justify-content-center gap-2 mb-3">
                                        <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        @if(!is_null($student->deleted_at))
                                            <span class="badge bg-danger">Trashed</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Quick Stats -->
                                <div class="row text-center mb-4">
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-primary">{{ $student->total_tests_attempted ?? 0 }}</h5>
                                            <small class="text-muted">Tests</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <h5 class="mb-0 text-success">{{ $student->passed_tests ?? 0 }}</h5>
                                            <small class="text-muted">Passed</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            @php
                                                $avgScore = $student->testAttempts()
                                                    ->where('is_completed', true)
                                                    ->avg('percentage') ?? 0;
                                            @endphp
                                            <h5 class="mb-0 text-info">{{ number_format($avgScore, 1) }}%</h5>
                                            <small class="text-muted">Avg Score</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Personal Information -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Personal Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Phone:</div>
                                        <div class="col-7">{{ $student->phone ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Gender:</div>
                                        <div class="col-7">{{ $student->gender_label ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Date of Birth:</div>
                                        <div class="col-7">
                                            {{ $student->date_of_birth ? $student->date_of_birth->format('d M, Y') : 'N/A' }}
                                            @if($student->date_of_birth)
                                                <small class="text-muted">({{ $student->age }} years)</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Joined:</div>
                                        <div class="col-7">{{ $student->created_at->format('d M, Y') }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Last Login:</div>
                                        <div class="col-7">
                                            @if($student->last_login_at)
                                                {{ $student->last_login_at->format('d M, Y h:i A') }}
                                            @else
                                                Never
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Academic Information -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Academic Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Grade:</div>
                                        <div class="col-7">{{ $student->grade ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">School:</div>
                                        <div class="col-7">{{ $student->school ?? 'N/A' }}</div>
                                    </div>
                                </div>

                                <!-- Contact Information -->
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Contact Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Address:</div>
                                        <div class="col-7">{{ $student->address ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">City:</div>
                                        <div class="col-7">{{ $student->city ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">State:</div>
                                        <div class="col-7">{{ $student->state ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Country:</div>
                                        <div class="col-7">{{ $student->country ?? 'N/A' }}</div>
                                    </div>
                                </div>

                                <!-- Parent Information -->
                                @if($student->parent_name)
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2 mb-3">Parent Information</h6>
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Name:</div>
                                        <div class="col-7">{{ $student->parent_name }}</div>
                                    </div>
                                    @if($student->parent_phone)
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Phone:</div>
                                        <div class="col-7">{{ $student->parent_phone }}</div>
                                    </div>
                                    @endif
                                    @if($student->parent_email)
                                    <div class="row mb-2">
                                        <div class="col-5 text-muted">Email:</div>
                                        <div class="col-7">{{ $student->parent_email }}</div>
                                    </div>
                                    @endif
                                </div>
                                @endif

                                <!-- Quick Actions -->
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.students.test-history', $student->id) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-history me-1"></i> Test History
                                    </a>
                                    <a href="{{ route('admin.students.performance-report', $student->id) }}" 
                                       class="btn btn-outline-info">
                                        <i class="fas fa-chart-line me-1"></i> Performance Report
                                    </a>
                                    <button class="btn btn-outline-warning reset-password-btn" 
                                            data-id="{{ $student->id }}">
                                        <i class="fas fa-key me-1"></i> Reset Password
                                    </button>
                                    @if(!is_null($student->deleted_at))
                                        <button class="btn btn-success restore-btn" data-id="{{ $student->id }}">
                                            <i class="fas fa-redo me-1"></i> Restore Student
                                        </button>
                                    @else
                                        <button class="btn btn-danger delete-btn" data-id="{{ $student->id }}">
                                            <i class="fas fa-trash me-1"></i> Move to Trash
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Performance & Activity -->
                    <div class="col-xl-8 col-lg-7">
                        <!-- Performance Overview Card -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Performance Overview</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light border-0">
                                            <div class="card-body text-center">
                                                <h1 class="display-4 text-primary">{{ $student->total_tests_attempted ?? 0 }}</h1>
                                                <p class="text-muted mb-0">Total Tests Attempted</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light border-0">
                                            <div class="card-body text-center">
                                                <h1 class="display-4 text-success">{{ number_format($recentPerformance->avg_score ?? 0, 1) }}%</h1>
                                                <p class="text-muted mb-0">Average Score (30 days)</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Performance Chart -->
                                <div class="mt-4">
                                    <canvas id="performanceChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Test Attempts -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Recent Test Attempts</h5>
                                <a href="{{ route('admin.students.test-history', $student->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    View All <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                @if($recentAttempts->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Test</th>
                                                    <th>Date</th>
                                                    <th>Score</th>
                                                    <th>Status</th>
                                                    <th>Time</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentAttempts as $attempt)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $attempt->testSeries->title ?? 'Test' }}</strong>
                                                        @if($attempt->testSeries->category)
                                                            <div class="small text-muted">
                                                                {{ $attempt->testSeries->category->name ?? '' }}
                                                                @if($attempt->testSeries->subcategory)
                                                                    / {{ $attempt->testSeries->subcategory->name }}
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $attempt->created_at->format('d M, Y') }}</td>
                                                    <td>
                                                        <span class="badge {{ $attempt->percentage >= 60 ? 'bg-success' : ($attempt->percentage >= 40 ? 'bg-warning' : 'bg-danger') }}">
                                                            {{ number_format($attempt->percentage, 1) }}%
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($attempt->is_passed)
                                                            <span class="badge bg-success">Passed</span>
                                                        @else
                                                            <span class="badge bg-danger">Failed</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ floor($attempt->time_spent/60) }}:{{ sprintf('%02d', $attempt->time_spent%60) }}
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.students.test-attempt.show', [$student->id, $attempt->id]) }}" 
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
                                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                        <h5>No Test Attempts Yet</h5>
                                        <p class="text-muted">This student hasn't attempted any tests yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Test Series Performance -->
                        @if($testSeriesPerformance->count() > 0)
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Test Series Performance</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Test Series</th>
                                                <th>Attempts</th>
                                                <th>Avg Score</th>
                                                <th>Best Score</th>
                                                <th>Pass Rate</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($testSeriesPerformance as $performance)
                                            <tr>
                                                <td>{{ $performance->testSeries->title ?? 'Unknown' }}</td>
                                                <td>{{ $performance->attempt_count }}</td>
                                                <td>
                                                    <span class="badge {{ $performance->avg_score >= 60 ? 'bg-success' : ($performance->avg_score >= 40 ? 'bg-warning' : 'bg-danger') }}">
                                                        {{ number_format($performance->avg_score, 1) }}%
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ number_format($performance->best_score, 1) }}%
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $passRate = $performance->attempt_count > 0 
                                                            ? ($performance->passed_count / $performance->attempt_count) * 100 
                                                            : 0;
                                                    @endphp
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar {{ $passRate >= 60 ? 'bg-success' : ($passRate >= 40 ? 'bg-warning' : 'bg-danger') }}" 
                                                             role="progressbar" 
                                                             style="width: {{ $passRate }}%">
                                                            {{ number_format($passRate, 0) }}%
                                                        </div>
                                                    </div>
                                                </td>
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
                    <input type="hidden" id="resetStudentId" name="student_id">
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
.progress {
    border-radius: 10px;
}
.progress-bar {
    border-radius: 10px;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Performance Chart
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($performanceOverTime->pluck('date')) !!},
            datasets: [{
                label: 'Average Score (%)',
                data: {!! json_encode($performanceOverTime->pluck('avg_score')) !!},
                borderColor: '#4e54c8',
                backgroundColor: 'rgba(78, 84, 200, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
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
        const studentId = $(this).data('id');
        $('#resetStudentId').val(studentId);
        $('#resetPasswordModal').modal('show');
    });

    // Reset Password Form Submission
    $('#resetPasswordForm').submit(function(e) {
        e.preventDefault();
        
        const studentId = $('#resetStudentId').val();
        const formData = $(this).serialize();
        
        $.ajax({
            url: '{{ route("admin.students.reset-password", ":id") }}'.replace(':id', studentId),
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

    // Delete Student
    $('.delete-btn').click(function() {
        const studentId = $(this).data('id');
        
        Swal.fire({
            title: 'Move to Trash?',
            text: 'This student will be moved to trash. You can restore them later.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, move to trash',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.students.destroy", ":id") }}'.replace(':id', studentId),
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
                        showToast('error', 'Failed to delete student');
                    }
                });
            }
        });
    });

    // Restore Student
    $('.restore-btn').click(function() {
        const studentId = $(this).data('id');
        
        Swal.fire({
            title: 'Restore Student?',
            text: 'This student will be restored to active status.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, restore'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.students.restore", ":id") }}'.replace(':id', studentId),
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
                        showToast('error', 'Failed to restore student');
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