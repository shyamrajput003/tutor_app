@extends('teacher.layouts.app')

@section('title', $product->title . ' - Product Details')

@section('content')
<style>
.product-detail-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 25px;
    color: white;
    margin-bottom: 25px;
}

.product-images-gallery {
    display: flex;
    gap: 15px;
    overflow-x: auto;
    padding-bottom: 10px;
}

.product-image-large {
    width: 150px;
    height: 150px;
    border-radius: 10px;
    overflow: hidden;
    border: 3px solid white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    flex-shrink: 0;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.product-image-large:hover {
    transform: scale(1.05);
}

.product-image-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.file-preview {
    border: 2px dashed #ddd;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    transition: all 0.3s ease;
}

.file-preview:hover {
    border-color: #4CAF50;
    background: #f8fff8;
}

.file-preview i {
    font-size: 40px;
    margin-bottom: 10px;
}

.file-preview.pdf i { color: #f40f02; }
.file-preview.excel i { color: #1f724c; }

.info-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    border-left: 4px solid #4CAF50;
}

.info-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.info-value {
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.modal-image-preview {
    max-width: 90vw;
    max-height: 90vh;
    margin: auto;
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('teacher.estore.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Products
                </a>
            </div>
        </div>

        <div class="product-detail-header">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="product-images-gallery">
                        @forelse($product->image_urls as $imageUrl)
                            <div class="product-image-large" onclick="showImageModal('{{ $imageUrl }}')">
                                <img src="{{ $imageUrl }}" alt="Product Image {{ $loop->index + 1 }}">
                            </div>
                        @empty
                            <div class="product-image-large">
                                <img src="{{ asset('assets/admin/images/default-product.jpg') }}" alt="No Image">
                            </div>
                        @endforelse
                    </div>
                    <div class="text-center mt-2">
                        <small class="text-white">{{ $product->images_count }} image(s) available</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <h2 class="text-white mb-2">{{ $product->title }}</h2>
                    <div class="d-flex gap-3 mb-2">
                        {!! $product->status_badge !!}
                        @if($product->is_featured)
                            <span class="badge bg-warning">Featured</span>
                        @endif
                        {!! $product->price_display !!}
                    </div>
                    <p class="text-light mb-0">
                        <i class="fas fa-book me-2"></i> 
                        Class: {{ $product->class }} | Subject: {{ $product->subject }} | Language: {{ $product->type == 'Other' ? $product->other_type : $product->type }}
                    </p>
                </div>
                <div class="col-md-3 text-end">
                    <div class="action-buttons">
                        <a href="{{ route('teacher.estore.edit', $product->id) }}" class="btn btn-light">
                            <i class="fas fa-edit me-2"></i> Edit Product
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="info-card">
                    <div class="info-label">Description</div>
                    <div class="info-value">
                        {{ $product->description ?? 'No description provided.' }}
                    </div>
                </div>

                <div class="row">
                    @if($product->pdfs_count > 0)
                    <div class="col-12 mb-3">
                        <h5>PDF Files ({{ $product->pdfs_count }})</h5>
                        <div class="row">
                            @foreach($product->pdf_files_array as $index => $pdf)
                            <div class="col-md-6 mb-3">
                                <div class="file-preview pdf">
                                    <i class="fas fa-file-pdf"></i>
                                    <h6>PDF File {{ $index + 1 }}</h6>
                                    <p class="text-muted small mb-2">{{ basename($pdf) }}</p>
                                    <div class="btn-group">
                                        <a href="{{ asset('uploads/' . $pdf) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-eye me-1"></i> View
                                        </a>
                                        <a href="{{ asset('uploads/' . $pdf) }}" download class="btn btn-sm btn-danger">
                                            <i class="fas fa-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($product->excels_count > 0)
                    <div class="col-12 mb-3">
                        <h5>Excel Files ({{ $product->excels_count }})</h5>
                        <div class="row">
                            @foreach($product->excel_files_array as $index => $excel)
                            <div class="col-md-6 mb-3">
                                <div class="file-preview excel">
                                    <i class="fas fa-file-excel"></i>
                                    <h6>Excel File {{ $index + 1 }}</h6>
                                    <p class="text-muted small mb-2">{{ basename($excel) }}</p>
                                    <div class="btn-group">
                                        <a href="{{ asset('uploads/' . $excel) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-eye me-1"></i> View
                                        </a>
                                        <a href="{{ asset('uploads/' . $excel) }}" download class="btn btn-sm btn-success">
                                            <i class="fas fa-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($product->pdfs_count == 0 && $product->excels_count == 0)
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> No files uploaded for this product.
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Product Information</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <th>Class:</th>
                                <td>{{ $product->class }}</td>
                            </tr>
                            <tr>
                                <th>Subject:</th>
                                <td>{{ $product->subject }}</td>
                            </tr>
                            <tr>
                                <th>Language:</th>
                                <td>{{ $product->type == 'Other' ? $product->other_type : $product->type }}</td>
                            </tr>
                            <tr>
                                <th>Pricing Type:</th>
                                <td>{!! $product->price_display !!}</td>
                            </tr>
                            @if($product->pricing_type == 'paid')
                            <tr>
                                <th>Price:</th>
                                <td>₹{{ number_format($product->price, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Status:</th>
                                <td>{!! $product->status_badge !!}</td>
                            </tr>
                            <tr>
                                <th>Featured:</th>
                                <td>
                                    @if($product->is_featured)
                                        <span class="badge bg-warning">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Images Count:</th>
                                <td>{{ $product->images_count }}</td>
                            </tr>
                            <tr>
                                <th>PDF Files:</th>
                                <td>{{ $product->pdfs_count }}</td>
                            </tr>
                            <tr>
                                <th>Excel Files:</th>
                                <td>{{ $product->excels_count }}</td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{ $product->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td>{{ $product->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('teacher.estore.edit', $product->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit me-2"></i> Edit Product
                            </a>
                            <button type="button" class="btn btn-danger" onclick="deleteProduct({{ $product->id }})">
                                <i class="fas fa-trash me-2"></i> Delete Product
                            </button>
                            <a href="{{ route('teacher.estore.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- Image Preview Modal --}}
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script>
function showImageModal(imageUrl) {
    $('#modalImage').attr('src', imageUrl);
    $('#imageModal').modal('show');
}

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product? This will delete all associated files.')) {
        $.ajax({
            url: '{{ url("admin/estore") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    window.location.href = '{{ route("teacher.estore.index") }}';
                } else {
                    alert('Failed to delete product.');
                }
            },
            error: function() {
                alert('Error occurred while deleting.');
            }
        });
    }
}
</script>
@endsection