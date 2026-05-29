@extends('student.layouts.app')

@section('title', $testSeries->title . ' - Test Details')

@section('content')
<style>
.test-details-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
}
.duration-options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 20px 0;
}
.duration-option {
    flex: 1;
    min-width: 150px;
    text-align: center;
    padding: 15px;
    border: 2px solid #dee2e6;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
}
.duration-option:hover {
    border-color: #667eea;
    background: #f8f9fa;
}
.duration-option.selected {
    border-color: #667eea;
    background: #e3f2fd;
    color: #1976d2;
}
.duration-value {
    font-size: 1.5rem;
    font-weight: bold;
}
.duration-label {
    font-size: 0.9rem;
    color: #666;
}
.feature-list li {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.feature-list li:last-child {
    border-bottom: none;
}
.previous-attempts {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
}
.attempt-card {
    border-left: 4px solid;
    padding: 15px;
    margin-bottom: 10px;
    background: white;
    border-radius: 5px;
}
.attempt-card.passed {
    border-left-color: #4CAF50;
}
.attempt-card.failed {
    border-left-color: #f44336;
}
</style>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Test Details</h3>
                    <p class="text-muted mb-0">{{ $testSeries->title }}</p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}"><i class="fa fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.tests.index', ['lang' => $lang ?? 'en']) }}">Test Series</a></li>
                        <li class="breadcrumb-item active">Test Details</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Test Details -->
        <div class="row">
            <div class="col-lg-8">
                <div class="test-details-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2">{{ $testSeries->title }}</h2>
                            <p class="mb-0">{{ $testSeries->description }}</p>
                        </div>
                        <div class="col-md-4 text-end">
                            @if($testSeries->is_paid)
                                <div class="h1 text-warning mb-0">₹{{ number_format($testSeries->price, 2) }}</div>
                                <span class="badge bg-warning">Paid</span>
                            @else
                                <div class="h1 text-success mb-0">FREE</div>
                                <span class="badge bg-success">Free</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Duration Selection -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Select Test Duration</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Select your preferred time duration for this test. Default duration is {{ $testSeries->duration }} minutes.</p>
                        
                        <form id="startTestForm" action="{{ route('student.tests.start', [$testSeries->id, 'lang' => $lang ?? 'en']) }}" method="POST">
                            @csrf
                            <input type="hidden" name="duration" id="selectedDuration" value="{{ $testSeries->duration }}">
                            
                            <div class="duration-options">
                                @php
                                    $durationOptions = [
                                        'quick' => ['value' => round($testSeries->duration * 0.5), 'label' => 'Quick (50%)'],
                                        'standard' => ['value' => $testSeries->duration, 'label' => 'Standard'],
                                        'extended' => ['value' => round($testSeries->duration * 1.5), 'label' => 'Extended (150%)'],
                                        'custom' => ['value' => $testSeries->duration, 'label' => 'Custom']
                                    ];
                                @endphp
                                
                                @foreach($durationOptions as $key => $option)
                                <div class="duration-option {{ $key == 'standard' ? 'selected' : '' }}" 
                                     data-duration="{{ $option['value'] }}" 
                                     data-type="{{ $key }}">
                                    <div class="duration-value">{{ $option['value'] }} min</div>
                                    <div class="duration-label">{{ $option['label'] }}</div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Custom Duration Input -->
                            <div class="mt-4" id="customDurationSection" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Enter Custom Duration (minutes)</label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="customDurationInput" 
                                                   min="10" 
                                                   max="1440" 
                                                   value="{{ $testSeries->duration }}">
                                            <span class="input-group-text">minutes</span>
                                        </div>
                                        <small class="text-muted">Minimum 10 minutes, Maximum 24 hours (1440 minutes)</small>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Timer Preview -->
                        <div class="alert alert-info mt-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                <div>
                                    <h6 class="mb-1">Time Preview</h6>
                                    <p class="mb-0" id="timerPreview">
                                        Selected Duration: <span id="previewDuration">{{ $testSeries->duration }}</span> minutes
                                        (Total Time: <span id="previewTotal">{{ $testSeries->duration * 60 }}</span> seconds)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Features -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i> Test Features</h5>
                    </div>
                    <div class="card-body">
                        <ul class="feature-list list-unstyled">
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-question-circle text-primary me-2"></i> Total Questions</span>
                                    <strong>{{ $testSeries->total_questions }}</strong>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-star text-warning me-2"></i> Total Marks</span>
                                    <strong>{{ $testSeries->total_marks }}</strong>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-trophy text-success me-2"></i> Passing Marks</span>
                                    <strong>{{ $testSeries->passing_marks }}</strong>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-graduation-cap text-info me-2"></i> Difficulty Level</span>
                                    <strong class="text-uppercase">{{ $testSeries->difficulty_level }}</strong>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-file-alt text-secondary me-2"></i> Question Types</span>
                                    <strong>MCQ & Descriptive</strong>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-redo-alt text-danger me-2"></i> Attempts Allowed</span>
                                    <strong>{{ $testSeries->max_attempts ?? 'Unlimited' }}</strong>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Start Test Card -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-play-circle fa-4x text-primary"></i>
                        </div>
                        <h4>Ready to Start?</h4>
                        <p class="text-muted mb-4">You have selected <strong id="finalDuration">{{ $testSeries->duration }}</strong> minutes for this test.</p>
                        
                        <div class="d-grid gap-2">
                            <button type="button" id="startTestBtn" class="btn btn-primary btn-lg">
                                <i class="fas fa-play me-2"></i> Start Test Now
                            </button>
                            <a href="{{ route('student.tests.index', ['lang' => $lang ?? 'en']) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Tests
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Previous Attempts -->
                @if($previousAttempts->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i> Previous Attempts</h5>
                    </div>
                    <div class="card-body">
                        <div class="previous-attempts">
                            @foreach($previousAttempts as $attempt)
                            <div class="attempt-card {{ $attempt->is_passed ? 'passed' : 'failed' }}">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">{{ $attempt->created_at->format('d M Y') }}</span>
                                    <span class="badge {{ $attempt->is_passed ? 'bg-success' : 'bg-danger' }}">
                                        {{ $attempt->is_passed ? 'PASSED' : 'FAILED' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small>Score</small>
                                        <div class="h5 mb-0">{{ $attempt->total_marks_obtained }}/{{ $testSeries->total_marks }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small>Time</small>
                                        <div class="h5 mb-0">{{ floor($attempt->time_spent/60) }}:{{ sprintf('%02d', $attempt->time_spent%60) }}</div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <a href="{{ route('student.tests.result', [$attempt->id, 'lang' => $lang ?? 'en']) }}" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="fas fa-eye me-1"></i> View Details
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        @if($previousAttempts->count() >= 3)
                        <div class="text-center mt-3">
                            <a href="{{ route('student.tests.history', ['lang' => $lang ?? 'en']) }}" class="text-primary">
                                <i class="fas fa-list me-1"></i> View All History
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
    let selectedDuration = {{ $testSeries->duration }};
    
    // Duration selection
    $('.duration-option').click(function() {
        $('.duration-option').removeClass('selected');
        $(this).addClass('selected');
        
        const duration = $(this).data('duration');
        const type = $(this).data('type');
        
        if(type === 'custom') {
            $('#customDurationSection').show();
            selectedDuration = $('#customDurationInput').val();
        } else {
            $('#customDurationSection').hide();
            selectedDuration = duration;
        }
        
        updatePreview();
    });
    
    // Custom duration input change
    $('#customDurationInput').on('input', function() {
        selectedDuration = $(this).val();
        updatePreview();
    });
    
    // Update preview
    function updatePreview() {
        $('#selectedDuration').val(selectedDuration);
        $('#previewDuration').text(selectedDuration);
        $('#previewTotal').text(selectedDuration * 60);
        $('#finalDuration').text(selectedDuration);
    }
    
    // Start test button
    $('#startTestBtn').click(function() {
        if(selectedDuration < 10) {
            alert('Minimum duration is 10 minutes');
            return;
        }
        if(selectedDuration > 1440) {
            alert('Maximum duration is 1440 minutes (24 hours)');
            return;
        }
        
        if(confirm(`Are you ready to start the test? You have selected ${selectedDuration} minutes.`)) {
            $('#startTestForm').submit();
        }
    });
    
    // Initialize
    updatePreview();
});
</script>
@endsection