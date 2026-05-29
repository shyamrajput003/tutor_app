@extends('admin.layouts.app')

@section('title', 'Create Test Series')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Create New Test Series</h4>
                        
                        <form action="{{ route('admin.test-series.store') }}" method="POST" id="testSeriesForm">
                            @csrf
                            
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-8">
                                    <!-- Basic Information -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Basic Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="title" class="form-label">Test Series Title *</label>
                                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                                           id="title" name="title" value="{{ old('title') }}" required>
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label for="category_id" class="form-label">Category *</label>
                                                    <select class="form-select @error('category_id') is-invalid @enderror" 
                                                            id="category_id" name="category_id" required>
                                                        <option value="">Select Category</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('category_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label for="subcategory_id" class="form-label">Subcategory</label>
                                                    <select class="form-select @error('subcategory_id') is-invalid @enderror" 
                                                            id="subcategory_id" name="subcategory_id">
                                                        <option value="">Select Subcategory</option>
                                                    </select>
                                                    @error('subcategory_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="col-md-12 mb-3">
                                                    <label for="description" class="form-label">Description</label>
                                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Test Details (Auto-calculated) -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Test Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <strong>Auto-calculated:</strong> Total Questions, Total Marks and Passing Marks will be automatically calculated when you add questions. Each question has marks - their sum = Total Marks. Passing Marks = 35% of Total Marks.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SEO Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">SEO Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="meta_title" class="form-label">Meta Title</label>
                                                    <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                                           id="meta_title" name="meta_title" value="{{ old('meta_title') }}" maxlength="255">
                                                    @error('meta_title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                                    <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror"
                                                           id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords') }}"
                                                           placeholder="keyword1, keyword2, keyword3" maxlength="255">
                                                    @error('meta_keywords')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-12 mb-3">
                                                    <label for="meta_description" class="form-label">Meta Description</label>
                                                    <textarea class="form-control @error('meta_description') is-invalid @enderror"
                                                              id="meta_description" name="meta_description" rows="3" maxlength="500">{{ old('meta_description') }}</textarea>
                                                    @error('meta_description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-4">
                                    <!-- Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">Test Type</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="is_paid" id="free" value="0" checked>
                                                    <label class="form-check-label" for="free">
                                                        Free Test
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_paid" id="paid" value="1">
                                                    <label class="form-check-label" for="paid">
                                                        Paid Test
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="status" id="active" value="1" checked>
                                                    <label class="form-check-label" for="active">
                                                        Active
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status" id="inactive" value="0">
                                                    <label class="form-check-label" for="inactive">
                                                        Inactive
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Featured</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="is_featured" id="featured" value="1">
                                                    <label class="form-check-label" for="featured">
                                                        Featured
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_featured" id="not_featured" value="0" checked>
                                                    <label class="form-check-label" for="not_featured">
                                                        Normal
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="sort_order" class="form-label">Sort Order</label>
                                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                       id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                                                @error('sort_order')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="card">
                                        <div class="card-body">
                                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                                <i class="fas fa-save me-2"></i> Create Test Series
                                            </button>
                                            <a href="{{ route('admin.test-series.index') }}" class="btn btn-secondary w-100">
                                                <i class="fas fa-times me-2"></i> Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function() {
    // Load subcategories when category changes
    $('#category_id').change(function() {
        const categoryId = $(this).val();
        if (!categoryId) {
            $('#subcategory_id').html('<option value="">Select Subcategory</option>');
            return;
        }

        $.ajax({
            url: '{{ route("admin.test-series.get-subcategories", ":id") }}'.replace(':id', categoryId),
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">Select Subcategory</option>';
                    response.subcategories.forEach(function(subcategory) {
                        options += `<option value="${subcategory.id}">${subcategory.name}</option>`;
                    });
                    $('#subcategory_id').html(options);
                }
            }
        });
    });

});
</script>
@endsection