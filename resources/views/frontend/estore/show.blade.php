@extends('frontend.layouts.app')

@section('title', $product->title . ' | E-Store')

@section('content')
<style>
/* Product Detail Styles */
.product-detail-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 24px;
    padding: 40px;
    color: white;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
}

.product-detail-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1%, transparent 1%);
    background-size: 50px 50px;
    animation: shimmer 20s linear infinite;
}

@keyframes shimmer {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

.product-main-image {
    width: 100%;
    max-width: 280px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    border: 3px solid white;
    transition: transform 0.3s ease;
}

.product-main-image:hover {
    transform: scale(1.02);
}

.images-gallery {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
}

.gallery-thumb {
    width: 65px;
    height: 65px;
    border-radius: 12px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.gallery-thumb:hover, .gallery-thumb.active {
    border-color: #ffc107;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.price-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    position: relative;
    overflow: hidden;
}

.price-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
}

.price-amount {
    font-size: 2.5rem;
    font-weight: 700;
    color: #28a745;
    margin: 15px 0;
}

.price-amount.free {
    color: #17a2b8;
}

.file-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    transition: all 0.3s;
    border: 1px solid #e0e0e0;
    margin-bottom: 20px;
    height: 100%;
    cursor: pointer;
}

.file-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: #667eea;
}

.file-icon-large {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin-bottom: 15px;
}

.file-card.pdf .file-icon-large {
    background: linear-gradient(135deg, #fff5f5, #ffe0e0);
    color: #f40f02;
}

.file-card.excel .file-icon-large {
    background: linear-gradient(135deg, #f0fff4, #e0f5e8);
    color: #1f724c;
}

.download-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 40px;
    transition: all 0.3s;
    display: inline-block;
    text-decoration: none;
    font-weight: 500;
    margin-top: 10px;
}

.download-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.download-btn.disabled {
    background: #6c757d;
    cursor: not-allowed;
    opacity: 0.7;
    pointer-events: none;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-list li {
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-list li:last-child {
    border-bottom: none;
}

.info-list li strong {
    color: #333;
    font-weight: 600;
}

.info-list li span {
    color: #666;
}

.related-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #e0e0e0;
    margin-bottom: 20px;
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.related-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.related-image {
    height: 140px;
    overflow: hidden;
    position: relative;
    background: #f3f5f9;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
    display: block;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-content {
    padding: 15px;
    min-width: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.related-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.4;
    color: #333;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.related-card-footer {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
    margin-top: 10px;
}

.related-price-wrap {
    min-width: 0;
    flex-shrink: 0;
}

.related-view-btn {
    width: 100%;
    text-align: center;
    white-space: nowrap;
    position: relative;
    z-index: 2;
}

@media (min-width: 992px) {
    .related-card-footer {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .related-view-btn {
        width: auto;
        flex-shrink: 0;
    }
}

.related-title a {
    color: #333;
    text-decoration: none;
}

.related-title a:hover {
    color: #667eea;
}

.files-section {
    background: #f8f9fa;
    border-radius: 20px;
    padding: 25px;
    margin-top: 20px;
    overflow-x: hidden;
}

.section-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
    color: #333;
    position: relative;
    padding-bottom: 10px;
}

.section-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 3px;
}

.file-list-item {
    background: white;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 12px;
    transition: all 0.3s;
    border: 1px solid #e0e0e0;
}

.file-list-item:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    border-color: #667eea;
}

.file-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.file-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.file-icon.pdf {
    background: linear-gradient(135deg, #fff5f5, #ffe0e0);
    color: #f40f02;
}

.file-icon.excel {
    background: linear-gradient(135deg, #f0fff4, #e0f5e8);
    color: #1f724c;
}

.file-details {
    flex: 1;
    min-width: 0;
    max-width: 100%;
}

.file-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
    word-break: break-word;
    overflow-wrap: anywhere;
    hyphens: auto;
}

.file-meta {
    font-size: 12px;
    color: #888;
}

.download-sm-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.download-sm-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.download-sm-btn.disabled {
    background: #6c757d;
    cursor: not-allowed;
    opacity: 0.7;
    pointer-events: none;
}

.preview-sm-btn {
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
    margin-right: 8px;
}

.preview-sm-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(17, 153, 142, 0.4);
    color: white;
    text-decoration: none;
}

.preview-sm-btn.disabled {
    background: #6c757d;
    cursor: not-allowed;
    opacity: 0.7;
    pointer-events: none;
}

.file-list-item .file-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}

@media (max-width: 575px) {
    .file-info {
        flex: 1 1 calc(100% - 128px);
        min-width: 0;
    }
}

.file-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
    margin-left: 8px;
}

