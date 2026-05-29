{{-- resources/views/admin/blogs/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Blog Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Blog Management</h4>
                            <a href="{{ route('admin.blogs.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i> Add New Blog
                            </a>
                        </div>
                        
                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <form method="GET" class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label">Search</label>
                                        <input type="text" name="search" class="form-control" 
                                               placeholder="Search by title..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="">All</option>
                                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Featured</label>
                                        <select name="featured" class="form-select">
                                            <option value="">All</option>
                                            <option value="yes" {{ request('featured') == 'yes' ? 'selected' : '' }}>Featured</option>
                                            <option value="no" {{ request('featured') == 'no' ? 'selected' : '' }}>Not Featured</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Sort By</label>
                                        <select name="sort" class="form-select">
                                            <option value="">Default</option>
                                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title (A-Z)</option>
                                            <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title (Z-A)</option>
                                            <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Newest First</option>
                                            <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Oldest First</option>
                                            <option value="views_desc" {{ request('sort') == 'views_desc' ? 'selected' : '' }}>Most Viewed</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                                    </div>
                                    <div class="col-md-1">
                                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary w-100">Reset</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Bulk Actions -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="bulk-actions d-flex align-items-center gap-2" style="display: none;">
                                        <select class="form-control form-control-sm d-inline-block w-auto" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="delete">Delete</option>
                                            <option value="activate">Activate</option>
                                            <option value="inactivate">Inactivate</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm" id="applyBulkAction">Apply</button>
                                        <button class="btn btn-secondary btn-sm" id="clearSelection">Clear</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Blogs Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="40"><input type="checkbox" id="selectAll"></th>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Published Date</th>
                                        <th>Views</th>
                                        <th>Featured</th>
                                        <th>Status</th>
                                        <th>Sort</th>
                                        <th width="100">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blogs as $blog)
                                    <tr>
                                        <td><input type="checkbox" class="select-checkbox" value="{{ $blog->id }}"></td>
                                        <td>{{ $blog->id }}</td>
                                        <td>
                                            <img src="{{ $blog->featured_image_url }}" 
                                                 style="width: 50px; height: 50px; object-fit: cover;" 
                                                 class="img-thumbnail">
                                        </td>
                                        <td>
                                            <strong>{{ $blog->title }}</strong>
                                            <br>
                                            <small class="text-muted">{{ Str::limit($blog->short_description, 60) }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $blog->author_image_url }}" 
                                                     style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;">
                                                <div>
                                                    <div>{{ $blog->author_name ?? 'Admin' }}</div>
                                                    <small class="text-muted">{{ $blog->author_designation ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $blog->formatted_date }}</td>
                                        <td>{{ number_format($blog->views) }}</td>
                                        <td>
                                            <span class="badge {{ $blog->is_featured ? 'badge-warning' : 'badge-secondary' }}">
                                                {{ $blog->is_featured ? 'Featured' : 'Normal' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $blog->is_active ? 'badge-success' : 'badge-danger' }} status-badge" 
                                                  data-id="{{ $blog->id }}" style="cursor: pointer;">
                                                {{ $blog->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $blog->sort_order }}</td>
                                        <td>
                                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $blog->id }}" data-title="{{ $blog->title }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-blog fa-3x mb-3"></i>
                                                <p>No blogs found. Create your first blog!</p>
                                                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm">Create Blog</a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $blogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete "<span id="deleteTitle"></span>"?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let selectedIds = [];
    let deleteId = null;
    
    // Select All
    $('#selectAll').change(function() {
        $('.select-checkbox').prop('checked', $(this).is(':checked'));
        selectedIds = $('.select-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        updateBulkActions();
    });
    
    // Individual checkbox
    $(document).on('change', '.select-checkbox', function() {
        if ($(this).is(':checked')) {
            selectedIds.push($(this).val());
        } else {
            selectedIds = selectedIds.filter(id => id != $(this).val());
            $('#selectAll').prop('checked', false);
        }
        updateBulkActions();
    });
    
    // Update bulk actions visibility
    function updateBulkActions() {
        $('.bulk-actions').toggle(selectedIds.length > 0);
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
            Swal.fire({
                icon: 'warning',
                title: 'Warning!',
                text: 'Please select action and items'
            });
            return;
        }
        
        let confirmText = '';
        if (action === 'delete') {
            confirmText = `Are you sure you want to delete ${selectedIds.length} blog(s)? This action cannot be undone!`;
        } else if (action === 'activate') {
            confirmText = `Are you sure you want to activate ${selectedIds.length} blog(s)?`;
        } else if (action === 'inactivate') {
            confirmText = `Are you sure you want to inactivate ${selectedIds.length} blog(s)?`;
        }
        
        Swal.fire({
            title: 'Confirm Action',
            text: confirmText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, proceed!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.blogs.bulk-action") }}',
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
                                text: response.message
                            }).then(() => {
                                location.reload();
                            });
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
                            text: xhr.responseJSON?.message || 'Something went wrong'
                        });
                    }
                });
            }
        });
    });
    
    // Toggle status
    $(document).on('click', '.status-badge', function() {
        let id = $(this).data('id');
        let badge = $(this);
        
        $.ajax({
            url: '{{ url("admin/blogs") }}/' + id + '/toggle-status',
            type: 'PUT',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    badge.toggleClass('badge-success badge-danger')
                         .text(response.is_active ? 'Active' : 'Inactive');
                }
            }
        });
    });
    
    // Delete button
    $(document).on('click', '.delete-btn', function() {
        deleteId = $(this).data('id');
        $('#deleteTitle').text($(this).data('title'));
        $('#deleteModal').modal('show');
    });
    
    // Confirm delete
    $('#confirmDelete').click(function() {
        $.ajax({
            url: '{{ url("admin/blogs") }}/' + deleteId,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    });
});
</script>
@endsection