@extends('admin.layouts.app')

@section('title', 'Performance Report: ' . $student->name)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <div class="page-header">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Students</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.show', $student->id) }}">{{ $student->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Performance Report</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Performance Report
                                <small class="text-muted">{{ $student->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Profile
                                </a>
                                <a href="{{ route('admin.students.test-history', $student->id) }}" class="btn btn-info">
                                    <i class="fas fa-history me-1"></i> Test History
                                </a>
                                <button class="btn btn-primary" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i> Print Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Info Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 text-center">
                                <img src="{{ $student->getAvatarUrl() }}" 
                                     alt="{{ $student->name }}" class="rounded-circle" width="80">
                            </div>
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-2"><strong>Name:</strong> {{ $student->name }}</div>
                                        <div class="mb-2"><strong>Email:</strong> {{ $student->email }}</div>
                                        <div class="mb-2"><strong>Phone:</strong> {{ $student->phone ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-2"><strong>Grade:</strong> {{ $student->grade ?? 'N/A' }}</div>
                                        <div class="mb-2"><strong>School:</strong> {{ $student->school ?? 'N/A' }}</div>
                                        <div class="mb-2"><strong>City:</strong> {{ $student->city ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-2"><strong>Joined:</strong> {{ $student->created_at->format('d M, Y') }}</div>
                                        <div class="mb-2"><strong>Total Tests:</strong> {{ $stats['total_tests'] }}</div>
                                        <div class="mb-2"><strong>Status:</strong> 
                                            <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                                                {{ $student->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance Overview -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Performance Overview</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body text-center">
                                                <h1 class="display-4">{{ $stats['total_tests'] }}</h1>
                                                <p class="mb-0">Total Tests</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="card bg-success text-white">
                                            <div class="card-body text-center">
                                                <h1 class="display-4">{{ $stats['passed_tests'] }}</h1>
                                                <p class="mb-0">Passed Tests</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="card bg-warning text-white">
                                            <div class="card-body text-center">
                                                <h1 class="display-4">{{ $stats['failed_tests'] }}</h1>
                                                <p class="mb-0">Failed Tests</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="card bg-info text-white">
                                            <div class="card-body text-center">
                                                <h1 class="display-4">{{ number_format($stats['pass_percentage'], 1) }}%</h1>
                                                <p class="mb-0">Pass Rate</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 class="text-primary">{{ number_format($stats['average_score'], 1) }}%</h3>
                                                <p class="text-muted mb-0">Average Score</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 class="text-success">{{ number_format($stats['highest_score'], 1) }}%</h3>
                                                <p class="text-muted mb-0">Best Score</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 class="text-danger">{{ number_format($stats['lowest_score'], 1) }}%</h3>
                                                <p class="text-muted mb-0">Worst Score</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 class="text-info">
                                                    @php
                                                        $hours = floor($stats['total_time'] / 3600);
                                                        $minutes = floor(($stats['total_time'] % 3600) / 60);
                                                    @endphp
                                                    @if($hours > 0)
                                                        {{ $hours }}h {{ $minutes }}m
                                                    @else
                                                        {{ $minutes }}m
                                                    @endif
                                                </h3>
                                                <p class="text-muted mb-0">Total Time Spent</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 class="text-warning">
                                                    @php
                                                        $avgTime = floor($stats['average_time_per_test'] / 60) . ':' . sprintf('%02d', $stats['average_time_per_test'] % 60);
                                                    @endphp
                                                    {{ $avgTime }}
                                                </h3>
                                                <p class="text-muted mb-0">Avg Time/Test</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance by Test Series -->
                @if($performanceBySeries->count() > 0)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Performance by Test Series</h5>
                                <small class="text-muted">Sorted by Average Score</small>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Test Series</th>
                                                <th>Category</th>
                                                <th>Attempts</th>
                                                <th>Avg Score</th>
                                                <th>Best Score</th>
                                                <th>Pass Rate</th>
                                                <th>Last Attempt</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($performanceBySeries as $series)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $series['series_name'] }}</strong>
                                                    </td>
                                                    <td>
                                                        <div class="small">
                                                            <div>{{ $series['category'] }}</div>
                                                            <div class="text-muted">{{ $series['subcategory'] }}</div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $series['attempts'] }}</td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                                <div class="progress-bar {{ $series['average_score'] >= 60 ? 'bg-success' : ($series['average_score'] >= 40 ? 'bg-warning' : 'bg-danger') }}" 
                                                                     role="progressbar" 
                                                                     style="width: {{ $series['average_score'] }}%">
                                                                </div>
                                                            </div>
                                                            <strong>{{ number_format($series['average_score'], 1) }}%</strong>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info">{{ number_format($series['best_score'], 1) }}%</span>
                                                    </td>
                                                    <td>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar {{ $series['pass_rate'] >= 60 ? 'bg-success' : ($series['pass_rate'] >= 40 ? 'bg-warning' : 'bg-danger') }}" 
                                                                 role="progressbar" 
                                                                 style="width: {{ $series['pass_rate'] }}%">
                                                                {{ number_format($series['pass_rate'], 0) }}%
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $series['last_attempt'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Performance by Category -->
                @if(count($performanceByCategory) > 0)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Performance by Category</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($performanceByCategory as $category => $data)
                                        <div class="col-xl-4 col-md-6 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $category }}</h6>
                                                    <div class="mb-2">
                                                        <small class="text-muted">Test Series: {{ $data['test_series_count'] }}</small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span>Total Tests:</span>
                                                            <strong>{{ $data['total_tests'] }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span>Average Score:</span>
                                                            <strong class="{{ $data['average_score'] >= 60 ? 'text-success' : ($data['average_score'] >= 40 ? 'text-warning' : 'text-danger') }}">
                                                                {{ number_format($data['average_score'], 1) }}%
                                                            </strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <span>Pass Rate:</span>
                                                            <strong class="{{ $data['pass_rate'] >= 60 ? 'text-success' : ($data['pass_rate'] >= 40 ? 'text-warning' : 'text-danger') }}">
                                                                {{ number_format($data['pass_rate'], 1) }}%
                                                            </strong>
                                                        </div>
                                                    </div>
                                                    <div class="progress" style="height: 8px;">
                                                        <div class="progress-bar {{ $data['pass_rate'] >= 60 ? 'bg-success' : ($data['pass_rate'] >= 40 ? 'bg-warning' : 'bg-danger') }}" 
                                                             role="progressbar" 
                                                             style="width: {{ $data['pass_rate'] }}%">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Recent Performance Chart -->
                @if($dailyPerformance->count() > 0)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Recent Performance (Last 30 Days)</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="dailyPerformanceChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Detailed Test History -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Detailed Test History</h5>
                                <a href="{{ route('admin.students.test-history', $student->id) }}" class="btn btn-sm btn-outline-primary">
                                    View Complete History <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                @if($testAttempts->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Test Series</th>
                                                    <th>Score</th>
                                                    <th>Status</th>
                                                    <th>Duration</th>
                                                    <th>Accuracy</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($testAttempts->take(10) as $attempt)
                                                    <tr>
                                                        <td>{{ $attempt->created_at->format('d M, Y') }}</td>
                                                        <td>{{ $attempt->testSeries->title ?? 'Test' }}</td>
                                                        <td>
                                                            <span class="badge {{ $attempt->percentage >= 60 ? 'bg-success' : ($attempt->percentage >= 40 ? 'bg-warning' : 'bg-danger') }}">
                                                                {{ number_format($attempt->percentage, 1) }}%
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if($attempt->is_passed)
                                                                <span class="badge bg-success">Passed</span>
                                                            @else
                                                                <span class="badge bg-danger">Failed</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ floor($attempt->time_spent/60) }}:{{ sprintf('%02d', $attempt->time_spent%60) }}</td>
                                                        <td>
                                                            @php
                                                                $accuracy = $attempt->total_questions_attempted > 0 
                                                                    ? ($attempt->total_correct_answers / $attempt->total_questions_attempted) * 100 
                                                                    : 0;
                                                            @endphp
                                                            {{ number_format($accuracy, 1) }}%
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                        <h5>No Test Data Available</h5>
                                        <p class="text-muted">This student hasn't attempted any tests yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analysis & Recommendations -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Analysis & Recommendations</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Strengths:</h6>
                                        <ul>
                                            @if($stats['pass_percentage'] >= 70)
                                                <li>Excellent pass rate of {{ number_format($stats['pass_percentage'], 1) }}%</li>
                                            @elseif($stats['pass_percentage'] >= 50)
                                                <li>Good pass rate of {{ number_format($stats['pass_percentage'], 1) }}%</li>
                                            @endif
                                            
                                            @if($stats['average_score'] >= 70)
                                                <li>High average score of {{ number_format($stats['average_score'], 1) }}%</li>
                                            @endif
                                            
                                            @if($stats['total_tests'] >= 10)
                                                <li>Consistent test taking with {{ $stats['total_tests'] }} tests attempted</li>
                                            @endif
                                            
                                            @if($performanceBySeries->first() && $performanceBySeries->first()['average_score'] >= 80)
                                                <li>Strong performance in {{ $performanceBySeries->first()['series_name'] }}</li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Areas for Improvement:</h6>
                                        <ul>
                                            @if($stats['pass_percentage'] < 50)
                                                <li>Need to improve pass rate (currently {{ number_format($stats['pass_percentage'], 1) }}%)</li>
                                            @endif
                                            
                                            @if($stats['average_score'] < 60)
                                                <li>Average score needs improvement (currently {{ number_format($stats['average_score'], 1) }}%)</li>
                                            @endif
                                            
                                            @if($performanceBySeries->last() && $performanceBySeries->last()['average_score'] < 50)
                                                <li>Weak performance in {{ $performanceBySeries->last()['series_name'] }} ({{ number_format($performanceBySeries->last()['average_score'], 1) }}%)</li>
                                            @endif
                                            
                                            @if($stats['total_tests'] < 5)
                                                <li>Need to attempt more tests for better assessment</li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <h6>Recommendations:</h6>
                                    <ol>
                                        <li>Focus on weak areas identified in the category-wise analysis</li>
                                        <li>Attempt more tests in low-performing categories</li>
                                        <li>Review incorrect answers to understand mistakes</li>
                                        <li>Maintain consistency in test attempts</li>
                                        <li>Set target score for improvement</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Daily Performance Chart
    @if($dailyPerformance->count() > 0)
        const ctx = document.getElementById('dailyPerformanceChart').getContext('2d');
        const dailyPerformanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dailyPerformance->pluck('date')) !!},
                datasets: [
                    {
                        label: 'Tests Taken',
                        data: {!! json_encode($dailyPerformance->pluck('tests_taken')) !!},
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Average Score (%)',
                        data: {!! json_encode($dailyPerformance->pluck('average_score')) !!},
                        backgroundColor: 'rgba(255, 99, 132, 0.6)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                        type: 'line',
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Tests Taken'
                        },
                        beginAtZero: true
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Score (%)'
                        },
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });
    @endif

    // Print styles
    @media print {
        .btn, .breadcrumb, .page-header {
            display: none !important;
        }
        
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        
        .card-header {
            background: #f8f9fa !important;
            color: #000 !important;
        }
        
        .badge {
            border: 1px solid #ddd !important;
            background: #f8f9fa !important;
            color: #000 !important;
        }
    }
});
</script>
@endsection