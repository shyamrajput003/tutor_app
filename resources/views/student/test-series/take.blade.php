@extends('student.layouts.app')

@section('title', 'Taking Test: ' . $attempt->testSeries->title)

@section('content')
<style>
.test-container {
    background: #f8f9fa;
    min-height: 100vh;
}
.question-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    overflow: hidden;
}
.question-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
}
.question-number {
    background: white;
    color: #667eea;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}
.question-body {
    padding: 20px;
}
.question-text {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 20px;
}
.option-item {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}
.option-item:hover {
    border-color: #667eea;
    background: #f8f9fa;
}
.option-item.selected {
    border-color: #4CAF50;
    background: #e8f5e9;
}
.option-item.selected.wrong {
    border-color: #f44336;
    background: #ffebee;
}
.option-letter {
    display: inline-block;
    width: 30px;
    height: 30px;
    line-height: 30px;
    text-align: center;
    background: #e9ecef;
    border-radius: 50%;
    margin-right: 10px;
    font-weight: bold;
}
.timer-container {
    position: sticky;
    top: 20px;
    z-index: 100;
}
.timer-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
}
.timer-display {
    font-family: 'Courier New', monospace;
    font-size: 2.5rem;
    font-weight: bold;
    color: #dc3545;
    margin: 10px 0;
}
.questions-sidebar {
    position: sticky;
    top: 20px;
}
.question-navigator {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 15px;
    max-height: 400px;
    overflow-y: auto;
}
.question-dot {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    margin: 5px;
    border-radius: 50%;
    background: #e9ecef;
    color: #495057;
    cursor: pointer;
    transition: all 0.3s;
    font-weight: bold;
}
.question-dot:hover {
    background: #dee2e6;
    transform: scale(1.1);
}
.question-dot.answered {
    background: #4CAF50;
    color: white;
}
.question-dot.current {
    background: #2196F3;
    color: white;
    transform: scale(1.1);
}
.question-dot.flagged {
    background: #FF9800;
    color: white;
}
.answer-textarea {
    min-height: 150px;
    font-family: 'Courier New', monospace;
}
.submit-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    display: none;
    z-index: 2000;
    align-items: center;
    justify-content: center;
}
.submit-modal {
    background: white;
    border-radius: 15px;
    padding: 30px;
    max-width: 500px;
    width: 90%;
}
</style>
<div class="page-body">
    <div class="test-container">
        <div class="container-fluid py-4">
            <div class="row">
                <!-- Main Content - Questions -->
                <div class="col-lg-8">
                    @foreach($questions as $index => $question)
                    <div class="question-card" id="question-{{ $question->id }}" 
                        data-question-id="{{ $question->id }}"
                        style="{{ $index > 0 ? 'display: none;' : '' }}">
                        
                        <!-- Question Header -->
                        <div class="question-header d-flex align-items-center">
                            <div class="question-number">{{ $index + 1 }}</div>
                            <div>
                                <h5 class="mb-0">Question {{ $index + 1 }} of {{ $questions->count() }}</h5>
                                <small>
                                    @if($question->question_type == 'mcq')
                                        Multiple Choice Question • {{ $question->marks }} marks
                                    @else
                                        Descriptive Question • {{ $question->marks }} marks
                                    @endif
                                </small>
                            </div>
                        </div>
                        
                        <!-- Question Body -->
                        <div class="question-body">
                            <!-- Question Text -->
                            <div class="question-text">
                                {!! $question->question !!}
                            </div>
                            
                            @if($question->question_image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $question->question_image) }}" 
                                    alt="Question Image" 
                                    class="img-fluid rounded" 
                                    style="max-height: 300px;">
                            </div>
                            @endif
                            
                            <!-- Options for MCQ -->
                            @if($question->question_type == 'mcq')
                            <div class="options-container">
                                @foreach($question->options->sortBy('order') as $option)
                                <div class="option-item" 
                                    data-option-id="{{ $option->id }}"
                                    onclick="selectOption(this, {{ $question->id }}, {{ $option->id }})">
                                    <div class="d-flex align-items-center">
                                        <div class="option-letter">{{ chr(64 + $loop->iteration) }}</div>
                                        <div class="option-text">
                                            {{ $option->option_text }}
                                            @if($option->option_image)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $option->option_image) }}" 
                                                    alt="Option Image" 
                                                    class="img-fluid rounded" 
                                                    style="max-height: 150px;">
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Descriptive Answer -->
                            @else
                            <div class="form-group">
                                <label class="form-label">Your Answer:</label>
                                <textarea class="form-control answer-textarea" 
                                        id="answer-{{ $question->id }}" 
                                        rows="6"
                                        oninput="saveDescriptiveAnswer({{ $question->id }})"
                                        placeholder="Type your detailed answer here...">{{ $answeredQuestions[$question->id]->descriptive_answer ?? '' }}</textarea>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Answer will be auto-saved as you type
                                </small>
                            </div>
                            @endif
                            
                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                <button class="btn btn-outline-primary" 
                                        onclick="previousQuestion()"
                                        {{ $index == 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-arrow-left me-2"></i> Previous
                                </button>
                                
                                <div>
                                    <button class="btn btn-outline-warning me-2" onclick="flagQuestion({{ $question->id }})">
                                        <i class="fas fa-flag"></i> Flag
                                    </button>
                                    
                                    <button class="btn btn-outline-success" onclick="markForReview({{ $question->id }})">
                                        <i class="fas fa-bookmark"></i> Review
                                    </button>
                                </div>
                                
                                <button class="btn btn-outline-primary" 
                                        onclick="nextQuestion()"
                                        {{ $index == $questions->count() - 1 ? 'disabled' : '' }}>
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button class="btn btn-danger btn-lg px-5" onclick="showSubmitConfirmation()">
                            <i class="fas fa-paper-plane me-2"></i> Submit Test
                        </button>
                    </div>
                </div>
                
                <!-- Sidebar - Timer & Navigation -->
                <div class="col-lg-4">
                    <!-- Timer Card -->
                    <div class="timer-container mb-4">
                        <div class="timer-card">
                            <h6 class="text-muted mb-2">Time Remaining</h6>
                            <div class="timer-display" id="timer">00:00:00</div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-danger" id="timerProgress" style="width: 100%"></div>
                            </div>
                            <small class="text-muted mt-2 d-block">Total Duration: {{ $attempt->selected_duration }} minutes</small>
                        </div>
                    </div>
                    
                    <!-- Question Navigator -->
                    <div class="questions-sidebar mb-4">
                        <div class="question-navigator">
                            <h6 class="text-center mb-3">Question Navigator</h6>
                            <div class="text-center">
                                @foreach($questions as $index => $question)
                                <div class="question-dot d-inline-block" 
                                    id="nav-{{ $question->id }}"
                                    onclick="goToQuestion({{ $index }})">
                                    {{ $index + 1 }}
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-4">
                                <h6 class="mb-2">Legend:</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="question-dot answered me-2"></div>
                                            <small>Answered</small>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="question-dot current me-2"></div>
                                            <small>Current</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="question-dot flagged me-2"></div>
                                            <small>Flagged</small>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="question-dot me-2" style="background: #e9ecef;"></div>
                                            <small>Unanswered</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Test Summary -->
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-3">Test Summary</h6>
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="h4 mb-0" id="answeredCount">0</div>
                                    <small class="text-muted">Answered</small>
                                </div>
                                <div class="col-4">
                                    <div class="h4 mb-0" id="flaggedCount">0</div>
                                    <small class="text-muted">Flagged</small>
                                </div>
                                <div class="col-4">
                                    <div class="h4 mb-0" id="remainingCount">{{ $questions->count() }}</div>
                                    <small class="text-muted">Remaining</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submit Confirmation Modal -->
<div class="submit-overlay" id="submitOverlay">
    <div class="submit-modal">
        <div class="text-center mb-4">
            <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
        </div>
        <h4 class="text-center mb-3">Submit Test?</h4>
        <p class="text-center text-muted mb-4">
            You have <span id="unansweredCountModal">0</span> unanswered questions.
            Are you sure you want to submit the test?
        </p>
        <div class="d-grid gap-2">
            <button class="btn btn-danger" onclick="submitTest()">
                <i class="fas fa-paper-plane me-2"></i> Yes, Submit Test
            </button>
            <button class="btn btn-outline-secondary" onclick="hideSubmitConfirmation()">
                <i class="fas fa-times me-2"></i> No, Continue Test
            </button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<script>
let currentQuestionIndex = 0;
let totalQuestions = {{ $questions->count() }};
let questions = @json($questions->pluck('id'));
let answeredQuestions = new Set();
let flaggedQuestions = new Set();
let timeSpentOnCurrentQuestion = 0;
let totalTimeSpent = 0;
let questionStartTime = Date.now();

// Timer variables
let totalSeconds = {{ $attempt->selected_duration * 60 }};
let remainingSeconds = totalSeconds - {{ now()->diffInSeconds($attempt->started_at) }};
let timerInterval;

// Initialize timer
function initTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(updateTimer, 1000);
}

// Update timer
function updateTimer() {
    if (remainingSeconds <= 0) {
        clearInterval(timerInterval);
        submitTest();
        return;
    }
    
    remainingSeconds--;
    totalTimeSpent++;
    timeSpentOnCurrentQuestion++;
    
    updateTimerDisplay();
    
    // Auto-save every 30 seconds
    if (totalTimeSpent % 30 === 0) {
        autoSaveCurrentQuestion();
    }
}

// Update timer display
function updateTimerDisplay() {
    const hours = Math.floor(remainingSeconds / 3600);
    const minutes = Math.floor((remainingSeconds % 3600) / 60);
    const seconds = remainingSeconds % 60;
    
    document.getElementById('timer').textContent = 
        `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    const progressPercent = (remainingSeconds / totalSeconds) * 100;
    document.getElementById('timerProgress').style.width = `${progressPercent}%`;
    
    // Change color when time is running low
    if (remainingSeconds < 300) { // 5 minutes
        document.getElementById('timerProgress').className = 'progress-bar bg-warning';
    }
    if (remainingSeconds < 60) { // 1 minute
        document.getElementById('timerProgress').className = 'progress-bar bg-danger';
    }
}

// Navigation functions
function goToQuestion(index) {
    if (index < 0 || index >= totalQuestions) return;
    
    // Save time spent on current question
    saveTimeSpent(currentQuestionIndex);
    
    // Hide current question
    document.getElementById(`question-${questions[currentQuestionIndex]}`).style.display = 'none';
    
    // Update navigation dots
    document.getElementById(`nav-${questions[currentQuestionIndex]}`).classList.remove('current');
    
    // Show new question
    currentQuestionIndex = index;
    document.getElementById(`question-${questions[currentQuestionIndex]}`).style.display = 'block';
    document.getElementById(`nav-${questions[currentQuestionIndex]}`).classList.add('current');
    
    // Reset question timer
    questionStartTime = Date.now();
    timeSpentOnCurrentQuestion = 0;
}

function nextQuestion() {
    if (currentQuestionIndex < totalQuestions - 1) {
        goToQuestion(currentQuestionIndex + 1);
    }
}

function previousQuestion() {
    if (currentQuestionIndex > 0) {
        goToQuestion(currentQuestionIndex - 1);
    }
}

// Save time spent on question
function saveTimeSpent(questionIndex) {
    const questionId = questions[questionIndex];
    timeSpentOnCurrentQuestion = Math.floor((Date.now() - questionStartTime) / 1000);
    
    // Send to server
    fetch(`{{ route('student.tests.save-answer', $attempt->id) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            question_id: questionId,
            time_spent: timeSpentOnCurrentQuestion,
            _method: 'PUT'
        })
    });
    
    questionStartTime = Date.now();
}

