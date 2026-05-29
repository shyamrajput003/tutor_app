@extends('admin.layouts.app')

@section('title', 'Students Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Students Management</h4>
                        
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Total Students</h6>
                                                <h3 class="mb-0">{{ $stats['total_students'] }}</h3>
                                            </div>
                                            <i class="fas fa-users fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Active Students</h6>
                                                <h3 class="mb-0">{{ $stats['active_students'] }}</h3>
                                            </div>
                                            <i class="fas fa-user-check fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">With Tests</h6>
                                                <h3 class="mb-0">{{ $stats['students_with_tests'] }}</h3>
                                            </div>
                                            <i class="fas fa-clipboard-check fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Total Tests</h6>
                                                <h3 class="mb-0">{{ $stats['total_test_attempts'] }}</h3>
                                            </div>
                                            <i class="fas fa-file-alt fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filters Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card shadow-sm border-light">
                                    <div class="card-body py-3">
                                        <form id="filterForm" class="row g-3 align-items-end">
                                            <!-- Search -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Search</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="search" placeholder="Name, Email, Phone...">
                                            </div>

                                            <!-- Status -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Status</label>
                                                <select class="form-select form-select-sm" name="status">
                                                    <option value="">All Status</option>
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>

                                            <!-- Class -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Class</label>
                                                <select class="form-select form-select-sm" name="grade">
                                                    <option value="">All Classes</option>
                                                    @foreach($filtersData['grades'] as $grade)
                                                        <option value="{{ $grade }}" {{ request('grade') == $grade ? 'selected' : '' }}>
                                                            {{ $grade }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Locality -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Locality</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="locality" value="{{ request('locality') }}"
                                                       placeholder="Area / address">
                                            </div>

                                            <!-- City -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">City</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="city" value="{{ request('city') }}"
                                                       placeholder="Enter city">
                                            </div>

                                            <!-- Pincode -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Pincode</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="pincode" value="{{ request('pincode') }}"
                                                       placeholder="Pincode">
                                            </div>

                                            <!-- Has Tests -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Has Tests</label>
                                                <select class="form-select form-select-sm" name="has_tests">
                                                    <option value="">All</option>
                                                    <option value="yes">With Tests</option>
                                                    <option value="no">Without Tests</option>
                                                </select>
                                            </div>

                                            <!-- Date From -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Joined From</label>
                                                <input type="date" class="form-control form-control-sm datepicker" 
                                                       name="date_from" placeholder="Start Date">
                                            </div>

                                            <!-- Date To -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Joined To</label>
                                                <input type="date" class="form-control form-control-sm datepicker" 
                                                       name="date_to" placeholder="End Date">
                                            </div>

                                            <!-- Show Deleted -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Show Deleted</label>
                                                <select class="form-select form-select-sm" name="trashed">
                                                    <option value="">Without Trashed</option>
                                                    <option value="with">With Trashed</option>
                                                    <option value="only">Only Trashed</option>
                                                </select>
                                            </div>

                                            <!-- Filter Buttons -->
                                            <div class="col-xl-2 col-lg-3 col-md-4 d-flex gap-2">
                                                <div class="d-grid w-50">
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-filter me-1"></i> Filter
                                                    </button>
                                                </div>
                                                <div class="d-grid w-50">
                                                    <button type="button" id="resetFilters" class="btn btn-secondary btn-sm">
                                                        <i class="fas fa-redo me-1"></i> Reset
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bulk Actions & Export -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="bulk-actions d-flex align-items-center gap-2" style="display: none !important;">
                                        <select class="form-control form-control-sm d-inline-block w-auto" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="delete">Move to Trash</option>
                                            <option value="force_delete">Delete Permanently</option>
                                            <option value="restore">Restore</option>
                                            <option value="activate">Activate</option>
                                            <option value="deactivate">Deactivate</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm" id="applyBulkAction">
                                            <i class="fas fa-check me-1"></i> Apply
                                        </button>
                                        <button class="btn btn-secondary btn-sm" id="clearSelection">
                                            <i class="fas fa-times me-1"></i> Clear
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <!-- Export Button -->
                                        <button class="btn btn-outline-info btn-sm" id="exportBtn">
                                            <i class="fas fa-file-export me-1"></i> Export
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Students Table -->
                        <div id="studentsTableContainer">
                            @include('admin.students.table', ['students' => $students])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Student Purchases Modal -->
<div class="modal fade" id="studentSubscriptionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-box me-2"></i> Student Purchases
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="studentSubscriptionsModalBody" class="py-2">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this student?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="resetPasswordForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password *</label>
                        <input type="password" class="form-control" id="password" name="password" required>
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="resetPasswordBtn">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
$(document).ready(function() {
    let selectedIds = [];
    let deleteUrl = '';
    let resetPasswordStudentId = '';

    // Initialize flatpickr
    $('.datepicker').flatpickr({
        dateFormat: 'Y-m-d',
    });

    // Load students table via AJAX
    function loadStudents() {
        const formData = $('#filterForm').serialize();
        $('#studentsTableContainer').addClass('loading');
        
        $.ajax({
            url: '{{ route("admin.students.index") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#studentsTableContainer').html(response.html);
                    initializeEventHandlers();
                    
                    // Update statistics
                    updateStatistics(response.stats);
                }
            },
            complete: function() {
                $('#studentsTableContainer').removeClass('loading');
            }
        });
    }

    // Update statistics cards
    function updateStatistics(stats) {
        $('#totalStudents').text(stats.total_students);
        $('#activeStudents').text(stats.active_students);
        $('#studentsWithTests').text(stats.students_with_tests);
        $('#totalTestAttempts').text(stats.total_test_attempts);
    }

    // Initialize event handlers
    function initializeEventHandlers() {
        // Pagination links
        $(document).off('click', '.pagination a');
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#studentsTableContainer').html(response.html);
                        initializeEventHandlers();
                    }
                }
            });
        });

        // Select all checkbox
        $(document).off('change', '#selectAll');
        $(document).on('change', '#selectAll', function() {
            const isChecked = $(this).is(':checked');
            $('.select-checkbox').prop('checked', isChecked);
            selectedIds = isChecked ? $('.select-checkbox').map(function() {
                return $(this).val();
            }).get() : [];
            updateBulkActions();
        });

        // Individual checkboxes
        $(document).off('change', '.select-checkbox');
        $(document).on('change', '.select-checkbox', function() {
            const id = $(this).val();
            if ($(this).is(':checked')) {
                if (!selectedIds.includes(id)) selectedIds.push(id);
            } else {
                selectedIds = selectedIds.filter(item => item !== id);
                $('#selectAll').prop('checked', false);
            }
            updateBulkActions();
        });

        // Toggle Status
        $(document).off('click', '.status-badge');
        $(document).on('click', '.status-badge', function() {
            const id = $(this).data('id');
            const currentStatus = $(this).text().trim().toLowerCase();
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            
            Swal.fire({
                title: 'Change Status?',
                text: `Are you sure you want to ${newStatus} this student?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.students.toggle-status", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadStudents();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to update status', 'error');
                        }
                    });
                }
            });
        });

        // Delete Student
        $(document).off('click', '.delete-btn');
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            const isForceDelete = $(this).data('force') || false;
            const isTrashed = $(this).closest('tr').hasClass('table-danger');
            
            let title, text, confirmButtonText;
            
            if (isForceDelete) {
                title = 'Permanently Delete Student?';
                text = 'This will permanently delete the student and all their test records. This action cannot be undone!';
                confirmButtonText = 'Yes, delete permanently';
            } else {
                title = isTrashed ? 'Delete Student?' : 'Move to Trash?';
                text = isTrashed 
                    ? 'This will permanently delete the student. This action cannot be undone!' 
                    : 'The student will be moved to trash. You can restore them later.';
                confirmButtonText = isTrashed ? 'Yes, delete permanently' : 'Move to Trash';
            }
            
            deleteUrl = isForceDelete 
                ? '{{ route("admin.students.force-delete", ":id") }}'.replace(':id', id)
                : '{{ route("admin.students.destroy", ":id") }}'.replace(':id', id);
            
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    loadStudents();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success!',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                }
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to delete student', 'error');
                        }
                    });
                }
            });
        });

        // Restore Student
        $(document).off('click', '.restore-btn');
        $(document).on('click', '.restore-btn', function() {
            const id = $(this).data('id');
            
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
                        url: '{{ route("admin.students.restore", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadStudents();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to restore student', 'error');
                        }
                    });
                }
            });
        });

        // Reset Password
        $(document).off('click', '.reset-password-btn');
        $(document).on('click', '.reset-password-btn', function() {
            resetPasswordStudentId = $(this).data('id');
            $('#resetPasswordForm')[0].reset();
            $('#resetPasswordForm .invalid-feedback').text('');
            $('#resetPasswordForm .form-control').removeClass('is-invalid');
            $('#resetPasswordModal').modal('show');
        });

        // Send Notification
        $(document).off('click', '.send-notification-btn');
        $(document).on('click', '.send-notification-btn', function() {
            const id = $(this).data('id');
            $('#notificationStudentId').val(id);
            $('#notificationModal').modal('show');
        });
    }

    // Purchases modal handler (delegated)
    $(document).off('click', '.student-subscriptions-btn');
    $(document).on('click', '.student-subscriptions-btn', function () {
        const id = $(this).data('id');
        const name = $(this).data('name') || 'Student';

        $('#studentSubscriptionsModal .modal-title').html('<i class="fas fa-box me-2"></i> Purchases - ' + name);
        $('#studentSubscriptionsModalBody').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div></div>');
        $('#studentSubscriptionsModal').modal('show');

        $.ajax({
            url: '{{ route("admin.students.subscriptions", ":id") }}'.replace(':id', id),
            type: 'GET',
            success: function (response) {
                $('#studentSubscriptionsModalBody').html(response.html || '<div class="alert alert-warning mb-0">No data.</div>');
            },
            error: function () {
                $('#studentSubscriptionsModalBody').html('<div class="alert alert-danger mb-0">Unable to load purchases.</div>');
            }
        });
    });

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadStudents();
    });

    // Reset filters
    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        loadStudents();
    });

    // Export button
    $('#exportBtn').click(function() {
        const formData = $('#filterForm').serialize();
        window.open('{{ route("admin.students.export") }}?' + formData, '_blank');
    });

    // Reset Password Form
    $('#resetPasswordForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const url = '{{ route("admin.students.reset-password", ":id") }}'.replace(':id', resetPasswordStudentId);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#resetPasswordModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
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
                    Swal.fire('Error!', 'Failed to reset password', 'error');
                }
            }
        });
    });

    // Bulk Actions
    function updateBulkActions() {
        const $bulkActions = $('.bulk-actions');
        const hasSelection = selectedIds.length > 0;
        
        $bulkActions.toggle(hasSelection);
        
        if (hasSelection) {
            $('#selectedCount').text(selectedIds.length);
        }
    }

    $('#clearSelection').click(function() {
        selectedIds = [];
        $('.select-checkbox, #selectAll').prop('checked', false);
        updateBulkActions();
    });

    $('#applyBulkAction').click(function() {
        const action = $('#bulkAction').val();
        if (!action || selectedIds.length === 0) {
            Swal.fire('Warning!', 'Please select action and items', 'warning');
            return;
        }

        let title, text, confirmButtonText;
        
        switch(action) {
            case 'delete':
                title = 'Move to Trash?';
                text = `${selectedIds.length} student(s) will be moved to trash.`;
                confirmButtonText = 'Move to Trash';
                break;
            case 'force_delete':
                title = 'Permanently Delete?';
                text = `${selectedIds.length} student(s) will be permanently deleted. This action cannot be undone!`;
                confirmButtonText = 'Delete Permanently';
                break;
            case 'restore':
                title = 'Restore Students?';
                text = `${selectedIds.length} student(s) will be restored.`;
                confirmButtonText = 'Restore';
                break;
            case 'activate':
                title = 'Activate Students?';
                text = `${selectedIds.length} student(s) will be activated.`;
                confirmButtonText = 'Activate';
                break;
            case 'deactivate':
                title = 'Deactivate Students?';
                text = `${selectedIds.length} student(s) will be deactivated.`;
                confirmButtonText = 'Deactivate';
                break;
        }

        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: confirmButtonText
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.students.bulk-action") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        action: action
                    },
                    success: function(response) {
                        if (response.success) {
                            loadStudents();
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            selectedIds = [];
                            updateBulkActions();
                            $('#bulkAction').val('');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to perform bulk action', 'error');
                    }
                });
            }
        });
    });

    // Initialize
    initializeEventHandlers();
});
</script>
@endsection