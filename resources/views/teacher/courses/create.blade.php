@extends('teacher.layouts.app')

@section('title', isset($course) ? 'Edit Course' : 'Create Course')

@section('content')
<style>
.form-section {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.form-section h5 {
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}

.preview-image {
    width: 100%;
    height: 200px;
    border: 2px dashed #ddd;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 15px;
    background: #f9f9f9;
}

.preview-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
}

.price-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">
                            <i class="fas {{ isset($course) ? 'fa-edit' : 'fa-plus-circle' }} me-2"></i>
                            {{ isset($course) ? 'Edit Course' : 'Create New Course' }}
                        </h4>
                        
                        <form action="{{ isset($course) ? route('teacher.courses.update', $course->id) : route('teacher.courses.store') }}" 
                              method="POST" enctype="multipart/form-data" id="courseForm">
                            @csrf
                            @if(isset($course))
                                @method('PUT')
                            @endif
                            
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-lg-8">
                                    <!-- Basic Information -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-info-circle me-2"></i> Basic Information</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Course Title *</label>
                                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                                   name="title" value="{{ old('title', $course->title ?? '') }}" 
                                                   placeholder="Enter course title" required>
                                            @error('title')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Category *</label>
                                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                                        name="category_id" id="category_id" required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" 
                                                            {{ (old('category_id', $course->category_id ?? '') == $category->id) ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Subcategory</label>
                                                <select class="form-select @error('subcategory_id') is-invalid @enderror" 
                                                        name="subcategory_id" id="subcategory_id">
                                                    <option value="">Select Subcategory</option>
                                                    @if(isset($course) && $course->subcategory_id)
                                                        <option value="{{ $course->subcategory_id }}" selected>
                                                            {{ $course->subcategory->name ?? '' }}
                                                        </option>
                                                    @endif
                                                    @if(isset($subcategories))
                                                        @foreach($subcategories as $subcategory)
                                                            <option value="{{ $subcategory->id }}">
                                                                {{ $subcategory->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('subcategory_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Short Description *</label>
                                            <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                                      name="short_description" rows="2" maxlength="500" 
                                                      placeholder="Brief description of the course" required>{{ old('short_description', $course->short_description ?? '') }}</textarea>
                                            @error('short_description')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Maximum 500 characters</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Full Description *</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      name="description" rows="6" id="description" 
                                                      placeholder="Detailed course description">{{ old('description', $course->description ?? '') }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Course Content -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-book me-2"></i> Course Content</h5>
                                    </div>

                                    <!-- SEO Settings -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-search me-2"></i> SEO Settings</h5>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Meta Title</label>
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                                   name="meta_title" value="{{ old('meta_title', $course->meta_title ?? '') }}" 
                                                   maxlength="255">
                                            @error('meta_title')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Meta Description</label>
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                      name="meta_description" rows="3" maxlength="500">{{ old('meta_description', $course->meta_description ?? '') }}</textarea>
                                            @error('meta_description')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Meta Keywords</label>
                                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" 
                                                   name="meta_keywords" value="{{ old('meta_keywords', $course->meta_keywords ?? '') }}" 
                                                   maxlength="255" placeholder="Comma separated keywords">
                                            @error('meta_keywords')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Course Features -->
                                </div>

                                <!-- Right Column -->
                                <div class="col-lg-4">
                                    <!-- Pricing -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-tag me-2"></i> Pricing</h5>
                                        <div class="price-section">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Course Type</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="is_free" id="free" value="1" 
                                                           {{ (old('is_free', $course->is_free ?? 1) == 1) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="free">
                                                        <strong class="text-success">Free Course</strong>
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_free" id="paid" value="0" 
                                                           {{ (old('is_free', $course->is_free ?? 1) == 0) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="paid">
                                                        <strong class="text-warning">Paid Course</strong>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div id="priceFields" style="{{ (old('is_free', $course->is_free ?? 1) == 0) ? '' : 'display: none;' }}">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Regular Price (₹) *</label>
                                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                                           name="price" id="price" value="{{ old('price', $course->price ?? '') }}" min="0">
                                                    @error('price')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Discount Price (₹)</label>
                                                    <input type="number" step="0.01" class="form-control @error('discount_price') is-invalid @enderror" 
                                                           name="discount_price" id="discount_price" value="{{ old('discount_price', $course->discount_price ?? '') }}" min="0">
                                                    @error('discount_price')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Media -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-image me-2"></i> Media</h5>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Thumbnail Image</label>
                                            <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" 
                                                   name="thumbnail" id="thumbnail" accept="image/*">
                                            @error('thumbnail')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            <div class="preview-image mt-2" id="thumbnailPreview">
                                                @if(isset($course) && $course->thumbnail)
                                                    <img src="{{ $course->thumbnail_url }}" alt="Thumbnail">
                                                @else
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <p>Thumbnail Preview</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Cover Image</label>
                                            <input type="file" class="form-control @error('cover_image') is-invalid @enderror" 
                                                   name="cover_image" id="cover_image" accept="image/*">
                                            @error('cover_image')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            <div class="preview-image mt-2" id="coverImagePreview">
                                                @if(isset($course) && $course->cover_image)
                                                    <img src="{{ $course->cover_image_url }}" alt="Cover Image">
                                                @else
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <p>Cover Image Preview</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Video Preview URL</label>
                                            <input type="url" class="form-control @error('video_preview_url') is-invalid @enderror" 
                                                   name="video_preview_url" value="{{ old('video_preview_url', $course->video_preview_url ?? '') }}" 
                                                   placeholder="https://youtube.com/embed/...">
                                            @error('video_preview_url')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Course Materials Section -->
                                    <div class="form-section">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5><i class="fas fa-file-pdf me-2"></i> Course Materials (PDF)</h5>
                                            <button type="button" class="btn btn-success btn-sm" id="addMaterialBtn">
                                                <i class="fas fa-plus me-2"></i> Add PDF
                                            </button>
                                        </div>
                                        
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Add multiple PDF materials for your course. You can set different access levels for each PDF.
                                        </div>
                                        
                                        <!-- Materials Container -->
                                        <div id="materialsContainer" class="mb-3">
                                            @if(isset($course) && $course->materials && count($course->materials) > 0)
                                                @foreach($course->materials as $index => $material)
                                                <div class="material-section card mb-3" data-index="{{ $index }}">
                                                    <div class="card-header bg-light">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-0">Material <span class="material-index">{{ $index + 1 }}</span></h6>
                                                            <button type="button" class="btn btn-danger btn-sm remove-material" data-id="{{ $material->id }}">
                                                                <i class="fas fa-trash"></i> Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fw-semibold">Title *</label>
                                                                <input type="text" class="form-control material-title" 
                                                                       name="materials[{{ $index }}][title]" 
                                                                       value="{{ $material->title }}">
                                                                <input type="hidden" name="materials[{{ $index }}][id]" value="{{ $material->id }}">
                                                            </div>
                                                            
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label fw-semibold">Description (Optional)</label>
                                                                <textarea class="form-control material-description" 
                                                                          name="materials[{{ $index }}][description]" 
                                                                          rows="2">{{ $material->description }}</textarea>
                                                            </div>
                                                            
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label fw-semibold">PDF File (Leave empty to keep existing file)</label>
                                                                @if($material->file_path)
                                                                    <div class="mb-2">
                                                                        <a href="{{ $material->file_url }}" target="_blank" class="text-success">
                                                                            <i class="fas fa-file-pdf me-1"></i> Current: {{ $material->file_name ?? basename($material->file_path) }}
                                                                        </a>
                                                                        <small class="text-muted ms-2">({{ $material->file_size_formatted }})</small>
                                                                    </div>
                                                                    <input type="hidden" name="materials[{{ $index }}][existing_file]" value="{{ $material->file_path }}">
                                                                @endif
                                                                <input type="file" class="form-control material-file" 
                                                                       name="materials[{{ $index }}][file]" 
                                                                       accept=".pdf">
                                                                <small class="text-muted">Maximum file size: 10MB. Only PDF files are allowed.</small>
                                                            </div>
                                                            
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fw-semibold">Sort Order</label>
                                                                <input type="number" class="form-control material-sort-order" 
                                                                       name="materials[{{ $index }}][sort_order]" 
                                                                       value="{{ $material->sort_order ?? 0 }}" min="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        
                                        <!-- Materials Template (Hidden) -->
                                        <div id="materialTemplate" style="display: none;">
                                            <div class="material-section card mb-3">
                                                <div class="card-header bg-light">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0">Material <span class="material-index">1</span></h6>
                                                        <button type="button" class="btn btn-danger btn-sm remove-material">
                                                            <i class="fas fa-trash"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Title *</label>
                                                            <input type="text" class="form-control material-title" name="materials[__INDEX__][title]">
                                                        </div>
                                                        
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label fw-semibold">Description (Optional)</label>
                                                            <textarea class="form-control material-description" name="materials[__INDEX__][description]" rows="2"></textarea>
                                                        </div>
                                                        
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label fw-semibold">PDF File *</label>
                                                            <input type="file" class="form-control material-file" name="materials[__INDEX__][file]" accept=".pdf">
                                                            <small class="text-muted">Maximum file size: 10MB. Only PDF files are allowed.</small>
                                                        </div>
                                                        
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Sort Order</label>
                                                            <input type="number" class="form-control material-sort-order" name="materials[__INDEX__][sort_order]" value="0" min="0">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Settings -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-cog me-2"></i> Settings</h5>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Status</label>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="radio" name="status" id="active" value="1" 
                                                       {{ (old('status', $course->status ?? 1) == 1) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="active">
                                                    <span class="feature-badge active">
                                                        <i class="fas fa-check-circle"></i> Active
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="inactive" value="0" 
                                                       {{ (old('status', $course->status ?? 1) == 0) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="inactive">
                                                    <span class="feature-badge inactive">
                                                        <i class="fas fa-times-circle"></i> Inactive
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" 
                                                       {{ (old('is_featured', $course->is_featured ?? 0) == 1) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_featured">
                                                    <strong>Mark as Featured</strong>
                                                </label>
                                            </div>
                                            
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_popular" id="is_popular" value="1" 
                                                       {{ (old('is_popular', $course->is_popular ?? 0) == 1) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_popular">
                                                    <strong>Mark as Popular</strong>
                                                </label>
                                            </div>
                                            
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="certificate_available" id="certificate_available" value="1" 
                                                       {{ (old('certificate_available', $course->certificate_available ?? 0) == 1) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="certificate_available">
                                                    <strong>Certificate Available</strong>
                                                </label>
                                            </div>
                                            
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="lifetime_access" id="lifetime_access" value="1" 
                                                       {{ (old('lifetime_access', $course->lifetime_access ?? 1) == 1) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="lifetime_access">
                                                    <strong>Lifetime Access</strong>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Sort Order</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   name="sort_order" value="{{ old('sort_order', $course->sort_order ?? 0) }}" min="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i> Cancel
                                        </a>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas {{ isset($course) ? 'fa-save' : 'fa-plus' }} me-2"></i>
                                            {{ isset($course) ? 'Update Course' : 'Create Course' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
// Handle free/paid toggle
$('input[name="is_free"]').change(function() {
    if ($(this).val() === '0') {
        $('#priceFields').slideDown();
    } else {
        $('#priceFields').slideUp();
    }
});

// Image preview handlers
document.getElementById('thumbnail').addEventListener('change', function(e) {
    const preview = document.getElementById('thumbnailPreview');
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Thumbnail">`;
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});

document.getElementById('cover_image').addEventListener('change', function(e) {
    const preview = document.getElementById('coverPreview');
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Cover">`;
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});

// Load subcategories when category changes
document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subcategorySelect = document.getElementById('subcategory_id');
    
    if (!categoryId) {
        subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        return;
    }

    fetch(`{{ url('teacher/courses/get-subcategories') }}/${categoryId}`)
        .then(response => response.json())
        .then(data => {
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            data.forEach(subcategory => {
                const option = document.createElement('option');
                option.value = subcategory.id;
                option.textContent = subcategory.name;
                subcategorySelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error:', error));
});

// Course Materials Handling
let materialCount = $('#materialsContainer .material-section').length;

$('#addMaterialBtn').click(function() {
    const template = $('#materialTemplate').html();
    const newHtml = template.replace(/__INDEX__/g, materialCount);
    $('#materialsContainer').append(newHtml);
    materialCount++;
    updateMaterialIndices();
});

// Remove material section
$(document).on('click', '.remove-material', function() {
    const $section = $(this).closest('.material-section');
    const materialId = $(this).data('id');
    
    if (materialId) {
        // Delete from server if it's an existing material
        if (confirm('Are you sure you want to delete this material?')) {
            $.ajax({
                url: '/teacher/courses/delete-material/' + materialId,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        $section.remove();
                        updateMaterialIndices();
                        showToast('success', response.message);
                    } else {
                        showToast('error', response.message);
                    }
                },
                error: function() {
                    showToast('error', 'Failed to delete material');
                }
            });
        }
    } else {
        $section.remove();
        updateMaterialIndices();
    }
});

// Update material indices
function updateMaterialIndices() {
    let index = 0;
    $('#materialsContainer .material-section').each(function() {
        $(this).find('.material-index').text(index + 1);
        $(this).find('input, select, textarea').each(function() {
            const name = $(this).attr('name');
            if (name) {
                const newName = name.replace(/materials\[\d+\]/, `materials[${index}]`);
                $(this).attr('name', newName);
            }
        });
        $(this).attr('data-index', index);
        index++;
    });
    materialCount = index;
}

// Toast function
function showToast(type, message) {
    const toast = $(`
        <div class="toast align-items-center text-white bg-${type} border-0 show" role="alert" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);
    $('body').append(toast);
    setTimeout(() => toast.remove(), 5000);
}
</script>

@endsection
