@extends('admin.layouts.app')

@section('title', 'Testimonial Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Testimonial Management</h4>
                            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i> Add New Testimonial
                            </a>
                        </div>
                        
                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <form method="GET" class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label">Search</label>
                                        <input type="text" name="search" class="form-control" 
                                               placeholder="Search by name..." value="{{ request('search') }}">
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
                                        <label class="form-label">Rating</label>
                                        <select name="rating" class="form-select">
                                            <option value="">All Ratings</option>
                                            <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Star</option>
                                            <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Star</option>
                                            <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Star</option>
                                            <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Star</option>
                                            <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                                    </div>
                                    <div class="col-md-1">
                                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary w-100">Reset</a>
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
                        
                        <!-- Testimonials Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="40"><input type="checkbox" id="selectAll"></th>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Rating</th>
                                        <th>Feedback</th>
                                        <th>Featured</th>
                                        <th>Status</th>
                                        <th>Sort</th>
                                        <th width="100">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($testimonials as $testimonial)
                                    <tr>
                                        <td><input type="checkbox" class="select-checkbox" value="{{ $testimonial->id }}"></td>
                                        <td>{{ $testimonial->id }}</td>
                                        <td>
                                            <img src="{{ $testimonial->image_url }}" 
                                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;" 
                                                 class="img-thumbnail">
                                        </td>
                                        <td>
                                            <strong>{{ $testimonial->name }}</strong>
                                        </td>
                                        <td>{{ $testimonial->designation ?? 'N/A' }}</td>
                                        <td>
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $testimonial->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </td>
                                        <td>{{ Str::limit($testimonial->feedback, 60) }}</td>
                                        <td>
                                            <span class="badge {{ $testimonial->is_featured ? 'badge-warning' : 'badge-secondary' }}">
                                                {{ $testimonial->is_featured ? 'Featured' : 'Normal' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $testimonial->is_active ? 'badge-success' : 'badge-danger' }} status-badge" 
                                                  data-id="{{ $testimonial->id }}" style="cursor: pointer;">
                                                {{ $testimonial->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $testimonial->sort_order }}</td>
                                        <td>
                                            <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $testimonial->id }}" data-name="{{ $testimonial->name }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-comment fa-3x mb-3"></i>
                                                <p>No testimonials found. Create your first testimonial!</p>
                                                <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm">Create Testimonial</a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $testimonials->links() }}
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
                <p>Are you sure you want to delete "<span id="deleteName"></span>"?</p>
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
            alert('Please select action and items');
            return;
        }
        
        if (confirm(`Are you sure you want to ${action} ${selectedIds.length} item(s)?`)) {
            $.ajax({
                url: '{{ route("admin.testimonials.bulk-action") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: selectedIds,
                    action: action
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });
    
    // Toggle status
    $(document).on('click', '.status-badge', function() {
        let id = $(this).data('id');
        let badge = $(this);
        
        $.ajax({
            url: '{{ url("admin/testimonials") }}/' + id + '/toggle-status',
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
        $('#deleteName').text($(this).data('name'));
        $('#deleteModal').modal('show');
    });
    
    $('#confirmDelete').click(function() {
        $.ajax({
            url: '{{ url("admin/testimonials") }}/' + deleteId,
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