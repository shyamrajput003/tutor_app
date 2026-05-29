@extends('admin.layouts.app')

@section('title', 'Manage Package Durations')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Package Durations</h4>
                            <div>
                                <a href="{{ route('admin.package-durations.create') }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus me-1"></i> Add New Duration
                                </a>
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Packages
                                </a>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <form method="GET" class="row g-3">
                                    <div class="col-md-3">
                                        <select name="type" class="form-select form-select-sm">
                                            <option value="">All Types</option>
                                            <option value="test_series" {{ request('type') == 'test_series' ? 'selected' : '' }}>Test Series (Student)</option>
                                            <option value="teacher" {{ request('type') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="search" class="form-control form-control-sm" 
                                               placeholder="Search..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-filter me-1"></i> Filter
                                        </button>
                                    </div>
                                    <div class="col-md-2">
                                        <a href="{{ route('admin.package-durations.index') }}" class="btn btn-secondary btn-sm w-100">
                                            <i class="fas fa-redo me-1"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Durations Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Duration</th>
                                        <th>Days</th>
                                        <th>Actual Price</th>
                                        <th>Discount Price</th>
                                        <th>Final Price</th>
                                        <th>Discount %</th>
                                        <th>Status</th>
                                        <th>Sort</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($durations as $duration)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="select-checkbox" value="{{ $duration->id }}">
                                        </td>
                                        <td>{{ $duration->id }}</td>
                                        <td>
                                            <strong>{{ $duration->name }}</strong>
                                        </td>
                                        <td>
                                            @if($duration->type == 'test_series')
                                                <span class="badge badge-info">Student</span>
                                            @else
                                                <span class="badge badge-warning">Teacher</span>
                                            @endif
                                        </td>
                                        <td>{{ $duration->months }} month{{ $duration->months > 1 ? 's' : '' }}</td>
                                        <td>{{ $duration->days }} days</td>
                                        <td>₹{{ number_format($duration->actual_price, 2) }}</td>
                                        <td>
                                            @if($duration->discount_price)
                                                ₹{{ number_format($duration->discount_price, 2) }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-success">₹{{ number_format($duration->final_price, 2) }}</td>
                                        <td>
                                            @if($duration->discount_percentage > 0)
                                                <span class="badge badge-success">{{ $duration->discount_percentage }}%</span>
                                            @else
                                                <span class="badge badge-secondary">0%</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $duration->is_active ? 'badge-success' : 'badge-danger' }} status-badge" 
                                                  data-id="{{ $duration->id }}" style="cursor: pointer;">
                                                {{ $duration->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $duration->sort_order }}</td>
                                        <td>
                                            <a href="{{ route('admin.package-durations.edit', $duration->id) }}" 
                                               class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger delete-btn" 
                                                    data-id="{{ $duration->id }}" 
                                                    data-name="{{ $duration->name }}" 
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="13" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-clock fa-2x mb-3"></i>
                                                <p>No durations found.</p>
                                                <a href="{{ route('admin.package-durations.create') }}" class="btn btn-sm btn-primary">
                                                    Add your first duration
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $durations->links() }}
                        </div>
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
                <p class="text-danger"><small>Note: Durations used in any package cannot be deleted.</small></p>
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

    // Select all checkbox
    $('#selectAll').change(function() {
        $('.select-checkbox').prop('checked', $(this).is(':checked'));
    });

    // Delete button click
    $('.delete-btn').click(function() {
        deleteId = $(this).data('id');
        $('#deleteName').text($(this).data('name'));
        $('#deleteModal').modal('show');
    });

    // Confirm delete
    $('#confirmDelete').click(function() {
        if (!deleteId) return;
        
        $.ajax({
            url: '{{ url("admin/package-durations") }}/' + deleteId,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteModal').modal('hide');
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Failed to delete');
            }
        });
    });

    // Toggle status
    $('.status-badge').click(function() {
        let id = $(this).data('id');
        let badge = $(this);
        
        $.ajax({
            url: '{{ url("admin/package-durations") }}/' + id + '/toggle-status',
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    badge.toggleClass('badge-success badge-danger')
                         .text(response.is_active ? 'Active' : 'Inactive');
                }
            }
        });
    });
});
</script>
@endsection