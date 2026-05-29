@extends('admin.layouts.app')

@section('title', 'E-Store Products')

@section('content')
<style>
.product-table img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.file-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
    margin-right: 3px;
}

.file-badge.pdf { background: #f40f02; color: white; }
.file-badge.excel { background: #1f724c; color: white; }

/* Filter Section Styles */
.filter-section {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 25px;
    border: 1px solid #e9ecef;
}

.filter-label {
    font-size: 12px;
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.active-filter-badge {
    background: #e7f3ff;
    border: 1px solid #b8daff;
    color: #004085;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    margin-right: 8px;
    margin-bottom: 8px;
    display: inline-block;
}

.action-buttons {
    display: flex;
    gap: 5px;
}

.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        {{-- Header with Stats --}}
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                            <div>
                                <h4 class="card-title mb-1">
                                    <i class="fas fa-store text-success me-2"></i>
                                    E-Store Products
                                </h4>
                                <p class="text-muted mb-0">Manage your digital products</p>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <a href="{{ route('admin.estore.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i> Add New Product
                                </a>
                            </div>
                        </div>

                        {{-- Quick Stats --}}
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Total Products</h6>
                                        <h3 class="mb-0">{{ \App\Models\EstoreProduct::count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Active Products</h6>
                                        <h3 class="mb-0">{{ \App\Models\EstoreProduct::where('status', true)->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Free Products</h6>
                                        <h3 class="mb-0">{{ \App\Models\EstoreProduct::where('pricing_type', 'free')->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Paid Products</h6>
                                        <h3 class="mb-0">{{ \App\Models\EstoreProduct::where('pricing_type', 'paid')->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Filter Section --}}
                        <div class="filter-section">
                            <form method="GET" action="{{ route('admin.estore.index') }}" id="filterForm">
                                <div class="row g-3">
                                    {{-- Title Filter --}}
                                    <div class="col-md-3">
                                        <div class="filter-label">Search by Title</div>
                                        <input type="text" class="form-control" name="title" 
                                               placeholder="Enter product title..." 
                                               value="{{ request('title') }}">
                                    </div>
                                    
                                    {{-- Class Filter --}}
                                    <div class="col-md-2">
                                        <div class="filter-label">Class</div>
                                        <select class="form-select" name="class" id="class_filter">
                                            <option value="">All Classes</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->class_name }}" 
                                                    {{ request('class') == $class->class_name ? 'selected' : '' }}>
                                                    {{ $class->class_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    {{-- Subject Filter --}}
                                    <div class="col-md-2">
                                        <div class="filter-label">Subject</div>
                                        <select class="form-select" name="subject" id="subject_filter">
                                            <option value="">All Subjects</option>
                                            @foreach($subjects as $subject)
                                                <option value="{{ $subject }}" 
                                                    {{ request('subject') == $subject ? 'selected' : '' }}>
                                                    {{ $subject }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    {{-- Status Filter --}}
                                    <div class="col-md-2">
                                        <div class="filter-label">Status</div>
                                        <select class="form-select" name="status">
                                            <option value="">All Status</option>
                                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    
                                    {{-- Price Type Filter --}}
                                    <div class="col-md-2">
                                        <div class="filter-label">Price Type</div>
                                        <select class="form-select" name="price_type">
                                            <option value="">All Prices</option>
                                            <option value="free" {{ request('price_type') == 'free' ? 'selected' : '' }}>Free</option>
                                            <option value="paid" {{ request('price_type') == 'paid' ? 'selected' : '' }}>Paid</option>
                                        </select>
                                    </div>
                                    
                                    {{-- Filter Buttons --}}
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100" title="Apply Filters">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>


                        {{-- Active Filters Display --}}
                        @if(request()->hasAny(['title', 'category_id', 'subcategory_id', 'status', 'price_type']))
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center">
                                <span class="me-2"><i class="fas fa-filter text-primary"></i> Active Filters:</span>
                                
                                @if(request('title'))
                                    <span class="active-filter-badge">
                                        <i class="fas fa-heading me-1"></i> Title: "{{ request('title') }}"
                                        <a href="{{ route('admin.estore.index', array_merge(request()->except(['title', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('category_id') && $categories->find(request('category_id')))
                                    <span class="active-filter-badge">
                                        <i class="fas fa-folder me-1"></i> Category: {{ $categories->find(request('category_id'))->name }}
                                        <a href="{{ route('admin.estore.index', array_merge(request()->except(['category_id', 'subcategory_id', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('subcategory_id') && $subcategories->find(request('subcategory_id')))
                                    <span class="active-filter-badge">
                                        <i class="fas fa-tag me-1"></i> Subcategory: {{ $subcategories->find(request('subcategory_id'))->name }}
                                        <a href="{{ route('admin.estore.index', array_merge(request()->except(['subcategory_id', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('status'))
                                    <span class="active-filter-badge">
                                        <i class="fas fa-circle me-1"></i> Status: {{ ucfirst(request('status')) }}
                                        <a href="{{ route('admin.estore.index', array_merge(request()->except(['status', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('price_type'))
                                    <span class="active-filter-badge">
                                        <i class="fas fa-tag me-1"></i> Type: {{ ucfirst(request('price_type')) }}
                                        <a href="{{ route('admin.estore.index', array_merge(request()->except(['price_type', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                <a href="{{ route('admin.estore.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                                    <i class="fas fa-undo me-1"></i> Clear All
                                </a>
                            </div>
                        </div>
                        @endif

                        {{-- Products Table --}}
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Language</th>
                                        <th>Price</th>
                                        <th>Files</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <img src="{{ $product->first_image_url }}" alt="{{ $product->title }}" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <strong>{{ $product->title }}</strong>
                                            @if($product->is_featured)
                                                <span class="badge bg-warning ms-1">Featured</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->class ?? 'N/A' }}</td>
                                        <td>{{ $product->subject ?? 'N/A' }}</td>
                                        <td>
                                            @if($product->type == 'Other' && $product->other_type)
                                                {{ $product->other_type }}
                                            @else
                                                {{ $product->type }}
                                            @endif
                                        </td>
                                        <td>{!! $product->price_display !!}</td>
                                        <td>
                                            <div class="d-flex gap-1 flex-wrap">
                                                @if($product->images_count > 0)
                                                    <span class="file-badge" style="background: #4caf50; color: white;">
                                                        <i class="fas fa-image"></i> {{ $product->images_count }}
                                                    </span>
                                                @endif
                                                
                                                @if($product->pdfs_count > 0)
                                                    <span class="file-badge pdf">
                                                        <i class="fas fa-file-pdf"></i> {{ $product->pdfs_count }}
                                                    </span>
                                                @endif
                                                
                                                @if($product->excels_count > 0)
                                                    <span class="file-badge excel">
                                                        <i class="fas fa-file-excel"></i> {{ $product->excels_count }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input toggle-status" type="checkbox" 
                                                       data-id="{{ $product->id }}"
                                                       {{ $product->status ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.estore.show', $product->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-success estore-payments-btn"
                                                    data-id="{{ $product->id }}"
                                                    data-title="{{ $product->title }}"
                                                    title="Payments">
                                                <i class="fas fa-rupee-sign"></i>
                                            </button>
                                            <a href="{{ route('admin.estore.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger delete-product" data-id="{{ $product->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No products found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination with Info --}}
                        @if($products->hasPages() || $products->total() > 0)
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} 
                                of {{ $products->total() }} entries
                            </div>
                            <div>
                                {{ $products->appends(request()->query())->links() }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to delete this product?</p>
                <p class="text-danger small mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    This action cannot be undone. All associated files will be permanently removed.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    <i class="fas fa-trash me-1"></i> Delete Product
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Payments Modal --}}
<div class="modal fade" id="estorePaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    E-Store Payments
                    <span class="text-muted fw-normal" id="estorePaymentsTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="estorePaymentsBody" class="py-2">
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

{{-- Success/Error Toast Container --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;"></div>

<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
<script>
$(document).ready(function() {
    let deleteId = null;
    let paymentsProductId = null;

    // Delete product
    $('.delete-product').click(function() {
        deleteId = $(this).data('id');
        $('#deleteModal').modal('show');
    });

    // Payments modal
    $(document).on('click', '.estore-payments-btn', function() {
        paymentsProductId = $(this).data('id');
        const title = $(this).data('title') ? ' - ' + $(this).data('title') : '';
        $('#estorePaymentsTitle').text(title);
        $('#estorePaymentsBody').html('<div class="text-center text-muted"><i class="fas fa-spinner fa-spin me-2"></i> Loading...</div>');
        $('#estorePaymentsModal').modal('show');

        const url = '{{ route("admin.estore.payments", ":id") }}'.replace(':id', paymentsProductId);
        $.ajax({
            url: url,
            type: 'GET',
            success: function(resp) {
                if (resp && resp.success) {
                    $('#estorePaymentsBody').html(resp.html);
                } else {
                    $('#estorePaymentsBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
                }
            },
            error: function() {
                $('#estorePaymentsBody').html('<div class="alert alert-danger mb-0">Unable to load payments.</div>');
            }
        });
    });

    $('#confirmDelete').click(function() {
        if (!deleteId) return;
        
        const deleteBtn = $(this);
        deleteBtn.html('<i class="fas fa-spinner fa-spin me-1"></i> Deleting...').prop('disabled', true);
        
        $.ajax({
            url: '{{ url("admin/estore") }}/' + deleteId,
            type: 'DELETE',
            data: { 
                _token: '{{ csrf_token() }}' 
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message || 'Product deleted successfully!');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showToast('error', response.message || 'Failed to delete product.');
                    deleteBtn.html('Delete Product').prop('disabled', false);
                    $('#deleteModal').modal('hide');
                }
            },
            error: function(xhr) {
                let message = 'Error occurred while deleting.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showToast('error', message);
                deleteBtn.html('Delete Product').prop('disabled', false);
                $('#deleteModal').modal('hide');
            }
        });
    });

    // Toggle status
    $('.toggle-status').change(function() {
        const checkbox = $(this);
        const productId = checkbox.data('id');
        const originalState = checkbox.prop('checked');
        
        $.ajax({
            url: '{{ url("admin/estore/toggle-status") }}/' + productId,
            type: 'PUT',
            data: { 
                _token: '{{ csrf_token() }}' 
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message || 'Status updated successfully!');
                } else {
                    checkbox.prop('checked', !originalState);
                    showToast('error', response.message || 'Failed to update status.');
                }
            },
            error: function() {
                checkbox.prop('checked', !originalState);
                showToast('error', 'Failed to update status. Please try again.');
            }
        });
    });

    // Auto-submit form when filters change (optional - remove if not wanted)
    $('#category_filter, #subcategory_filter, select[name="status"], select[name="price_type"]').change(function() {
        $('#filterForm').submit();
    });

    // Toast function
    function showToast(type, message) {
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type} border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        $('.toast-container').html(toastHtml);
        
        setTimeout(() => {
            $('.toast').toast('hide');
        }, 5000);
    }

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endsection