@extends('admin.layouts.app')

@section('title', 'Teachers Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Teachers Management</h4>
                        
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Total Teachers</h6>
                                                <h3 class="mb-0">{{ $stats['total_teachers'] }}</h3>
                                            </div>
                                            <i class="fas fa-chalkboard-teacher fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Approved</h6>
                                                <h3 class="mb-0">{{ $stats['approved_teachers'] }}</h3>
                                            </div>
                                            <i class="fas fa-user-check fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Pending Approval</h6>
                                                <h3 class="mb-0">{{ $stats['pending_teachers'] }}</h3>
                                            </div>
                                            <i class="fas fa-clock fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Test Series</h6>
                                                <h3 class="mb-0">{{ $stats['total_test_series'] }}</h3>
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
                                                       name="search" placeholder="Name, Email, Specialization...">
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

                                            <!-- Approval Status -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Approval</label>
                                                <select class="form-select form-select-sm" name="approval_status">
                                                    <option value="">All</option>
                                                    <option value="approved">Approved</option>
                                                    <option value="pending">Pending</option>
                                                </select>
                                            </div>

                                            <!-- Qualification -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Qualification</label>
                                                <select class="form-select form-select-sm" name="qualification">
                                                    <option value="">All Qualifications</option>
                                                    @foreach($filtersData['qualifications'] as $qualification)
                                                        <option value="{{ $qualification }}">{{ $qualification }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Specialization -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Specialization</label>
                                                <select class="form-select form-select-sm" name="specialization">
                                                    <option value="">All Specializations</option>
                                                    @foreach($filtersData['specializations'] as $specialization)
                                                        <option value="{{ $specialization }}">{{ $specialization }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Experience Level -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Experience</label>
                                                <select class="form-select form-select-sm" name="experience_level">
                                                    <option value="">All Levels</option>
                                                    @foreach($filtersData['experience_levels'] as $level)
                                                        <option value="{{ $level }}">{{ $level }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Has Test Series -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Has Test Series</label>
                                                <select class="form-select form-select-sm" name="has_test_series">
                                                    <option value="">All</option>
                                                    <option value="yes">With Test Series</option>
                                                    <option value="no">Without Test Series</option>
                                                </select>
                                            </div>

                                            <!-- Gender -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Gender</label>
                                                <select class="form-select form-select-sm" name="gender">
                                                    <option value="">All</option>
                                                    <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                                    <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                                    <option value="other" {{ request('gender') === 'other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                            </div>

                                            <!-- Subcategory -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Subcategory</label>
                                                <select class="form-select form-select-sm" name="subcategory_id">
                                                    <option value="">All Subcategories</option>
                                                    @foreach($filtersData['subcategories'] as $subcategory)
                                                        <option value="{{ $subcategory->id }}" {{ request('subcategory_id') == $subcategory->id ? 'selected' : '' }}>
                                                            {{ $subcategory->name }}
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

                                            <!-- Pincode -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Pincode</label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="pincode" value="{{ request('pincode') }}"
                                                       placeholder="Pincode">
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
                                            <option value="approve">Approve</option>
                                            <option value="disapprove">Disapprove</option>
                                            <option value="activate">Activate</option>
                                            <option value="deactivate">Deactivate</option>
                                            <option value="delete">Move to Trash</option>
                                            <option value="force_delete">Delete Permanently</option>
                                            <option value="restore">Restore</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm" id="applyBulkAction">
                                            <i class="fas fa-check me-1"></i> Apply
                                        </button>
                                        <button class="btn btn-secondary btn-sm" id="clearSelection">
                                            <i class="fas fa-times me-1"></i> Clear
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <!-- Create New Button -->
                                        <a href="{{ route('admin.teachers.create') }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus me-1"></i> Add New Teacher
                                        </a>
                                        <!-- Export Button -->
                                        <button class="btn btn-outline-info btn-sm" id="exportBtn">
                                            <i class="fas fa-file-export me-1"></i> Export
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Teachers Table -->
                        <div id="teachersTableContainer">
                            @include('admin.teachers.table', ['teachers' => $teachers])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Teacher Purchases Modal -->
<div class="modal fade" id="teacherSubscriptionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-box me-2"></i> Teacher Purchases
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="teacherSubscriptionsModalBody" class="py-2">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="resetPasswordBtn">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Send Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="notificationForm">
                <div class="modal-header">
                    <h5 class="modal-title">Send Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="notificationSubject" class="form-label">Subject *</label>
                        <input type="text" class="form-control" id="notificationSubject" name="subject" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="notificationMessage" class="form-label">Message *</label>
                        <textarea class="form-control" id="notificationMessage" name="message" rows="4" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="notificationType" class="form-label">Type *</label>
                        <select class="form-select" id="notificationType" name="type" required>
                            <option value="">Select Type</option>
                            <option value="email">Email</option>
                            <option value="in_app">In-App Notification</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <input type="hidden" id="notificationTeacherId" name="teacher_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="sendNotificationBtn">Send Notification</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Instructor Payments Modal -->
<div class="modal fade" id="instructorPaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Instructor Payments
                    <span class="text-muted fw-normal" id="instructorPaymentsTeacherName"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="instructorPaymentsModalBody" class="py-2">
                    <div class="text-center text-muted">
                        <i class="fas fa-spinner fa-spin me-2"></i> Loading...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
$(document).ready(function() {
    let selectedIds = [];
    let resetPasswordTeacherId = '';
    let notificationTeacherId = '';

    // Initialize flatpickr
    $('.datepicker').flatpickr({
        dateFormat: 'Y-m-d',
    });

    // Load teachers table via AJAX
    function loadTeachers() {
        const formData = $('#filterForm').serialize();
        $('#teachersTableContainer').addClass('loading');
        
        $.ajax({
            url: '{{ route("admin.teachers.index") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#teachersTableContainer').html(response.html);
                    initializeEventHandlers();
                    
                    // Update statistics
                    updateStatistics(response.stats);
                }
            },
            complete: function() {
                $('#teachersTableContainer').removeClass('loading');
            }
        });
    }

    // Update statistics cards
    function updateStatistics(stats) {
        $('#totalTeachers').text(stats.total_teachers);
        $('#approvedTeachers').text(stats.approved_teachers);
        $('#pendingTeachers').text(stats.pending_teachers);
        $('#totalTestSeries').text(stats.total_test_series);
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
                        $('#teachersTableContainer').html(response.html);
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
                text: `Are you sure you want to ${newStatus} this teacher?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.teachers.toggle-status", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTeachers();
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

        // Toggle Approval
        $(document).off('click', '.approval-badge');
        $(document).on('click', '.approval-badge', function() {
            const id = $(this).data('id');
            const currentStatus = $(this).hasClass('bg-success') ? 'approved' : 'pending';
            const newStatus = currentStatus === 'approved' ? 'pending' : 'approved';
            const actionText = currentStatus === 'approved' ? 'disapprove' : 'approve';
            
            Swal.fire({
                title: `${actionText.charAt(0).toUpperCase() + actionText.slice(1)} Teacher?`,
                text: `Are you sure you want to ${actionText} this teacher?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${actionText}`
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.teachers.toggle-approval", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTeachers();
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
                            Swal.fire('Error!', 'Failed to update approval status', 'error');
                        }
                    });
                }
            });
        });

        // Quick Approve
        $(document).off('click', '.quick-approve-btn');
        $(document).on('click', '.quick-approve-btn', function() {
            const id = $(this).data('id');
            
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
                        url: '{{ route("admin.teachers.quick-approve", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTeachers();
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
                            Swal.fire('Error!', 'Failed to approve teacher', 'error');
                        }
                    });
                }
            });
        });

        // Delete Teacher
        $(document).off('click', '.delete-btn');
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            const isForceDelete = $(this).data('force') || false;
            const isTrashed = $(this).closest('tr').hasClass('table-danger');
            
            let title, text, confirmButtonText;
            
            if (isForceDelete) {
                title = 'Permanently Delete Teacher?';
                text = 'This will permanently delete the teacher and all their test series. This action cannot be undone!';
                confirmButtonText = 'Yes, delete permanently';
            } else {
                title = isTrashed ? 'Delete Teacher?' : 'Move to Trash?';
                text = isTrashed 
                    ? 'This will permanently delete the teacher. This action cannot be undone!' 
                    : 'The teacher will be moved to trash. You can restore them later.';
                confirmButtonText = isTrashed ? 'Yes, delete permanently' : 'Move to Trash';
            }
            
            const deleteUrl = isForceDelete 
                ? '{{ route("admin.teachers.force-delete", ":id") }}'.replace(':id', id)
                : '{{ route("admin.teachers.destroy", ":id") }}'.replace(':id', id);
            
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
                                    loadTeachers();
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
                            Swal.fire('Error!', 'Failed to delete teacher', 'error');
                        }
                    });
                }
            });
        });

        // Restore Teacher
        $(document).off('click', '.restore-btn');
        $(document).on('click', '.restore-btn', function() {
            const id = $(this).data('id');
            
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
                        url: '{{ route("admin.teachers.restore", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTeachers();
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
                            Swal.fire('Error!', 'Failed to restore teacher', 'error');
                        }
                    });
                }
            });
        });

        // Reset Password
        $(document).off('click', '.reset-password-btn');
        $(document).on('click', '.reset-password-btn', function() {
            resetPasswordTeacherId = $(this).data('id');
            $('#resetPasswordForm')[0].reset();
            $('#resetPasswordForm .invalid-feedback').text('');
            $('#resetPasswordForm .form-control').removeClass('is-invalid');
            $('#resetPasswordModal').modal('show');
        });

        // Send Notification
        $(document).off('click', '.send-notification-btn');
        $(document).on('click', '.send-notification-btn', function() {
            notificationTeacherId = $(this).data('id');
            $('#notificationForm')[0].reset();
            $('#notificationForm .invalid-feedback').text('');
            $('#notificationForm .form-control').removeClass('is-invalid');
            $('#notificationModal').modal('show');
        });

        // Instructor Payments
        $(document).off('click', '.instructor-payments-btn');
        $(document).on('click', '.instructor-payments-btn', function() {
            const teacherId = $(this).data('id');
            const teacherName = $(this).data('name') ? ' - ' + $(this).data('name') : '';

            $('#instructorPaymentsTeacherName').text(teacherName);
            $('#instructorPaymentsModalBody').html(
                '<div class="text-center text-muted"><i class="fas fa-spinner fa-spin me-2"></i> Loading...</div>'
            );

            $('#instructorPaymentsModal').modal('show');

            const url = '{{ route("admin.teachers.instructor-payments", ":id") }}'.replace(':id', teacherId);
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response && response.success) {
                        $('#instructorPaymentsModalBody').html(response.html);
                    } else {
                        $('#instructorPaymentsModalBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                    }
                },
                error: function() {
                    $('#instructorPaymentsModalBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                }
            });
        });

        // Teacher purchases (subscriptions)
        $(document).off('click', '.teacher-subscriptions-btn');
        $(document).on('click', '.teacher-subscriptions-btn', function () {
            const id = $(this).data('id');
            const name = $(this).data('name') || 'Teacher';

            $('#teacherSubscriptionsModal .modal-title').html('<i class="fas fa-box me-2"></i> Purchases - ' + name);
            $('#teacherSubscriptionsModalBody').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div></div>');
            $('#teacherSubscriptionsModal').modal('show');

            $.ajax({
                url: '{{ route("admin.teachers.subscriptions", ":id") }}'.replace(':id', id),
                type: 'GET',
                success: function (response) {
                    $('#teacherSubscriptionsModalBody').html(response.html || '<div class="alert alert-warning mb-0">No data.</div>');
                },
                error: function () {
                    $('#teacherSubscriptionsModalBody').html('<div class="alert alert-danger mb-0">Unable to load purchases.</div>');
                }
            });
        });
    }

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadTeachers();
    });

    // Reset filters
    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        loadTeachers();
    });

    // Export button
    $('#exportBtn').click(function() {
        const formData = $('#filterForm').serialize();
        window.open('{{ route("admin.teachers.export") }}?' + formData, '_blank');
    });

    // Reset Password Form
    $('#resetPasswordForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const url = '{{ route("admin.teachers.reset-password", ":id") }}'.replace(':id', resetPasswordTeacherId);
        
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

    // Send Notification Form
    $('#notificationForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const url = '{{ route("admin.teachers.send-notification", ":id") }}'.replace(':id', notificationTeacherId);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#notificationModal').modal('hide');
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
                    Swal.fire('Error!', 'Failed to send notification', 'error');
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
            case 'approve':
                title = 'Approve Teachers?';
                text = `${selectedIds.length} teacher(s) will be approved.`;
                confirmButtonText = 'Approve';
                break;
            case 'disapprove':
                title = 'Disapprove Teachers?';
                text = `${selectedIds.length} teacher(s) will be disapproved.`;
                confirmButtonText = 'Disapprove';
                break;
            case 'delete':
                title = 'Move to Trash?';
                text = `${selectedIds.length} teacher(s) will be moved to trash.`;
                confirmButtonText = 'Move to Trash';
                break;
            case 'force_delete':
                title = 'Permanently Delete?';
                text = `${selectedIds.length} teacher(s) will be permanently deleted. This action cannot be undone!`;
                confirmButtonText = 'Delete Permanently';
                break;
            case 'restore':
                title = 'Restore Teachers?';
                text = `${selectedIds.length} teacher(s) will be restored.`;
                confirmButtonText = 'Restore';
                break;
            case 'activate':
                title = 'Activate Teachers?';
                text = `${selectedIds.length} teacher(s) will be activated.`;
                confirmButtonText = 'Activate';
                break;
            case 'deactivate':
                title = 'Deactivate Teachers?';
                text = `${selectedIds.length} teacher(s) will be deactivated.`;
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
                    url: '{{ route("admin.teachers.bulk-action") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        action: action
                    },
                    success: function(response) {
                        if (response.success) {
                            loadTeachers();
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