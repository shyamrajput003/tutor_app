@extends('student.layouts.app')

@section('title', 'Test Result: ' . $attempt->testSeries->title)

@section('content')
<style>
.result-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 30px 0;
}
.result-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    overflow: hidden;
}
.result-header {
    background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
    color: white;
    padding: 30px;
    text-align: center;
}
.result-header.failed {
    background: linear-gradient(135deg, #f44336 0%, #c62828 100%);
}
.result-score {
    font-size: 4rem;
    font-weight: bold;
    margin: 20px 0;
}
.result-grade {
    font-size: 1.5rem;
    background: rgba(255,255,255,0.2);
    padding: 5px 20px;
    border-radius: 50px;
    display: inline-block;
}
.result-body {
    padding: 30px;
}
.score-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}
.score-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.score-item:last-child {
    border-bottom: none;
}
.score-value {
    font-weight: bold;
    font-size: 1.2rem;
}
.score-progress {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    margin-top: 5px;
    overflow: hidden;
}
.score-progress-bar {
    height: 100%;
    background: #4CAF50;
    border-radius: 4px;
}
.analysis-section {
    margin-top: 30px;
}
.question-analysis {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s;
}
.question-analysis:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.question-analysis.correct {
    border-left: 4px solid #4CAF50;
    background: #e8f5e9;
}
.question-analysis.incorrect {
    border-left: 4px solid #f44336;
    background: #ffebee;
}
.question-analysis.skipped {
    border-left: 4px solid #FF9800;
    background: #fff3e0;
}
.question-analysis.pending {
    border-left: 4px solid #9e9e9e;
    background: #f5f5f5;
}
.question-number {
    width: 35px;
    height: 35px;
    background: #667eea;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}
.question-status {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}
.status-correct {
    background: #4CAF50;
    color: white;
}
.status-incorrect {
    background: #f44336;
    color: white;
}
.status-skipped {
    background: #FF9800;
    color: white;
}
.status-pending {
    background: #9e9e9e;
    color: white;
}
.performance-chart {
    height: 200px;
    margin: 20px 0;
}
.action-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.share-btn {
    position: relative;
    overflow: hidden;
}
.share-options {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-radius: 8px;
    padding: 10px;
    display: none;
    z-index: 100;
}
.share-btn:hover .share-options {
    display: block;
}
</style>
<div class="page-body">
    <div class="result-container">
        <div class="container">
            <div class="result-card">
                <!-- Result Header -->
                <div class="result-header {{ $attempt->is_passed ? '' : 'failed' }}">
                    <h1 class="mb-3">{{ $attempt->is_passed ? '🎉 Congratulations!' : '💪 Keep Trying!' }}</h1>
                    <p class="lead mb-4">
                        {{ $attempt->is_passed ? 'You have successfully passed the test!' : 'You need more practice to pass.' }}
                    </p>
                    
                    <div class="result-score">
                        {{ number_format($attempt->percentage, 1) }}%
                    </div>
                    
                    <div class="result-grade mb-4">
                        @if($attempt->percentage >= 90) A+ (Excellent)
                        @elseif($attempt->percentage >= 80) A (Very Good)
                        @elseif($attempt->percentage >= 70) B+ (Good)
                        @elseif($attempt->percentage >= 60) B (Above Average)
                        @elseif($attempt->percentage >= 50) C (Average)
                        @elseif($attempt->percentage >= 40) D (Below Average)
                        @else F (Failed)
                        @endif
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="d-flex justify-content-between text-center">
                                <div>
                                    <h4 class="mb-1">{{ $attempt->total_marks_obtained }}/{{ $attempt->testSeries->total_marks }}</h4>
                                    <small>Marks Obtained</small>
                                </div>
                                <div>
                                    <h4 class="mb-1">{{ $attempt->testSeries->passing_marks }}</h4>
                                    <small>Passing Marks</small>
                                </div>
                                <div>
                                    <h4 class="mb-1">{{ floor($attempt->time_spent/60) }}:{{ sprintf('%02d', $attempt->time_spent%60) }}</h4>
                                    <small>Time Taken</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Result Body -->
                <div class="result-body">
                    <!-- Performance Summary -->
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="score-card">
                                <h5 class="text-center mb-3">Accuracy</h5>
                                <div class="text-center">
                                    @php
                                        $accuracy = $attempt->total_questions_attempted > 0 
                                            ? ($attempt->total_correct_answers / $attempt->total_questions_attempted) * 100 
                                            : 0;
                                    @endphp
                                    <div class="result-score" style="font-size: 3rem;">{{ number_format($accuracy, 1) }}%</div>
                                    <small>Correct Answers</small>
                                </div>
                                <div class="score-progress mt-3">
                                    <div class="score-progress-bar" style="width: {{ $accuracy }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="score-card">
                                <h5 class="text-center mb-3">Time Management</h5>
                                <div class="text-center">
                                    @php
                                        $timeEfficiency = ($attempt->selected_duration * 60) > 0 
                                            ? ($attempt->time_spent / ($attempt->selected_duration * 60)) * 100 
                                            : 100;
                                    @endphp
                                    <div class="result-score" style="font-size: 3rem;">{{ number_format($timeEfficiency, 1) }}%</div>
                                    <small>Time Utilized</small>
                                </div>
                                <div class="score-progress mt-3">
                                    <div class="score-progress-bar {{ $timeEfficiency > 90 ? 'bg-warning' : 'bg-info' }}" 
                                        style="width: {{ min($timeEfficiency, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="score-card">
                                <h5 class="text-center mb-3">Speed</h5>
                                <div class="text-center">
                                    @php
                                        $speed = $attempt->total_questions_attempted > 0 
                                            ? $attempt->time_spent / $attempt->total_questions_attempted 
                                            : 0;
                                    @endphp
                                    <div class="result-score" style="font-size: 3rem;">{{ number_format($speed, 1) }}</div>
                                    <small>Seconds/Question</small>
                                </div>
                                <div class="score-progress mt-3">
                                    <div class="score-progress-bar {{ $speed < 60 ? 'bg-success' : 'bg-danger' }}" 
                                        style="width: {{ min(($speed/120)*100, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Detailed Score Breakdown -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="score-card">
                                <h5 class="mb-3">Score Breakdown</h5>
                                <div class="score-item">
                                    <span>Total Questions</span>
                                    <span class="score-value">{{ $questions->count() }}</span>
                                </div>
                                <div class="score-item">
                                    <span>Attempted Questions</span>
                                    <span class="score-value text-success">{{ $attempt->total_questions_attempted }}</span>
                                </div>
                                <div class="score-item">
                                    <span>Correct Answers</span>
                                    <span class="score-value text-success">{{ $attempt->total_correct_answers }}</span>
                                </div>
                                <div class="score-item">
                                    <span>Wrong Answers</span>
                                    <span class="score-value text-danger">{{ $attempt->total_wrong_answers }}</span>
                                </div>
                                <div class="score-item">
                                    <span>Skipped Questions</span>
                                    <span class="score-value text-warning">{{ $attempt->total_skipped_questions }}</span>
                                </div>
                                <div class="score-item">
                                    <span>Time Taken</span>
                                    <span class="score-value">
                                        {{ floor($attempt->time_spent/3600) }}h {{ floor(($attempt->time_spent%3600)/60) }}m {{ $attempt->time_spent%60 }}s
                                    </span>
                                </div>
                                <div class="score-item">
                                    <span>Selected Duration</span>
                                    <span class="score-value">{{ $attempt->selected_duration }} minutes</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="score-card h-100">
                                <h5 class="mb-3">Performance</h5>
                                <canvas id="performanceChart" class="performance-chart"></canvas>
                                <div class="text-center">
                                    <small class="text-muted">Question Distribution</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Question-wise Analysis -->
                    <div class="analysis-section">
                        <h4 class="mb-4">Question-wise Analysis</h4>
                        
                        @foreach($questions as $index => $question)
                        @php
                            $questionAttempt = $questionAttempts[$question->id] ?? null;
                            $status = $questionAttempt ? ($questionAttempt->is_correct ? 'correct' : 'incorrect') : 'skipped';
                        @endphp
                        
                        <div class="question-analysis {{ $status }}" id="analysis-{{ $question->id }}">
                            <div class="d-flex align-items-start mb-3">
                                <div class="question-number">{{ $index + 1 }}</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0">Question {{ $index + 1 }}</h6>
                                        <span class="question-status status-{{ $status }}">
                                            @if($status == 'correct') ✓ Correct
                                            @elseif($status == 'incorrect') ✗ Incorrect
                                            @elseif($status == 'skipped') ○ Skipped
                                            @else ? Pending
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <!-- Question Text -->
                                    <div class="mb-3">
                                        {!! $question->question !!}
                                    </div>
                                    
                                    <!-- Options (for MCQ) -->
                                    @if($question->question_type == 'mcq')
                                    <div class="options-analysis mb-3">
                                        @foreach($question->options->sortBy('order') as $option)
                                        @php
                                            $isSelected = $questionAttempt && $questionAttempt->selected_option_id == $option->id;
                                            $isCorrect = $option->is_correct;
                                        @endphp
                                        <div class="option-item p-2 mb-2 rounded {{ $isSelected ? ($isCorrect ? 'bg-success text-white' : 'bg-danger text-white') : ($isCorrect ? 'border-success' : '') }}">
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">{{ chr(64 + $loop->iteration) }}.</div>
                                                <div>{{ $option->option_text }}</div>
                                                @if($isCorrect && !$isSelected)
                                                <div class="ms-auto">
                                                    <small class="text-success">(Correct Answer)</small>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                    
                                    <!-- User's Answer (for Descriptive) -->
                                    @if($question->question_type == 'descriptive' && $questionAttempt && $questionAttempt->descriptive_answer)
                                    <div class="user-answer mb-3">
                                        <strong>Your Answer:</strong>
                                        <div class="p-3 rounded mt-2">
                                            {{ $questionAttempt->descriptive_answer }}
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Stats -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> Time Spent: 
                                                {{ $questionAttempt ? floor($questionAttempt->time_spent/60) : 0 }}:{{ sprintf('%02d', $questionAttempt ? $questionAttempt->time_spent%60 : 0) }}
                                            </small>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <small class="text-muted">
                                                <i class="fas fa-star"></i> Marks: 
                                                <span class="{{ $questionAttempt && $questionAttempt->is_correct ? 'text-success' : 'text-danger' }}">
                                                    {{ $questionAttempt ? $questionAttempt->marks_obtained : 0 }}/{{ $question->marks }}
                                                </span>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="question-text">
                                       <b>Explanation :</b>{!! $question->explanation !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="mt-5 pt-4 border-top">
                        <div class="action-buttons">
                            <a href="{{ route('student.tests.index', ['lang' => $lang ?? 'en']) }}" class="btn btn-outline-primary">
                                <i class="fas fa-home me-2"></i> Back to Tests
                            </a>
                            
                            <a href="{{ route('student.tests.show', [$attempt->test_series_id, 'lang' => $lang ?? 'en']) }}" class="btn btn-primary">
                                <i class="fas fa-redo me-2"></i> Retake Test
                            </a>
                            
                            <a href="{{ route('student.tests.history', ['lang' => $lang ?? 'en']) }}" class="btn btn-outline-info">
                                <i class="fas fa-history me-2"></i> View History
                            </a>
                            
                            <div class="share-btn position-relative">
                                <button class="btn btn-outline-success">
                                    <i class="fas fa-share-alt me-2"></i> Share Result
                                </button>
                                <div class="share-options">
                                    <a href="#" class="d-block mb-2" onclick="shareResult('facebook')">
                                        <i class="fab fa-facebook text-primary me-2"></i> Facebook
                                    </a>
                                    <a href="#" class="d-block mb-2" onclick="shareResult('twitter')">
                                        <i class="fab fa-twitter text-info me-2"></i> Twitter
                                    </a>
                                    <a href="#" class="d-block mb-2" onclick="shareResult('whatsapp')">
                                        <i class="fab fa-whatsapp text-success me-2"></i> WhatsApp
                                    </a>
                                    <a href="#" class="d-block" onclick="downloadResult()">
                                        <i class="fas fa-download me-2"></i> Download PDF
                                    </a>
                                </div>
                            </div>
                            
                            <button class="btn btn-outline-warning" onclick="window.print()">
                                <i class="fas fa-print me-2"></i> Print Result
                            </button>
                        </div>
                    </div>
                    
                    <!-- Remarks -->
                    @if($attempt->remarks)
                    <div class="alert alert-info mt-4">
                        <h6><i class="fas fa-comment me-2"></i> Remarks:</h6>
                        <p class="mb-0">{{ $attempt->remarks }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function shareResult(platform) {
    const text = `I scored ${parseFloat({{ $attempt->percentage }}).toFixed(1)}% on "${$attempt->testSeries.title}" test!`;
    const url = window.location.href;
    
    let shareUrl = '';
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}&quote=${encodeURIComponent(text)}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(url)}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`;
            break;
    }
    
    window.open(shareUrl, '_blank', 'width=600,height=400');
}

function downloadResult() {
    alert('PDF download feature will be implemented soon!');
    // Implement PDF generation using libraries like jsPDF or server-side PDF generation
}

$(document).ready(function() {
    // Initialize performance chart
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Correct', 'Incorrect', 'Skipped'],
            datasets: [{
                data: [
                    {{ $attempt->total_correct_answers }},
                    {{ $attempt->total_wrong_answers }},
                    {{ $attempt->total_skipped_questions }}
                ],
                backgroundColor: [
                    '#4CAF50',
                    '#f44336',
                    '#FF9800'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
    
    // Smooth scroll to question analysis
    $('.question-number').click(function() {
        const questionId = $(this).closest('.question-analysis').attr('id').replace('analysis-', '');
        $('html, body').animate({
            scrollTop: $(`#analysis-${questionId}`).offset().top - 100
        }, 500);
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endsection