// Auto-save current question
function autoSaveCurrentQuestion() {
    const questionId = questions[currentQuestionIndex];
    const questionElement = document.getElementById(`question-${questionId}`);
    
    if (questionElement) {
        // Check if MCQ or Descriptive
        const selectedOption = questionElement.querySelector('.option-item.selected');
        const answerTextarea = questionElement.querySelector('textarea');
        
        if (selectedOption) {
            const optionId = selectedOption.dataset.optionId;
            saveMCQAnswer(questionId, optionId);
        } else if (answerTextarea && answerTextarea.value.trim()) {
            saveDescriptiveAnswer(questionId, answerTextarea.value);
        }
    }
}

// Save MCQ answer
function selectOption(element, questionId, optionId) {
    // Remove selection from all options
    const options = element.parentElement.querySelectorAll('.option-item');
    options.forEach(opt => {
        opt.classList.remove('selected');
    });
    
    // Select current option
    element.classList.add('selected');
    
    // Mark as answered
    answeredQuestions.add(questionId);
    updateQuestionDot(questionId, 'answered');
    updateSummary();
    
    // Save to server
    saveMCQAnswer(questionId, optionId);
}

function saveMCQAnswer(questionId, optionId) {
    fetch(`{{ route('student.tests.save-answer', $attempt->id) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            question_id: questionId,
            answer: optionId,
            time_spent: timeSpentOnCurrentQuestion
        })
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Answer saved:', questionId);
        }
    });
}

// Save descriptive answer
function saveDescriptiveAnswer(questionId) {
    const textarea = document.getElementById(`answer-${questionId}`);
    const answer = textarea.value.trim();
    
    if (answer) {
        answeredQuestions.add(questionId);
        updateQuestionDot(questionId, 'answered');
    } else {
        answeredQuestions.delete(questionId);
        updateQuestionDot(questionId, 'unanswered');
    }
    
    updateSummary();
    
    // Debounce saving
    clearTimeout(window.saveTimeout);
    window.saveTimeout = setTimeout(() => {
        fetch(`{{ route('student.tests.save-answer', $attempt->id) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                question_id: questionId,
                answer: answer,
                time_spent: timeSpentOnCurrentQuestion
            })
        });
    }, 1000);
}

