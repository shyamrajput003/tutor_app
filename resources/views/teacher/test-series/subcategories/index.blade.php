@extends('teacher.layouts.app')
@section('title', ($categoryTypeLabel ?? 'Test Series') . ' Subcategories')
@section('content')
@php
    $subRoutePrefix = $subRoutePrefix ?? 'teacher.test-subcategories';
    $categoryTypeLabel = $categoryTypeLabel ?? 'Test Series';
@endphp
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">{{ $categoryTypeLabel }} Subcategories</h4>
                        <p class="text-muted small mb-3">Type: <span class="badge bg-primary">{{ $categoryTypeLabel }}</span></p>
                        
                        <!-- Filters Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <form id="filterForm">
                                            <div class="row g-3 align-items-end">

                                                <!-- Search -->
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">Search</label>
                                                    <input type="text" class="form-control"
                                                        name="search"
                                                        placeholder="Search by name or description">
                                                </div>

                                                <!-- Category -->
                                                <div class="col-md-2">
                                                    <label class="form-label fw-semibold">Category</label>
                                                    <select class="form-select" name="category_id">
                                                        <option value="">All Categories</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Status -->
                                                <div class="col-md-2">
                                                    <label class="form-label fw-semibold">Status</label>
                                                    <select class="form-select" name="status">
                                                        <option value="">All</option>
                                                        <option value="active">Active</option>
                                                        <option value="inactive">Inactive</option>
                                                    </select>
                                                </div>

                                                <!-- Date From -->
                                                <div class="col-md-2">
                                                    <label class="form-label fw-semibold">Date From</label>
                                                    <input type="text"
                                                        class="form-control datepicker"
                                                        name="date_from"
                                                        placeholder="Start Date">
                                                </div>

                                                <!-- Date To -->
                                                <div class="col-md-2">
                                                    <label class="form-label fw-semibold">Date To</label>
                                                    <input type="text"
                                                        class="form-control datepicker"
                                                        name="date_to"
                                                        placeholder="End Date">
                                                </div>

                                                <!-- Show Deleted -->
                                                <div class="col-md-2">
                                                    <label class="form-label fw-semibold">Show Deleted</label>
                                                    <select class="form-select" name="trashed">
                                                        <option value="">Without Trashed</option>
                                                        <option value="with">With Trashed</option>
                                                        <option value="only">Only Trashed</option>
                                                    </select>
                                                </div>

                                                <!-- Filter Button -->
                                                <div class="col-md-1 d-grid">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa fa-filter me-1"></i>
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
                                <div class="d-flex justify-content-between">
                                    <div class="bulk-actions" style="display: none;">
                                        <select class="form-control form-control-sm d-inline-block w-auto" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="delete">Move to Trash</option>
                                            <option value="force_delete">Delete Permanently</option>
                                            <option value="restore">Restore</option>
                                            <option value="activate">Activate</option>
                                            <option value="inactivate">Inactivate</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm ml-2" id="applyBulkAction">Apply</button>
                                        <button class="btn btn-secondary btn-sm ml-2" id="clearSelection">Clear Selection</button>
                                    </div>
                                    <div>
                                        <button class="btn btn-success btn-sm" id="addSubcategoryBtn">
                                            <i class="fas fa-plus"></i> Add Subcategory
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Subcategories Table -->
                        <div id="subcategoriesTableContainer">
                            @include('teacher.test-series.subcategories.table', ['subcategories' => $subcategories])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Subcategory Modal -->
<div class="modal fade" id="subcategoryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Subcategory</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="subcategoryForm">
                @csrf
                <input type="hidden" name="id" id="subcategoryId">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group">
                        <label for="name">Subcategory Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this subcategory?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // Initialize datepicker
    $('.datepicker').flatpickr({
        dateFormat: "Y-m-d",
        disableMobile: "true"
    });

    let selectedIds = [];
    let deleteUrl = '';

    // Load subcategories table via AJAX
    function loadSubcategories() {
        const formData = $('#filterForm').serialize();
        $.ajax({
            url: '{{ route($subRoutePrefix . '.index') }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                $('#subcategoriesTableContainer').html(response.html);
                initializeEventHandlers();
            }
        });
    }

    // Initialize all event handlers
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
                    $('#subcategoriesTableContainer').html(response.html);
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
    }

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadSubcategories();
    });

    // Add Subcategory button click
    $('#addSubcategoryBtn').click(function() {
        $('#subcategoryForm')[0].reset();
        $('#subcategoryId').val('');
        $('#modalTitle').text('Add Subcategory');
        $('#saveBtn').text('Save');
        $('.invalid-feedback').text('');
        $('.form-control').removeClass('is-invalid');
        $('#subcategoryModal').modal('show');
    });

    // Edit Subcategory
    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: '{{ route($subRoutePrefix . '.show', ':id') }}'.replace(':id', id),
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#subcategoryId').val(response.data.id);
                    $('#category_id').val(response.data.category_id);
                    $('#name').val(response.data.name);
                    $('#description').val(response.data.description);
                    $('#status').val(response.data.status ? '1' : '0');
                    $('#modalTitle').text('Edit Subcategory');
                    $('#saveBtn').text('Update');
                    $('#subcategoryModal').modal('show');
                }
            }
        });
    });

    // Save/Update Subcategory
    $('#subcategoryForm').submit(function(e) {
        e.preventDefault();
        const id = $('#subcategoryId').val();
        const url = id 
            ? '{{ route($subRoutePrefix . '.update', ':id') }}'.replace(':id', id)
            : '{{ route($subRoutePrefix . '.store') }}';
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#subcategoryModal').modal('hide');
                    loadSubcategories();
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
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong!'
                    });
                }
            }
        });
    });

    // Toggle Status
    $(document).on('click', '.status-badge', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Change Status?',
            text: 'Are you sure?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route($subRoutePrefix . '.toggle-status', ':id') }}'.replace(':id', id),
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT'
                    },
                    success: function(response) {
                        if (response.success) {
                            loadSubcategories();
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500
                            });
                        }
                    }
                });
            }
        });
    });

    // Delete Subcategory
    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        const isForceDelete = $(this).data('force') || false;
        deleteUrl = isForceDelete 
            ? '{{ route($subRoutePrefix . '.force-delete', ':id') }}'.replace(':id', id)
            : '{{ route($subRoutePrefix . '.destroy', ':id') }}'.replace(':id', id);
        $('#deleteModal').modal('show');
    });

    $('#confirmDeleteBtn').click(function() {
        $.ajax({
            url: deleteUrl,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000
                    });
                    $('#deleteModal').modal('hide');
                    loadSubcategories();
                    selectedIds = [];
                    updateBulkActions();
                }
            }
        });
    });

    // Restore Subcategory
    $(document).on('click', '.restore-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Restore Subcategory?',
            text: 'Are you sure?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route($subRoutePrefix . '.restore', ':id') }}'.replace(':id', id),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'POST'
                    },
                    success: function(response) {
                        if (response.success) {
                            loadSubcategories();
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500
                            });
                        }
                    }
                });
            }
        });
    });

    // Bulk Actions
    function updateBulkActions() {
        $('.bulk-actions').toggle(selectedIds.length > 0);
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
            title: 'Confirm',
            text: `Perform ${action} on ${selectedIds.length} items?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route($subRoutePrefix . '.bulk-action') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        action: action
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success');
                            loadSubcategories();
                            selectedIds = [];
                            updateBulkActions();
                            $('#bulkAction').val('');
                        }
                    }
                });
            }
        });
    });

    // Initialize
    initializeEventHandlers();
</script>
@endsection