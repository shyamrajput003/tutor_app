{{-- resources/views/admin/sliding-texts/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Edit Sliding Text')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Edit Sliding Text</h4>
                            <a href="{{ route('admin.sliding-texts.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('admin.sliding-texts.update', $slidingText->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Text *</label>
                                        <input type="text" class="form-control @error('text') is-invalid @enderror" 
                                               name="text" value="{{ old('text', $slidingText->text) }}" required>
                                        @error('text')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Hover Text (Optional)</label>
                                        <input type="text" class="form-control" name="hover_text" 
                                               value="{{ old('hover_text', $slidingText->hover_text) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Link URL (Optional)</label>
                                        <input type="url" class="form-control" name="link" 
                                               value="{{ old('link', $slidingText->link) }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Icon/Shape Image</label>
                                        @if($slidingText->image)
                                            <div class="mb-2">
                                                <img src="{{ $slidingText->image_url }}" style="width: 50px; height: 50px; object-fit: contain;" class="img-thumbnail">
                                                <button type="button" class="btn btn-sm btn-danger remove-image mt-2 d-block">
                                                    Remove Image
                                                </button>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                        <small class="text-muted">Leave empty to keep current image</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="sort_order" 
                                               value="{{ old('sort_order', $slidingText->sort_order) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                                   {{ old('is_active', $slidingText->is_active) ? 'checked' : '' }}>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Sliding Text
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    $('.remove-image').click(function() {
        if (confirm('Are you sure you want to remove this image?')) {
            $.ajax({
                url: '{{ route("admin.sliding-texts.remove-image", $slidingText->id) }}',
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });
});
</script>
@endsection