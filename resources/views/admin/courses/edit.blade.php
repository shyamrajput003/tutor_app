@extends('admin.layouts.app')

@section('title', 'Edit Course: ' . $course->title)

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

.feature-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    margin-right: 8px;
}

.feature-badge.active {
    background: #4CAF50;
    color: white;
}

.feature-badge.inactive {
    background: #f0f0f0;
    color: #666;
}

.material-section {
    transition: all 0.3s ease;
}

.material-section:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.current-file {
    background: #e8f5e9;
    padding: 8px 12px;
    border-radius: 6px;
    margin-bottom: 10px;
}

.current-file a {
    color: #2e7d32;
    text-decoration: none;
}

.current-file a:hover {
    text-decoration: underline;
}

/* Hide CKEditor outdated-version security alert */
.cke_notifications_area,
.cke_notification,
.cke_notification_warning {
    display: none !important;
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">
                            Edit Course: {{ $course->title }}
                        </h4>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.courses.update', $course->id) }}" 
                              method="POST" enctype="multipart/form-data" id="courseForm" novalidate>
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-lg-8">
                                    <!-- Basic Information -->
                                    <div class="form-section">
                                        <h5>Basic Information</h5>
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Course Title *</label>
                                                <input type="text" class="form-control" 
                                                       name="title" value="{{ old('title', $course->title) }}" required>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Category *</label>
                                                <select class="form-control" name="category_id" id="category_id" required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" 
                                                            {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Subcategory</label>
                                                <select class="form-control" name="subcategory_id" id="subcategory_id">
                                                    <option value="">Select Subcategory</option>
                                                    @if(isset($subcategories))
                                                        @foreach($subcategories as $subcategory)
                                                            <option value="{{ $subcategory->id }}" 
                                                                {{ old('subcategory_id', $course->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                                                {{ $subcategory->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3" style="display:none;">
                                                <label class="form-label">Instructor *</label>
                                                <select class="form-control" name="teacher_id" required>
                                                    <option value="">Select Instructor</option>
                                                    @foreach($instructors as $instructor)
                                                        <option value="{{ $instructor->id }}" 
                                                            {{ old('teacher_id', $course->teacher_id) == $instructor->id ? 'selected' : '' }}>
                                                            {{ $instructor->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Short Description *</label>
                                                <textarea class="form-control" name="short_description" rows="2" maxlength="500" required>{{ old('short_description', $course->short_description) }}</textarea>
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Full Description *</label>
                                                <textarea class="form-control" name="description" rows="6" id="description">{{ old('description', $course->description) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Course Content -->
                                    <div class="form-section" style="display:none;">
                                        <h5>Course Content</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Duration *</label>
                                                <input type="text" class="form-control" name="duration" value="{{ old('duration', $course->duration) }}" required>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Total Lessons *</label>
                                                <input type="number" class="form-control" name="total_lessons" value="{{ old('total_lessons', $course->total_lessons) }}" min="0" required>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Total Quizzes *</label>
                                                <input type="number" class="form-control" name="total_quizzes" value="{{ old('total_quizzes', $course->total_quizzes) }}" min="0" required>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Access Duration (Days)</label>
                                                <input type="number" class="form-control" name="access_duration_days" value="{{ old('access_duration_days', $course->access_duration_days) }}">
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Course Requirements</label>
                                                <textarea class="form-control" name="requirements" rows="3">{{ old('requirements', $course->requirements) }}</textarea>
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Learning Outcomes</label>
                                                <textarea class="form-control" name="learning_outcomes" rows="3">{{ old('learning_outcomes', $course->learning_outcomes) }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- SEO Section -->
                                    <div class="form-section">
                                        <h5>SEO Settings</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Meta Title</label>
                                                <input type="text" class="form-control" name="meta_title" value="{{ old('meta_title', $course->meta_title) }}">
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Meta Keywords</label>
                                                <input type="text" class="form-control" name="meta_keywords" value="{{ old('meta_keywords', $course->meta_keywords) }}">
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Meta Description</label>
                                                <textarea class="form-control" name="meta_description" rows="3">{{ old('meta_description', $course->meta_description) }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-lg-4">
                                    <!-- Pricing -->
                                    <div class="form-section">
                                        <h5>Pricing</h5>
                                        <div class="price-section">
                                            <div class="mb-3">
                                                <label class="form-label">Course Type</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="is_free" id="free" value="1" 
                                                           {{ old('is_free', $course->is_free) == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="free">
                                                        <strong class="text-success">Free Course</strong>
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_free" id="paid" value="0" 
                                                           {{ old('is_free', $course->is_free) == 0 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="paid">
                                                        <strong class="text-warning">Paid Course</strong>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div id="priceFields" style="{{ old('is_free', $course->is_free) == 0 ? '' : 'display: none;' }}">
                                                <div class="mb-3">
                                                    <label class="form-label">Regular Price (₹)</label>
                                                    <input type="number" step="0.01" class="form-control" name="price" id="price" value="{{ old('price', $course->price) }}" min="0">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Discount Price (₹)</label>
                                                    <input type="number" step="0.01" class="form-control" name="discount_price" id="discount_price" value="{{ old('discount_price', $course->discount_price) }}" min="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Media -->
                                    <div class="form-section">
                                        <h5>Media</h5>
                                        <div class="mb-3">
                                            <label class="form-label">Thumbnail Image</label>
                                            <input type="file" class="form-control" name="thumbnail" id="thumbnail" accept="image/*">
                                            <div class="preview-image mt-2" id="thumbnailPreview">
                                                @if($course->thumbnail)
                                                    <img src="{{ $course->thumbnail_url }}" alt="Thumbnail">
                                                @else
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <p>Thumbnail Preview</p>
                                                    </div>
                                                @endif
                                            </div>
                                            @if($course->thumbnail)
                                                <small class="text-muted">Current: {{ basename($course->thumbnail) }}</small>
                                            @endif
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Cover Image</label>
                                            <input type="file" class="form-control" name="cover_image" id="cover_image" accept="image/*">
                                            <div class="preview-image mt-2" id="coverImagePreview">
                                                @if($course->cover_image)
                                                    <img src="{{ $course->cover_image_url }}" alt="Cover Image">
                                                @else
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <p>Cover Image Preview</p>
                                                    </div>
                                                @endif
                                            </div>
                                            @if($course->cover_image)
                                                <small class="text-muted">Current: {{ basename($course->cover_image) }}</small>
                                            @endif
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Video Preview URL</label>
                                            <input type="url" class="form-control" name="video_preview_url" value="{{ old('video_preview_url', $course->video_preview_url) }}">
                                        </div>
                                    </div>

                                    <!-- Course Materials Section -->
                                    <div class="form-section">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5>Course Materials (PDF)</h5>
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
                                            @if($course->materials && count($course->materials) > 0)
                                                @foreach($course->materials as $index => $material)
                                                <div class="material-section card mb-3" data-id="{{ $material->id }}">
                                                    <div class="card-header bg-light">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-0">Material <span class="material-index">{{ $index + 1 }}</span></h6>
                                                            <div>
                                                                <button type="button" class="btn btn-danger btn-sm delete-material" data-id="{{ $material->id }}">
                                                                    <i class="fas fa-trash"></i> Remove
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" class="form-control" 
                                                                       name="existing_materials[{{ $material->id }}][title]" 
                                                                       value="{{ $material->title }}" required>
                                                            </div>
                                                            
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Access Type</label>
                                                                <select class="form-select" name="existing_materials[{{ $material->id }}][access_type]" required>
                                                                    <option value="free" {{ $material->access_type == 'free' ? 'selected' : '' }}>Free for everyone</option>
                                                                    <option value="paid" {{ $material->access_type == 'paid' ? 'selected' : '' }}>Paid students only</option>
                                                                    <option value="enrolled" {{ $material->access_type == 'enrolled' ? 'selected' : '' }}>Enrolled students only</option>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label">Description (Optional)</label>
                                                                <textarea class="form-control" name="existing_materials[{{ $material->id }}][description]" rows="2">{{ $material->description }}</textarea>
                                                            </div>
                                                            
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Sort Order</label>
                                                                <input type="number" class="form-control" 
                                                                       name="existing_materials[{{ $material->id }}][sort_order]" 
                                                                       value="{{ $material->sort_order ?? 0 }}" min="0">
                                                            </div>
                                                            
                                                            <div class="col-md-12">
                                                                @if($material->file_path)
                                                                    <div class="current-file">
                                                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                                                        <a href="{{ $material->file_url }}" target="_blank">
                                                                            {{ $material->file_name ?? basename($material->file_path) }}
                                                                        </a>
                                                                        <small class="text-muted ms-2">({{ $material->file_size_formatted }})</small>
                                                                    </div>
                                                                @endif
                                                                <input type="hidden" name="existing_materials[{{ $material->id }}][existing_file]" value="{{ $material->file_path }}">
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
                                                        <h6 class="mb-0">New Material <span class="material-index">1</span></h6>
                                                        <button type="button" class="btn btn-danger btn-sm remove-material">
                                                            <i class="fas fa-trash"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Title *</label>
                                                            <input type="text" class="form-control material-title" name="new_materials[__INDEX__][title]" required>
                                                        </div>
                                                        
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Access Type *</label>
                                                            <select class="form-select material-access-type" name="new_materials[__INDEX__][access_type]" required>
                                                                <option value="free">Free for everyone</option>
                                                                <option value="paid">Paid students only</option>
                                                                <option value="enrolled" selected>Enrolled students only</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">Description (Optional)</label>
                                                            <textarea class="form-control material-description" name="new_materials[__INDEX__][description]" rows="2"></textarea>
                                                        </div>
                                                        
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">PDF File *</label>
                                                            <input type="file" class="form-control material-file" name="new_materials[__INDEX__][file]" accept=".pdf" required>
                                                            <small class="text-muted">Maximum file size: 10MB. Only PDF files are allowed.</small>
                                                        </div>
                                                        
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Sort Order</label>
                                                            <input type="number" class="form-control material-sort-order" name="new_materials[__INDEX__][sort_order]" value="0" min="0">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Settings -->
                                    <div class="form-section">
                                        <h5>Settings</h5>
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="radio" name="status" id="active" value="1" 
                                                       {{ old('status', $course->status) == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="active">
                                                    <span class="feature-badge active">Active</span>
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="inactive" value="0" 
                                                       {{ old('status', $course->status) == 0 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="inactive">
                                                    <span class="feature-badge inactive">Inactive</span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" 
                                                       {{ old('is_featured', $course->is_featured) == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_featured">Mark as Featured</label>
                                            </div>
                                            
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_popular" id="is_popular" value="1" 
                                                       {{ old('is_popular', $course->is_popular) == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_popular">Mark as Popular</label>
                                            </div>
                                            
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="certificate_available" id="certificate_available" value="1" 
                                                       {{ old('certificate_available', $course->certificate_available) == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="certificate_available">Certificate Available</label>
                                            </div>
                                            
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="lifetime_access" id="lifetime_access" value="1" 
                                                       {{ old('lifetime_access', $course->lifetime_access) == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="lifetime_access">Lifetime Access</label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Sort Order</label>
                                            <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', $course->sort_order) }}" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-section">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i> Back to Courses
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i> Update Course
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Edit Material Modal -->
<div class="modal fade" id="editMaterialModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Material</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editMaterialForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="edit_material_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" id="edit_title" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Access Type *</label>
                            <select class="form-select" id="edit_access_type" required>
                                <option value="free">Free for everyone</option>
                                <option value="paid">Paid students only</option>
                                <option value="enrolled">Enrolled students only</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="edit_description" rows="3"></textarea>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" class="form-control" id="edit_sort_order" min="0">
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Current PDF File</label>
                            <div id="current_file_display" class="mb-2"></div>
                            <label class="form-label">Replace with New PDF (Optional)</label>
                            <input type="file" class="form-control" id="edit_file" accept=".pdf">
                            <small class="text-muted">Leave empty to keep current file. Max size: 10MB</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
$(document).ready(function() {
    CKEDITOR.config.versionCheck = false;

    // Initialize CKEditor
    CKEDITOR.replace('description', {
        height: 300,
        versionCheck: false,
        removePlugins: 'versioncheck',
        toolbar: [
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
            { name: 'links', items: ['Link', 'Unlink'] },
            { name: 'insert', items: ['Image', 'Table', 'HorizontalRule'] },
            { name: 'styles', items: ['Format'] },
            { name: 'tools', items: ['Maximize'] }
        ]
    });
    
    // Handle free/paid toggle
    $('input[name="is_free"]').change(function() {
        if ($(this).val() === '0') {
            $('#priceFields').slideDown();
        } else {
            $('#priceFields').slideUp();
        }
    });
    
    // Load subcategories
    $('#category_id').change(function() {
        const categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: '/admin/courses/get-subcategories/' + categoryId,
                type: 'GET',
                success: function(response) {
                    const subcategorySelect = $('#subcategory_id');
                    subcategorySelect.empty().append('<option value="">Select Subcategory</option>');
                    if (response.success && response.subcategories.length > 0) {
                        $.each(response.subcategories, function(index, subcategory) {
                            subcategorySelect.append(`<option value="${subcategory.id}">${subcategory.name}</option>`);
                        });
                    }
                }
            });
        }
    });
    
    // Image preview
    $('#thumbnail').change(function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#thumbnailPreview').html('<img src="' + e.target.result + '" alt="Thumbnail">');
            }
            reader.readAsDataURL(file);
        }
    });
    
    $('#cover_image').change(function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#coverImagePreview').html('<img src="' + e.target.result + '" alt="Cover Image">');
            }
            reader.readAsDataURL(file);
        }
    });
    
    // ================ MATERIALS MANAGEMENT ================
    let newMaterialCount = $('#materialsContainer .material-section').length;
    
    // Add new material
    $('#addMaterialBtn').click(function() {
        const template = $('#materialTemplate').html();
        const newHtml = template.replace(/__INDEX__/g, newMaterialCount);
        $('#materialsContainer').append(newHtml);
        newMaterialCount++;
        updateMaterialIndices();
    });
    
    // Remove new material (only for unsaved ones)
    $(document).on('click', '.remove-material', function() {
        $(this).closest('.material-section').remove();
        updateMaterialIndices();
    });
    
    // Update indices
    function updateMaterialIndices() {
        let index = 0;
        $('#materialsContainer .material-section').each(function() {
            $(this).find('.material-index').text(index + 1);
            index++;
        });
        newMaterialCount = $('#materialsContainer .material-section').length;
    }
    
    // Edit material
    $(document).on('click', '.edit-material', function() {
        const id = $(this).data('id');
        const title = $(this).data('title');
        const description = $(this).data('description');
        const accessType = $(this).data('access_type');
        const sortOrder = $(this).data('sort_order');
        const filePath = $(this).data('file_path');
        
        $('#edit_material_id').val(id);
        $('#edit_title').val(title);
        $('#edit_description').val(description || '');
        $('#edit_access_type').val(accessType);
        $('#edit_sort_order').val(sortOrder);
        
        if (filePath) {
            const fileName = filePath.split('/').pop();
            $('#current_file_display').html(`
                <a href="/storage/${filePath}" target="_blank" class="text-danger">
                    <i class="fas fa-file-pdf me-1"></i> ${fileName}
                </a>
            `);
        } else {
            $('#current_file_display').html('<span class="text-muted">No file uploaded</span>');
        }
        
        $('#editMaterialModal').modal('show');
    });
    
    // Submit edit material via AJAX
    $('#editMaterialForm').submit(function(e) {
        e.preventDefault();
        
        const materialId = $('#edit_material_id').val();
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        formData.append('title', $('#edit_title').val());
        formData.append('description', $('#edit_description').val());
        formData.append('access_type', $('#edit_access_type').val());
        formData.append('sort_order', $('#edit_sort_order').val());
        
        const fileInput = $('#edit_file')[0];
        if (fileInput.files.length > 0) {
            formData.append('file', fileInput.files[0]);
        }
        
        $.ajax({
            url: '/admin/courses/delete-material/' + materialId,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message || 'Failed to update material');
                }
            },
            error: function(xhr) {
                let message = 'Failed to update material';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                alert(message);
            }
        });
    });
    
    // Form validation before submit
    $('#courseForm').submit(function(e) {
        let isValid = true;
        let errors = [];
        
        // Validate new materials
        $('.material-section').each(function(index) {
            const title = $(this).find('.material-title').val();
            const file = $(this).find('.material-file')[0];
            
            if (title && title.trim() !== '') {
                if (file && file.files.length > 0) {
                    const fileObj = file.files[0];
                    if (fileObj.type !== 'application/pdf') {
                        errors.push(`Material ${index + 1}: Only PDF files are allowed`);
                        isValid = false;
                    }
                    if (fileObj.size > 10 * 1024 * 1024) {
                        errors.push(`Material ${index + 1}: File size should be less than 10MB`);
                        isValid = false;
                    }
                } else {
                    errors.push(`Material ${index + 1}: PDF file is required`);
                    isValid = false;
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert(errors.join('\n'));
            return false;
        }
        
        // Validate discount price
        const isPaid = $('input[name="is_free"]:checked').val() === '0';
        if (isPaid) {
            const price = parseFloat($('#price').val()) || 0;
            const discountPrice = parseFloat($('#discount_price').val()) || 0;
            
            if (price <= 0) {
                e.preventDefault();
                alert('Please enter a valid price for paid course');
                return false;
            }
            
            if (discountPrice > 0 && discountPrice >= price) {
                e.preventDefault();
                alert('Discount price must be less than regular price');
                return false;
            }
        }
        
        return true;
    });
});
</script>
@endsection