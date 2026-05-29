@extends('student.layouts.app')

@section('title', 'Test History')

@section('content')
<style>
.history-container {
    background: #f8f9fa;
    min-height: 100vh;
}
.stats-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-right: 15px;
}
.stat-value {
    font-size: 1.8rem;
    font-weight: bold;
    line-height: 1;
}
.stat-label {
    font-size: 0.9rem;
    color: #666;
}
.history-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: all 0.3s;
}
.history-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.history-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.history-body {
    padding: 20px;
}
.history-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.attempt-status {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}
.status-passed {
    background: #e8f5e9;
    color: #2e7d32;
}
.status-failed {
    background: #ffebee;
    color: #c62828;
}
.status-ongoing {
    background: #e3f2fd;
    color: #1565c0;
}
.score-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
}
.score-excellent { background: #4CAF50; color: white; }
.score-good { background: #8BC34A; color: white; }
.score-average { background: #FFC107; color: black; }
.score-poor { background: #FF9800; color: white; }
.score-failed { background: #f44336; color: white; }
.filter-section {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}
.time-chart-container {
    height: 300px;
    margin-top: 20px;
}
.progress-details {
    margin-top: 10px;
}
.progress-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
}
.progress-label span:last-child {
    font-weight: bold;
}
.empty-state {
    text-align: center;
    padding: 60px 20px;
}
.empty-state-icon {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}
.export-btn {
    position: relative;
}
.export-options {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-radius: 8px;
    padding: 10px;
    display: none;
    z-index: 100;
    min-width: 150px;
}
.export-btn:hover .export-options {
    display: block;
}
</style>

<div class="page-body">
    <div class="history-container">
        <div class="container-fluid py-4">
            <div class="page-title mb-4">
                <div class="row">
                    <div class="col-sm-6">
                        <h3>Test History</h3>
                        <p class="text-muted mb-0">Track your performance and progress</p>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex justify-content-between align-items-center">
                            @php $isHindi = (isset($lang) && $lang === 'hi'); @endphp
                            <select id="languageSelect" class="form-select form-select-sm" style="width:120px">
                                <option value="en" {{ (!$isHindi) ? 'selected' : '' }}>English</option>
                                <option value="hi" {{ ($isHindi) ? 'selected' : '' }}>Hindi</option>
                            </select>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}"><i class="fa fa-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('student.tests.index', ['lang' => $lang ?? 'en']) }}">Tests</a></li>
                                <li class="breadcrumb-item active">History</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div>
                                <div class="stat-value">{{ $stats['total_tests'] }}</div>
                                <div class="stat-label">Total Tests</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div>
                                <div class="stat-value">{{ $stats['passed_tests'] }}</div>
                                <div class="stat-label">Passed Tests</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info bg-opacity-10 text-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>
                                <div class="stat-value">{{ number_format($stats['average_score'], 1) }}%</div>
                                <div class="stat-label">Average Score</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                @php
                                    $totalHours = floor($stats['total_time_spent'] / 3600);
                                    $totalMinutes = floor(($stats['total_time_spent'] % 3600) / 60);
                                @endphp
                                <div class="stat-value">{{ $totalHours }}h {{ $totalMinutes }}m</div>
                                <div class="stat-label">Total Time Spent</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-section">
                <form id="historyFilterForm" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Test Name</label>
                        <input type="text" class="form-control" name="search" placeholder="Search tests..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="passed" {{ request('status') == 'passed' ? 'selected' : '' }}>Passed</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select class="form-select" name="sort">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="score_high" {{ request('sort') == 'score_high' ? 'selected' : '' }}>Highest Score</option>
                            <option value="score_low" {{ request('sort') == 'score_low' ? 'selected' : '' }}>Lowest Score</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </form>
                
                <div class="mt-3">
                    <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i> Reset Filters
                    </button>
                    
                    <div class="export-btn d-inline-block position-relative ms-2">
                        <button class="btn btn-outline-success btn-sm">
                            <i class="fas fa-download me-1"></i> Export
                        </button>
                        <div class="export-options">
                            <a href="#" class="d-block mb-2" onclick="exportHistory('pdf')">
                                <i class="fas fa-file-pdf text-danger me-2"></i> Export as PDF
                            </a>
                            <a href="#" class="d-block mb-2" onclick="exportHistory('excel')">
                                <i class="fas fa-file-excel text-success me-2"></i> Export as Excel
                            </a>
                            <a href="#" class="d-block" onclick="exportHistory('csv')">
                                <i class="fas fa-file-csv text-info me-2"></i> Export as CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History List -->
            <div class="row">
                <div class="col-lg-8">
                    @forelse($attempts as $attempt)
                    <div class="history-card">
                        <div class="history-header">
                            <div>
                                <h5 class="mb-1">{{ $attempt->testSeries->title }}</h5>
                                <small class="text-muted">
                                    <i class="far fa-calendar me-1"></i> {{ $attempt->created_at->format('d M Y, h:i A') }}
                                </small>
                            </div>
                            <div>
                                <span class="attempt-status status-{{ $attempt->is_passed ? 'passed' : 'failed' }}">
                                    {{ $attempt->is_passed ? 'PASSED' : 'FAILED' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="history-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    @php
                                        $scoreClass = 'score-failed';
                                        if ($attempt->percentage >= 90) $scoreClass = 'score-excellent';
                                        elseif ($attempt->percentage >= 75) $scoreClass = 'score-good';
                                        elseif ($attempt->percentage >= 60) $scoreClass = 'score-average';
                                        elseif ($attempt->percentage >= 40) $scoreClass = 'score-poor';
                                    @endphp
                                    <div class="score-circle {{ $scoreClass }} mx-auto">
                                        {{ number_format($attempt->percentage, 1) }}%
                                    </div>
                                </div>
                                
                                <div class="col-md-5">
                                    <div class="progress-details">
                                        <div class="progress-label">
                                            <span>Score:</span>
                                            <span>{{ $attempt->total_marks_obtained }}/{{ $attempt->testSeries->total_marks }}</span>
                                        </div>
                                        <div class="progress-label">
                                            <span>Accuracy:</span>
                                            <span>
                                                @php
                                                    $accuracy = $attempt->total_questions_attempted > 0 
                                                        ? ($attempt->total_correct_answers / $attempt->total_questions_attempted) * 100 
                                                        : 0;
                                                @endphp
                                                {{ number_format($accuracy, 1) }}%
                                            </span>
                                        </div>
                                        <div class="progress-label">
                                            <span>Time Spent:</span>
                                            <span>
                                                {{ floor($attempt->time_spent/3600) }}h {{ floor(($attempt->time_spent%3600)/60) }}m {{ $attempt->time_spent%60 }}s
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-5">
                                    <div class="progress-details">
                                        <div class="progress-label">
                                            <span>Correct:</span>
                                            <span class="text-success">{{ $attempt->total_correct_answers }}</span>
                                        </div>
                                        <div class="progress-label">
                                            <span>Wrong:</span>
                                            <span class="text-danger">{{ $attempt->total_wrong_answers }}</span>
                                        </div>
                                        <div class="progress-label">
                                            <span>Skipped:</span>
                                            <span class="text-warning">{{ $attempt->total_skipped_questions }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="history-footer">
                            <div>
                                <small class="text-muted">
                                    Selected Duration: {{ $attempt->selected_duration }} minutes
                                </small>
                            </div>
                            <div>
                                <a href="{{ route('student.tests.result', [$attempt->id, 'lang' => $lang ?? 'en']) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> View Result
                                </a>
                                <a href="{{ route('student.tests.show', [$attempt->test_series_id, 'lang' => $lang ?? 'en']) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-redo me-1"></i> Retake
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h4>No Test History Found</h4>
                        <p class="text-muted mb-4">You haven't taken any tests yet.</p>
                        <a href=\"{{ route('student.tests.index', ['lang' => $lang ?? 'en']) }}\" class=\"btn btn-primary\">
                            <i class="fas fa-play-circle me-2"></i> Start Your First Test
                        </a>
                    </div>
                    @endforelse
                </div>
                
                <!-- Progress Chart -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> Performance Trend</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="performanceTrendChart" class="time-chart-container"></canvas>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i> Test Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="testDistributionChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            @if($attempts->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        {{ $attempts->links() }}
                    </nav>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function resetFilters() {
    document.getElementById('historyFilterForm').reset();
    window.location.href = '{{ route("student.tests.history", ["lang" => $lang ?? "en"]) }}';
}

function exportHistory(format) {
    const params = new URLSearchParams(window.location.search);
    params.append('export', format);
    params.set('lang', '{{ $lang ?? 'en' }}');
    
    window.location.href = '{{ route("student.tests.history") }}?' + params.toString();
}

$(document).ready(function() {
    // Language selector
    $('#languageSelect').change(function() {
        const lang = $(this).val();
        const href = window.location.href;
        
        // Check if 'lang' parameter already exists
        if (href.includes('lang=')) {
            // Replace existing lang parameter
            window.location.href = href.replace(/lang=[^&]*/g, 'lang=' + lang);
        } else {
            // Add lang parameter
            const separator = href.includes('?') ? '&' : '?';
            window.location.href = href + separator + 'lang=' + lang;
        }
    });

    // Filter form submission
    $('#historyFilterForm').submit(function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        window.location.href = '{{ route("student.tests.history") }}?' + formData;
    });

    // Performance Trend Chart
    const trendCtx = document.getElementById('performanceTrendChart').getContext('2d');
    
    // Sample data - In production, get this from server
    const trendData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Average Score (%)',
            data: [65, 70, 75, 80, 78, 85],
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    };
    
    const trendChart = new Chart(trendCtx, {
        type: 'line',
        data: trendData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Test Distribution Chart
    const distCtx = document.getElementById('testDistributionChart').getContext('2d');
    const distChart = new Chart(distCtx, {
        type: 'doughnut',
        data: {
            labels: ['Passed', 'Failed'],
            datasets: [{
                data: [{{ $stats['passed_tests'] }}, {{ $stats['total_tests'] - $stats['passed_tests'] }}],
                backgroundColor: ['#4CAF50', '#f44336'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endsection