.file-badge.pdf {
    background: #f40f0210;
    color: #f40f02;
}

.file-badge.excel {
    background: #1f724c10;
    color: #1f724c;
}

.buy-now-btn {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 16px;
    width: 100%;
    transition: all 0.3s;
}

.buy-now-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
}

.share-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    text-decoration: none;
}

.share-btn:hover {
    transform: translateY(-3px);
}

.share-btn.facebook {
    background: #3b5998;
    color: white;
}

.share-btn.twitter {
    background: #1da1f2;
    color: white;
}

.share-btn.whatsapp {
    background: #25d366;
    color: white;
}

.share-btn.email {
    background: #6c757d;
    color: white;
}

/* Modal Styles */
.payment-modal .modal-content {
    border-radius: 20px;
    overflow: hidden;
}

.payment-modal .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 20px 25px;
}

.payment-modal .modal-body {
    padding: 30px;
}

.payment-modal .form-control {
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    padding: 12px 15px;
}

.payment-modal .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.payment-summary {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
}

.payment-summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #dee2e6;
}

.payment-summary-item:last-child {
    border-bottom: none;
    font-weight: bold;
    font-size: 1.1rem;
    margin-top: 5px;
    padding-top: 15px;
}
.estore-show-wrap {
    position: relative;
    margin-top: 163px;
    padding-top: 30px;
    padding-bottom: clamp(40px, 6vw, 80px);
}

@media (max-width: 991px) {
    .estore-show-wrap {
        margin-top: 120px;
        padding-top: 16px;
        padding-bottom: 32px;
    }
}
</style>