// Flag question
function flagQuestion(questionId) {
    if (flaggedQuestions.has(questionId)) {
        flaggedQuestions.delete(questionId);
        updateQuestionDot(questionId, 'answered');
    } else {
        flaggedQuestions.add(questionId);
        updateQuestionDot(questionId, 'flagged');
    }
    updateSummary();
}

// Mark for review
function markForReview(questionId) {
    updateQuestionDot(questionId, 'flagged');
}

// Update question dot
function updateQuestionDot(questionId, status) {
    const dot = document.getElementById(`nav-${questionId}`);
    dot.className = 'question-dot d-inline-block';
    
    if (status === 'answered') {
        dot.classList.add('answered');
    } else if (status === 'flagged') {
        dot.classList.add('flagged');
    } else if (status === 'current') {
        dot.classList.add('current');
    }
}

// Update summary
function updateSummary() {
    document.getElementById('answeredCount').textContent = answeredQuestions.size;
    document.getElementById('flaggedCount').textContent = flaggedQuestions.size;
    document.getElementById('remainingCount').textContent = totalQuestions - answeredQuestions.size;
    document.getElementById('unansweredCountModal').textContent = totalQuestions - answeredQuestions.size;
}

// Submit test functions
function showSubmitConfirmation() {
    document.getElementById('submitOverlay').style.display = 'flex';
    updateSummary();
}

function hideSubmitConfirmation() {
    document.getElementById('submitOverlay').style.display = 'none';
}

function submitTest() {
    // Save all answers before submitting
    autoSaveCurrentQuestion();
    
    // Show loading
    document.querySelector('.submit-modal').innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <h5>Submitting Test...</h5>
            <p class="text-muted">Please wait while we process your answers.</p>
        </div>
    `;
    
    // Submit to server
    fetch(`{{ route('student.tests.submit', $attempt->id) }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).then(response => {
        if (response.ok) {
            window.location.href = `{{ route('student.tests.result', [$attempt->id, 'lang' => $lang ?? 'en']) }}`;
        }
    });
}

// Initialize
$(document).ready(function() {
    initTimer();
    updateSummary();
    
    // Initialize answered questions from server
    @foreach($answeredQuestions as $attempt)
        answeredQuestions.add({{ $attempt->question_id }});
        updateQuestionDot({{ $attempt->question_id }}, 'answered');
    @endforeach
    
    // Initialize current question dot
    updateQuestionDot(questions[currentQuestionIndex], 'current');
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.altKey) {
            if (e.key === 'ArrowRight') nextQuestion();
            if (e.key === 'ArrowLeft') previousQuestion();
            if (e.key === 's') showSubmitConfirmation();
        }
    });
    
    // Prevent accidental page reload
    window.addEventListener('beforeunload', function(e) {
        if (!document.getElementById('submitOverlay').style.display === 'flex') {
            e.preventDefault();
            e.returnValue = 'Your test progress will be lost if you leave this page. Are you sure?';
            return e.returnValue;
        }
    });
});
</script>
@endsection