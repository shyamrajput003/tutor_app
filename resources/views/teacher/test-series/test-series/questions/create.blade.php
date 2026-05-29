@extends('teacher.layouts.app')

@section('title', 'Add Questions - ' . $testSeries->title)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Add Questions</h4>
                                <p class="text-muted mb-0">
                                    Test Series: <strong>{{ $testSeries->title }}</strong>
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('teacher.test-series.questions.index', $testSeries->id) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Questions
                                </a>
                            </div>
                        </div>

                        <!-- Question Stats -->
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Target:</strong> {{ $testSeries->total_questions }} questions | 
                                    <strong>Current:</strong> {{ $testSeries->questions()->count() }} questions |
                                    <strong>Remaining:</strong> {{ max(0, $testSeries->total_questions - $testSeries->questions()->count()) }} questions
                                </div>
                                <div>
                                    <span class="badge bg-primary">Multiple Choice (MCQ) & Descriptive Questions</span>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('teacher.test-series.questions.store', $testSeries->id) }}" method="POST" id="questionsForm">
                            @csrf
                            
                            <!-- Questions Container -->
                            <div id="questionsContainer">
                                <!-- Questions will be added here by JavaScript -->
                            </div>

                            <!-- Add More Questions Button -->
                            <div class="text-center mb-4">
                                <button type="button" id="addQuestionBtn" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i> Add Question
                                </button>
                                <button type="button" id="addMcqQuestionBtn" class="btn btn-primary">
                                    <i class="fas fa-list-ol me-1"></i> Add MCQ Question
                                </button>
                                <button type="button" id="addDescriptiveQuestionBtn" class="btn btn-info">
                                    <i class="fas fa-edit me-1"></i> Add Descriptive Question
                                </button>
                            </div>

                            <!-- Form Actions -->
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="saveAndAddMore" checked>
                                                <label class="form-check-label" for="saveAndAddMore">
                                                    Save and add more questions
                                                </label>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-save me-1"></i> Save All Questions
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

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $(document).ready(function() {
        let questionCounter = 0;
        let totalQuestions = {{ $testSeries->questions()->count() }};
        let targetQuestions = {{ $testSeries->total_questions }};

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

        // MCQ Question template
        function getMcqQuestionTemplate(questionNumber) {
            return `
            <div class="question-card" id="questionCard${questionNumber}" data-type="${QUESTION_TYPE.MCQ}">
                <div class="card-header mcq-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-list-ol me-2"></i>
                            Question ${questionNumber} - Multiple Choice
                            <span class="badge bg-light text-dark ms-2">#${questionNumber}</span>
                            <span class="badge bg-warning ms-2">MCQ</span>
                        </h5>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-light me-2 move-question-up" data-question="${questionNumber}">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light me-2 move-question-down" data-question="${questionNumber}">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger remove-question" data-question="${questionNumber}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Question Text *</label>
                            <textarea class="form-control question-text" name="questions[${questionNumber}][question]" 
                                    rows="3" placeholder="Enter question text..." required></textarea>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Question Type *</label>
                            <select class="form-select question-type" name="questions[${questionNumber}][question_type]" required>
                                <option value="${QUESTION_TYPE.MCQ}" selected>Multiple Choice (MCQ)</option>
                                <option value="${QUESTION_TYPE.DESCRIPTIVE}">Descriptive</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Marks *</label>
                            <input type="number" class="form-control" name="questions[${questionNumber}][marks]" 
                                value="1" min="1" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" class="form-control" name="questions[${questionNumber}][sort_order]" 
                                value="${questionNumber}" min="0">
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Explanation (Optional)</label>
                            <textarea class="form-control" name="questions[${questionNumber}][explanation]" 
                                    rows="2" placeholder="Add explanation for answer..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Options Section -->
                    <div class="options-section" id="optionsSection${questionNumber}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Options (Select correct answer) *</h6>
                            <div>
                                <button type="button" class="btn btn-sm btn-success add-option" data-question="${questionNumber}">
                                    <i class="fas fa-plus me-1"></i> Add Option
                                </button>
                                <button type="button" class="btn btn-sm btn-primary add-four-options" data-question="${questionNumber}">
                                    <i class="fas fa-th-large me-1"></i> Add 4 Options
                                </button>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning alert-sm mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Click the radio button to mark an option as correct answer
                        </div>
                        
                        <div class="options-container" id="optionsContainer${questionNumber}">
                            <!-- Options will be added here -->
                        </div>
                        
                        <!-- Correct Option Indicator -->
                        <div id="correctOptionIndicator${questionNumber}" class="mt-3" style="display: none;">
                            <div class="alert alert-success alert-sm mb-0">
                                <i class="fas fa-check-circle me-2"></i>
                                <span id="correctOptionText${questionNumber}"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        // Descriptive Question template
        function getDescriptiveQuestionTemplate(questionNumber) {
            return `
            <div class="question-card" id="questionCard${questionNumber}" data-type="${QUESTION_TYPE.DESCRIPTIVE}">
                <div class="card-header descriptive-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Question ${questionNumber} - Descriptive
                            <span class="badge bg-light text-dark ms-2">#${questionNumber}</span>
                            <span class="badge bg-info ms-2">Descriptive</span>
                        </h5>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-light me-2 move-question-up" data-question="${questionNumber}">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light me-2 move-question-down" data-question="${questionNumber}">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger remove-question" data-question="${questionNumber}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Question Text *</label>
                            <textarea class="form-control question-text" name="questions[${questionNumber}][question]" 
                                    rows="3" placeholder="Enter question text..." required></textarea>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Question Type *</label>
                            <select class="form-select question-type" name="questions[${questionNumber}][question_type]" required>
                                <option value="${QUESTION_TYPE.MCQ}">Multiple Choice (MCQ)</option>
                                <option value="${QUESTION_TYPE.DESCRIPTIVE}" selected>Descriptive</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Marks *</label>
                            <input type="number" class="form-control" name="questions[${questionNumber}][marks]" 
                                value="5" min="1" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" class="form-control" name="questions[${questionNumber}][sort_order]" 
                                value="${questionNumber}" min="0">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Answer Format *</label>
                            <select class="form-select answer-format" name="questions[${questionNumber}][answer_format]" required>
                                <option value="">Select Format</option>
                                <option value="${ANSWER_FORMAT.TEXT}">Text</option>
                                <option value="${ANSWER_FORMAT.NUMBER}">Number</option>
                                <option value="${ANSWER_FORMAT.DATE}">Date</option>
                                <option value="${ANSWER_FORMAT.SHORT_ANSWER}">Short Answer</option>
                                <option value="${ANSWER_FORMAT.LONG_ANSWER}" selected>Long Answer</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Word Limit (Optional)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="questions[${questionNumber}][word_limit]" 
                                    placeholder="e.g., 250" min="1">
                                <span class="input-group-text">words</span>
                            </div>
                            <small class="text-muted">Leave empty for no limit</small>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Expected Answer *</label>
                            <textarea class="form-control expected-answer" name="questions[${questionNumber}][answer]" 
                                    rows="4" placeholder="Provide the expected answer for evaluation..." required></textarea>
                            <small class="text-muted">This will be used for auto-evaluation or manual checking</small>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Explanation (Optional)</label>
                            <textarea class="form-control" name="questions[${questionNumber}][explanation]" 
                                    rows="2" placeholder="Add explanation for answer..."></textarea>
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
                                        <span class="badge bg-info format-badge" id="formatBadge${questionNumber}">Long Answer</span>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <small class="text-muted">Word Limit:</small>
                                        <span class="badge bg-secondary word-limit-badge" id="wordLimitBadge${questionNumber}">No limit</span>
                                    </div>
                                </div>
                                <div class="mt-2" id="answerPreview${questionNumber}">
                                    <p class="text-muted mb-0">Answer preview will appear here...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        // Option template for MCQ
        function getOptionTemplate(questionNumber, optionNumber) {
            return `
            <div class="option-item" id="option${questionNumber}_${optionNumber}">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="input-group">
                            <span class="input-group-text">
                                <input class="form-check-input correct-answer" type="radio" 
                                    name="questions[${questionNumber}][correct_option]" 
                                    value="${optionNumber}" required>
                            </span>
                            <input type="text" class="form-control option-text" 
                                name="questions[${questionNumber}][options][${optionNumber}][option_text]" 
                                placeholder="Enter option ${String.fromCharCode(64 + optionNumber)}..." required>
                            <input type="hidden" name="questions[${questionNumber}][options][${optionNumber}][is_correct]" 
                                value="0" class="is-correct-input">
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

        // Add MCQ question
        function addMcqQuestion() {
            questionCounter++;
            $('#questionsContainer').append(getMcqQuestionTemplate(questionCounter));
            
            // Initialize 4 options for MCQ
            const container = $(`#optionsContainer${questionCounter}`);
            for (let i = 1; i <= 4; i++) {
                container.append(getOptionTemplate(questionCounter, i));
            }
            
            // Set first option as correct by default
            $(`#option${questionCounter}_1 .correct-answer`).prop('checked', true).trigger('change');
            
            updateQuestionNumbers();
            initializeQuestionEvents(questionCounter);
        }

        // Add Descriptive question
        function addDescriptiveQuestion() {
            questionCounter++;
            $('#questionsContainer').append(getDescriptiveQuestionTemplate(questionCounter));
            
            updateQuestionNumbers();
            initializeQuestionEvents(questionCounter);
            initializeDescriptiveEvents(questionCounter);
        }

        // Initialize question events
        function initializeQuestionEvents(questionNumber) {
            const $questionCard = $(`#questionCard${questionNumber}`);
            
            // Question type change
            $questionCard.find('.question-type').change(function() {
                const type = $(this).val();
                const currentType = $questionCard.data('type');
                
                if (type === currentType) return;
                
                // Confirm before switching type
                Swal.fire({
                    title: 'Change Question Type?',
                    text: `Switch from ${currentType.toUpperCase()} to ${type.toUpperCase()}? All current data will be lost.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Switch',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Remove current question
                        $questionCard.remove();
                        
                        // Add new question of selected type
                        if (type === QUESTION_TYPE.MCQ) {
                            addMcqQuestion();
                        } else {
                            addDescriptiveQuestion();
                        }
                    } else {
                        // Reset to original type
                        $(this).val(currentType);
                    }
                });
            });

            // Remove question
            $questionCard.find('.remove-question').click(function() {
                if ($('#questionsContainer .question-card').length > 1) {
                    $(`#questionCard${questionNumber}`).remove();
                    updateQuestionNumbers();
                } else {
                    Swal.fire('Warning!', 'At least one question is required.', 'warning');
                }
            });

            // Move question up
            $questionCard.find('.move-question-up').click(function() {
                const currentCard = $(`#questionCard${questionNumber}`);
                const prevCard = currentCard.prev('.question-card');
                if (prevCard.length) {
                    currentCard.insertBefore(prevCard);
                    updateQuestionNumbers();
                }
            });

            // Move question down
            $questionCard.find('.move-question-down').click(function() {
                const currentCard = $(`#questionCard${questionNumber}`);
                const nextCard = currentCard.next('.question-card');
                if (nextCard.length) {
                    currentCard.insertAfter(nextCard);
                    updateQuestionNumbers();
                }
            });
        }

        // Initialize descriptive question events
        function initializeDescriptiveEvents(questionNumber) {
            const $questionCard = $(`#questionCard${questionNumber}`);
            
            // Answer format change
            $questionCard.find('.answer-format').change(function() {
                const format = $(this).val();
                const formatText = $(this).find('option:selected').text();
                $(`#formatBadge${questionNumber}`).text(formatText);
                
                // Update word limit placeholder based on format
                const wordLimitInput = $questionCard.find('input[name$="[word_limit]"]');
                if (format === ANSWER_FORMAT.SHORT_ANSWER) {
                    wordLimitInput.attr('placeholder', 'e.g., 50');
                } else if (format === ANSWER_FORMAT.LONG_ANSWER) {
                    wordLimitInput.attr('placeholder', 'e.g., 250');
                }
            });

            // Word limit input
            $questionCard.find('input[name$="[word_limit]"]').on('input', function() {
                const wordLimit = $(this).val();
                const $badge = $(`#wordLimitBadge${questionNumber}`);
                
                if (wordLimit) {
                    $badge.text(`${wordLimit} words`).removeClass('bg-secondary').addClass('bg-primary');
                } else {
                    $badge.text('No limit').removeClass('bg-primary').addClass('bg-secondary');
                }
            });

            // Expected answer input
            $questionCard.find('.expected-answer').on('input', function() {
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
                const totalOptions = $(`#optionsContainer${questionNumber} .option-item`).length;
                
                if (totalOptions > 2) {
                    if ($option.hasClass('correct-option')) {
                        Swal.fire('Warning!', 'Cannot remove the correct answer. Please select another option as correct first.', 'warning');
                        return;
                    }
                    
                    $option.remove();
                    updateOptionNumbers(questionNumber);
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

        // Update question numbers
        function updateQuestionNumbers() {
            $('#questionsContainer .question-card').each(function(index) {
                const questionNumber = index + 1;
                const $card = $(this);
                const questionType = $card.data('type');
                
                // Update header
                $card.find('.card-header h5 .badge.bg-light').text('#' + questionNumber);
                
                // Update question number in text
                const headerText = $card.find('.card-header h5').text();
                const newHeaderText = headerText.replace(/Question \d+/, `Question ${questionNumber}`);
                $card.find('.card-header h5').text(newHeaderText);
                
                // Update all input names
                $card.find('[name*="questions["]').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const newName = name.replace(/questions\[\d+\]/, 'questions[' + questionNumber + ']');
                        $(this).attr('name', newName);
                    }
                });
                
                // Update data attributes
                $card.attr('id', 'questionCard' + questionNumber);
                $card.find('[data-question]').attr('data-question', questionNumber);
                
                // Update specific elements
                $card.find('.options-section').attr('id', 'optionsSection' + questionNumber);
                $card.find('.options-container').attr('id', 'optionsContainer' + questionNumber);
                
                if (questionType === QUESTION_TYPE.DESCRIPTIVE) {
                    $card.find('#formatBadge' + (questionNumber - 1)).attr('id', 'formatBadge' + questionNumber);
                    $card.find('#wordLimitBadge' + (questionNumber - 1)).attr('id', 'wordLimitBadge' + questionNumber);
                    $card.find('#answerPreview' + (questionNumber - 1)).attr('id', 'answerPreview' + questionNumber);
                } else {
                    $card.find('#correctOptionIndicator' + (questionNumber - 1)).attr('id', 'correctOptionIndicator' + questionNumber);
                    $card.find('#correctOptionText' + (questionNumber - 1)).attr('id', 'correctOptionText' + questionNumber);
                }
                
                // Update sort order value
                $card.find('input[name$="[sort_order]"]').val(questionNumber);
            });
        }

        // Update option numbers
        function updateOptionNumbers(questionNumber) {
            $(`#optionsContainer${questionNumber} .option-item`).each(function(index) {
                const optionNumber = index + 1;
                const $option = $(this);
                
                $option.attr('id', 'option' + questionNumber + '_' + optionNumber);
                
                // Update option letter badge
                $option.find('.badge.bg-secondary').text(String.fromCharCode(64 + optionNumber));
                
                // Update input names
                $option.find('[name*="options["]').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const newName = name.replace(/options\[\d+\]\[(\d+)\]/, 'options[' + questionNumber + '][' + optionNumber + ']');
                        $(this).attr('name', newName);
                    }
                });
                
                // Update radio button value
                $option.find('.correct-answer').val(optionNumber);
                
                // Update data attributes
                $option.find('[data-option]').attr('data-option', optionNumber);
            });
        }

        // Add option to a question
        function addOption(questionNumber) {
            const container = $(`#optionsContainer${questionNumber}`);
            const optionNumber = container.children().length + 1;
            container.append(getOptionTemplate(questionNumber, optionNumber));
            updateOptionNumbers(questionNumber);
            initializeOptionEvents(questionNumber, optionNumber);
        }

        // Initialize events for a question's options
        function initializeQuestionOptionEvents(questionNumber) {
            // Add option button
            $(`#questionCard${questionNumber} .add-option`).click(function() {
                addOption(questionNumber);
            });

            // Add 4 options button
            $(`#questionCard${questionNumber} .add-four-options`).click(function() {
                for (let i = 0; i < 4; i++) {
                    addOption(questionNumber);
                }
            });
        }

        // Add question button click
        $('#addQuestionBtn').click(function() {
            // Default to MCQ
            addMcqQuestion();
        });

        $('#addMcqQuestionBtn').click(function() {
            addMcqQuestion();
        });

        $('#addDescriptiveQuestionBtn').click(function() {
            addDescriptiveQuestion();
        });

        // Form validation and submission
        $('#questionsForm').submit(function(e) {
            e.preventDefault();
            
            // Validate each question
            let isValid = true;
            let errorMessages = [];
            
            $('#questionsContainer .question-card').each(function(index) {
                const questionNumber = index + 1;
                const $questionCard = $(this);
                const questionType = $questionCard.data('type');
                const questionText = $questionCard.find('.question-text').val().trim();
                
                // Check question text
                if (!questionText) {
                    isValid = false;
                    errorMessages.push(`Question ${questionNumber}: Question text is required.`);
                    $questionCard.find('.question-text').addClass('is-invalid');
                } else {
                    $questionCard.find('.question-text').removeClass('is-invalid');
                }
                
                // Type-specific validation
                if (questionType === QUESTION_TYPE.MCQ) {
                    const options = $questionCard.find('.option-text');
                    let hasCorrectAnswer = false;
                    let emptyOptions = [];
                    
                    // Check each option
                    options.each(function(optIndex) {
                        const optionText = $(this).val().trim();
                        if (!optionText) {
                            emptyOptions.push(String.fromCharCode(65 + optIndex));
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
                        errorMessages.push(`Question ${questionNumber}: Options ${emptyOptions.join(', ')} are required.`);
                    }
                    
                    if (!hasCorrectAnswer) {
                        isValid = false;
                        errorMessages.push(`Question ${questionNumber}: Please select a correct answer.`);
                        $questionCard.find('.options-section').addClass('border border-danger rounded p-2');
                    } else {
                        $questionCard.find('.options-section').removeClass('border border-danger');
                    }
                    
                    if (options.length < 2) {
                        isValid = false;
                        errorMessages.push(`Question ${questionNumber}: At least 2 options are required for MCQ.`);
                    }
                    
                } else if (questionType === QUESTION_TYPE.DESCRIPTIVE) {
                    const answer = $questionCard.find('.expected-answer').val().trim();
                    const format = $questionCard.find('.answer-format').val();
                    
                    if (!answer) {
                        isValid = false;
                        errorMessages.push(`Question ${questionNumber}: Expected answer is required for descriptive questions.`);
                        $questionCard.find('.expected-answer').addClass('is-invalid');
                    } else {
                        $questionCard.find('.expected-answer').removeClass('is-invalid');
                    }
                    
                    if (!format) {
                        isValid = false;
                        errorMessages.push(`Question ${questionNumber}: Answer format is required.`);
                        $questionCard.find('.answer-format').addClass('is-invalid');
                    } else {
                        $questionCard.find('.answer-format').removeClass('is-invalid');
                    }
                    
                    // Validate word limit if provided
                    const wordLimit = $questionCard.find('input[name$="[word_limit]"]').val();
                    if (wordLimit && (parseInt(wordLimit) < 1)) {
                        isValid = false;
                        errorMessages.push(`Question ${questionNumber}: Word limit must be at least 1.`);
                    }
                }
            });
            
            if (!isValid) {
                Swal.fire({
                    title: 'Validation Error',
                    html: errorMessages.join('<br>'),
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Check if exceeding target questions
            const remaining = targetQuestions - totalQuestions;
            const newQuestionsCount = $('#questionsContainer .question-card').length;
            
            if (remaining > 0 && newQuestionsCount > remaining) {
                Swal.fire({
                    title: 'Warning!',
                    text: `You can only add ${remaining} more questions to reach the target of ${targetQuestions}.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Add Anyway',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitForm();
                    }
                });
            } else {
                submitForm();
            }
        });

        function submitForm() {
            const formData = new FormData($('#questionsForm')[0]);
            
            // Show loading
            Swal.fire({
                title: 'Saving Questions...',
                text: 'Please wait while we save your questions.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: $('#questionsForm').attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.close();
                    
                    if (response.success) {
                        if ($('#saveAndAddMore').is(':checked')) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                html: `
                                    <p>Questions saved successfully!</p>
                                    <div class="alert alert-info mt-3">
                                        <strong>Statistics:</strong><br>
                                        • Total Questions: ${response.totalQuestions || totalQuestions + 1}<br>
                                        • MCQ Questions: ${response.mcqCount || 0}<br>
                                        • Descriptive Questions: ${response.descriptiveCount || 0}
                                    </div>
                                `,
                                showConfirmButton: true,
                                confirmButtonText: 'Add More Questions'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Reset form and add fresh question
                                    $('#questionsContainer').empty();
                                    questionCounter = 0;
                                    addMcqQuestion();
                                    totalQuestions = response.totalQuestions || totalQuestions + 1;
                                } else {
                                    window.location.href = response.redirect || '{{ route("teacher.test-series.questions.index", $testSeries->id) }}';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                html: `
                                    <p>Questions saved successfully!</p>
                                    <div class="alert alert-info mt-3">
                                        <strong>Statistics:</strong><br>
                                        • MCQ Questions: ${response.mcqCount || 0}<br>
                                        • Descriptive Questions: ${response.descriptiveCount || 0}
                                    </div>
                                `,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = response.redirect || '{{ route("teacher.test-series.questions.index", $testSeries->id) }}';
                            });
                        }
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    
                    if (xhr.status === 422) {
                        let errors = '';
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errors += value[0] + '<br>';
                        });
                        Swal.fire('Validation Error', errors, 'error');
                    } else {
                        Swal.fire('Error', 'Failed to save questions. Please try again.', 'error');
                    }
                }
            });
        }

        // Initialize with first MCQ question
        addMcqQuestion();
    });
</script>
@endsection