<div class="container estore-show-wrap">
    <!-- Product Header -->
    <section class="product-detail-header">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="{{ $product->first_image_url }}" 
                     id="mainImage"
                     alt="{{ $product->title }}" 
                     class="product-main-image">
                
                @if($product->images_count > 1)
                <div class="images-gallery">
                    @foreach($product->image_urls as $index => $imgUrl)
                        <img src="{{ $imgUrl }}" 
                             class="gallery-thumb {{ $index == 0 ? 'active' : '' }}"
                             onclick="changeImage('{{ $imgUrl }}', this)"
                             alt="Thumbnail {{ $index + 1 }}">
                    @endforeach
                </div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($product->is_featured)
                        <span class="badge bg-warning text-dark px-3 py-2">
                            <i class="fas fa-star me-1"></i> Featured
                        </span>
                    @endif
                    <span class="badge {{ $product->pricing_type == 'free' ? 'bg-info' : 'bg-success' }} px-3 py-2">
                        {{ $product->pricing_type == 'free' ? 'FREE' : 'PAID' }}
                    </span>
                    <span class="badge bg-secondary px-3 py-2">
                        <i class="fas fa-eye me-1"></i> {{ $product->views_count ?? 0 }} views
                    </span>
                    <span class="badge bg-primary px-3 py-2">
                        <i class="fas fa-download me-1"></i> {{ $product->download_count ?? 0 }} downloads
                    </span>
                </div>
                
                <h1 class="text-white mb-3" style="font-size: 2rem;">{{ $product->title }}</h1>
                
                <div class="d-flex flex-wrap gap-3 mb-4">
                    @if($product->class)
                        <span class="badge bg-light text-dark px-3 py-2">
                            <i class="fas fa-graduation-cap text-primary me-1"></i> {{ $product->class }}
                        </span>
                    @endif
                    @if($product->subject)
                        <span class="badge bg-light text-dark px-3 py-2">
                            <i class="fas fa-book text-primary me-1"></i> {{ $product->subject }}
                        </span>
                    @endif
                </div>
                
                <p class="text-white-50 mb-0" style="font-size: 1rem; line-height: 1.6;">
                    {{ Str::limit($product->description ?? 'No description available.', 250) }}
                </p>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <section class="py-5">
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Full Description -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">📖 Description</h4>
                        <p class="text-muted" style="line-height: 1.8;">
                            {{ $product->description ?? 'No detailed description available for this product.' }}
                        </p>
                    </div>
                </div>
                
                <!-- Files Section -->
                <div class="files-section">
                    <h4 class="section-title">📁 Available Files</h4>
                    
                    @php
                        $hasFiles = false;
                    @endphp
                    
                    {{-- PDF Files --}}
                    @if($product->pdfs_count > 0)
                        @php $hasFiles = true; @endphp
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fas fa-file-pdf text-danger me-2"></i> 
                                PDF Documents 
                                <span class="badge bg-danger">{{ $product->pdfs_count }}</span>
                            </h5>
                            
                            @foreach($product->pdf_files_array as $index => $pdf)
                            <div class="file-list-item">
                                <div class="file-info">
                                    <div class="file-icon pdf">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="file-details">
                                        <div class="file-name">{{ basename($pdf) }}</div>
                                        <div class="file-meta">
                                            <i class="far fa-file me-1"></i> PDF Document
                                            @if($product->pdfs_count > 1)
                                                <span class="file-badge pdf">File {{ $index + 1 }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="file-actions">
                                    <a href="javascript:void(0)"
                                       class="preview-sm-btn preview-pdf"
                                       data-url="{{ route('estore.preview.page', array_merge(estore_route_params($product), ['index' => $index])) }}">
                                        <i class="fas fa-eye me-1"></i> Preview
                                    </a>
                                    <a href="javascript:void(0)"
                                       class="download-sm-btn download-pdf"
                                       data-url="{{ route('estore.download.pdf', ['product' => $product->id, 'index' => $index]) }}">
                                        <i class="fas fa-download me-1"></i> Download
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                    
                    {{-- Excel Files --}}
                    @if($product->excels_count > 0)
                        @php $hasFiles = true; @endphp
                        <div>
                            <h5 class="mb-3">
                                <i class="fas fa-file-excel text-success me-2"></i> 
                                Excel Documents 
                                <span class="badge bg-success">{{ $product->excels_count }}</span>
                            </h5>
                            
                            @foreach($product->excel_files_array as $index => $excel)
                            <div class="file-list-item">
                                <div class="file-info">
                                    <div class="file-icon excel">
                                        <i class="fas fa-file-excel"></i>
                                    </div>
                                    <div class="file-details">
                                        <div class="file-name">{{ basename($excel) }}</div>
                                        <div class="file-meta">
                                            <i class="far fa-file me-1"></i> Excel Document
                                            @if($product->excels_count > 1)
                                                <span class="file-badge excel">File {{ $index + 1 }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" 
                                   class="download-sm-btn download-excel"
                                   data-url="{{ route('estore.download.excel', ['product' => $product->id, 'index' => $index]) }}">
                                    <i class="fas fa-download me-1"></i> Download
                                </a>
                            </div>
                            @endforeach
                        </div>
                    @endif
                    
                    @if(!$hasFiles)
                        <div class="alert alert-info text-center py-4">
                            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                            <h6 class="mb-0">No files available for download at the moment.</h6>
                            <p class="small mt-2 mb-0">Please check back later or contact support.</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Price Card -->
                <div class="price-card">
                    <i class="fas fa-tag fa-2x text-primary mb-2"></i>
                    @if($product->pricing_type == 'free')
                        <div class="price-amount free">
                            <i class="fas fa-gift me-2"></i> FREE
                        </div>
                        <p class="text-muted mb-0">No cost. Download instantly!</p>
                    @else
                        <div class="price-amount">
                            ₹ {{ number_format($product->price, 2) }}
                        </div>
                        <p class="text-muted mb-3">One-time payment. Lifetime access.</p>
                        <button class="btn btn-success w-100 buy-now-btn" id="buyNowBtn">
                            <i class="fas fa-shopping-cart me-2"></i> Buy Now
                        </button>
                    @endif
                </div>
                
                <!-- Info Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i>Product Information
                        </h5>
                        <ul class="info-list">
                            <li><strong>📚 Class:</strong> <span>{{ $product->class ?? 'All Classes' }}</span></li>
                            <li><strong>📖 Subject:</strong> <span>{{ $product->subject ?? 'All Subjects' }}</span></li>
                            <li><strong>🌐 Language:</strong> <span>{{ $product->type == 'Other' ? $product->other_type : $product->type }}</span></li>
                            <li><strong>📄 Total Files:</strong> <span>{{ $product->pdfs_count + $product->excels_count }}</span></li>
                            <li><strong>📥 Total Downloads:</strong> <span>{{ $product->download_count ?? 0 }}</span></li>
                            <li><strong>👁️ Total Views:</strong> <span>{{ $product->views_count ?? 0 }}</span></li>
                            <li><strong>📅 Added on:</strong> <span>{{ $product->created_at->format('d M, Y') }}</span></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Share Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-share-alt text-primary me-2"></i>Share This Product
                        </h5>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                               target="_blank" class="share-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($product->title) }}&url={{ urlencode(url()->current()) }}" 
                               target="_blank" class="share-btn twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($product->title . ' - ' . url()->current()) }}" 
                               target="_blank" class="share-btn whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="mailto:?subject={{ urlencode($product->title) }}&body={{ urlencode(url()->current()) }}" 
                               class="share-btn email">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="py-5 bg-light" style="border-radius: 24px;">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold">You May Also Like</h3>
                <p class="text-muted">Similar products you might be interested in</p>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach($relatedProducts as $related)
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="related-card">
                        <div class="related-image">
                            <img src="{{ $related->first_image_url }}"
                                 alt="{{ $related->title }}"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/admin/images/default-product.jpg') }}';">
                        </div>
                        <div class="related-content">
                            <h6 class="related-title">
                                <a href="{{ estore_show_url($related) }}">{{ Str::limit($related->title, 60) }}</a>
                            </h6>
                            <div class="related-card-footer mt-auto">
                                <div class="related-price-wrap">
                                    @if($related->pricing_type == 'free')
                                        <span class="badge bg-info px-3 py-2">FREE</span>
                                    @else
                                        <span class="fw-bold text-success d-inline-block">₹{{ number_format($related->price, 2) }}</span>
                                    @endif
                                </div>
                                <a href="{{ estore_show_url($related) }}" class="btn btn-sm btn-outline-primary related-view-btn">
                                    View <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>

<!-- Payment Modal -->
<div class="modal fade payment-modal" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-shopping-cart me-2"></i> Complete Your Purchase
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <form id="paymentForm">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required 
                                       value="{{ old('name', auth()->user()->name ?? '') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" required 
                                       value="{{ old('email', auth()->user()->email ?? '') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone" required 
                                       value="{{ old('phone', auth()->user()->phone ?? '') }}">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="payment-summary">
                            <h6 class="mb-3 fw-bold">Order Summary</h6>
                            <div class="payment-summary-item">
                                <span>{{ Str::limit($product->title, 30) }}</span>
                                <span>₹{{ number_format($product->price, 2) }}</span>
                            </div>
                            <div class="payment-summary-item">
                                <span>Tax</span>
                                <span>₹0.00</span>
                            </div>
                            <div class="payment-summary-item">
                                <span>Total</span>
                                <span class="text-success">₹{{ number_format($product->price, 2) }}</span>
                            </div>
                        </div>
                        <div class="text-center">
                            <img src="https://test.payu.in/images/logo/payu_money.png" alt="PayU" height="35" class="mb-2">
                            <p class="text-muted small mb-0">Secure payment powered by PayU</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="proceedPaymentBtn">
                    <i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($product->price, 2) }}
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let hasPurchased = false;
const isLoggedIn = @json(auth()->check());
const buyUrl = @json(route('estore.buy', estore_route_params($product)));

function changeImage(url, element) {
    document.getElementById('mainImage').src = url;
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.classList.remove('active');
    });
    element.classList.add('active');
}

// Check purchase status
function checkPurchaseStatus() {
    fetch('{{ route("estore.check-purchase") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: {{ $product->id }} })
    })
    .then(response => response.json())
    .then(data => {
        hasPurchased = data.has_purchased;
        updateDownloadButtons();
    })
    .catch(error => console.error('Error:', error));
}

function updateDownloadButtons() {
    const isPaid = {{ $product->pricing_type == 'paid' ? 'true' : 'false' }};
    
    if (!isPaid || hasPurchased) {
        enableDownloads();
        if (isPaid && hasPurchased) $('#buyNowBtn').hide();
    } else {
        disableDownloads();
    }
}

function enableDownloads() {
    $('.download-pdf, .download-excel').each(function() {
        const url = $(this).data('url');
        $(this).attr('href', url);
        $(this).removeClass('disabled');
        $(this).off('click');
    });

    $('.preview-pdf').each(function() {
        const url = $(this).data('url');
        $(this).attr('href', url).attr('target', '_self');
        $(this).removeClass('disabled');
        $(this).off('click');
    });
}

function disableDownloads() {
    $('.download-pdf, .download-excel, .preview-pdf').each(function() {
        const isPreview = $(this).hasClass('preview-pdf');
        $(this).removeAttr('href').removeAttr('target');
        $(this).addClass('disabled');
        $(this).off('click').on('click', function(e) {
            e.preventDefault();
            if (!isLoggedIn) {
                window.location.href = buyUrl;
                return;
            }
            alert(isPreview
                ? 'Please purchase this product to preview files.'
                : 'Please purchase this product to download files.');
            $('#paymentModal').modal('show');
        });
    });
}

