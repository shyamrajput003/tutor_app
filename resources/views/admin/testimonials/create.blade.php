@extends('admin.layouts.app')

@section('title', 'Add New Testimonial')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Add New Testimonial</h4>
                            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Client Name *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Designation</label>
                                        <input type="text" class="form-control" name="designation" value="{{ old('designation') }}">
                                        <small class="text-muted">e.g., UI/UX Designer, Software Engineer, Student</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Feedback *</label>
                                        <textarea class="form-control @error('feedback') is-invalid @enderror" 
                                                  name="feedback" rows="5" required>{{ old('feedback') }}</textarea>
                                        @error('feedback')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Rating *</label>
                                        <select class="form-select @error('rating') is-invalid @enderror" name="rating" required>
                                            <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5 Stars - Excellent</option>
                                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 Stars - Very Good</option>
                                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 Stars - Good</option>
                                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 Stars - Fair</option>
                                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 Star - Poor</option>
                                        </select>
                                        @error('rating')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Client Image</label>
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                        <small class="text-muted">Recommended: 100x100px (Square image)</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Icon Class</label>
                                        <input type="text" class="form-control" name="icon_class" value="{{ old('icon_class', 'icon-graduation-cap') }}">
                                        <small class="text-muted">e.g., icon-graduation-cap, icon-user, icon-star</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', 0) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" 
                                                   {{ old('is_featured') ? 'checked' : '' }}>
                                            <label class="form-check-label">Featured Testimonial</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <h6 class="mb-3">Social Links (Optional)</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="url" class="form-control" name="linkedin" value="{{ old('linkedin') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Facebook URL</label>
                                        <input type="url" class="form-control" name="facebook" value="{{ old('facebook') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Twitter URL</label>
                                        <input type="url" class="form-control" name="twitter" value="{{ old('twitter') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Instagram URL</label>
                                        <input type="url" class="form-control" name="instagram" value="{{ old('instagram') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Create Testimonial
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection