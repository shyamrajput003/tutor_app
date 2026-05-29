@extends('admin.layouts.app')

@section('title', 'Manage Classes & Subjects')

@section('content')
<style>
.class-card {
    background: white;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.class-card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.class-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 12px 12px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.class-name {
    font-size: 18px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.class-badge {
    background: rgba(255,255,255,0.2);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.class-actions {
    display: flex;
    gap: 8px;
}

.class-body {
    padding: 20px;
}

.subjects-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.subject-tag {
    background: #f0f0f0;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    color: #333;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.subject-tag:hover {
    background: #e0e0e0;
}

.subject-tag .remove-subject {
    cursor: pointer;
    color: #dc3545;
    font-size: 12px;
    opacity: 0.6;
    transition: opacity 0.2s;
}

.subject-tag .remove-subject:hover {
    opacity: 1;
}

.add-subject-form {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

.add-subject-form input {
    flex: 1;
    border-radius: 20px;
    border: 1px solid #dee2e6;
    padding: 8px 15px;
}

.add-subject-form button {
    border-radius: 20px;
    padding: 8px 20px;
}

/* Modal Styles */
.modal-lg {
    max-width: 600px;
}

.subject-input-group {
    margin-bottom: 15px;
}

.subject-item {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.subject-item .subject-name {
    flex: 1;
}

.subject-item .subject-actions {
    display: flex;
    gap: 8px;
}

.drag-handle {
    cursor: move;
    color: #6c757d;
    margin-right: 10px;
}

.sortable-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sortable-list li {
    background: white;
    border: 1px solid #e9ecef;
    margin-bottom: 8px;
    border-radius: 8px;
    cursor: move;
}

.sortable-list li:hover {
    background: #f8f9fa;
    border-color: #667eea;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 12px;
}

.empty-state i {
    font-size: 60px;
    color: #cbd5e0;
    margin-bottom: 20px;
}

.empty-state h5 {
    color: #4a5568;
    margin-bottom: 10px;
}

.empty-state p {
    color: #718096;
    margin-bottom: 20px;
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        {{-- Header --}}
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                            <div>
                                <h4 class="card-title mb-1">
                                    <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
                                    Manage Classes & Subjects
                                </h4>
                                <p class="text-muted mb-0">Add, edit or delete classes and their subjects</p>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <button type="button" class="btn btn-success" id="addClassBtn">
                                    <i class="fas fa-plus me-2"></i> Add New Class
                                </button>
                            </div>
                        </div>

                        {{-- Stats Cards --}}
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Total Classes</h6>
                                        <h3 class="mb-0">{{ $classes->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Active Classes</h6>
                                        <h3 class="mb-0">{{ $classes->where('status', true)->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Total Subjects</h6>
                                        <h3 class="mb-0">
                                            {{ $classes->sum(function($class) { return count($class->subjects ?? []); }) }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Avg Subjects/Class</h6>
                                        <h3 class="mb-0">
                                            {{ $classes->count() > 0 ? round($classes->sum(function($class) { return count($class->subjects ?? []); }) / $classes->count(), 1) : 0 }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Classes List --}}
                        <div id="classesContainer">
                            @if($classes->count() > 0)
                                @foreach($classes as $class)
                                <div class="class-card" data-id="{{ $class->id }}">
                                    <div class="class-header">
                                        <div class="class-name">
                                            {{ $class->class_name }}
                                            @if($class->status)
                                                <span class="class-badge">Active</span>
                                            @else
                                                <span class="class-badge bg-secondary">Inactive</span>
                                            @endif
                                            <small class="text-white-50">(Order: {{ $class->sort_order }})</small>
                                        </div>
                                        <div class="class-actions">
                                            <button class="btn btn-sm btn-light edit-class" 
                                                    data-id="{{ $class->id }}"
                                                    data-name="{{ $class->class_name }}"
                                                    data-subjects="{{ json_encode($class->subjects) }}"
                                                    data-status="{{ $class->status }}"
                                                    data-sort="{{ $class->sort_order }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-class" 
                                                    data-id="{{ $class->id }}"
                                                    data-name="{{ $class->class_name }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="class-body">
                                        <div class="subjects-list">
                                            @foreach($class->subjects ?? [] as $subject)
                                                <span class="subject-tag">
                                                    {{ $subject }}
                                                    <i class="fas fa-times remove-subject" 
                                                       data-class-id="{{ $class->id }}"
                                                       data-subject="{{ $subject }}"></i>
                                                </span>
                                            @endforeach
                                        </div>
                                        <div class="add-subject-form">
                                            <input type="text" class="form-control new-subject" 
                                                   placeholder="Add new subject...">
                                            <button class="btn btn-primary btn-sm add-subject-btn" 
                                                    data-class-id="{{ $class->id }}">
                                                <i class="fas fa-plus"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <h5>No Classes Added Yet</h5>
                                    <p>Click the "Add New Class" button to get started</p>
                                    <button type="button" class="btn btn-primary" id="addClassBtnEmpty">
                                        <i class="fas fa-plus me-2"></i> Add Your First Class
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- Add/Edit Class Modal --}}
<div class="modal fade" id="classModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>
                    <span id="modalTitle">Add New Class</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="classForm">
                    @csrf
                    <input type="hidden" name="id" id="classId">
                    
                    <div class="mb-3">
                        <label class="form-label">Class Name *</label>
                        <input type="text" class="form-control" name="class_name" id="className" required>
                        <small class="text-muted">Example: Nursery, LKG, 1st, 2nd, etc.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" class="form-control" name="sort_order" id="sortOrder" 
                               value="{{ $classes->count() + 1 }}">
                        <small class="text-muted">Lower number appears first</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="classStatus">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Subjects *</label>
                        <div id="subjectsContainer">
                            <div class="subject-input-group">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control subject-input" 
                                           placeholder="Enter subject name">
                                    <button class="btn btn-outline-danger remove-subject-field" type="button">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addSubjectField">
                            <i class="fas fa-plus me-1"></i> Add Another Subject
                        </button>
                        <small class="text-muted d-block mt-1">At least one subject is required</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveClassBtn">
                    <i class="fas fa-save me-2"></i> Save Class
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Global variables
    let isEditMode = false;
    
    // Add Class Button
    $('#addClassBtn, #addClassBtnEmpty').on('click', function() {
        isEditMode = false;
        $('#modalTitle').text('Add New Class');
        $('#classId').val('');
        $('#className').val('');
        $('#sortOrder').val({{ $classes->count() + 1 }});
        $('#classStatus').val('1');
        
        // Reset subjects container
        $('#subjectsContainer').html(`
            <div class="subject-input-group">
                <div class="input-group mb-2">
                    <input type="text" class="form-control subject-input" placeholder="Enter subject name">
                    <button class="btn btn-outline-danger remove-subject-field" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        
        $('#classModal').modal('show');
    });
    
    // Edit Class Button
    $(document).on('click', '.edit-class', function() {
        isEditMode = true;
        const id = $(this).data('id');
        const name = $(this).data('name');
        const subjects = $(this).data('subjects');
        const status = $(this).data('status');
        const sortOrder = $(this).data('sort');
        
        $('#modalTitle').text('Edit Class');
        $('#classId').val(id);
        $('#className').val(name);
        $('#sortOrder').val(sortOrder);
        $('#classStatus').val(status ? '1' : '0');
        
        // Build subjects list
        let subjectsHtml = '';
        if (subjects && subjects.length) {
            subjects.forEach(subject => {
                subjectsHtml += `
                    <div class="subject-input-group">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control subject-input" value="${subject}" placeholder="Enter subject name">
                            <button class="btn btn-outline-danger remove-subject-field" type="button">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
        } else {
            subjectsHtml = `
                <div class="subject-input-group">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control subject-input" placeholder="Enter subject name">
                        <button class="btn btn-outline-danger remove-subject-field" type="button">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
        }
        
        $('#subjectsContainer').html(subjectsHtml);
        $('#classModal').modal('show');
    });
    
    // Add Subject Field in Modal
    $('#addSubjectField').on('click', function() {
        const newField = `
            <div class="subject-input-group">
                <div class="input-group mb-2">
                    <input type="text" class="form-control subject-input" placeholder="Enter subject name">
                    <button class="btn btn-outline-danger remove-subject-field" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#subjectsContainer').append(newField);
    });
    
    // Remove Subject Field
    $(document).on('click', '.remove-subject-field', function() {
        if ($('.subject-input-group').length > 1) {
            $(this).closest('.subject-input-group').remove();
        } else {
            showToast('warning', 'At least one subject is required');
        }
    });
    
    // Save Class
    $('#saveClassBtn').on('click', function() {
        const id = $('#classId').val();
        const className = $('#className').val().trim();
        const sortOrder = $('#sortOrder').val();
        const status = $('#classStatus').val();
        
        // Collect subjects
        const subjects = [];
        $('.subject-input').each(function() {
            const subject = $(this).val().trim();
            if (subject) {
                subjects.push(subject);
            }
        });
        
        // Validate
        if (!className) {
            showToast('error', 'Please enter class name');
            return;
        }
        
        if (subjects.length === 0) {
            showToast('error', 'Please add at least one subject');
            return;
        }
        
        const url = id ? `{{ url("admin/estore/classes") }}/${id}` : `{{ url("admin/estore/classes") }}`;
        const method = id ? 'PUT' : 'POST';
        
        $.ajax({
            url: url,
            type: method,
            data: {
                _token: '{{ csrf_token() }}',
                class_name: className,
                subjects: subjects,
                sort_order: sortOrder,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                    $('#classModal').modal('hide');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showToast('error', response.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMsg = '';
                    for (let key in errors) {
                        errorMsg += errors[key][0] + '\n';
                    }
                    showToast('error', errorMsg);
                } else {
                    showToast('error', 'Something went wrong. Please try again.');
                }
            }
        });
    });
    
    // Delete Class
    $(document).on('click', '.delete-class', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        if (confirm(`Are you sure you want to delete "${name}" class?\n\nThis action cannot be undone.`)) {
            $.ajax({
                url: `{{ url("admin/estore/classes") }}/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showToast('success', response.message);
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast('error', response.message);
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showToast('error', response?.message || 'Failed to delete class');
                }
            });
        }
    });
    
    // Add Subject to Existing Class
    $(document).on('click', '.add-subject-btn', function() {
        const classId = $(this).data('class-id');
        const input = $(this).closest('.add-subject-form').find('.new-subject');
        const subject = input.val().trim();
        
        if (!subject) {
            showToast('warning', 'Please enter a subject name');
            return;
        }
        
        $.ajax({
            url: `{{ url("admin/estore/classes") }}/${classId}/add-subject`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                subject: subject
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                    // Refresh the subjects list
                    location.reload();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showToast('error', response?.message || 'Failed to add subject');
            }
        });
    });
    
    // Remove Subject from Class
    $(document).on('click', '.remove-subject', function(e) {
        e.stopPropagation();
        const classId = $(this).data('class-id');
        const subject = $(this).data('subject');
        
        if (confirm(`Are you sure you want to remove "${subject}" from this class?`)) {
            $.ajax({
                url: `{{ url("admin/estore/classes") }}/${classId}/remove-subject`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    subject: subject,
                    _method: 'DELETE'
                },
                success: function(response) {
                    if (response.success) {
                        showToast('success', response.message);
                        location.reload();
                    } else {
                        showToast('error', response.message);
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showToast('error', response?.message || 'Failed to remove subject');
                }
            });
        }
    });
    
    // Toast function
    function showToast(type, message) {
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger'} border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        $('.toast-container').remove();
        $('body').append('<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055"></div>');
        $('.toast-container').html(toastHtml);
        
        setTimeout(() => {
            $('.toast').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 3000);
    }
});
</script>
@endsection
