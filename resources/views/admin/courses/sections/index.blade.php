@extends('admin.layouts.app')

@section('title', 'Manage Course Content: ' . $course->title)

@section('styles')
<style>
.sortable-list {
    min-height: 100px;
}

.sortable-item {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: move;
    transition: all 0.3s ease;
}

.sortable-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-color: #4CAF50;
}

.sortable-item.dragging {
    opacity: 0.5;
}

.section-actions {
    display: flex;
    gap: 5px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sortable-item:hover .section-actions {
    opacity: 1;
}

.content-stats {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 10px 15px;
    margin-bottom: 20px;
}

.content-type-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.content-type-card:hover {
    transform: translateY(-5px);
    border-color: #4CAF50;
}

.content-type-icon {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.lesson-type-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.lesson-type-card:hover {
    background: #f8f9fa;
}

.lesson-type-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    color: white;
    font-size: 20px;
}
</style>
@endsection

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Manage Course Content</h4>
                        <p class="text-muted mb-0">{{ $course->title }}</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.courses.show', $course->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Course
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="content-stats">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Sections</h6>
                            <h3 class="mb-0">{{ $course->sections->count() }}</h3>
                        </div>
                        <i class="fas fa-layer-group fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="content-stats">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Lessons</h6>
                            <h3 class="mb-0">{{ $course->lessons->count() }}</h3>
                        </div>
                        <i class="fas fa-play-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="content-stats">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Quizzes</h6>
                            <h3 class="mb-0">{{ $course->quizzes->count() }}</h6>
                        </div>
                        <i class="fas fa-question-circle fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="content-stats">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Duration</h6>
                            <h3 class="mb-0">{{ $course->lessons->sum('video_duration') / 3600 | number_format(1) }}h</h3>
                        </div>
                        <i class="fas fa-clock fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Sections -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Course Sections</h5>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                            <i class="fas fa-plus me-1"></i> Add Section
                        </button>
                    </div>
                    <div class="card-body">
                        @if($course->sections->count() > 0)
                            <div class="sortable-list" id="sectionsList">
                                @foreach($course->sections as $section)
                                <div class="sortable-item" data-id="{{ $section->id }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="drag-handle" style="cursor: move;">
                                                <i class="fas fa-grip-vertical text-muted"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ $section->title }}</h6>
                                                <small class="text-muted">
                                                    {{ $section->lessons->count() }} lessons • 
                                                    {{ $section->quizzes->count() }} quizzes • 
                                                    {{ $section->total_duration / 60 | number_format(0) }} mins
                                                </small>
                                            </div>
                                        </div>
                                        <div class="section-actions">
                                            <button class="btn btn-sm btn-outline-primary edit-section" 
                                                    data-id="{{ $section->id }}"
                                                    data-title="{{ $section->title }}"
                                                    data-description="{{ $section->description }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="#" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-plus"></i> Add Content
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger delete-section" 
                                                    data-id="{{ $section->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                                <h5>No Sections Yet</h5>
                                <p class="text-muted">Start by adding your first section to organize your course content.</p>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                                    <i class="fas fa-plus me-2"></i> Add First Section
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column - Quick Actions -->
            <div class="col-lg-4">
                <!-- Quick Add -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Quick Add Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="content-type-card" data-bs-toggle="modal" data-bs-target="#addLessonModal">
                                    <div class="content-type-icon text-success">
                                        <i class="fas fa-play-circle"></i>
                                    </div>
                                    <h6>Add Lesson</h6>
                                    <small class="text-muted">Video, article, or assignment</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="content-type-card" data-bs-toggle="modal" data-bs-target="#addQuizModal">
                                    <div class="content-type-icon text-warning">
                                        <i class="fas fa-question-circle"></i>
                                    </div>
                                    <h6>Add Quiz</h6>
                                    <small class="text-muted">Test student knowledge</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Preview -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Preview</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" 
                                 class="img-fluid rounded" style="max-height: 150px;">
                        </div>
                        <h6>{{ $course->title }}</h6>
                        <p class="text-muted small">{{ Str::limit($course->short_description, 100) }}</p>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('courses.show', $course->slug) }}" target="_blank" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-2"></i> Preview Course
                            </a>
                            <a href="{{ route('admin.courses.edit', $course->id) }}" 
                               class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-cog me-2"></i> Course Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addSectionForm" action="{{ route('admin.courses.sections.store', $course->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Section Title *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editSectionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Section Title *</label>
                        <input type="text" class="form-control" name="title" id="editSectionTitle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editSectionDescription" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Lesson Modal -->
<div class="modal fade" id="addLessonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.courses.lessons.store', $course->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lesson Type *</label>
                            <select class="form-select" name="lesson_type" id="lessonType" required>
                                <option value="">Select Type</option>
                                <option value="video">Video Lesson</option>
                                <option value="article">Article/Lesson</option>
                                <option value="quiz">Quiz</option>
                                <option value="assignment">Assignment</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Section *</label>
                            <select class="form-select" name="section_id" required>
                                <option value="">Select Section</option>
                                @foreach($course->sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Lesson Title *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    
                    <!-- Video URL Field (shown only for video type) -->
                    <div class="mb-3" id="videoUrlField" style="display: none;">
                        <label class="form-label">Video URL *</label>
                        <input type="url" class="form-control" name="video_url" placeholder="https://youtube.com/watch?v=...">
                        <small class="text-muted">YouTube, Vimeo, or direct video URL</small>
                    </div>
                    
                    <!-- Content Field (shown for article type) -->
                    <div class="mb-3" id="contentField" style="display: none;">
                        <label class="form-label">Lesson Content *</label>
                        <textarea class="form-control" name="content" rows="5"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video Duration (seconds)</label>
                            <input type="number" class="form-control" name="video_duration" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Attachment</label>
                            <input type="file" class="form-control" name="attachment">
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_preview" value="1" id="isPreview">
                        <label class="form-check-label" for="isPreview">
                            Mark as preview lesson (free to access)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Lesson</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize sortable
    const sectionsList = document.getElementById('sectionsList');
    if (sectionsList) {
        new Sortable(sectionsList, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function() {
                const order = [];
                $('.sortable-item').each(function() {
                    order.push($(this).data('id'));
                });
                
                $.ajax({
                    url: '{{ route("admin.courses.sections.reorder", $course->id) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order: order
                    }
                });
            }
        });
    }
    
    // Edit section modal
    $('.edit-section').click(function() {
        const sectionId = $(this).data('id');
        const title = $(this).data('title');
        const description = $(this).data('description');
        
        $('#editSectionTitle').val(title);
        $('#editSectionDescription').val(description);
        $('#editSectionForm').attr('action', '{{ route("admin.courses.sections.update", [$course->id, ""]) }}/' + sectionId);
        
        $('#editSectionModal').modal('show');
    });
    
    // Delete section
    $('.delete-section').click(function() {
        const sectionId = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this section? All lessons and quizzes in this section will also be deleted.')) {
            $.ajax({
                url: '{{ route("admin.courses.sections.destroy", [$course->id, ""]) }}/' + sectionId,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    location.reload();
                }
            });
        }
    });
    
    // Lesson type toggle
    $('#lessonType').change(function() {
        const type = $(this).val();
        
        $('#videoUrlField').hide();
        $('#contentField').hide();
        
        if (type === 'video') {
            $('#videoUrlField').show();
        } else if (type === 'article') {
            $('#contentField').show();
        }
    });
});
</script>
@endsection