// Buy Now
$('#buyNowBtn').on('click', function() {
    if (!isLoggedIn) {
        window.location.href = buyUrl;
        return;
    }
    if (hasPurchased) {
        alert('You have already purchased this product!');
        enableDownloads();
        return;
    }
    $('#paymentModal').modal('show');
});

// If redirected back after login, open modal automatically
$(function () {
    const params = new URLSearchParams(window.location.search);
    if (params.get('buy') === '1') {
        $('#paymentModal').modal('show');
    }
});

// Proceed Payment
$('#proceedPaymentBtn').on('click', function() {
    const form = $('#paymentForm');
    let isValid = true;
    
    form.find('[required]').each(function() {
        if (!$(this).val().trim()) {
            $(this).addClass('is-invalid');
            isValid = false;
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    
    if (!isValid) {
        alert('Please fill all required fields.');
        return;
    }
    
    const email = $('#paymentForm [name="email"]').val();
    const phone = $('#paymentForm [name="phone"]').val();
    
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert('Please enter a valid email address.');
        return;
    }
    
    if (!/^\d{10}$/.test(phone)) {
        alert('Please enter a valid 10-digit phone number.');
        return;
    }
    
    $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');
    
    const formData = new FormData($('#paymentForm')[0]);
    const payload = {
        product_id: {{ $product->id }},
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        address: formData.get('address') || null,
        city: formData.get('city') || null,
        state: formData.get('state') || null,
        pincode: formData.get('pincode') || null,
    };

    fetch('{{ route("estore.payment.payu.create-order") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Create and auto-submit PayU form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = data.action_url;

            Object.entries(data.params).forEach(([k, v]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = k;
                input.value = v ?? '';
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        } else {
            alert(data.message || 'Failed to create payment order.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong. Please try again.');
    })
    .finally(() => {
        $('#proceedPaymentBtn').prop('disabled', false).html('<i class="fas fa-rupee-sign me-2"></i> Pay ₹{{ number_format($product->price, 2) }}');
    });
});

$(document).ready(function() {
    checkPurchaseStatus();
    $('.form-control').on('focus', function() {
        $(this).removeClass('is-invalid');
    });
});
</script>
@endsection