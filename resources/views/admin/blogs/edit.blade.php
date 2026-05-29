@extends('admin.layouts.app')

@section('title', 'Edit Blog')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Edit Blog</h4>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                               name="title" value="{{ old('title', $blog->title) }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Short Description</label>
                                        <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                                  name="short_description" rows="3">{{ old('short_description', $blog->short_description) }}</textarea>
                                        @error('short_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Content</label>
                                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                                  name="content" rows="15" id="editor">{{ old('content', $blog->content) }}</textarea>
                                        @error('content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meta Description</label>
                                        <textarea class="form-control" name="meta_description" rows="2">{{ old('meta_description', $blog->meta_description) }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Featured Image</label>
                                        @if($blog->featured_image)
                                            <div class="mb-2">
                                                <img src="{{ $blog->featured_image_url }}" style="max-width: 100%;" class="img-thumbnail">
                                                <button type="button" class="btn btn-sm btn-danger remove-image mt-2" data-type="featured">
                                                    Remove Image
                                                </button>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="featured_image" accept="image/*">
                                        <small class="text-muted">Leave empty to keep current image</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Author Name</label>
                                        <input type="text" class="form-control" name="author_name" value="{{ old('author_name', $blog->author_name) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Author Image</label>
                                        @if($blog->author_image)
                                            <div class="mb-2">
                                                <img src="{{ $blog->author_image_url }}" style="width: 50px; height: 50px; border-radius: 50%;" class="img-thumbnail">
                                                <button type="button" class="btn btn-sm btn-danger remove-image mt-2" data-type="author">
                                                    Remove Image
                                                </button>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="author_image" accept="image/*">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Author Designation</label>
                                        <input type="text" class="form-control" name="author_designation" value="{{ old('author_designation', $blog->author_designation) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Published Date</label>
                                        <input type="date" class="form-control" name="published_date" 
                                               value="{{ old('published_date', $blog->published_date ? $blog->published_date->format('Y-m-d') : date('Y-m-d')) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', $blog->sort_order) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" 
                                                   {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }}>
                                            <label class="form-check-label">Featured Blog</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                                   {{ old('is_active', $blog->is_active) ? 'checked' : '' }}>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Blog
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    // Initialize CKEditor
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo'],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            }
        })
        .then(editor => {
            console.log('CKEditor initialized successfully');
        })
        .catch(error => {
            console.error('CKEditor error:', error);
        });
    
    $(document).ready(function() {
        // Remove image functionality
        $('.remove-image').click(function(e) {
            e.preventDefault();
            let type = $(this).data('type');
            let button = $(this);
            
            if (confirm('Are you sure you want to remove this image?')) {
                let url = '/admin/blogs/{{ $blog->id }}/remove-image/' + type;
                
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            button.closest('.mb-3').find('img').remove();
                            button.remove();
                            alert('Image removed successfully!');
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to remove image: ' + (xhr.responseJSON?.message || 'Unknown error'));
                    }
                });
            }
        });
    });
</script>
@endsection