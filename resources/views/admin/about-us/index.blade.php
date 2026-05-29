@extends('admin.layouts.app')

@section('title', 'Manage About Us')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">About Us Settings</h4>
                        </div>

                        <form action="{{ route('admin.about-us.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <ul class="nav nav-tabs" id="aboutUsTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="left-side-tab" data-bs-toggle="tab" href="#left-side" role="tab">
                                        <i class="fas fa-image"></i> Left Side (Images)
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="right-side-tab" data-bs-toggle="tab" href="#right-side" role="tab">
                                        <i class="fas fa-file-alt"></i> Right Side (Content)
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="stats-tab" data-bs-toggle="tab" href="#stats" role="tab">
                                        <i class="fas fa-chart-line"></i> Statistics
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content mt-4">
                                <!-- LEFT SIDE TAB -->
                                <div class="tab-pane fade show active" id="left-side" role="tabpanel">
                                    <h5 class="mb-3">Main Images</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-bold">Left Image 1</label>
                                            @if($aboutUs && $aboutUs->left_image_1)
                                                <div class="mb-2">
                                                    <img src="{{ asset('uploads/' . $aboutUs->left_image_1) }}" 
                                                         style="max-width: 200px;" class="img-thumbnail">
                                                    <button type="button" class="btn btn-sm btn-danger remove-image" data-field="left_image_1">
                                                        Remove
                                                    </button>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control" name="left_image_1" accept="image/*">
                                            <small>Recommended: 400x500px</small>
                                        </div>
                                        
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-bold">Left Image 2</label>
                                            @if($aboutUs && $aboutUs->left_image_2)
                                                <div class="mb-2">
                                                    <img src="{{ asset('uploads/' . $aboutUs->left_image_2) }}" 
                                                         style="max-width: 200px;" class="img-thumbnail">
                                                    <button type="button" class="btn btn-sm btn-danger remove-image" data-field="left_image_2">
                                                        Remove
                                                    </button>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control" name="left_image_2" accept="image/*">
                                            <small>Recommended: 400x500px</small>
                                        </div>
                                    </div>

                                    <h5 class="mb-3 mt-4">Shape Images</h5>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Shape 1 (Background)</label>
                                            @if($aboutUs && $aboutUs->shape_1)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->shape_1) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="shape_1">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="shape_1">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Shape 2 (Background)</label>
                                            @if($aboutUs && $aboutUs->shape_2)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->shape_2) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="shape_2">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="shape_2">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Left Shape (Rotate)</label>
                                            @if($aboutUs && $aboutUs->left_shape_1)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->left_shape_1) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="left_shape_1">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="left_shape_1">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Image Shape (Float Bob)</label>
                                            @if($aboutUs && $aboutUs->img_shape_1)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->img_shape_1) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="img_shape_1">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="img_shape_1">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Experience Box Shape</label>
                                            @if($aboutUs && $aboutUs->experience_box_shape)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->experience_box_shape) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="experience_box_shape">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="experience_box_shape">
                                        </div>
                                    </div>

                                    <h5 class="mb-3 mt-4">Experience Box</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">Experience Icon</label>
                                            @if($aboutUs && $aboutUs->experience_icon)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->experience_icon) }}" style="max-width: 50px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="experience_icon">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="experience_icon">
                                        </div>
                                    </div>
                                </div>

                                <!-- RIGHT SIDE TAB -->
                                <div class="tab-pane fade" id="right-side" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Tagline</label>
                                            <input type="text" class="form-control" name="tagline" 
                                                   value="{{ old('tagline', $aboutUs->tagline ?? 'About Us') }}">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" 
                                                   value="{{ old('title', $aboutUs->title ?? 'Our Story: Built On Values, Driven By Innovation') }}">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Title Shape Image</label>
                                            @if($aboutUs && $aboutUs->title_shape_image)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->title_shape_image) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="title_shape_image">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="title_shape_image">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="description" rows="4">{{ old('description', $aboutUs->description ?? '') }}</textarea>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Mission Title</label>
                                            <input type="text" class="form-control" name="mission_title" 
                                                   value="{{ old('mission_title', $aboutUs->mission_title ?? 'Our Mission:') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Mission Icon</label>
                                            @if($aboutUs && $aboutUs->mission_icon)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->mission_icon) }}" style="max-width: 50px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="mission_icon">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="mission_icon">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Mission Text</label>
                                            <textarea class="form-control" name="mission_text" rows="3">{{ old('mission_text', $aboutUs->mission_text ?? '') }}</textarea>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vision Title</label>
                                            <input type="text" class="form-control" name="vision_title" 
                                                   value="{{ old('vision_title', $aboutUs->vision_title ?? 'Our Vision') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vision Icon</label>
                                            @if($aboutUs && $aboutUs->vision_icon)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->vision_icon) }}" style="max-width: 50px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="vision_icon">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="vision_icon">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Vision Text</label>
                                            <textarea class="form-control" name="vision_text" rows="3">{{ old('vision_text', $aboutUs->vision_text ?? '') }}</textarea>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Button Text</label>
                                            <input type="text" class="form-control" name="button_text" 
                                                   value="{{ old('button_text', $aboutUs->button_text ?? 'Know More') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Button Link</label>
                                            <input type="text" class="form-control" name="button_link" 
                                                   value="{{ old('button_link', $aboutUs->button_link ?? '/about') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Live Class Text</label>
                                            <input type="text" class="form-control" name="live_class_text" 
                                                   value="{{ old('live_class_text', $aboutUs->live_class_text ?? 'Live Class') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Live Class Shape</label>
                                            @if($aboutUs && $aboutUs->live_class_shape)
                                                <div><img src="{{ asset('uploads/' . $aboutUs->live_class_shape) }}" style="max-width: 100px;"></div>
                                                <button type="button" class="btn btn-sm btn-danger remove-image" data-field="live_class_shape">Remove</button>
                                            @endif
                                            <input type="file" class="form-control mt-2" name="live_class_shape">
                                        </div>
                                    </div>
                                </div>

                                <!-- STATISTICS TAB -->
                                <div class="tab-pane fade" id="stats" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Experience Years Number</label>
                                            <input type="text" class="form-control" name="experience_years" 
                                                   value="{{ old('experience_years', $aboutUs->experience_years ?? '25') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Experience Years Text</label>
                                            <input type="text" class="form-control" name="experience_years_text" 
                                                   value="{{ old('experience_years_text', $aboutUs->experience_years_text ?? 'Years') }}">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Experience Description</label>
                                            <input type="text" class="form-control" name="experience_text" 
                                                   value="{{ old('experience_text', $aboutUs->experience_text ?? 'of experience') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Awards Count</label>
                                            <input type="text" class="form-control" name="awards_count" 
                                                   value="{{ old('awards_count', $aboutUs->awards_count ?? '45') }}">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Awards Text</label>
                                            <input type="text" class="form-control" name="awards_text" 
                                                   value="{{ old('awards_text', $aboutUs->awards_text ?? 'Awards Winning') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                                       {{ (old('is_active', $aboutUs->is_active ?? true) ? 'checked' : '') }}>
                                <label class="form-check-label" for="isActive">
                                    Active (Show on Frontend)
                                </label>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update About Us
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
    $('.remove-image').click(function(e) {
        e.preventDefault();
        var field = $(this).data('field');
        var button = $(this);
        
        if (confirm('Are you sure you want to remove this image?')) {
            $.ajax({
                url: '/admin/about-us/remove-image/' + type,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        button.closest('.mb-4, .mb-3').find('img').remove();
                        button.remove();
                        alert('Image removed successfully!');
                    } else {
                        alert('Failed to remove image: ' + response.message);
                    }
                },
                error: function() {
                    alert('Failed to remove image');
                }
            });
        }
    });
});
</script>
@endsection