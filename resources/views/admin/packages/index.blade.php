@extends('admin.layouts.app')

@section('title', 'Package Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Package Management</h4>
                        
                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card shadow-sm border-light">
                                    <div class="card-body py-3">
                                        <form id="filterForm" class="row g-3 align-items-end">
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Search</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="search" placeholder="Search packages...">
                                            </div>

                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Package Type</label>
                                                <select class="form-select form-select-sm" name="package_type">
                                                    <option value="">All Types</option>
                                                    <option value="test_series">Test Series</option>
                                                    <option value="course">Course</option>
                                                    <option value="bundle">Bundle</option>
                                                </select>
                                            </div>

                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Billing Type</label>
                                                <select class="form-select form-select-sm" name="billing_type">
                                                    <option value="">All</option>
                                                    <option value="one_time">One Time</option>
                                                    <option value="recurring">Recurring</option>
                                                </select>
                                            </div>

                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Billing Cycle</label>
                                                <select class="form-select form-select-sm" name="billing_cycle">
                                                    <option value="">All</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="yearly">Yearly</option>
                                                    <option value="one_time">One Time</option>
                                                </select>
                                            </div>

                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Status</label>
                                                <select class="form-select form-select-sm" name="status">
                                                    <option value="">All</option>
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>

                                            <div class="col-xl-2 col-lg-3 col-md-4 d-flex gap-2">
                                                <div class="d-grid w-50">
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-filter me-1"></i>
                                                    </button>
                                                </div>
                                                <div class="d-grid w-50">
                                                    <button type="button" id="resetFilters" class="btn btn-secondary btn-sm">
                                                        <i class="fas fa-redo me-1"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bulk Actions & Add Button -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="bulk-actions d-flex align-items-center gap-2" style="display: none !important;">
                                        <select class="form-control form-control-sm d-inline-block w-auto" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="delete">Delete</option>
                                            <option value="activate">Activate</option>
                                            <option value="inactivate">Inactivate</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm" id="applyBulkAction">
                                            <i class="fas fa-check me-1"></i> Apply
                                        </button>
                                        <button class="btn btn-secondary btn-sm" id="clearSelection">
                                            <i class="fas fa-times me-1"></i> Clear
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.packages.create') }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus me-1"></i> Add New Package
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Packages Table -->
                        <div id="packagesTableContainer">
                            @include('admin.packages.table', ['packages' => $packages])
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
                Are you sure you want to delete this package?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let selectedIds = [];
    let deleteUrl = '';

    // Load packages via AJAX
    function loadPackages() {
        const formData = $('#filterForm').serialize();
        $.ajax({
            url: '{{ route("admin.packages.index") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                $('#packagesTableContainer').html(response.html);
                initializeEventHandlers();
            }
        });
    }

    // Initialize event handlers
    function initializeEventHandlers() {
        // Pagination
        $(document).off('click', '.pagination a');
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            $.ajax({
                url: url,
                type: 'GET',
                data: $('#filterForm').serialize(),
                success: function(response) {
                    $('#packagesTableContainer').html(response.html);
                    initializeEventHandlers();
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
            Swal.fire({
                title: 'Change Status?',
                text: 'Are you sure you want to change the status?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.packages.toggle-status", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadPackages();
                                Swal.fire('Success!', response.message, 'success');
                            }
                        }
                    });
                }
            });
        });

        // Delete Package
        $(document).off('click', '.delete-btn');
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            deleteUrl = '{{ route("admin.packages.destroy", ":id") }}'.replace(':id', id);
            $('#deleteModal').modal('show');
        });
    }

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadPackages();
    });

    // Reset filters
    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        loadPackages();
    });

    // Update bulk actions visibility
    function updateBulkActions() {
        $('.bulk-actions').toggle(selectedIds.length > 0);
    }

    $('#clearSelection').click(function() {
        selectedIds = [];
        $('.select-checkbox, #selectAll').prop('checked', false);
        updateBulkActions();
    });

    // Apply bulk action
    $('#applyBulkAction').click(function() {
        const action = $('#bulkAction').val();
        if (!action || selectedIds.length === 0) {
            Swal.fire('Warning!', 'Please select action and items', 'warning');
            return;
        }

        Swal.fire({
            title: 'Confirm Bulk Action',
            text: `Perform ${action} on ${selectedIds.length} item(s)?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.packages.bulk-action") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        action: action
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success');
                            loadPackages();
                            selectedIds = [];
                            updateBulkActions();
                            $('#bulkAction').val('');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', xhr.responseJSON.message || 'Something went wrong', 'error');
                    }
                });
            }
        });
    });

    // Confirm delete
    $('#confirmDeleteBtn').click(function() {
        $.ajax({
            url: deleteUrl,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire('Success!', response.message, 'success');
                    $('#deleteModal').modal('hide');
                    loadPackages();
                    selectedIds = [];
                    updateBulkActions();
                }
            },
            error: function(xhr) {
                Swal.fire('Error!', xhr.responseJSON.message || 'Failed to delete', 'error');
            }
        });
    });

    // Initialize
    initializeEventHandlers();
});
</script>
@endsection