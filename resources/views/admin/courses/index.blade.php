@extends('admin.layouts.app')

@section('title', 'Course Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Course Management</h4>
                        
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Total Courses</h6>
                                                <h3 class="mb-0">{{ $stats['total_courses'] ?? $courses->total() }}</h3>
                                            </div>
                                            <i class="fas fa-book fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Active</h6>
                                                <h3 class="mb-0">{{ $stats['active_courses'] ?? $courses->where('status', true)->count() }}</h3>
                                            </div>
                                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Free Courses</h6>
                                                <h3 class="mb-0">{{ $stats['free_courses'] ?? $courses->where('is_free', true)->count() }}</h3>
                                            </div>
                                            <i class="fas fa-gift fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Total Enrollments</h6>
                                                <h3 class="mb-0">{{ number_format($stats['total_enrollments'] ?? $courses->sum('total_students')) }}</h3>
                                            </div>
                                            <i class="fas fa-users fa-2x opacity-75"></i>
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
                                                       name="search" placeholder="Title, Description...">
                                            </div>

                                            <!-- Category -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Category</label>
                                                <select class="form-select form-select-sm" name="category_id">
                                                    <option value="">All Categories</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Instructor -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Instructor</label>
                                                <select class="form-select form-select-sm" name="teacher_id">
                                                    <option value="">All Instructors</option>
                                                    @foreach($instructors as $instructor)
                                                        <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                                                    @endforeach
                                                </select>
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

                                            <!-- Type -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Type</label>
                                                <select class="form-select form-select-sm" name="type">
                                                    <option value="">All Types</option>
                                                    <option value="free">Free</option>
                                                    <option value="paid">Paid</option>
                                                </select>
                                            </div>

                                            <!-- Featured -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Featured</label>
                                                <select class="form-select form-select-sm" name="featured">
                                                    <option value="">All</option>
                                                    <option value="yes">Featured Only</option>
                                                    <option value="no">Non-Featured</option>
                                                </select>
                                            </div>

                                            <!-- Level -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Level</label>
                                                <select class="form-select form-select-sm" name="level">
                                                    <option value="">All Levels</option>
                                                    <option value="beginner">Beginner</option>
                                                    <option value="intermediate">Intermediate</option>
                                                    <option value="advanced">Advanced</option>
                                                    <option value="expert">Expert</option>
                                                </select>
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

                        <!-- Bulk Actions & Add New -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="bulk-actions d-flex align-items-center gap-2" style="display: none !important;">
                                        <select class="form-control form-control-sm d-inline-block w-auto" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="activate">Activate</option>
                                            <option value="deactivate">Deactivate</option>
                                            <option value="feature">Mark as Featured</option>
                                            <option value="unfeature">Remove Featured</option>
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
                                        <a href="{{ route('admin.courses.create') }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus me-1"></i> Add New Course
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Courses Table Container -->
                        <div id="coursesTableContainer">
                            @include('admin.courses.table', ['courses' => $courses])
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
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="deleteMessage">Are you sure you want to delete this course?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Payments Modal -->
<div class="modal fade" id="coursePaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Course Payments
                    <span class="text-muted fw-normal" id="coursePaymentsTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="coursePaymentsBody" class="py-2">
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

<script>
$(document).ready(function() {
    let selectedIds = [];
    let deleteCourseId = null;

    function loadCourses() {
        const formData = $('#filterForm').serialize();
        $('#coursesTableContainer').addClass('loading');
        
        $.ajax({
            url: '{{ route("admin.courses.index") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#coursesTableContainer').html(response.html);
                    initializeEventHandlers();
                    updateStatistics(response.stats);
                } else {
                    $('#coursesTableContainer').html(response);
                    initializeEventHandlers();
                }
            },
            complete: function() {
                $('#coursesTableContainer').removeClass('loading');
            }
        });
    }

    function updateStatistics(stats) {
        if(stats) {
            $('.card.bg-primary h3.mb-0').text(stats.total_courses);
            $('.card.bg-success h3.mb-0').text(stats.active_courses);
            $('.card.bg-warning h3.mb-0').text(stats.free_courses);
            $('.card.bg-info h3.mb-0').text(stats.total_enrollments.toLocaleString());
        }
    }

    function initializeEventHandlers() {
        $(document).off('click', '.pagination a');
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#coursesTableContainer').html(response.html);
                        initializeEventHandlers();
                    } else {
                        $('#coursesTableContainer').html(response);
                        initializeEventHandlers();
                    }
                }
            });
        });

        $(document).off('change', '#selectAll');
        $(document).on('change', '#selectAll', function() {
            const isChecked = $(this).is(':checked');
            $('.select-checkbox').prop('checked', isChecked);
            selectedIds = isChecked ? $('.select-checkbox').map(function() {
                return $(this).val();
            }).get() : [];
            updateBulkActions();
        });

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

        $(document).off('click', '.status-badge');
        $(document).on('click', '.status-badge', function() {
            const id = $(this).data('id');
            const currentStatus = $(this).text().trim().toLowerCase();
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            
            Swal.fire({
                title: 'Change Status?',
                text: `Are you sure you want to ${newStatus} this course?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.courses.toggle-status", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                loadCourses();
                                Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false });
                            }
                        },
                        error: function() { Swal.fire('Error!', 'Failed to update status', 'error'); }
                    });
                }
            });
        });

        $(document).off('click', '.toggle-featured');
        $(document).on('click', '.toggle-featured', function() {
            const id = $(this).data('id');
            const isFeatured = $(this).hasClass('bg-warning');
            
            Swal.fire({
                title: isFeatured ? 'Remove Featured?' : 'Mark as Featured?',
                text: isFeatured ? 'This course will no longer be featured.' : 'This course will be highlighted as featured.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.courses.toggle-featured", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                loadCourses();
                                Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false });
                            }
                        },
                        error: function() { Swal.fire('Error!', 'Failed to update featured status', 'error'); }
                    });
                }
            });
        });

        // Payments modal
        $(document).off('click', '.course-payments-btn');
        $(document).on('click', '.course-payments-btn', function() {
            const courseId = $(this).data('id');
            const title = $(this).data('title') ? ' - ' + $(this).data('title') : '';
            $('#coursePaymentsTitle').text(title);
            $('#coursePaymentsBody').html('<div class="text-center text-muted"><i class="fas fa-spinner fa-spin me-2"></i> Loading...</div>');
            $('#coursePaymentsModal').modal('show');

            const url = '{{ route("admin.courses.payments", ":id") }}'.replace(':id', courseId);
            $.ajax({
                url: url,
                type: 'GET',
                success: function(resp) {
                    if (resp && resp.success) {
                        $('#coursePaymentsBody').html(resp.html);
                    } else {
                        $('#coursePaymentsBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                    }
                },
                error: function() {
                    $('#coursePaymentsBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                }
            });
        });

        $(document).off('click', '.delete-btn');
        $(document).on('click', '.delete-btn', function() {
            deleteCourseId = $(this).data('id');
            const isForceDelete = $(this).data('force') || false;
            const isTrashed = $(this).closest('tr').hasClass('table-danger');
            
            if (isForceDelete) {
                $('#deleteMessage').text('This will permanently delete the course. This action cannot be undone!');
            } else if (isTrashed) {
                $('#deleteMessage').text('This will permanently delete the course. This action cannot be undone!');
            } else {
                $('#deleteMessage').text('The course will be moved to trash. You can restore it later.');
            }
            $('#deleteModal').modal('show');
        });

        $(document).off('click', '.restore-btn');
        $(document).on('click', '.restore-btn', function() {
            const id = $(this).data('id');
            
            Swal.fire({
                title: 'Restore Course?',
                text: 'This course will be restored to active status.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, restore'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.courses.restore", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                loadCourses();
                                Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false });
                            }
                        },
                        error: function() { Swal.fire('Error!', 'Failed to restore course', 'error'); }
                    });
                }
            });
        });
    }

    function updateBulkActions() {
        const $bulkActions = $('.bulk-actions');
        const hasSelection = selectedIds.length > 0;
        $bulkActions.toggle(hasSelection);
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

        Swal.fire({
            title: 'Confirm Action',
            text: `Are you sure you want to perform "${action}" on ${selectedIds.length} course(s)?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, proceed!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.courses.bulk-action") }}',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}', ids: selectedIds, action: action },
                    success: function(response) {
                        if (response.success) {
                            loadCourses();
                            Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 2000, showConfirmButton: false });
                            selectedIds = [];
                            updateBulkActions();
                            $('#bulkAction').val('');
                        }
                    },
                    error: function() { Swal.fire('Error!', 'Failed to perform bulk action', 'error'); }
                });
            }
        });
    });

    $('#confirmDeleteBtn').click(function() {
        if (!deleteCourseId) return;
        $('#deleteModal').modal('hide');
        
        $.ajax({
            url: '{{ route("admin.courses.destroy", ":id") }}'.replace(':deleteCourseId', deleteCourseId),
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    loadCourses();
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false });
                }
            },
            error: function() { Swal.fire('Error!', 'Failed to delete course', 'error'); }
        });
    });

    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadCourses();
    });

    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        loadCourses();
    });

    initializeEventHandlers();
});
</script>
@endsection