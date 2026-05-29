@extends('admin.layouts.app')
@section('title', 'Course Categories')
@section('content')
<div class="main-panel">
<div class="content-wrapper">
   <div class="row">
      <div class="col-12 grid-margin">
         <div class="card">
            <div class="card-body">
               <h4 class="card-title">Course Categories Management</h4>
               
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
                                 <!-- Sort By -->
                                 <div class="col-md-2">
                                    <label class="form-label fw-semibold">Sort By</label>
                                    <select class="form-select" name="sort_by">
                                       <option value="sort_order">Sort Order</option>
                                       <option value="latest">Latest</option>
                                       <option value="name">Name</option>
                                    </select>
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
                                 <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-filter me-1"></i> Filter
                                    </button>
                                    <button type="button" class="btn btn-secondary mt-2" id="resetFilters">
                                    <i class="fa fa-times me-1"></i> Reset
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
                  @include('admin.courses.categories.table', ['categories' => $categories])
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
            <h5 class="modal-title" id="categoryModalLabel">Add Course Category</h5>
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
                        <label for="name">Category Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback"></div>
                     </div>
                     <div class="form-group">
                        <label for="slug">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug">
                        <small class="text-muted">Auto-generated if left blank</small>
                        <div class="invalid-feedback"></div>
                     </div>
                     <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        <div class="invalid-feedback"></div>
                     </div>
                     
                     <!-- SEO Section -->
                     <div class="card mt-3">
                        <div class="card-header bg-light">
                           <h6 class="mb-0">SEO Settings</h6>
                        </div>
                        <div class="card-body">
                           <div class="form-group">
                              <label for="meta_title">Meta Title</label>
                              <input type="text" class="form-control" id="meta_title" name="meta_title" maxlength="255">
                           </div>
                           <div class="form-group">
                              <label for="meta_description">Meta Description</label>
                              <textarea class="form-control" id="meta_description" name="meta_description" rows="2" maxlength="500"></textarea>
                           </div>
                           <div class="form-group">
                              <label for="meta_keywords">Meta Keywords</label>
                              <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" placeholder="keyword1, keyword2, keyword3">
                           </div>
                        </div>
                     </div>
                  </div>
                  
                  <div class="col-md-4">
                     <!-- Image Upload -->
                     <div class="form-group">
                        <label for="image">Category Image</label>
                        <div class="mb-2" id="imagePreviewContainer">
                           <img id="imagePreview" src="" alt="Preview" class="img-thumbnail d-none" style="max-height: 150px;">
                        </div>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Recommended: 300x300 px, max 2MB</small>
                        <div class="invalid-feedback"></div>
                     </div>
                     
                     <!-- Icon -->
                     <div class="form-group">
                        <label for="icon">Icon Class (Optional)</label>
                        <input type="text" class="form-control" id="icon" name="icon" placeholder="fas fa-book">
                        <small class="text-muted">Font Awesome or other icon classes</small>
                     </div>
                     
                     <!-- Sort Order -->
                     <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" value="0" min="0">
                     </div>
                     
                     <!-- Status -->
                     <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                           <option value="1">Active</option>
                           <option value="0">Inactive</option>
                        </select>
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
            Are you sure you want to delete this category? This action cannot be undone.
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
   // JavaScript code - Updated for Course Categories
   let selectedIds = [];
   let deleteUrl = '';
   
   // Load categories table via AJAX
   function loadCategories() {
       const formData = $('#filterForm').serialize();
       $.ajax({
           url: '{{ route("admin.course-categories.index") }}',
           type: 'GET',
           data: formData,
           success: function(response) {
               $('#categoriesTableContainer').html(response.html || response);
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
                   $('#categoriesTableContainer').html(response.html || response);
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
   $('#resetFilters').click(function() {
       $('#filterForm')[0].reset();
       loadCategories();
   });
   
   // Add Category button click
   $('#addCategoryBtn').click(function() {
       $('#categoryForm')[0].reset();
       $('#categoryId').val('');
       $('#categoryModalLabel').text('Add Course Category');
       $('#saveBtn').text('Save');
       $('#imagePreview').addClass('d-none');
       $('.invalid-feedback').text('');
       $('.form-control').removeClass('is-invalid');
   });
   
   // Image preview
   $('#image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).removeClass('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
   
   // Auto-generate slug from name
   $('#name').on('blur', function() {
       if (!$('#slug').val()) {
           const slug = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-');
           $('#slug').val(slug);
       }
   });

    // Edit Category - Image preview update
    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: '{{ route("admin.course-categories.show", ":id") }}'.replace(':id', id),
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const category = response.data;
                    $('#categoryId').val(category.id);
                    $('#name').val(category.name);
                    $('#slug').val(category.slug);
                    $('#description').val(category.description);
                    $('#meta_title').val(category.meta_title);
                    $('#meta_description').val(category.meta_description);
                    $('#meta_keywords').val(category.meta_keywords);
                    $('#icon').val(category.icon);
                    $('#sort_order').val(category.sort_order);
                    $('#status').val(category.status ? '1' : '0');
                    
                    // Show image preview if exists
                    if (category.image_url) {
                        $('#imagePreview').attr('src', category.image_url).removeClass('d-none');
                    } else {
                        $('#imagePreview').addClass('d-none');
                    }
                    
                    $('#categoryModalLabel').text('Edit Course Category');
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
           ? '{{ route("admin.course-categories.update", ":id") }}'.replace(':id', id)
           : '{{ route("admin.course-categories.store") }}';
       const method = id ? 'PUT' : 'POST';
       
       // Create FormData for file upload
       const formData = new FormData(this);
       
       // Add method override for PUT
       if (method === 'PUT') {
           formData.append('_method', 'PUT');
       }
   
       $.ajax({
           url: url,
           type: 'POST',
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
                   $('.form-control').removeClass('is-invalid');
                   $.each(errors, function(field, messages) {
                       $('#' + field).addClass('is-invalid');
                       $('#' + field + ' + .invalid-feedback').text(messages[0]);
                   });
               } else {
                   Swal.fire({
                       icon: 'error',
                       title: 'Error!',
                       text: xhr.responseJSON?.message || 'Something went wrong! Please try again.'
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
                   url: '{{ route("admin.course-categories.toggle-status", ":id") }}'.replace(':id', id),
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
       deleteUrl = '{{ route("admin.course-categories.destroy", ":id") }}'.replace(':id', id);
       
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
               } else {
                   Swal.fire({
                       icon: 'error',
                       title: 'Error!',
                       text: response.message
                   });
               }
           },
           error: function(xhr) {
               Swal.fire({
                   icon: 'error',
                   title: 'Error!',
                   text: xhr.responseJSON?.message || 'Failed to delete category. Please try again.'
               });
               $('#deleteModal').modal('hide');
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
           text: `Are you sure you want to ${action} ${selectedIds.length} selected item(s)?`,
           icon: 'warning',
           showCancelButton: true,
           confirmButtonColor: '#3085d6',
           cancelButtonColor: '#d33',
           confirmButtonText: 'Yes, proceed!'
       }).then((result) => {
           if (result.isConfirmed) {
               $.ajax({
                   url: '{{ route("admin.course-categories.bulk-action") }}',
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
                       } else {
                           Swal.fire({
                               icon: 'error',
                               title: 'Error!',
                               text: response.message
                           });
                       }
                   },
                   error: function(xhr) {
                       Swal.fire({
                           icon: 'error',
                           title: 'Error!',
                           text: xhr.responseJSON?.message || 'Failed to perform bulk action. Please try again.'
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