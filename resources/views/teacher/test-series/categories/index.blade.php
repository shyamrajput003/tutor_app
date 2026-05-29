@extends('teacher.layouts.app')
@section('title', ($categoryTypeLabel ?? 'Test Series') . ' Categories')
@section('content')
@php
    $routePrefix = $routePrefix ?? 'teacher.test-categories';
    $categoryType = $categoryType ?? 'test_series';
@endphp
<div class="main-panel">
    <div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                <h4 class="card-title">{{ $categoryTypeLabel ?? 'Test Series' }} Categories</h4>
                <p class="text-muted small mb-3">Type: <span class="badge bg-primary">{{ $categoryTypeLabel ?? 'Test Series' }}</span></p>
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
                <!-- Bulk Actions -->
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
                            <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#categoryModal" id="addCategoryBtn">
                            <i class="fa fa-plus"></i> Add Category
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Categories Table -->
                <div id="categoriesTableContainer">
                    @include('teacher.test-series.categories.table', ['categories' => $categories])
                </div>
                </div>
            </div>
        </div>
    </div>
    </div>
<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="categoryModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form id="categoryForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="categoryId">
            <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                          <label for="type">Type *</label>
                          <select class="form-control" id="type" name="type" required>
                             @foreach(\App\Models\Admin\Test_Series\TestCategory::typeOptions() as $value => $label)
                                <option value="{{ $value }}" {{ ($categoryType ?? 'test_series') === $value ? 'selected' : '' }}>{{ $label }}</option>
                             @endforeach
                          </select>
                          <div class="invalid-feedback"></div>
                       </div>
                       <div class="form-group">
                          <label for="name">Category Name *</label>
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
                   <div class="col-md-4">
                       <div class="form-group">
                          <label for="image">Category Image</label>
                          <div class="custom-file">
                              <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                              <label class="custom-file-label" for="image">Choose file</label>
                          </div>
                          <small class="form-text text-muted">Allowed: jpeg, png, jpg, gif, webp (Max: 2MB)</small>
                          <div class="invalid-feedback"></div>
                          
                          <!-- Image Preview -->
                          <div class="mt-3 text-center" id="imagePreviewContainer" style="display: none;">
                              <img id="imagePreview" src="#" alt="Preview" style="max-width: 100%; max-height: 150px; border-radius: 8px; border: 2px solid #ddd; padding: 5px;">
                              <button type="button" class="btn btn-sm btn-danger mt-2" id="removeImage">
                                  <i class="fas fa-times"></i> Remove
                              </button>
                          </div>
                       </div>
                   </div>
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
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            Are you sure you want to delete this category?
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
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
       dateFormat: 'Y-m-d',
   });
   
   let selectedIds = [];
   let deleteUrl = '';
   
   // Load categories table via AJAX
   function loadCategories() {
       const formData = $('#filterForm').serialize();
       $.ajax({
           url: '{{ route($routePrefix . '.index') }}',
           type: 'GET',
           data: formData,
           success: function(response) {
               $('#categoriesTableContainer').html(response.html);
               updatePaginationLinks();
               updateBulkActions();
           }
       });
   }
   
   // Update pagination links
   function updatePaginationLinks() {
       $(document).off('click', '.pagination a');
       $(document).on('click', '.pagination a', function(e) {
           e.preventDefault();
           const url = $(this).attr('href');
           $.ajax({
               url: url,
               type: 'GET',
               success: function(response) {
                   $('#categoriesTableContainer').html(response.html);
                   updatePaginationLinks();
               }
           });
       });
   }
   
   // Filter form submission
   $('#filterForm').submit(function(e) {
       e.preventDefault();
       loadCategories();
   });
   
   // Reset filters
   function resetFilters() {
       $('#filterForm')[0].reset();
       loadCategories();
   }
   
   // Image preview
   $('#image').change(function() {
       const file = this.files[0];
       if (file) {
           let reader = new FileReader();
           reader.onload = function(e) {
               $('#imagePreview').attr('src', e.target.result);
               $('#imagePreviewContainer').show();
           }
           reader.readAsDataURL(file);
           
           // Update file input label
           $(this).next('.custom-file-label').html(file.name);
       }
   });
   
   // Remove image
   $('#removeImage').click(function() {
       $('#image').val('');
       $('#imagePreview').attr('src', '#');
       $('#imagePreviewContainer').hide();
       $('#image').next('.custom-file-label').html('Choose file');
   });
   
   // Add Category button click
   $('#addCategoryBtn').click(function() {
       $('#categoryForm')[0].reset();
       $('#categoryId').val('');
       $('#type').val('{{ $categoryType ?? 'test_series' }}');
       $('#categoryModalLabel').text('Add Category');
       $('#saveBtn').text('Save');
       $('.invalid-feedback').text('');
       $('.form-control').removeClass('is-invalid');
       $('#imagePreviewContainer').hide();
       $('#image').next('.custom-file-label').html('Choose file');
   });
   
   // Edit Category
   $(document).on('click', '.edit-btn', function() {
       const id = $(this).data('id');
       $.ajax({
           url: '{{ route($routePrefix . '.show', ':id') }}'.replace(':id', id),
           type: 'GET',
           success: function(response) {
               if (response.success) {
                   $('#categoryId').val(response.data.id);
                   $('#type').val(response.data.type || '{{ $categoryType ?? 'test_series' }}');
                   $('#name').val(response.data.name);
                   $('#description').val(response.data.description);
                   $('#status').val(response.data.status ? '1' : '0');
                   
                   // Show existing image if available
                   if (response.data.image) {
                       $('#imagePreview').attr('src', '{{ asset("uploads/categories") }}/' + response.data.image);
                       $('#imagePreviewContainer').show();
                   } else {
                       $('#imagePreviewContainer').hide();
                   }
                   
                   $('#categoryModalLabel').text('Edit Category');
                   $('#saveBtn').text('Update');
                   $('#categoryModal').modal('show');
               }
           }
       });
   });
   
   // Save/Update Category
   $('#categoryForm').submit(function(e) {
       e.preventDefault();
       
       const id = $('#categoryId').val();
       const url = id 
           ? '{{ route($routePrefix . '.update', ':id') }}'.replace(':id', id)
           : '{{ route($routePrefix . '.store') }}';
       const method = id ? 'PUT' : 'POST';
       
       // Create FormData object for file upload
       let formData = new FormData(this);
       
       // Add method spoofing for PUT
       if (id) {
           formData.append('_method', 'PUT');
       }
   
       $.ajax({
           url: url,
           type: 'POST', // Always use POST for FormData
           data: formData,
           processData: false,
           contentType: false,
           success: function(response) {
               if (response.success) {
                   Swal.fire({
                       icon: 'success',
                       title: 'Success!',
                       text: response.message,
                       timer: 2000,
                       showConfirmButton: false
                   });
                   $('#categoryModal').modal('hide');
                   loadCategories();
               }
           },
           error: function(xhr) {
               if (xhr.status === 422) {
                   const errors = xhr.responseJSON.errors;
                   $('.invalid-feedback').text('');
                   $('.form-control, .custom-file-input').removeClass('is-invalid');
                   
                   $.each(errors, function(field, messages) {
                       if (field === 'image') {
                           $('#image').addClass('is-invalid');
                           $('#image').closest('.form-group').find('.invalid-feedback').text(messages[0]);
                       } else {
                           $('#' + field).addClass('is-invalid');
                           $('#' + field).siblings('.invalid-feedback').text(messages[0]);
                       }
                   });
               } else {
                   Swal.fire({
                       icon: 'error',
                       title: 'Error!',
                       text: 'Something went wrong! Please try again.'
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
           text: 'Are you sure you want to change the status?',
           icon: 'question',
           showCancelButton: true,
           confirmButtonColor: '#3085d6',
           cancelButtonColor: '#d33',
           confirmButtonText: 'Yes, change it!'
       }).then((result) => {
           if (result.isConfirmed) {
               $.ajax({
                   url: '{{ route($routePrefix . '.toggle-status', ':id') }}'.replace(':id', id),
                   type: 'PUT',
                   data: {
                       _token: '{{ csrf_token() }}',
                       _method: 'PUT'
                   },
                   success: function(response) {
                       if (response.success) {
                           loadCategories();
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
                       Swal.fire({
                           icon: 'error',
                           title: 'Error!',
                           text: 'Failed to change status. Please try again.'
                       });
                   }
               });
           }
       });
   });
   
   // Delete Category
   $(document).on('click', '.delete-btn', function() {
       const id = $(this).data('id');
       const isForceDelete = $(this).data('force') || false;
       deleteUrl = isForceDelete 
           ? '{{ route($routePrefix . '.force-delete', ':id') }}'.replace(':id', id)
           : '{{ route($routePrefix . '.destroy', ':id') }}'.replace(':id', id);
       
       $('#deleteModal').modal('show');
   });
   
   $('#confirmDelete').click(function() {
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
                       timer: 2000,
                       showConfirmButton: false
                   });
                   $('#deleteModal').modal('hide');
                   loadCategories();
                   selectedIds = [];
                   updateBulkActions();
               }
           },
           error: function() {
               Swal.fire({
                   icon: 'error',
                   title: 'Error!',
                   text: 'Failed to delete category. Please try again.'
               });
               $('#deleteModal').modal('hide');
           }
       });
   });
   
   // Restore Category
   $(document).on('click', '.restore-btn', function() {
       const id = $(this).data('id');
       Swal.fire({
           title: 'Restore Category?',
           text: 'Are you sure you want to restore this category?',
           icon: 'question',
           showCancelButton: true,
           confirmButtonColor: '#3085d6',
           cancelButtonColor: '#d33',
           confirmButtonText: 'Yes, restore it!'
       }).then((result) => {
           if (result.isConfirmed) {
               $.ajax({
                   url: '{{ route($routePrefix . '.restore', ':id') }}'.replace(':id', id),
                   type: 'POST',
                   data: {
                       _token: '{{ csrf_token() }}',
                       _method: 'POST'
                   },
                   success: function(response) {
                       if (response.success) {
                           loadCategories();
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
                       Swal.fire({
                           icon: 'error',
                           title: 'Error!',
                           text: 'Failed to restore category. Please try again.'
                       });
                   }
               });
           }
       });
   });
   
   // Bulk Actions
   $(document).on('change', '.select-checkbox', function() {
       const id = $(this).val();
       if ($(this).is(':checked')) {
           if (!selectedIds.includes(id)) {
               selectedIds.push(id);
           }
       } else {
           selectedIds = selectedIds.filter(item => item !== id);
       }
       updateBulkActions();
   });
   
   function updateBulkActions() {
       if (selectedIds.length > 0) {
           $('.bulk-actions').show();
       } else {
           $('.bulk-actions').hide();
       }
   }
   
   $('#clearSelection').click(function() {
       selectedIds = [];
       $('.select-checkbox').prop('checked', false);
       $('#selectAll').prop('checked', false);
       updateBulkActions();
   });
   
   $('#applyBulkAction').click(function() {
       const action = $('#bulkAction').val();
       if (!action) {
           Swal.fire({
               icon: 'warning',
               title: 'Warning!',
               text: 'Please select an action'
           });
           return;
       }
   
       if (selectedIds.length === 0) {
           Swal.fire({
               icon: 'warning',
               title: 'Warning!',
               text: 'Please select at least one category'
           });
           return;
       }
   
       Swal.fire({
           title: 'Confirm Bulk Action',
           text: `Are you sure you want to ${action.replace('_', ' ')} ${selectedIds.length} selected item(s)?`,
           icon: 'warning',
           showCancelButton: true,
           confirmButtonColor: '#3085d6',
           cancelButtonColor: '#d33',
           confirmButtonText: 'Yes, proceed!'
       }).then((result) => {
           if (result.isConfirmed) {
               $.ajax({
                   url: '{{ route($routePrefix . '.bulk-action') }}',
                   type: 'POST',
                   data: {
                       _token: '{{ csrf_token() }}',
                       ids: selectedIds,
                       action: action
                   },
                   success: function(response) {
                       if (response.success) {
                           Swal.fire({
                               icon: 'success',
                               title: 'Success!',
                               text: response.message,
                               timer: 2000,
                               showConfirmButton: false
                           });
                           loadCategories();
                           selectedIds = [];
                           updateBulkActions();
                           $('#bulkAction').val('');
                           $('#selectAll').prop('checked', false);
                       }
                   },
                   error: function() {
                       Swal.fire({
                           icon: 'error',
                           title: 'Error!',
                           text: 'Failed to perform bulk action. Please try again.'
                       });
                   }
               });
           }
       });
   });
   
   // Select all checkbox
   $(document).on('change', '#selectAll', function() {
       const isChecked = $(this).is(':checked');
       $('.select-checkbox').prop('checked', isChecked);
       if (isChecked) {
           selectedIds = [];
           $('.select-checkbox').each(function() {
               const id = $(this).val();
               selectedIds.push(id);
           });
       } else {
           selectedIds = [];
       }
       updateBulkActions();
   });
   
   // Initialize
   updatePaginationLinks();
</script>
@endsection