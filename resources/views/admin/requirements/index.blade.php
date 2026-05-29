@extends('admin.layouts.app')

@section('title', 'Requirements Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Requirements Management</h4>
                        
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-2 col-md-4 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Total</h6>
                                                <h3 class="mb-0">{{ $stats['total'] }}</h3>
                                            </div>
                                            <i class="fas fa-clipboard-list fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Pending</h6>
                                                <h3 class="mb-0">{{ $stats['pending'] }}</h3>
                                            </div>
                                            <i class="fas fa-clock fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Approved</h6>
                                                <h3 class="mb-0">{{ $stats['approved'] }}</h3>
                                            </div>
                                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Rejected</h6>
                                                <h3 class="mb-0">{{ $stats['rejected'] }}</h3>
                                            </div>
                                            <i class="fas fa-times-circle fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Online</h6>
                                                <h3 class="mb-0">{{ $stats['online'] }}</h3>
                                            </div>
                                            <i class="fas fa-video fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-3">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Offline</h6>
                                                <h3 class="mb-0">{{ $stats['offline'] }}</h3>
                                            </div>
                                            <i class="fas fa-map-marker-alt fa-2x opacity-75"></i>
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
                                                <label class="form-label fw-medium">Search</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="search" placeholder="Name, Email, Phone...">
                                            </div>

                                            <!-- Status -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">Status</label>
                                                <select class="form-select form-select-sm" name="status">
                                                    <option value="">All Status</option>
                                                    <option value="pending">Pending</option>
                                                    <option value="approved">Approved</option>
                                                    <option value="rejected">Rejected</option>
                                                </select>
                                            </div>

                                            <!-- Mode -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">Mode</label>
                                                <select class="form-select form-select-sm" name="mode">
                                                    <option value="">All Modes</option>
                                                    <option value="online">Online</option>
                                                    <option value="offline">Offline</option>
                                                </select>
                                            </div>

                                            <!-- City -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">City</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="city" placeholder="Enter city">
                                            </div>

                                            <!-- Featured -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">Featured</label>
                                                <select class="form-select form-select-sm" name="featured">
                                                    <option value="">All</option>
                                                    <option value="1">Featured</option>
                                                    <option value="0">Not Featured</option>
                                                </select>
                                            </div>

                                            <!-- Date From -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">From Date</label>
                                                <input type="date" class="form-control form-control-sm" 
                                                       name="date_from">
                                            </div>

                                            <!-- Date To -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">To Date</label>
                                                <input type="date" class="form-control form-control-sm" 
                                                       name="date_to">
                                            </div>

                                            <!-- Show Deleted -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium">Show Deleted</label>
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
                                            <option value="reject">Reject</option>
                                            <option value="featured">Mark Featured</option>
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
                                        <button class="btn btn-outline-info btn-sm" id="exportBtn">
                                            <i class="fas fa-file-export me-1"></i> Export
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Requirements Table -->
                        <div id="requirementsTableContainer">
                            @include('admin.requirements.table', ['requirements' => $requirements])
                        </div>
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
                    <input type="hidden" id="rejectRequirementId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Requirement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payments Modal -->
<div class="modal fade" id="requirementPaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Requirement Payments
                    <span class="text-muted fw-normal" id="requirementPaymentsTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="requirementPaymentsBody" class="py-2">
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
    let rejectRequirementId = null;

    // Initialize datepickers
    flatpickr('.datepicker', { dateFormat: 'Y-m-d' });

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadRequirements();
    });

    // Reset filters
    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        loadRequirements();
    });

    // Load requirements via AJAX
    function loadRequirements() {
        const formData = $('#filterForm').serialize();
        $('#requirementsTableContainer').addClass('loading').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i></div>');
        
        $.ajax({
            url: '{{ route("admin.requirements.index") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#requirementsTableContainer').html(response.html).removeClass('loading');
                    initializeEventHandlers();
                }
            },
            error: function() {
                $('#requirementsTableContainer').removeClass('loading').html('<div class="alert alert-danger">Failed to load requirements</div>');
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
                    if (response.success) {
                        $('#requirementsTableContainer').html(response.html);
                        initializeEventHandlers();
                    }
                }
            });
        });

        // Select all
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

        // Approve button
        $(document).off('click', '.approve-btn');
        $(document).on('click', '.approve-btn', function() {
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
                                loadRequirements();
                                Swal.fire('Approved!', response.message, 'success');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to approve requirement', 'error');
                        }
                    });
                }
            });
        });

        // Reject button
        $(document).off('click', '.reject-btn');
        $(document).on('click', '.reject-btn', function() {
            rejectRequirementId = $(this).data('id');
            $('#rejectRequirementId').val(rejectRequirementId);
            $('#rejectForm')[0].reset();
            $('#rejectModal').modal('show');
        });

        // Payments modal
        $(document).off('click', '.requirement-payments-btn');
        $(document).on('click', '.requirement-payments-btn', function() {
            const requirementId = $(this).data('id');
            const title = $(this).data('title') ? ' - ' + $(this).data('title') : '';
            $('#requirementPaymentsTitle').text(title);
            $('#requirementPaymentsBody').html('<div class="text-center text-muted"><i class="fas fa-spinner fa-spin me-2"></i> Loading...</div>');
            $('#requirementPaymentsModal').modal('show');

            const url = '{{ route("admin.requirements.payments-modal", ":id") }}'.replace(':id', requirementId);
            $.ajax({
                url: url,
                type: 'GET',
                success: function(resp) {
                    if (resp && resp.success) {
                        $('#requirementPaymentsBody').html(resp.html);
                    } else {
                        $('#requirementPaymentsBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                    }
                },
                error: function() {
                    $('#requirementPaymentsBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                }
            });
        });

        // Reject form submission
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
                        loadRequirements();
                        Swal.fire('Rejected!', response.message, 'success');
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

        // Toggle featured
        $(document).off('click', '.featured-toggle');
        $(document).on('click', '.featured-toggle', function() {
            const id = $(this).data('id');
            const currentState = $(this).hasClass('bg-warning');
            
            Swal.fire({
                title: currentState ? 'Remove Featured?' : 'Mark as Featured?',
                text: currentState ? 'This requirement will no longer be featured.' : 'This requirement will be highlighted on the website.',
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
                                loadRequirements();
                                Swal.fire('Updated!', response.message, 'success');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to update featured status', 'error');
                        }
                    });
                }
            });
        });

        // Delete button
        $(document).off('click', '.delete-btn');
        $(document).on('click', '.delete-btn', function() {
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
                        type: isForceDelete ? 'DELETE' : 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    loadRequirements();
                                    Swal.fire('Success!', response.message, 'success');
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

        // Restore button
        $(document).off('click', '.restore-btn');
        $(document).on('click', '.restore-btn', function() {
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
                                loadRequirements();
                                Swal.fire('Restored!', response.message, 'success');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to restore requirement', 'error');
                        }
                    });
                }
            });
        });
    }

    // Update bulk actions visibility
    function updateBulkActions() {
        const $bulkActions = $('.bulk-actions');
        const hasSelection = selectedIds.length > 0;
        
        $bulkActions.toggle(hasSelection);
        
        if (hasSelection) {
            $('#selectedCount').text(selectedIds.length);
        }
    }

    // Clear selection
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

        let title, text;
        
        switch(action) {
            case 'approve':
                title = 'Approve Requirements?';
                text = `${selectedIds.length} requirement(s) will be approved.`;
                break;
            case 'reject':
                title = 'Reject Requirements?';
                text = `${selectedIds.length} requirement(s) will be rejected.`;
                break;
            case 'featured':
                title = 'Mark as Featured?';
                text = `${selectedIds.length} requirement(s) will be marked as featured.`;
                break;
            case 'delete':
                title = 'Move to Trash?';
                text = `${selectedIds.length} requirement(s) will be moved to trash.`;
                break;
            case 'force_delete':
                title = 'Permanently Delete?';
                text = `${selectedIds.length} requirement(s) will be permanently deleted.`;
                break;
            case 'restore':
                title = 'Restore Requirements?';
                text = `${selectedIds.length} requirement(s) will be restored.`;
                break;
        }

        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Confirm'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.requirements.bulk-action") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        action: action
                    },
                    success: function(response) {
                        if (response.success) {
                            loadRequirements();
                            Swal.fire('Success!', response.message, 'success');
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

    // Export button
    $('#exportBtn').click(function() {
        const formData = $('#filterForm').serialize();
        
        // Create a temporary form to submit POST request
        const form = $('<form>', {
            method: 'POST',
            action: '{{ route("admin.requirements.export") }}',
            target: '_blank'
        });
        
        // Add CSRF token
        form.append($('<input>', {
            name: '_token',
            value: '{{ csrf_token() }}',
            type: 'hidden'
        }));
        
        // Add filter data
        const params = new URLSearchParams(formData);
        for (const [key, value] of params) {
            form.append($('<input>', {
                name: key,
                value: value,
                type: 'hidden'
            }));
        }
        
        $('body').append(form);
        form.submit();
        form.remove();
    });

    // Initialize on load
    initializeEventHandlers();
});
</script>
@endsection