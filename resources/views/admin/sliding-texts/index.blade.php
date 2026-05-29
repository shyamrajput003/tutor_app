@extends('admin.layouts.app')

@section('title', 'Sliding Text Management')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Sliding Text Management</h4>
                            <a href="{{ route('admin.sliding-texts.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i> Add New Text
                            </a>
                        </div>
                        
                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <form method="GET" class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label">Search</label>
                                        <input type="text" name="search" class="form-control" 
                                               placeholder="Search by text..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="">All</option>
                                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                                    </div>
                                    <div class="col-md-2">
                                        <a href="{{ route('admin.sliding-texts.index') }}" class="btn btn-secondary w-100">Reset</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Sliding Texts Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Text</th>
                                        <th>Hover Text</th>
                                        <th>Link</th>
                                        <th>Sort Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($slidingTexts as $slidingText)
                                    <tr>
                                        <td>{{ $slidingText->id }}</td>
                                        <td>
                                            <img src="{{ $slidingText->image_url }}" 
                                                 style="width: 40px; height: 40px; object-fit: contain;">
                                        </td>
                                        <td>
                                            <strong>{{ $slidingText->text }}</strong>
                                        </td>
                                        <td>{{ $slidingText->hover_text ?? 'N/A' }}</td>
                                        <td>
                                            @if($slidingText->link)
                                                <a href="{{ $slidingText->link }}" target="_blank">Link</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $slidingText->sort_order }}</td>
                                        <td>
                                            <span class="badge {{ $slidingText->is_active ? 'badge-success' : 'badge-danger' }} status-badge" 
                                                  data-id="{{ $slidingText->id }}" style="cursor: pointer;">
                                                {{ $slidingText->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.sliding-texts.edit', $slidingText->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $slidingText->id }}" data-text="{{ $slidingText->text }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                         </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-sliders-h fa-3x mb-3"></i>
                                                <p>No sliding texts found. Add your first text!</p>
                                                <a href="{{ route('admin.sliding-texts.create') }}" class="btn btn-primary btn-sm">Add Text</a>
                                            </div>
                                         </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                             </table>
                        </div>
                        
                        {{ $slidingTexts->links() }}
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
                <p>Are you sure you want to delete "<span id="deleteText"></span>"?</p>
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
    let deleteId = null;
    
    // Toggle status
    $(document).on('click', '.status-badge', function() {
        let id = $(this).data('id');
        let badge = $(this);
        
        $.ajax({
            url: '{{ url("admin/sliding-texts") }}/' + id + '/toggle-status',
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
        $('#deleteText').text($(this).data('text'));
        $('#deleteModal').modal('show');
    });
    
    $('#confirmDelete').click(function() {
        $.ajax({
            url: '{{ url("admin/sliding-texts") }}/' + deleteId,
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