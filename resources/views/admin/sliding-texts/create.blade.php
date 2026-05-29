@extends('admin.layouts.app')

@section('title', 'Add Sliding Text')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Add Sliding Text</h4>
                            <a href="{{ route('admin.sliding-texts.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('admin.sliding-texts.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Text *</label>
                                        <input type="text" class="form-control @error('text') is-invalid @enderror" 
                                               name="text" value="{{ old('text') }}" required>
                                        <small class="text-muted">e.g., 20+ Expert Instructors, Best Courses, etc.</small>
                                        @error('text')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Hover Text (Optional)</label>
                                        <input type="text" class="form-control" name="hover_text" value="{{ old('hover_text') }}">
                                        <small class="text-muted">Text shown on hover (data-hover attribute)</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Link URL (Optional)</label>
                                        <input type="url" class="form-control" name="link" value="{{ old('link') }}">
                                        <small class="text-muted">e.g., https://example.com or /courses</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Icon/Shape Image</label>
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                        <small class="text-muted">Recommended: 30x30px PNG/SVG</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', 0) }}">
                                        <small class="text-muted">Lower numbers appear first</small>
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
                                    <i class="fas fa-save me-1"></i> Add Sliding Text
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection