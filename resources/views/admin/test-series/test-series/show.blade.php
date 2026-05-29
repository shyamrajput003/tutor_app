@extends('admin.layouts.app')

@section('title', $testSeries->title . ' - Details')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header Section -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">{{ $testSeries->title }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge {{ $testSeries->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $testSeries->status ? 'Active' : 'Inactive' }}
                                    </span>
                                    @if($testSeries->is_featured)
                                        <span class="badge badge-primary">Featured</span>
                                    @endif
                                    <span class="badge {{ $testSeries->is_paid ? 'badge-warning' : 'badge-info' }}">
                                        {{ $testSeries->is_paid ? 'Paid' : 'Free' }}
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.test-series.edit', $testSeries->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="{{ route('admin.test-series.questions.index', $testSeries->id) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-question-circle me-1"></i> Manage Questions
                                </a>
                                <a href="{{ route('admin.test-series.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back
                                </a>
                            </div>
                        </div>

                        <!-- Test Series Details -->
                        <div class="row">
                            <!-- Left Column - Basic Info -->
                            <div class="col-md-8">
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Test Series Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-medium text-dark">Category</label>
                                                <div class="form-control bg-light">
                                                    {{ $testSeries->category->name ?? 'N/A' }}
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-medium text-dark">Subcategory</label>
                                                <div class="form-control bg-light">
                                                    {{ $testSeries->subcategory->name ?? 'N/A' }}
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label fw-medium text-dark">Description</label>
                                                <div class="form-control bg-light" style="min-height: 100px;">
                                                    {{ $testSeries->description ?: 'No description provided' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Test Statistics -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Test Statistics</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-4 mb-3">
                                                <div class="border rounded p-3">
                                                    <h3 class="text-success mb-1">{{ $testSeries->total_questions }}</h3>
                                                    <small class="text-muted">Total Questions</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="border rounded p-3">
                                                    <h3 class="text-warning mb-1">{{ $testSeries->total_marks }}</h3>
                                                    <small class="text-muted">Total Marks</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="border rounded p-3">
                                                    <h3 class="text-danger mb-1">{{ $testSeries->passing_marks }}</h3>
                                                    <small class="text-muted">Passing Marks (35%)</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row text-center">
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h3 class="text-dark mb-1">{{ $testSeries->sort_order }}</h3>
                                                    <small class="text-muted">Sort Order</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h3 class="text-purple mb-1">
                                                        @if($testSeries->is_paid)
                                                            ₹{{ number_format($testSeries->price, 2) }}
                                                        @else
                                                            Free
                                                        @endif
                                                    </h3>
                                                    <small class="text-muted">Price</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h3 class="text-info mb-1">{{ $testSeries->created_at->format('d M Y') }}</h3>
                                                    <small class="text-muted">Created On</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Questions Preview -->
                                <div class="card">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Questions Preview</h5>
                                        <a href="{{ route('admin.test-series.questions.create', $testSeries->id) }}" class="btn btn-sm btn-success">
                                            <i class="fas fa-plus me-1"></i> Add Questions
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        @if($testSeries->questions->count() > 0)
                                            <div class="questions-list">
                                                @foreach($testSeries->questions->take(5) as $index => $question)
                                                    <div class="question-item mb-4 pb-3 border-bottom">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <h6 class="mb-0">
                                                                <span class="badge bg-secondary me-2">Q{{ $index + 1 }}</span>
                                                                <span class="badge bg-info">{{ strtoupper($question->question_type) }}</span>
                                                                <span class="badge bg-warning ms-2">{{ $question->marks }} marks</span>
                                                            </h6>
                                                            <div class="btn-group btn-group-sm">
                                                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                                        data-bs-target="#questionModal{{ $question->id }}">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="question-text">
                                                            {!! Str::limit($question->question, 150) !!}
                                                        </div>
                                                        
                                                        @if($question->question_type === 'mcq')
                                                            <div class="options-list mt-2">
                                                                @foreach($question->options->take(2) as $option)
                                                                    <div class="option-item {{ $option->is_correct ? 'text-success fw-bold' : '' }}">
                                                                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                                                        {{ Str::limit($option->option_text, 100) }}
                                                                        @if($option->is_correct)
                                                                            <i class="fas fa-check-circle text-success ms-1"></i>
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                                @if($question->options->count() > 2)
                                                                    <div class="text-muted">
                                                                        + {{ $question->options->count() - 2 }} more options...
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endif

                                                        <!-- Question Modal -->
                                                        <div class="modal fade" id="questionModal{{ $question->id }}" tabindex="-1" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Question Details</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <strong>Question:</strong>
                                                                            <div class="border p-3 mt-1 rounded bg-light">
                                                                                {!! $question->question !!}
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        @if($question->question_type === 'mcq')
                                                                            <div class="mb-3">
                                                                                <strong>Options:</strong>
                                                                                <div class="mt-2">
                                                                                    @foreach($question->options as $optIndex => $option)
                                                                                        <div class="form-check mb-2 {{ $option->is_correct ? 'border border-success rounded p-2' : '' }}">
                                                                                            <input class="form-check-input" type="radio" disabled 
                                                                                                   {{ $option->is_correct ? 'checked' : '' }}>
                                                                                            <label class="form-check-label {{ $option->is_correct ? 'text-success fw-bold' : '' }}">
                                                                                                <strong>{{ chr(65 + $optIndex) }}.</strong> {!! $option->option_text !!}
                                                                                                @if($option->is_correct)
                                                                                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                                                                                @endif
                                                                                            </label>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                        
                                                                        @if($question->explanation)
                                                                            <div class="mb-3">
                                                                                <strong>Explanation:</strong>
                                                                                <div class="border p-3 mt-1 rounded bg-light">
                                                                                    {!! $question->explanation !!}
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                        
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <strong>Type:</strong>
                                                                                <span class="badge bg-info">{{ strtoupper($question->question_type) }}</span>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <strong>Marks:</strong> {{ $question->marks }}
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <strong>Status:</strong>
                                                                                <span class="badge {{ $question->status ? 'badge-success' : 'badge-danger' }}">
                                                                                    {{ $question->status ? 'Active' : 'Inactive' }}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            
                                            @if($testSeries->questions->count() > 5)
                                                <div class="text-center mt-3">
                                                    <a href="{{ route('admin.test-series.questions.index', $testSeries->id) }}" class="btn btn-primary">
                                                        View All {{ $testSeries->questions->count() }} Questions
                                                    </a>
                                                </div>
                                            @endif
                                        @else
                                            <div class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-question-circle fa-3x mb-3"></i>
                                                    <h5>No Questions Added</h5>
                                                    <p class="mb-3">This test series doesn't have any questions yet.</p>
                                                    <a href="{{ route('admin.test-series.questions.create', $testSeries->id) }}" class="btn btn-success">
                                                        <i class="fas fa-plus me-1"></i> Add Questions Now
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column - Actions & Info -->
                            <div class="col-md-4">
                                <!-- Quick Actions -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Quick Actions</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('admin.test-series.questions.create', $testSeries->id) }}" class="btn btn-success">
                                                <i class="fas fa-plus-circle me-2"></i> Add Questions
                                            </a>
                                            <a href="{{ route('admin.test-series.edit', $testSeries->id) }}" class="btn btn-primary">
                                                <i class="fas fa-edit me-2"></i> Edit Test Series
                                            </a>
                                            <a href="{{ route('admin.test-series.questions.index', $testSeries->id) }}" class="btn btn-info">
                                                <i class="fas fa-list me-2"></i> Manage Questions
                                            </a>
                                            
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-warning" id="toggleStatusBtn">
                                                    <i class="fas fa-toggle-{{ $testSeries->status ? 'on' : 'off' }} me-2"></i>
                                                    {{ $testSeries->status ? 'Deactivate' : 'Activate' }}
                                                </button>
                                                <button type="button" class="btn btn-secondary" id="toggleFeaturedBtn">
                                                    <i class="fas fa-star me-2"></i>
                                                    {{ $testSeries->is_featured ? 'Unfeature' : 'Feature' }}
                                                </button>
                                            </div>
                                            
                                            <button type="button" class="btn btn-danger" id="deleteTestSeriesBtn">
                                                <i class="fas fa-trash me-2"></i> Delete Test Series
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Test Info Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Test Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <tbody>
                                                <tr>
                                                    <td><strong>ID</strong></td>
                                                    <td>{{ $testSeries->id }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Slug</strong></td>
                                                    <td><code>{{ $testSeries->slug }}</code></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Created On</strong></td>
                                                    <td>{{ $testSeries->created_at->format('d M, Y h:i A') }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Last Updated</strong></td>
                                                    <td>{{ $testSeries->updated_at->format('d M, Y h:i A') }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Questions Added</strong></td>
                                                    <td>
                                                        <span class="badge badge-success">
                                                            {{ $testSeries->total_questions }} questions
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Pass Percentage</strong></td>
                                                    <td>
                                                        @php
                                                            $passPercentage = $testSeries->total_marks > 0 ? ($testSeries->passing_marks / $testSeries->total_marks) * 100 : 0;
                                                        @endphp
                                                        <span class="badge {{ $passPercentage <= 40 ? 'badge-success' : ($passPercentage <= 60 ? 'badge-warning' : 'badge-danger') }}">
                                                            {{ number_format($passPercentage, 1) }}%
                                                        </span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- SEO Preview -->
                                @php
                                    $seoPreviewTitle = $testSeries->meta_title ?: ($testSeries->title . ' | Test Series | TutorWale');
                                    $seoPreviewDesc = $testSeries->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($testSeries->description ?: $testSeries->title), 160);
                                    $publicUrl = $testSeries->status && $testSeries->is_public ? route('test-series.show', $testSeries->slug) : null;
                                @endphp
                                <div class="card mb-4">
                                    <div class="card-header bg-light d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0"><i class="fas fa-search me-2"></i> SEO Preview</h5>
                                        @if($publicUrl)
                                            <a href="{{ $publicUrl }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Open public page">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Meta Title</label>
                                            <div class="seo-preview-title text-primary" style="font-size: 18px; line-height: 1.3; word-break: break-word;">
                                                {{ $seoPreviewTitle }}
                                            </div>
                                            <small class="text-muted">{{ Str::length($seoPreviewTitle) }} / 60 chars</small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Meta Description</label>
                                            <div class="seo-preview-desc text-secondary" style="font-size: 14px; line-height: 1.5; word-break: break-word;">
                                                {{ $seoPreviewDesc }}
                                            </div>
                                            <small class="text-muted">{{ Str::length($seoPreviewDesc) }} / 160 chars</small>
                                        </div>
                                        @if($testSeries->meta_keywords)
                                            <div class="mb-3">
                                                <label class="form-label small text-muted mb-1">Meta Keywords</label>
                                                <div class="seo-preview-keywords text-dark" style="font-size: 13px;">
                                                    {{ $testSeries->meta_keywords }}
                                                </div>
                                            </div>
                                        @endif
                                        <div class="mb-0">
                                            <label class="form-label small text-muted mb-1">Public URL</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control bg-light" id="seoPublicUrl" readonly
                                                       value="{{ $publicUrl ?: 'Not public (inactive or not published)' }}">
                                                @if($publicUrl)
                                                    <button type="button" class="btn btn-outline-secondary" id="copySeoUrlBtn" title="Copy URL">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Category Info -->
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Category Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-medium">Category</label>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle p-2 me-2">
                                                    <i class="fas fa-folder text-white"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $testSeries->category->name ?? 'N/A' }}</h6>
                                                    <small class="text-muted">{{ $testSeries->category->description ?? '' }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($testSeries->subcategory)
                                        <div class="mb-3">
                                            <label class="form-label fw-medium">Subcategory</label>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-info rounded-circle p-2 me-2">
                                                    <i class="fas fa-folder-open text-white"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $testSeries->subcategory->name }}</h6>
                                                    <small class="text-muted">{{ $testSeries->subcategory->description ?? '' }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        
                                        <div class="text-center">
                                            <a href="{{ route('admin.test-series.index') }}?category_id={{ $testSeries->category_id }}" class="btn btn-sm btn-outline-primary">
                                                View All Tests in This Category
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete "<strong>{{ $testSeries->title }}</strong>"?
                <div class="alert alert-warning mt-2">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    This action cannot be undone. All questions and options will also be deleted.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" action="{{ route('admin.test-series.destroy', $testSeries->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.question-text {
    line-height: 1.6;
    font-size: 15px;
}
.option-item {
    padding: 8px 12px;
    margin-bottom: 5px;
    background: #f8f9fa;
    border-radius: 5px;
    border-left: 3px solid #dee2e6;
}
.option-item.text-success {
    border-left-color: #28a745;
    background: rgba(40, 167, 69, 0.1);
}
.question-item {
    transition: all 0.3s;
}
.question-item:hover {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 10px;
}
</style>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function() {
    // Toggle Status
    $('#toggleStatusBtn').click(function() {
        Swal.fire({
            title: '{{ $testSeries->status ? "Deactivate" : "Activate" }} Test Series?',
            text: 'Are you sure you want to {{ $testSeries->status ? "deactivate" : "activate" }} this test series?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.test-series.toggle-status", $testSeries->id) }}',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            }
        });
    });

    // Toggle Featured
    $('#toggleFeaturedBtn').click(function() {
        Swal.fire({
            title: '{{ $testSeries->is_featured ? "Remove from Featured" : "Mark as Featured" }}?',
            text: 'Are you sure?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.test-series.toggle-featured", $testSeries->id) }}',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            }
        });
    });

    // Copy Public URL (SEO)
    $('#copySeoUrlBtn').on('click', function() {
        var urlInput = document.getElementById('seoPublicUrl');
        if (!urlInput || !urlInput.value || urlInput.value.indexOf('http') !== 0) return;
        urlInput.select();
        urlInput.setSelectionRange(0, 99999);
        try {
            navigator.clipboard.writeText(urlInput.value);
            Swal.fire({ icon: 'success', title: 'Copied!', text: 'Public URL copied to clipboard.', timer: 1500, showConfirmButton: false });
        } catch (e) {
            document.execCommand('copy');
            Swal.fire({ icon: 'success', title: 'Copied!', text: 'Public URL copied to clipboard.', timer: 1500, showConfirmButton: false });
        }
        window.getSelection().removeAllRanges();
    });

    // Delete Test Series
    $('#deleteTestSeriesBtn').click(function() {
        $('#deleteConfirmModal').modal('show');
    });

    // Submit delete form
    $('#deleteForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'DELETE',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route("admin.test-series.index") }}';
                    });
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to delete test series.', 'error');
            }
        });
    });
});
</script>
@endsection