@extends('admin.layouts.app')

@section('title', 'Manage Why Choose Us')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Why Choose Us Settings</h4>
                        </div>

                        <ul class="nav nav-tabs" id="whyChooseUsTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="content-tab" data-bs-toggle="tab" href="#content" role="tab">
                                    <i class="fas fa-edit"></i> Content & Images
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="features-tab" data-bs-toggle="tab" href="#features" role="tab">
                                    <i class="fas fa-list"></i> Features/Points
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content mt-4">
                            <!-- CONTENT TAB -->
                            <div class="tab-pane fade show active" id="content" role="tabpanel">
                                <form action="{{ route('admin.why-choose-us.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <h5 class="mb-3">Left Side Images</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-bold">Main Image</label>
                                            @if($whyChooseUs && $whyChooseUs->main_image)
                                                <div class="mb-2">
                                                    <img src="{{ asset('uploads/' . $whyChooseUs->main_image) }}" style="max-width: 200px;" class="img-thumbnail">
                                                    <button type="button" class="btn btn-sm btn-danger remove-image" data-field="main_image">Remove</button>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control" name="main_image" accept="image/*">
                                        </div>
                                        
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-bold">Second Image</label>
                                            @if($whyChooseUs && $whyChooseUs->second_image)
                                                <div class="mb-2">
                                                    <img src="{{ asset('uploads/' . $whyChooseUs->second_image) }}" style="max-width: 200px;" class="img-thumbnail">
                                                    <button type="button" class="btn btn-sm btn-danger remove-image" data-field="second_image">Remove</button>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control" name="second_image" accept="image/*">
                                        </div>
                                    </div>
                                    
                                    <h5 class="mb-3 mt-4">Shape Images</h5>
                                    <div class="row">
                                        @foreach(['shape_1', 'shape_2', 'shape_3', 'shape_4', 'shape_5', 'shape_6', 'shape_7'] as $shape)
                                            <div class="col-md-3 mb-4">
                                                <label class="form-label">{{ ucwords(str_replace('_', ' ', $shape)) }}</label>
                                                @if($whyChooseUs && $whyChooseUs->$shape)
                                                    <div class="mb-2">
                                                        <img src="{{ asset('uploads/' . $whyChooseUs->$shape) }}" style="max-width: 80px;" class="img-thumbnail">
                                                        <button type="button" class="btn btn-sm btn-danger remove-image" data-field="{{ $shape }}">Remove</button>
                                                    </div>
                                                @endif
                                                <input type="file" class="form-control" name="{{ $shape }}" accept="image/*">
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <h5 class="mb-3 mt-4">Content</h5>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Tagline</label>
                                            <input type="text" class="form-control" name="tagline" value="{{ old('tagline', $whyChooseUs->tagline ?? 'Why Choose Us') }}">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" value="{{ old('title', $whyChooseUs->title ?? 'Built on Trust: Discover Why Our Customers Choose us') }}">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Title Shape Image</label>
                                            @if($whyChooseUs && $whyChooseUs->title_shape_image)
                                                <div class="mb-2">
                                                    <img src="{{ asset('uploads/' . $whyChooseUs->title_shape_image) }}" style="max-width: 100px;">
                                                    <button type="button" class="btn btn-sm btn-danger remove-image" data-field="title_shape_image">Remove</button>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control" name="title_shape_image" accept="image/*">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="description" rows="3">{{ old('description', $whyChooseUs->description ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    
                                    <h5 class="mb-3 mt-4">Button & Client Section</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Button Text</label>
                                            <input type="text" class="form-control" name="button_text" value="{{ old('button_text', $whyChooseUs->button_text ?? 'Know More') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Button Link</label>
                                            <input type="text" class="form-control" name="button_link" value="{{ old('button_link', $whyChooseUs->button_link ?? '/about') }}">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Client Image 1</label>
                                            @if($whyChooseUs && $whyChooseUs->client_image_1)
                                                <div><img src="{{ asset('uploads/' . $whyChooseUs->client_image_1) }}" style="max-width: 50px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="client_image_1">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="client_image_1">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Client Image 2</label>
                                            @if($whyChooseUs && $whyChooseUs->client_image_2)
                                                <div><img src="{{ asset('uploads/' . $whyChooseUs->client_image_2) }}" style="max-width: 50px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="client_image_2">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="client_image_2">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Client Image 3</label>
                                            @if($whyChooseUs && $whyChooseUs->client_image_3)
                                                <div><img src="{{ asset('uploads/' . $whyChooseUs->client_image_3) }}" style="max-width: 50px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="client_image_3">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="client_image_3">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Instructor Count</label>
                                            <input type="text" class="form-control" name="instructor_count" value="{{ old('instructor_count', $whyChooseUs->instructor_count ?? '100') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Instructor Text</label>
                                            <input type="text" class="form-control" name="instructor_text" value="{{ old('instructor_text', $whyChooseUs->instructor_text ?? 'Professional Instructor') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ (old('is_active', $whyChooseUs->is_active ?? true) ? 'checked' : '') }}>
                                        <label class="form-check-label" for="isActive">Active (Show on Frontend)</label>
                                    </div>
                                    
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Update Settings</button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- FEATURES TAB -->
                            <div class="tab-pane fade" id="features" role="tabpanel">
                                <div class="d-flex justify-content-end mb-3">
                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addFeatureModal">
                                        <i class="fas fa-plus"></i> Add New Feature
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Icon</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Sort Order</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($whyChooseUs->features ?? [] as $feature)
                                            <tr>
                                                <td>
                                                    @if($feature->icon)
                                                        <img src="{{ asset('uploads/' . $feature->icon) }}" style="width: 40px;">
                                                    @endif
                                                </td>
                                                <td>{{ $feature->title }}</td>
                                                <td>{{ Str::limit($feature->description, 50) }}</td>
                                                <td>{{ $feature->sort_order }}</td>
                                                <td>
                                                    <span class="badge {{ $feature->is_active ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $feature->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary edit-feature" 
                                                            data-id="{{ $feature->id }}"
                                                            data-title="{{ $feature->title }}"
                                                            data-description="{{ $feature->description }}"
                                                            data-sort="{{ $feature->sort_order }}"
                                                            data-active="{{ $feature->is_active }}"
                                                            data-icon="{{ $feature->icon }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-feature" data-id="{{ $feature->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No features added yet.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Add Feature Modal -->
<div class="modal fade" id="addFeatureModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.why-choose-us.feature.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Feature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon Image</label>
                        <input type="file" class="form-control" name="icon" accept="image/*">
                        <small>Recommended: 50x50px PNG/SVG</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" class="form-control" name="sort_order" value="0">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Feature</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Feature Modal -->
<div class="modal fade" id="editFeatureModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editFeatureForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Feature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-control" name="title" id="edit_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Current Icon</label>
                        <div id="current_icon"></div>
                        <label class="form-label mt-2">Change Icon</label>
                        <input type="file" class="form-control" name="icon" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" class="form-control" name="sort_order" id="edit_sort_order" value="0">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1">
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Feature</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    // Remove image
    $('.remove-image').click(function(e) {
        e.preventDefault();
        var field = $(this).data('field');
        var button = $(this);
        
        if (confirm('Are you sure you want to remove this image?')) {
            $.ajax({
                url: '/admin/why-choose-us/remove-image/' + field,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        button.closest('.mb-4, .mb-3').find('img').remove();
                        button.remove();
                        alert('Image removed successfully!');
                    } else {
                        alert('Failed: ' + response.message);
                    }
                }
            });
        }
    });
    
    // Edit feature
    $('.edit-feature').click(function() {
        var id = $(this).data('id');
        var title = $(this).data('title');
        var description = $(this).data('description');
        var sort = $(this).data('sort');
        var active = $(this).data('active');
        var icon = $(this).data('icon');
        
        $('#edit_title').val(title);
        $('#edit_description').val(description);
        $('#edit_sort_order').val(sort);
        $('#edit_is_active').prop('checked', active == 1);
        
        if (icon) {
            $('#current_icon').html('<img src="{{ asset("uploads") }}/' + icon + '" style="max-width: 50px;">');
        } else {
            $('#current_icon').html('<span class="text-muted">No icon</span>');
        }
        
        $('#editFeatureForm').attr('action', '/admin/why-choose-us/feature/' + id);
        $('#editFeatureModal').modal('show');
    });
    
    // Delete feature
    $('.delete-feature').click(function() {
        var id = $(this).data('id');
        if (confirm('Are you sure you want to delete this feature?')) {
            $.ajax({
                url: '/admin/why-choose-us/feature/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Failed to delete');
                    }
                }
            });
        }
    });
});
</script>
@endsection