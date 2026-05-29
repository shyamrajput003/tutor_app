{{-- resources/views/admin/test-series/test-series/questions/partials/view.blade.php --}}
<div class="question-details">
    <!-- SEO Info Card - NEW -->
    <div class="card border-0 bg-light mb-4">
        <div class="card-body">
            <h6 class="text-primary mb-3">
                <i class="fas fa-search me-2"></i>
                SEO Information
            </h6>
            <div class="row">
                <div class="col-md-12 mb-2">
                    <small class="text-muted d-block">SEO URL:</small>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" value="{{ url('/question/' . $question->slug) }}" readonly>
                        <button class="btn btn-primary copy-url" data-url="{{ url('/question/' . $question->slug) }}">
                            <i class="fas fa-copy"></i>
                        </button>
                        <a href="{{ url('/question/' . $question->slug) }}" target="_blank" class="btn btn-info">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <small class="text-muted d-block">Views:</small>
                    <span class="badge bg-primary">{{ $question->views ?? 0 }}</span>
                </div>
                <div class="col-md-4 mt-2">
                    <small class="text-muted d-block">Helpful:</small>
                    <span class="badge bg-success">{{ $question->helpful_count ?? 0 }}</span>
                </div>
                <div class="col-md-4 mt-2">
                    <small class="text-muted d-block">Not Helpful:</small>
                    <span class="badge bg-danger">{{ $question->not_helpful_count ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h6 class="text-muted mb-2">Question:</h6>
        <div class="border p-3 rounded bg-light">
            {!! $question->question_text ?? 'No question text available' !!}
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <h6 class="text-muted mb-2">Type:</h6>
            @if($question->type == 'mcq')
                <span class="badge bg-warning">
                    <i class="fas fa-list-ol me-1"></i> Multiple Choice (MCQ)
                </span>
            @elseif($question->type == 'true_false')
                <span class="badge bg-info">
                    <i class="fas fa-check-circle me-1"></i> True/False
                </span>
            @else
                <span class="badge bg-primary">
                    <i class="fas fa-font me-1"></i> Descriptive
                </span>
            @endif
        </div>
        
        <div class="col-md-4">
            <h6 class="text-muted mb-2">Marks:</h6>
            <span class="badge bg-secondary">{{ $question->marks ?? 1 }} marks</span>
        </div>
        
        <div class="col-md-4">
            <h6 class="text-muted mb-2">Status:</h6>
            <span class="badge badge-{{ $question->is_active ? 'success' : 'danger' }}">
                {{ $question->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        
        <div class="col-md-4 mt-3">
            <h6 class="text-muted mb-2">Sort Order:</h6>
            <span>{{ $question->sort_order ?? 1 }}</span>
        </div>
    </div>
    
    @if($question->type == 'mcq' && $question->options->count() > 0)
        <div class="mb-4">
            <h6 class="text-muted mb-3">Options:</h6>
            <div class="options-list">
                @foreach($question->options as $option)
                    <div class="option-item border p-3 mb-2 {{ $option->is_correct ? 'border-success rounded' : '' }}">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <strong>{{ chr(64 + $loop->iteration) }}.</strong>
                            </div>
                            <div class="flex-grow-1">
                                {!! $option->option_text !!}
                            </div>
                            @if($option->is_correct)
                                <div class="ms-3">
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Correct Answer
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
        
    @if($question->explanation)
        <div class="mb-4">
            <h6 class="text-muted mb-2">Explanation:</h6>
            <div class="border p-3 rounded bg-light">
                {!! $question->explanation !!}
            </div>
        </div>
    @endif
        
    <div class="row">
        <div class="col-md-6">
            <h6 class="text-muted mb-2">Created:</h6>
            <span>{{ $question->created_at->format('d M, Y h:i A') }}</span>
        </div>
        <div class="col-md-6">
            <h6 class="text-muted mb-2">Last Updated:</h6>
            <span>{{ $question->updated_at->format('d M, Y h:i A') }}</span>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.copy-url').click(function() {
        const url = $(this).data('url');
        navigator.clipboard.writeText(url).then(function() {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'URL copied to clipboard',
                timer: 1500,
                showConfirmButton: false
            });
        });
    });
});
</script>