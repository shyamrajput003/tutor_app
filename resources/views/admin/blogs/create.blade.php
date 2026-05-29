{{-- resources/views/admin/blogs/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Add New Blog')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Add New Blog</h4>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                               name="title" value="{{ old('title') }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Short Description</label>
                                        <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                                  name="short_description" rows="3">{{ old('short_description') }}</textarea>
                                        @error('short_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Content</label>
                                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                                  name="content" rows="15" id="editor">{{ old('content') }}</textarea>
                                        @error('content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" name="meta_title" value="{{ old('meta_title') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meta Description</label>
                                        <textarea class="form-control" name="meta_description" rows="2">{{ old('meta_description') }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" name="meta_keywords" value="{{ old('meta_keywords') }}">
                                        <small class="text-muted">Comma separated keywords</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Featured Image</label>
                                        <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                                               name="featured_image" accept="image/*">
                                        @error('featured_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Recommended: 800x500px</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Author Name</label>
                                        <input type="text" class="form-control" name="author_name" value="{{ old('author_name') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Author Image</label>
                                        <input type="file" class="form-control" name="author_image" accept="image/*">
                                        <small class="text-muted">Recommended: 100x100px</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Author Designation</label>
                                        <input type="text" class="form-control" name="author_designation" value="{{ old('author_designation') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Published Date</label>
                                        <input type="date" class="form-control" name="published_date" 
                                               value="{{ old('published_date', date('Y-m-d')) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', 0) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" 
                                                   {{ old('is_featured') ? 'checked' : '' }}>
                                            <label class="form-check-label">Featured Blog</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Create Blog
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Include CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>
@endsection