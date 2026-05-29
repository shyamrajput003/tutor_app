@extends('teacher.layouts.app')

@section('title', 'Test Series Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Test Series Management</h4>
                        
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
                                                       name="search" placeholder="Search by title...">
                                            </div>

                                            <!-- Category -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Category</label>
                                                <select class="form-select form-select-sm" name="category_id" id="filterCategory">
                                                    <option value="">All Categories</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Subcategory -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Subcategory</label>
                                                <select class="form-select form-select-sm" name="subcategory_id" id="filterSubcategory">
                                                    <option value="">All Subcategories</option>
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
                                                </select>
                                            </div>

                                            <!-- Date From -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Date From</label>
                                                <input type="date" class="form-control form-control-sm datepicker" 
                                                       name="date_from" placeholder="Start Date">
                                            </div>

                                            <!-- Date To -->
                                            <div class="col-xl-2 col-lg-3 col-md-4">
                                                <label class="form-label fw-medium text-dark">Date To</label>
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
                                            <option value="delete">Move to Trash</option>
                                            <option value="force_delete">Delete Permanently</option>
                                            <option value="restore">Restore</option>
                                            <option value="activate">Activate</option>
                                            <option value="inactivate">Inactivate</option>
                                            <option value="feature">Mark as Featured</option>
                                            <option value="unfeature">Remove Featured</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm" id="applyBulkAction">
                                            <i class="fas fa-check me-1"></i> Apply
                                        </button>
                                        <button class="btn btn-secondary btn-sm" id="clearSelection">
                                            <i class="fas fa-times me-1"></i> Clear
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <!-- Add Category Button -->
                                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                            <i class="fas fa-plus me-1"></i> Add Category
                                        </button>
                                        <!-- Add Subcategory Button -->
                                        <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#addSubcategoryModal">
                                            <i class="fas fa-plus me-1"></i> Add Subcategory
                                        </button>
                                        <!-- Add Test Series Button -->
                                        <a href="{{ route('teacher.test-series.create') }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus me-1"></i> Add Test Series
                                        </a>
                                        <!-- Add Import Export Button Button -->
                                        <a href="{{ route('teacher.export-import.index') }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-plus me-1"></i> Import/Export
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Series Table -->
                        <div id="testSeriesTableContainer">
                            @include('teacher.test-series.test-series.table', ['testSeries' => $testSeries])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addCategoryForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="categoryName" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="categoryName" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="categoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="categoryDescription" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="categoryActive" value="1" checked>
                            <label class="form-check-label" for="categoryActive">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="categoryInactive" value="0">
                            <label class="form-check-label" for="categoryInactive">Inactive</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveCategoryBtn">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Subcategory Modal -->
<div class="modal fade" id="addSubcategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Subcategory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addSubcategoryForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="subcategoryCategory" class="form-label">Category *</label>
                        <select class="form-select" id="subcategoryCategory" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="subcategoryName" class="form-label">Subcategory Name *</label>
                        <input type="text" class="form-control" id="subcategoryName" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="subcategoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="subcategoryDescription" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="subcategoryActive" value="1" checked>
                            <label class="form-check-label" for="subcategoryActive">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="subcategoryInactive" value="0">
                            <label class="form-check-label" for="subcategoryInactive">Inactive</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveSubcategoryBtn">Save Subcategory</button>
                </div>
            </form>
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
                Are you sure you want to delete this test series?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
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

    // Load subcategories based on selected category
    function loadSubcategories(categoryId, targetElement, selectedId = null) {
        if (!categoryId) {
            $(targetElement).html('<option value="">All Subcategories</option>');
            return;
        }

        $.ajax({
            url: '{{ route("teacher.test-series.get-subcategories", ":id") }}'.replace(':id', categoryId),
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">All Subcategories</option>';
                    response.subcategories.forEach(function(subcategory) {
                        let selected = (selectedId == subcategory.id) ? 'selected' : '';
                        options += `<option value="${subcategory.id}" ${selected}>${subcategory.name}</option>`;
                    });
                    $(targetElement).html(options);
                }
            }
        });
    }

    // Filter category change
    $('#filterCategory').change(function() {
        const categoryId = $(this).val();
        loadSubcategories(categoryId, '#filterSubcategory');
    });

    // Load subcategories on page load if category is selected
    @if(request('category_id'))
        loadSubcategories({{ request('category_id') }}, '#filterSubcategory', {{ request('subcategory_id', 'null') }});
    @endif

    // Load test series table via AJAX
    function loadTestSeries() {
        const formData = $('#filterForm').serialize();
        $.ajax({
            url: '{{ route("teacher.test-series.index") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                $('#testSeriesTableContainer').html(response.html);
                initializeEventHandlers();
            }
        });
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
                    $('#testSeriesTableContainer').html(response.html);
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
                        url: '{{ route("teacher.test-series.toggle-status", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTestSeries();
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

        // Toggle Featured
        $(document).off('click', '.featured-badge');
        $(document).on('click', '.featured-badge', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Change Featured Status?',
                text: 'Are you sure?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("teacher.test-series.toggle-featured", ":id") }}'.replace(':id', id),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTestSeries();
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

        // Delete Test Series
        $(document).off('click', '.delete-btn');
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            const isForceDelete = $(this).data('force') || false;
            deleteUrl = isForceDelete 
                ? '{{ route("teacher.test-series.force-delete", ":id") }}'.replace(':id', id)
                : '{{ route("teacher.test-series.destroy", ":id") }}'.replace(':id', id);
            $('#deleteModal').modal('show');
        });

        // Restore Test Series
        $(document).off('click', '.restore-btn');
        $(document).on('click', '.restore-btn', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Restore Test Series?',
                text: 'Are you sure?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("teacher.test-series.restore", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'POST'
                        },
                        success: function(response) {
                            if (response.success) {
                                loadTestSeries();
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
    }

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadTestSeries();
    });

    // Reset filters
    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        $('#filterSubcategory').html('<option value="">All Subcategories</option>');
        loadTestSeries();
    });

    // Add Category
    $('#addCategoryForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("teacher.test-categories.store") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message
                    });
                    $('#addCategoryModal').modal('hide');
                    $('#addCategoryForm')[0].reset();
                    // Reload page to show new category
                    location.reload();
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
                }
            }
        });
    });

    // Add Subcategory
    $('#addSubcategoryForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("teacher.test-subcategories.store") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message
                    });
                    $('#addSubcategoryModal').modal('hide');
                    $('#addSubcategoryForm')[0].reset();
                    // Update subcategory dropdown in filter
                    loadSubcategories($('#filterCategory').val(), '#filterSubcategory');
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
                }
            }
        });
    });

    // Confirm Delete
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
                    loadTestSeries();
                    selectedIds = [];
                    updateBulkActions();
                }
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
            title: 'Confirm Bulk Action',
            text: `Perform ${action} on ${selectedIds.length} item(s)?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("teacher.test-series.bulk-action") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        action: action
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success');
                            loadTestSeries();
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
});
</script>
@endsection