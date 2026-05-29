{{-- resources/views/admin/test-series/test-series/questions/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Edit Question - ' . $testSeries->title)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Edit Question</h4>
                                <p class="text-muted mb-0">
                                    Test Series: <strong>{{ $testSeries->title }}</strong>
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('admin.test-series.questions.view', [$testSeries->id, $question->id]) }}" 
                                   class="btn btn-secondary btn-sm me-2">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                <a href="{{ route('admin.test-series.questions.index', $testSeries->id) }}" 
                                   class="btn btn-light btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Questions
                                </a>
                            </div>
                        </div>

                        <!-- SEO Preview Card - NEW -->
                        <div class="card border-0 bg-light mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-3">
                                            <i class="fas fa-search text-primary me-2"></i>
                                            SEO Preview (How this will look in Google)
                                        </h5>
                                        <div class="bg-white p-3 rounded-3">
                                            <div class="text-primary small text-uppercase mb-1">
                                                {{ url('/') }}
                                            </div>
                                            <div class="text-primary h6 mb-1">
                                                <a href="{{ $question->slug ? url('/question/' . $question->slug) : '#' }}" 
                                                   target="_blank" class="text-decoration-none">
                                                    {{ $question->question_text }} - Practice Question
                                                </a>
                                            </div>
                                            <div class="text-success small mb-1">
                                                {{ $question->slug ? url('/question/' . $question->slug) : 'URL will be generated after saving' }}
                                            </div>
                                            <div class="text-muted small">
                                                {{ Str::limit(strip_tags($question->explanation ?? $question->question_text), 160) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="mb-3">
                                            <i class="fas fa-chart-line text-info me-2"></i>
                                            Performance Stats
                                        </h5>
                                        <div class="bg-white p-3 rounded-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span><i class="fas fa-eye text-primary"></i> Views:</span>
                                                <span class="fw-bold">{{ $question->views ?? 0 }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span><i class="fas fa-thumbs-up text-success"></i> Helpful:</span>
                                                <span class="fw-bold">{{ $question->helpful_count ?? 0 }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span><i class="fas fa-thumbs-down text-danger"></i> Not Helpful:</span>
                                                <span class="fw-bold">{{ $question->not_helpful_count ?? 0 }}</span>
                                            </div>
                                            @php
                                                $total = ($question->helpful_count ?? 0) + ($question->not_helpful_count ?? 0);
                                                $rate = $total > 0 ? round(($question->helpful_count ?? 0) / $total * 100, 1) : 0;
                                            @endphp
                                            <div class="mt-2 pt-2 border-top">
                                                <span>Helpful Rate:</span>
                                                <span class="fw-bold float-end">{{ $rate }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Form -->
                        <form action="{{ route('admin.test-series.questions.update', [$testSeries->id, $question->id]) }}" 
                              method="POST" id="editQuestionForm">
                            @csrf
                            @method('PUT')
                            
                            <div class="question-card" id="questionCard1">
                                @if($question->question_type === 'mcq')
                                <!-- MCQ Question Header -->
                                <div class="card-header mcq-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-0">
                                            <i class="fas fa-list-ol me-2"></i>
                                            Edit MCQ Question
                                            <span class="badge bg-light text-dark ms-2">#{{ $question->sort_order }}</span>
                                            <span class="badge bg-warning ms-2">MCQ</span>
                                        </h5>
                                    </div>
                                    <div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="is_active" id="isActive" 
                                                   {{ $question->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label text-white" for="isActive">
                                                Active
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Question Text *</label>
                                            <textarea class="form-control question-text" name="question_text" 
                                                      rows="3" placeholder="Enter question text..." required>{{ old('question_text', $question->question_text) }}</textarea>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Question Type *</label>
                                            <select class="form-select question-type" name="question_type" required>
                                                <option value="mcq" {{ $question->question_type === 'mcq' ? 'selected' : '' }}>Multiple Choice (MCQ)</option>
                                                <option value="descriptive" {{ $question->question_type === 'descriptive' ? 'selected' : '' }}>Descriptive</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Marks *</label>
                                            <input type="number" class="form-control" name="marks" 
                                                   value="{{ old('marks', $question->marks) }}" min="1" required>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Sort Order</label>
                                            <input type="number" class="form-control" name="sort_order" 
                                                   value="{{ old('sort_order', $question->sort_order) }}" min="0">
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Explanation (Optional)</label>
                                            <textarea class="form-control" name="explanation" 
                                                      rows="2" placeholder="Add explanation for answer...">{{ old('explanation', $question->explanation) }}</textarea>
                                        </div>
                                    </div>
                                    
                                    <!-- Options Section -->
                                    <div class="options-section" id="optionsSection1">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Options (Select correct answer) *</h6>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-success add-option" data-question="1">
                                                    <i class="fas fa-plus me-1"></i> Add Option
                                                </button>
                                                <button type="button" class="btn btn-sm btn-primary add-four-options" data-question="1">
                                                    <i class="fas fa-th-large me-1"></i> Reset to 4 Options
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div class="alert alert-warning alert-sm mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Click the radio button to mark an option as correct answer
                                        </div>
                                        
                                        <div class="options-container" id="optionsContainer1">
                                            <!-- Existing Options -->
                                            @php
                                                $correctOptionIndex = null;
                                                $optionCounter = 1;
                                            @endphp
                                            
                                            @foreach($question->options as $index => $option)
                                                <div class="option-item {{ $option->is_correct ? 'correct-option' : '' }}" 
                                                     id="option1_{{ $optionCounter }}">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-grow-1">
                                                            <div class="input-group">
                                                                <span class="input-group-text">
                                                                    <input class="form-check-input correct-answer" type="radio" 
                                                                           name="correct_option" 
                                                                           value="{{ $optionCounter }}" 
                                                                           {{ $option->is_correct ? 'checked' : '' }} 
                                                                           required>
                                                                </span>
                                                                <input type="text" class="form-control option-text" 
                                                                       name="options[{{ $index }}][option_text]" 
                                                                       value="{{ $option->option_text }}" 
                                                                       placeholder="Enter option {{ chr(64 + $optionCounter) }}..." required>
                                                                <input type="hidden" name="options[{{ $index }}][is_correct]" 
                                                                       value="{{ $option->is_correct ? 1 : 0 }}" 
                                                                       class="is-correct-input">
                                                            </div>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="badge bg-secondary me-2">{{ chr(64 + $optionCounter) }}</span>
                                                            <button type="button" class="btn btn-sm btn-light me-2 move-option-up" 
                                                                    data-question="1" data-option="{{ $optionCounter }}">
                                                                <i class="fas fa-arrow-up"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-light me-2 move-option-down" 
                                                                    data-question="1" data-option="{{ $optionCounter }}">
                                                                <i class="fas fa-arrow-down"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-danger remove-option remove-btn" 
                                                                    data-question="1" data-option="{{ $optionCounter }}"
                                                                    {{ $question->options->count() <= 2 ? 'disabled' : '' }}>
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if($option->is_correct)
                                                    @php $correctOptionIndex = $optionCounter; @endphp
                                                @endif
                                                @php $optionCounter++; @endphp
                                            @endforeach
                                        </div>
                                        
                                        <!-- Correct Option Indicator -->
                                        <div id="correctOptionIndicator1" class="mt-3" 
                                             style="{{ $correctOptionIndex ? '' : 'display: none;' }}">
                                            @if($correctOptionIndex)
                                                @php
                                                    $correctOption = $question->options->where('is_correct', 1)->first();
                                                @endphp
                                                <div class="alert alert-success alert-sm mb-0">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    <span id="correctOptionText1">
                                                        Correct Answer: Option {{ chr(64 + $correctOptionIndex) }} - 
                                                        {{ Str::limit($correctOption->option_text, 50) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @else
                                <!-- Descriptive Question Header -->
                                <div class="card-header descriptive-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-0">
                                            <i class="fas fa-edit me-2"></i>
                                            Edit Descriptive Question
                                            <span class="badge bg-light text-dark ms-2">#{{ $question->sort_order }}</span>
                                            <span class="badge bg-info ms-2">Descriptive</span>
                                        </h5>
                                    </div>
                                    <div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="is_active" id="isActive" 
                                                   {{ $question->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label text-white" for="isActive">
                                                Active
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Question Text *</label>
                                            <textarea class="form-control question-text" name="question_text" 
                                                      rows="3" placeholder="Enter question text..." required>{{ old('question_text', $question->question_text) }}</textarea>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Question Type *</label>
                                            <select class="form-select question-type" name="question_type" required>
                                                <option value="mcq" {{ $question->question_type === 'mcq' ? 'selected' : '' }}>Multiple Choice (MCQ)</option>
                                                <option value="descriptive" {{ $question->question_type === 'descriptive' ? 'selected' : '' }}>Descriptive</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Marks *</label>
                                            <input type="number" class="form-control" name="marks" 
                                                   value="{{ old('marks', $question->marks) }}" min="1" required>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Sort Order</label>
                                            <input type="number" class="form-control" name="sort_order" 
                                                   value="{{ old('sort_order', $question->sort_order) }}" min="0">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Answer Format *</label>
                                            <select class="form-select answer-format" name="answer_format" required>
                                                <option value="">Select Format</option>
                                                <option value="text" {{ $question->answer_format === 'text' ? 'selected' : '' }}>Text</option>
                                                <option value="number" {{ $question->answer_format === 'number' ? 'selected' : '' }}>Number</option>
                                                <option value="date" {{ $question->answer_format === 'date' ? 'selected' : '' }}>Date</option>
                                                <option value="short_answer" {{ $question->answer_format === 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                                                <option value="long_answer" {{ $question->answer_format === 'long_answer' ? 'selected' : '' }}>Long Answer</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Word Limit (Optional)</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="word_limit" 
                                                       value="{{ old('word_limit', $question->word_limit) }}" 
                                                       placeholder="e.g., 250" min="1">
                                                <span class="input-group-text">words</span>
                                            </div>
                                            <small class="text-muted">Leave empty for no limit</small>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Expected Answer *</label>
                                            <textarea class="form-control expected-answer" name="answer" 
                                                      rows="4" placeholder="Provide the expected answer for evaluation..." required>{{ old('answer', $question->answer) }}</textarea>
                                            <small class="text-muted">This will be used for auto-evaluation or manual checking</small>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Explanation (Optional)</label>
                                            <textarea class="form-control" name="explanation" 
                                                      rows="2" placeholder="Add explanation for answer...">{{ old('explanation', $question->explanation) }}</textarea>
                                        </div>
                                        
                                        <!-- Answer Preview -->
                                        <div class="col-md-12">
                                            <div class="answer-preview">
                                                <h6 class="mb-3">
                                                    <i class="fas fa-eye me-2"></i>Answer Preview
                                                </h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Format:</small>
                                                        @php
                                                            $formatText = match($question->answer_format) {
                                                                'text' => 'Text',
                                                                'number' => 'Number',
                                                                'date' => 'Date',
                                                                'short_answer' => 'Short Answer',
                                                                'long_answer' => 'Long Answer',
                                                                default => 'Long Answer'
                                                            };
                                                        @endphp
                                                        <span class="badge bg-info format-badge" id="formatBadge1">{{ $formatText }}</span>
                                                    </div>
                                                    <div class="col-md-6 text-end">
                                                        <small class="text-muted">Word Limit:</small>
                                                        <span class="badge {{ $question->word_limit ? 'bg-primary' : 'bg-secondary' }} word-limit-badge" 
                                                              id="wordLimitBadge1">
                                                            {{ $question->word_limit ? $question->word_limit . ' words' : 'No limit' }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="mt-2" id="answerPreview1">
                                                    @if($question->answer)
                                                        @php
                                                            $wordCount = str_word_count(strip_tags($question->answer));
                                                        @endphp
                                                        <p class="mb-1">{{ Str::limit($question->answer, 200) }}</p>
                                                        <small class="text-muted">{{ $wordCount }} words</small>
                                                    @else
                                                        <p class="text-muted mb-0">Answer preview will appear here...</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- SEO URL Display - NEW -->
                            @if($question->slug)
                            <div class="card border-0 bg-light mt-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-link text-primary me-2"></i>
                                                Question URL (SEO Friendly)
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" value="{{ url('/question/' . $question->slug) }}" readonly>
                                                <button class="btn btn-primary copy-url-btn" type="button" data-url="{{ url('/question/' . $question->slug) }}">
                                                    <i class="fas fa-copy"></i> Copy
                                                </button>
                                                <a href="{{ url('/question/' . $question->slug) }}" target="_blank" class="btn btn-info">
                                                    <i class="fas fa-external-link-alt"></i> Preview
                                                </a>
                                            </div>
                                            <small class="text-muted">This URL will be automatically updated if you change the question text</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Form Actions -->
                            <div class="card border-0 bg-light mt-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <a href="{{ route('admin.test-series.questions.index', $testSeries->id) }}" 
                                               class="btn btn-light">
                                                <i class="fas fa-times me-1"></i> Cancel
                                            </a>
                                        </div>
                                        <div>
                                            <button type="button" class="btn btn-warning me-2" id="resetForm">
                                                <i class="fas fa-redo me-1"></i> Reset Changes
                                            </button>
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-save me-1"></i> Update Question
                                            </button>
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

<style>
.question-card {
    border: 1px solid #dee2e6;
    border-radius: 10px;
    margin-bottom: 20px;
    overflow: hidden;
}
.question-card .card-header {
    color: white;
    border-bottom: none;
}
.mcq-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.descriptive-header {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}
.option-item {
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 10px;
    background: #f8f9fa;
    transition: all 0.3s;
}
.option-item.correct-option {
    border-color: #28a745;
    background: rgba(40, 167, 69, 0.1);
    transform: translateX(5px);
}
.option-item:hover {
    background: #e9ecef;
    border-color: #adb5bd;
}
.answer-preview {
    border: 1px dashed #17a2b8;
    border-radius: 5px;
    padding: 15px;
    background: rgba(23, 162, 184, 0.05);
}
.word-limit-badge {
    font-size: 12px;
    padding: 2px 8px;
}
.format-badge {
    font-size: 11px;
    padding: 1px 6px;
    margin-left: 5px;
}
.remove-btn {
    transition: all 0.3s;
}
.remove-btn:hover {
    transform: scale(1.1);
    color: #dc3545 !important;
}
</style>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Question type constants
        const QUESTION_TYPE = {
            MCQ: 'mcq',
            DESCRIPTIVE: 'descriptive'
        };

        // Answer format constants
        const ANSWER_FORMAT = {
            TEXT: 'text',
            NUMBER: 'number',
            DATE: 'date',
            SHORT_ANSWER: 'short_answer',
            LONG_ANSWER: 'long_answer'
        };

        // Current question type
        const currentQuestionType = "{{ $question->question_type }}";

        // Copy URL button
        $('.copy-url-btn').click(function() {
            const url = $(this).data('url');
            navigator.clipboard.writeText(url).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'URL copied to clipboard',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });

        // Option template for MCQ
        function getOptionTemplate(questionNumber, optionNumber, optionText = '', isCorrect = false) {
            return `
            <div class="option-item ${isCorrect ? 'correct-option' : ''}" id="option${questionNumber}_${optionNumber}">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="input-group">
                            <span class="input-group-text">
                                <input class="form-check-input correct-answer" type="radio" 
                                    name="correct_option" 
                                    value="${optionNumber}" ${isCorrect ? 'checked' : ''} required>
                            </span>
                            <input type="text" class="form-control option-text" 
                                name="options[${optionNumber - 1}][option_text]" 
                                value="${optionText}" 
                                placeholder="Enter option ${String.fromCharCode(64 + optionNumber)}..." required>
                            <input type="hidden" name="options[${optionNumber - 1}][is_correct]" 
                                value="${isCorrect ? '1' : '0'}" class="is-correct-input">
                        </div>
                    </div>
                    <div class="ms-3">
                        <span class="badge bg-secondary me-2">${String.fromCharCode(64 + optionNumber)}</span>
                        <button type="button" class="btn btn-sm btn-light me-2 move-option-up" 
                                data-question="${questionNumber}" data-option="${optionNumber}">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light me-2 move-option-down" 
                                data-question="${questionNumber}" data-option="${optionNumber}">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger remove-option remove-btn" 
                                data-question="${questionNumber}" data-option="${optionNumber}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>`;
        }

        // Update option numbers
        function updateOptionNumbers(questionNumber) {
            const container = $(`#optionsContainer${questionNumber}`);
            container.find('.option-item').each(function(index) {
                const optionNumber = index + 1;
                const $option = $(this);
                
                $option.attr('id', 'option' + questionNumber + '_' + optionNumber);
                
                // Update option letter badge
                $option.find('.badge.bg-secondary').text(String.fromCharCode(64 + optionNumber));
                
                // Update radio button value
                $option.find('.correct-answer').val(optionNumber);
                
                // Update data attributes
                $option.find('[data-option]').attr('data-option', optionNumber);
                
                // Update input names
                $option.find('input[name*="options["]').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const newName = name.replace(/options\[\d+\]/, 'options[' + (optionNumber - 1) + ']');
                        $(this).attr('name', newName);
                    }
                });
            });
        }

        // Add option
        function addOption(questionNumber, optionText = '', isCorrect = false) {
            const container = $(`#optionsContainer${questionNumber}`);
            const optionNumber = container.children().length + 1;
            container.append(getOptionTemplate(questionNumber, optionNumber, optionText, isCorrect));
            updateOptionNumbers(questionNumber);
            initializeOptionEvents(questionNumber, optionNumber);
            
            // Enable remove buttons if we have more than 2 options
            if (container.children().length > 2) {
                container.find('.remove-option').prop('disabled', false);
            }
        }

        // Initialize option events
        function initializeOptionEvents(questionNumber, optionNumber) {
            const $option = $(`#option${questionNumber}_${optionNumber}`);
            const $indicator = $(`#correctOptionIndicator${questionNumber}`);
            
            // Correct answer selection
            $option.find('.correct-answer').change(function() {
                // Uncheck all other options
                $(`#optionsContainer${questionNumber} .correct-answer`).prop('checked', false);
                $(`#optionsContainer${questionNumber} .is-correct-input`).val('0');
                
                // Check this option
                $(this).prop('checked', true);
                $(`#option${questionNumber}_${optionNumber} .is-correct-input`).val('1');
                
                // Update UI
                $(`#optionsContainer${questionNumber} .option-item`).removeClass('correct-option');
                $option.addClass('correct-option');
                
                // Update indicator
                const optionText = $option.find('.option-text').val().substring(0, 50);
                $(`#correctOptionText${questionNumber}`).text(`Correct Answer: Option ${String.fromCharCode(64 + optionNumber)} - ${optionText}${optionText.length === 50 ? '...' : ''}`);
                $indicator.show();
            });

            // Remove option
            $option.find('.remove-option').click(function() {
                const container = $(`#optionsContainer${questionNumber}`);
                const totalOptions = container.children().length;
                
                if (totalOptions > 2) {
                    if ($option.hasClass('correct-option')) {
                        Swal.fire('Warning!', 'Cannot remove the correct answer. Please select another option as correct first.', 'warning');
                        return;
                    }
                    
                    $option.remove();
                    updateOptionNumbers(questionNumber);
                    
                    // Disable remove buttons if we have 2 options left
                    if (container.children().length <= 2) {
                        container.find('.remove-option').prop('disabled', true);
                    }
                } else {
                    Swal.fire('Warning!', 'At least 2 options are required for MCQ.', 'warning');
                }
            });

            // Move option up
            $option.find('.move-option-up').click(function() {
                const currentOption = $option;
                const prevOption = currentOption.prev('.option-item');
                if (prevOption.length) {
                    currentOption.insertBefore(prevOption);
                    updateOptionNumbers(questionNumber);
                }
            });

            // Move option down
            $option.find('.move-option-down').click(function() {
                const currentOption = $option;
                const nextOption = currentOption.next('.option-item');
                if (nextOption.length) {
                    currentOption.insertAfter(nextOption);
                    updateOptionNumbers(questionNumber);
                }
            });

            // Option text input
            $option.find('.option-text').on('input', function() {
                const $correctOption = $(`#optionsContainer${questionNumber} .correct-answer:checked`);
                if ($correctOption.length && $correctOption.val() == optionNumber) {
                    const optionText = $(this).val().substring(0, 50);
                    $(`#correctOptionText${questionNumber}`).text(`Correct Answer: Option ${String.fromCharCode(64 + optionNumber)} - ${optionText}${optionText.length === 50 ? '...' : ''}`);
                }
            });
        }

        // Initialize MCQ events
        function initializeMcqEvents() {
            const questionNumber = 1;
            
            // Add option button
            $(`.add-option`).click(function() {
                addOption(questionNumber);
            });

            // Add 4 options button
            $(`.add-four-options`).click(function() {
                Swal.fire({
                    title: 'Reset to 4 Options?',
                    text: 'This will remove all existing options and create 4 new empty options.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Reset',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const container = $(`#optionsContainer${questionNumber}`);
                        container.empty();
                        
                        // Add 4 empty options
                        for (let i = 1; i <= 4; i++) {
                            addOption(questionNumber);
                        }
                        
                        // Enable remove buttons
                        container.find('.remove-option').prop('disabled', false);
                    }
                });
            });

            // Initialize existing options events
            $(`#optionsContainer${questionNumber} .option-item`).each(function(index) {
                initializeOptionEvents(questionNumber, index + 1);
            });
        }

        // Initialize descriptive events
        function initializeDescriptiveEvents() {
            const questionNumber = 1;
            
            // Answer format change
            $(`.answer-format`).change(function() {
                const format = $(this).val();
                const formatText = $(this).find('option:selected').text();
                $(`#formatBadge${questionNumber}`).text(formatText);
                
                // Update word limit placeholder based on format
                const wordLimitInput = $('input[name="word_limit"]');
                if (format === ANSWER_FORMAT.SHORT_ANSWER) {
                    wordLimitInput.attr('placeholder', 'e.g., 50');
                } else if (format === ANSWER_FORMAT.LONG_ANSWER) {
                    wordLimitInput.attr('placeholder', 'e.g., 250');
                }
            });

            // Word limit input
            $(`input[name="word_limit"]`).on('input', function() {
                const wordLimit = $(this).val();
                const $badge = $(`#wordLimitBadge${questionNumber}`);
                
                if (wordLimit) {
                    $badge.text(`${wordLimit} words`).removeClass('bg-secondary').addClass('bg-primary');
                } else {
                    $badge.text('No limit').removeClass('bg-primary').addClass('bg-secondary');
                }
            });

            // Expected answer input
            $(`.expected-answer`).on('input', function() {
                const answer = $(this).val();
                const $preview = $(`#answerPreview${questionNumber}`);
                
                if (answer) {
                    const wordCount = answer.trim().split(/\s+/).length;
                    $preview.html(`
                        <p class="mb-1">${answer.substring(0, 200)}${answer.length > 200 ? '...' : ''}</p>
                        <small class="text-muted">${wordCount} words</small>
                    `);
                } else {
                    $preview.html('<p class="text-muted mb-0">Answer preview will appear here...</p>');
                }
            });
        }

        // Question type change
        $('.question-type').change(function() {
            const newType = $(this).val();
            
            if (newType === currentQuestionType) return;
            
            // Confirm before switching type
            Swal.fire({
                title: 'Change Question Type?',
                text: `Switch from ${currentQuestionType === 'mcq' ? 'MCQ' : 'Descriptive'} to ${newType === 'mcq' ? 'MCQ' : 'Descriptive'}?`,
                html: `
                    <div class="alert alert-warning">
                        <strong>Warning:</strong> All current data will be lost and replaced with default values for the new question type.
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Switch Type',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Reload page with new type
                    const url = new URL(window.location.href);
                    url.searchParams.set('type', newType);
                    window.location.href = url.toString();
                } else {
                    // Reset to original type
                    $(this).val(currentQuestionType);
                }
            });
        });

        // Form validation
        $('#editQuestionForm').submit(function(e) {
            e.preventDefault();
            
            let isValid = true;
            let errorMessages = [];
            
            const questionType = $('.question-type').val();
            const questionText = $('.question-text').val().trim();
            
            // Check question text
            if (!questionText) {
                isValid = false;
                errorMessages.push('Question text is required.');
                $('.question-text').addClass('is-invalid');
            } else {
                $('.question-text').removeClass('is-invalid');
            }
            
            // Type-specific validation
            if (questionType === QUESTION_TYPE.MCQ) {
                const options = $('.option-text');
                let hasCorrectAnswer = false;
                let emptyOptions = [];
                
                // Check each option
                options.each(function(index) {
                    const optionText = $(this).val().trim();
                    if (!optionText) {
                        emptyOptions.push(String.fromCharCode(65 + index));
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                    
                    // Check if this option is marked correct
                    if ($(this).closest('.option-item').find('.correct-answer').is(':checked')) {
                        hasCorrectAnswer = true;
                    }
                });
                
                if (emptyOptions.length > 0) {
                    isValid = false;
                    errorMessages.push(`Options ${emptyOptions.join(', ')} are required.`);
                }
                
                if (!hasCorrectAnswer) {
                    isValid = false;
                    errorMessages.push('Please select a correct answer.');
                }
                
                if (options.length < 2) {
                    isValid = false;
                    errorMessages.push('At least 2 options are required for MCQ.');
                }
                
            } else if (questionType === QUESTION_TYPE.DESCRIPTIVE) {
                const answer = $('.expected-answer').val().trim();
                const format = $('.answer-format').val();
                
                if (!answer) {
                    isValid = false;
                    errorMessages.push('Expected answer is required for descriptive questions.');
                    $('.expected-answer').addClass('is-invalid');
                } else {
                    $('.expected-answer').removeClass('is-invalid');
                }
                
                if (!format) {
                    isValid = false;
                    errorMessages.push('Answer format is required.');
                    $('.answer-format').addClass('is-invalid');
                } else {
                    $('.answer-format').removeClass('is-invalid');
                }
            }
            
            if (!isValid) {
                Swal.fire({
                    title: 'Validation Error',
                    html: errorMessages.join('<br>'),
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Submit form
            Swal.fire({
                title: 'Update Question?',
                text: 'Are you sure you want to update this question?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Update',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // Reset form button
        $('#resetForm').click(function() {
            Swal.fire({
                title: 'Reset Changes?',
                text: 'All your changes will be reverted to original values.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reset',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            });
        });

        // Initialize based on current question type
        if (currentQuestionType === QUESTION_TYPE.MCQ) {
            initializeMcqEvents();
        } else {
            initializeDescriptiveEvents();
        }
    });
</script>
@endsection