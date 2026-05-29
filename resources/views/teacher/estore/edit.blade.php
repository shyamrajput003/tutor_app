@extends('teacher.layouts.app')

@section('title', 'Edit Product: ' . $product->title)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">
                                <i class="fas fa-edit text-primary me-2"></i>
                                Edit Product: {{ $product->title }}
                            </h4>
                            <a href="{{ route('teacher.estore.show', $product->id) }}" class="btn btn-info">
                                <i class="fas fa-eye me-2"></i> View Product
                            </a>
                        </div>

                        <form action="{{ route('teacher.estore.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Class Field -->
                                <div class="col-md-6 mb-3">
                                    <label for="class" class="form-label">Class *</label>
                                    <select class="form-select @error('class') is-invalid @enderror" 
                                            id="class" name="class" required>
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->class_name }}" 
                                                {{ old('class', $product->class) == $class->class_name ? 'selected' : '' }}>
                                                {{ $class->class_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Subject Field -->
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <select class="form-select @error('subject') is-invalid @enderror" 
                                            id="subject" name="subject" required>
                                        <option value="">Select Subject</option>
                                        @foreach($selectedClassSubjects as $subject)
                                            <option value="{{ $subject }}" 
                                                {{ old('subject', $product->subject) == $subject ? 'selected' : '' }}>
                                                {{ $subject }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Language Field -->
                                <div class="col-md-6 mb-3">
                                    <label for="type" class="form-label">Language *</label>
                                    <select class="form-select @error('type') is-invalid @enderror" 
                                            id="type" name="type" required>
                                        <option value="">Select Language</option>
                                        <option value="English" {{ old('type', $product->type ?? '') == 'English' ? 'selected' : '' }}>English</option>
                                        <option value="Hindi" {{ old('type', $product->type ?? '') == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                                        <option value="Other" {{ old('type', $product->type ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Other Type Field -->
                                <div class="col-md-6 mb-3" id="otherTypeSection" 
                                     style="{{ old('type', $product->type ?? '') == 'Other' ? '' : 'display: none;' }}">
                                    <label for="other_type" class="form-label">Specify Type *</label>
                                    <input type="text" class="form-control @error('other_type') is-invalid @enderror" 
                                           id="other_type" name="other_type" value="{{ old('other_type', $product->other_type ?? '') }}" 
                                           placeholder="Please specify the type">
                                    @error('other_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Product Title -->
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label">Product Title *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $product->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Pricing Type -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pricing Type *</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="pricing_type" 
                                                   id="free" value="free" {{ old('pricing_type', $product->pricing_type) == 'free' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="free">Free</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="pricing_type" 
                                                   id="paid" value="paid" {{ old('pricing_type', $product->pricing_type) == 'paid' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="paid">Paid</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Price Section -->
                                <div class="col-md-6 mb-3" id="priceSection" 
                                     style="{{ old('pricing_type', $product->pricing_type) == 'free' ? 'display: none;' : '' }}">
                                    <label for="price" class="form-label">Price (₹) *</label>
                                    <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $product->price) }}">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Current Images Display -->
                                @if($product->images && count(json_decode($product->images, true) ?? []) > 0)
                                <div class="col-12 mb-3">
                                    <label class="form-label">Current Images</label>
                                    <div class="row">
                                        @foreach(json_decode($product->images, true) as $index => $image)
                                        <div class="col-md-2 mb-2">
                                            <div class="position-relative">
                                                <img src="{{ asset('uploads/' . $image) }}" 
                                                     style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                                <div class="form-check mt-1">
                                                    <input type="checkbox" name="delete_images[]" value="{{ $image }}" 
                                                           class="form-check-input" id="delete_image_{{ $index }}">
                                                    <label class="form-check-label small" for="delete_image_{{ $index }}">
                                                        Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">Check images you want to delete</small>
                                </div>
                                @endif

                                <!-- Multiple Images Upload -->
                                <div class="col-12 mb-3">
                                    <label for="images" class="form-label">Add New Images (Multiple)</label>
                                    <input type="file" class="form-control @error('images.*') is-invalid @enderror" 
                                           id="images" name="images[]" accept="image/*" multiple>
                                    @error('images.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">JPG, PNG, WEBP (Max 2MB each). You can add multiple images.</small>
                                    <div id="imagePreview" class="mt-2"></div>
                                </div>

                                <!-- ========== PDF SECTION - SINGLE FILE UPLOAD ========== -->
                                <!-- Current PDFs Display -->
                                @if($product->pdf_files && count(json_decode($product->pdf_files, true) ?? []) > 0)
                                <div class="col-12 mb-3">
                                    <label class="form-label">Current PDF Files</label>
                                    <div id="existingPdfList">
                                        @foreach(json_decode($product->pdf_files, true) as $index => $pdf)
                                        <div class="mb-2 existing-pdf-item" data-pdf-path="{{ $pdf }}">
                                            <div class="d-flex align-items-center justify-content-between p-2 border rounded">
                                                <div>
                                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                                    {{ basename($pdf) }}
                                                    <small class="text-muted ms-2">(Existing)</small>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-danger remove-existing-pdf" data-path="{{ $pdf }}">
                                                    <i class="fas fa-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Single PDF Upload - Auto upload on select -->
                                <div class="col-12 mb-3">
                                    <label for="pdf_file" class="form-label">Add New PDF File</label>
                                    <input type="file" class="form-control @error('pdf_file') is-invalid @enderror" 
                                           id="pdf_file" name="pdf_file" accept=".pdf">
                                    @error('pdf_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">PDF only (Max 10MB). File will be uploaded immediately when selected.</small>
                                    <div id="pdfUploadStatus" class="mt-2"></div>
                                </div>

                                <!-- Newly Uploaded PDFs List -->
                                <div class="col-12 mb-3" id="newPdfsSection" style="display: none;">
                                    <label class="form-label">Newly Uploaded PDF Files</label>
                                    <div id="newPdfList"></div>
                                </div>

                                <!-- Hidden inputs to store PDF data -->
                                <input type="hidden" name="uploaded_pdfs" id="uploaded_pdfs" value="[]">
                                <input type="hidden" name="deleted_pdfs" id="deleted_pdfs" value="[]">
                                <!-- ========== END PDF SECTION ========== -->

                                <!-- Current Excel Files Display -->
                                @if($product->excel_files && count(json_decode($product->excel_files, true) ?? []) > 0)
                                <div class="col-12 mb-3">
                                    <label class="form-label">Current Excel Files</label>
                                    @foreach(json_decode($product->excel_files, true) as $index => $excel)
                                    <div class="mb-2">
                                        <div class="d-flex align-items-center justify-content-between p-2 border rounded">
                                            <div>
                                                <i class="fas fa-file-excel text-success me-2"></i>
                                                {{ basename($excel) }}
                                            </div>
                                            <div class="form-check">
                                                <input type="checkbox" name="delete_excel_files[]" value="{{ $excel }}" 
                                                       class="form-check-input" id="delete_excel_{{ $index }}">
                                                <label class="form-check-label small" for="delete_excel_{{ $index }}">
                                                    Delete
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif

                                <!-- Multiple Excel Upload -->
                                <div class="col-12 mb-3">
                                    <label for="excel_files" class="form-label">Add New Excel Files (Multiple)</label>
                                    <input type="file" class="form-control @error('excel_files.*') is-invalid @enderror" 
                                           id="excel_files" name="excel_files[]" accept=".xls,.xlsx,.csv" multiple>
                                    @error('excel_files.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">XLS, XLSX, CSV (Max 5MB each). You can add multiple Excel files.</small>
                                    <div id="excelPreview" class="mt-2"></div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="1" {{ old('status', $product->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $product->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <!-- Featured -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" 
                                               id="is_featured" name="is_featured" value="1" 
                                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">
                                            Mark as Featured Product
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 justify-content-end mt-4">
                                <a href="{{ route('teacher.estore.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // ========== PDF UPLOAD FUNCTIONALITY - SINGLE FILE ==========
    let uploadedPdfs = [];
    let deletedPdfs = [];
    
    // Load existing PDFs into uploadedPdfs array
    function loadExistingPdfs() {
        @if($product->pdf_files && count(json_decode($product->pdf_files, true) ?? []) > 0)
            @foreach(json_decode($product->pdf_files, true) as $pdf)
                uploadedPdfs.push('{{ $pdf }}');
            @endforeach
            $('#uploaded_pdfs').val(JSON.stringify(uploadedPdfs));
        @endif
    }
    
    loadExistingPdfs();
    
    // Show status message
    function showStatus(message, type = 'info') {
        let icon = type === 'error' ? '❌' : (type === 'success' ? '✅' : '⏳');
        let color = type === 'error' ? 'danger' : (type === 'success' ? 'success' : 'info');
        $('#pdfUploadStatus').html(`
            <div class="alert alert-${color} alert-dismissible fade show mb-2 py-2">
                ${icon} ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        // Auto hide after 3 seconds for success/error
        if (type !== 'info') {
            setTimeout(() => {
                $('#pdfUploadStatus').fadeOut();
            }, 3000);
        }
    }
    
    // Handle single PDF file upload - Upload immediately when selected
    $('#pdf_file').on('change', function() {
        let file = this.files[0];
        
        if (!file) return;
        
        // Validate file type
        if (file.type !== 'application/pdf') {
            showStatus('Please select a valid PDF file', 'error');
            $(this).val('');
            return;
        }
        
        // Validate file size (10MB)
        if (file.size > 10 * 1024 * 1024) {
            showStatus('File size must be less than 10MB', 'error');
            $(this).val('');
            return;
        }
        
        // Show uploading status
        showStatus(`Uploading ${file.name}...`, 'info');
        
        let formData = new FormData();
        formData.append('file', file);
        
        $.ajax({
            url: "{{ route('teacher.estore.upload.pdf') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(res) {
                if (res.success) {
                    // Add to array
                    uploadedPdfs.push(res.path);
                    $('#uploaded_pdfs').val(JSON.stringify(uploadedPdfs));
                    
                    // Show success message
                    showStatus(`✅ ${res.name} uploaded successfully!`, 'success');
                    
                    // Add to new PDFs list
                    $('#newPdfList').append(`
                        <div class="p-2 border rounded mb-2 new-pdf-item" data-pdf-path="${res.path}">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            ${res.name}
                            <button type="button" class="btn btn-sm btn-danger float-end remove-new-pdf" data-path="${res.path}">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    `);
                    $('#newPdfsSection').show();
                    
                    // Clear the file input
                    $('#pdf_file').val('');
                } else {
                    showStatus('Failed to upload PDF: ' + (res.error || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.error || 'Server error';
                showStatus('Error uploading PDF: ' + errorMsg, 'error');
            }
        });
    });
    
    // Remove newly uploaded PDF
    $(document).on('click', '.remove-new-pdf', function() {
        let path = $(this).data('path');
        
        // Remove from array
        let index = uploadedPdfs.indexOf(path);
        if (index !== -1) {
            uploadedPdfs.splice(index, 1);
            $('#uploaded_pdfs').val(JSON.stringify(uploadedPdfs));
        }
        
        // Remove from UI
        $(this).closest('.new-pdf-item').remove();
        
        if ($('#newPdfList').children().length === 0) {
            $('#newPdfsSection').hide();
        }
        
        showStatus('PDF removed', 'info');
    });
    
    // Remove existing PDF (mark for deletion)
    $(document).on('click', '.remove-existing-pdf', function() {
        let path = $(this).data('path');
        let $item = $(this).closest('.existing-pdf-item');
        
        // Add to deleted PDFs array
        deletedPdfs.push(path);
        $('#deleted_pdfs').val(JSON.stringify(deletedPdfs));
        
        // Remove from uploadedPdfs array
        let index = uploadedPdfs.indexOf(path);
        if (index !== -1) {
            uploadedPdfs.splice(index, 1);
            $('#uploaded_pdfs').val(JSON.stringify(uploadedPdfs));
        }
        
        // Remove from UI with animation
        $item.fadeOut(300, function() {
            $(this).remove();
        });
        
        showStatus('PDF marked for deletion', 'info');
    });
    
    // ========== IMAGE PREVIEW ==========
    $('#images').on('change', function() {
        $('#imagePreview').empty();
        const files = Array.from(this.files);
        
        files.forEach((file, index) => {
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').append(`
                        <div class="preview-item d-inline-block me-2 mb-2" style="position: relative;">
                            <img src="${e.target.result}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                            <span class="badge bg-primary position-absolute top-0 start-0">${index + 1}</span>
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // ========== EXCEL PREVIEW ==========
    $('#excel_files').on('change', function() {
        $('#excelPreview').empty();
        const files = Array.from(this.files);
        
        files.forEach((file, index) => {
            $('#excelPreview').append(`
                <div class="preview-item d-inline-block me-2 mb-2 p-2 border rounded">
                    <i class="fas fa-file-excel text-success me-2"></i>
                    ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)
                    <span class="badge bg-primary ms-2">${index + 1}</span>
                </div>
            `);
        });
    });
    
    // ========== LOAD SUBJECTS WHEN CLASS CHANGES ==========
    $('#class').change(function() {
        const className = $(this).val();
        const subjectSelect = $('#subject');
        const currentSubject = '{{ $product->subject }}';
        
        if (!className) {
            subjectSelect.html('<option value="">Select Subject</option>');
            return;
        }
        
        $.ajax({
            url: '{{ route("teacher.estore.get-subjects", ":class") }}'.replace(':class', encodeURIComponent(className)),
            type: 'GET',
            success: function(response) {
                let options = '<option value="">Select Subject</option>';
                if (response.success && response.subjects) {
                    response.subjects.forEach(function(subject) {
                        let selected = (subject === currentSubject) ? 'selected' : '';
                        options += `<option value="${subject}" ${selected}>${subject}</option>`;
                    });
                }
                subjectSelect.html(options);
            },
            error: function() {
                subjectSelect.html('<option value="">Error loading subjects</option>');
            }
        });
    });
    
    // ========== TOGGLE PRICE SECTION ==========
    $('input[name="pricing_type"]').change(function() {
        if ($(this).val() === 'free') {
            $('#priceSection').slideUp();
            $('#price').removeAttr('required');
        } else {
            $('#priceSection').slideDown();
            $('#price').attr('required', true);
        }
    });
    
    // ========== TOGGLE OTHER TYPE SECTION ==========
    $('#type').change(function() {
        const selectedType = $(this).val();
        const otherTypeSection = $('#otherTypeSection');
        
        if (selectedType === 'Other') {
            otherTypeSection.slideDown();
            $('#other_type').attr('required', true);
        } else {
            otherTypeSection.slideUp();
            $('#other_type').removeAttr('required');
            $('#other_type').val('');
        }
    });
});
</script>

<style>
.preview-item {
    position: relative;
}
.preview-item .badge {
    font-size: 10px;
    padding: 2px 6px;
}
.alert {
    font-size: 14px;
}
</style>
@endsection