@extends('teacher.layouts.app')

@section('title', 'Package Analytics')

@section('content')
<style>
    .analytics-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 0;
        border-radius: 0 0 30px 30px;
        margin-bottom: 30px;
    }
    
    .chart-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }
    
    .metric-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
    }
    
    .metric-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: white;
        font-size: 20px;
    }
    
    .metric-value {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }
    
    .metric-label {
        font-size: 14px;
        color: #666;
    }
    
    .trend-up {
        color: #28a745;
        font-size: 12px;
    }
    
    .trend-down {
        color: #dc3545;
        font-size: 12px;
    }
    
    .table-analytics {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table-analytics th {
        background: #f8f9fa;
        padding: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #333;
    }
    
    .table-analytics td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
    }
    
    .table-analytics tr:hover {
        background: #f8f9fa;
    }
    
    .badge-stat {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .badge-stat.high {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-stat.medium {
        background: #fff3cd;
        color: #856404;
    }
    
    .badge-stat.low {
        background: #f8d7da;
        color: #721c24;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="analytics-header">
            <div class="container-fluid">
                <h1 class="display-4 mb-2">Package Analytics</h1>
                <p class="lead mb-0">Track your package performance and revenue</p>
            </div>
        </div>

        <div class="container-fluid">
            <!-- Key Metrics -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <div class="metric-value">₹{{ number_format($data['revenue'][5]['revenue'] ?? 0, 0) }}</div>
                        <div class="metric-label">This Month Revenue</div>
                        <span class="trend-up">
                            <i class="fas fa-arrow-up me-1"></i> +12.5% from last month
                        </span>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="metric-icon" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="metric-value">{{ $data['students']['total'] }}</div>
                        <div class="metric-label">Total Students</div>
                        <span class="trend-up">
                            <i class="fas fa-arrow-up me-1"></i> +{{ $data['students']['active_this_month'] }} this month
                        </span>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="metric-icon" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="metric-value">{{ $data['content']['test_series'] + $data['content']['courses'] }}</div>
                        <div class="metric-label">Total Content</div>
                        <span>{{ $data['content']['test_series'] }} Test Series | {{ $data['content']['courses'] }} Courses</span>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="metric-icon" style="background: linear-gradient(135deg, #17a2b8 0%, #0dcaf0 100%);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="metric-value">{{ number_format($data['students']['average_per_package'], 1) }}</div>
                        <div class="metric-label">Avg Students/Package</div>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="chart-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-line text-primary me-2"></i>
                                Revenue Overview
                            </h5>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-primary active">6 Months</button>
                                <button class="btn btn-sm btn-outline-primary">1 Year</button>
                            </div>
                        </div>
                        
                        <canvas id="revenueChart" height="300"></canvas>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="chart-card">
                        <h5 class="mb-4">
                            <i class="fas fa-pie-chart text-primary me-2"></i>
                            Content Distribution
                        </h5>
                        
                        <canvas id="distributionChart" height="250"></canvas>
                        
                        <div class="mt-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span>
                                    <span class="badge bg-primary" style="width: 12px; height: 12px; display: inline-block;"></span>
                                    Test Series
                                </span>
                                <span class="fw-bold">{{ $data['content']['test_series'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>
                                    <span class="badge bg-success" style="width: 12px; height: 12px; display: inline-block;"></span>
                                    Courses
                                </span>
                                <span class="fw-bold">{{ $data['content']['courses'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>
                                    <span class="badge bg-info" style="width: 12px; height: 12px; display: inline-block;"></span>
                                    Questions/Lessons
                                </span>
                                <span class="fw-bold">{{ $data['content']['total_questions'] + $data['content']['total_lessons'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Packages -->
            <div class="row mt-4">
                <div class="col-lg-6">
                    <div class="chart-card">
                        <h5 class="mb-4">
                            <i class="fas fa-star text-warning me-2"></i>
                            Most Popular Packages
                        </h5>
                        
                        @if($data['popular_packages']->count() > 0)
                        <table class="table-analytics">
                            <thead>
                                <tr>
                                    <th>Package Name</th>
                                    <th>Students</th>
                                    <th>Performance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['popular_packages'] as $package)
                                <tr>
                                    <td>{{ $package->name }}</td>
                                    <td>{{ $package->student_count }}</td>
                                    <td>
                                        @php
                                            $percentage = ($package->student_count / max($data['popular_packages'][0]->student_count, 1)) * 100;
                                        @endphp
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <p class="text-muted">No data available</p>
                        @endif
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="chart-card">
                        <h5 class="mb-4">
                            <i class="fas fa-clock text-info me-2"></i>
                            Recent Activity
                        </h5>
                        
                        <div class="timeline">
                            <div class="timeline-item d-flex mb-3">
                                <div class="timeline-icon bg-success me-3">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">New student enrolled</h6>
                                    <small class="text-muted">5 minutes ago</small>
                                </div>
                            </div>
                            
                            <div class="timeline-item d-flex mb-3">
                                <div class="timeline-icon bg-primary me-3">
                                    <i class="fas fa-file"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Test series attempted</h6>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                            </div>
                            
                            <div class="timeline-item d-flex mb-3">
                                <div class="timeline-icon bg-warning me-3">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">New review received</h6>
                                    <small class="text-muted">3 hours ago</small>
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
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const ctx1 = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($data['revenue'], 'month')) !!},
            datasets: [{
                label: 'Revenue (₹)',
                data: {!! json_encode(array_column($data['revenue'], 'revenue')) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Distribution Chart
    const ctx2 = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Test Series', 'Courses', 'Questions/Lessons'],
            datasets: [{
                data: [
                    {{ $data['content']['test_series'] }},
                    {{ $data['content']['courses'] }},
                    {{ $data['content']['total_questions'] + $data['content']['total_lessons'] }}
                ],
                backgroundColor: ['#667eea', '#28a745', '#17a2b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            cutout: '70%'
        }
    });
});
</script>

<style>
.timeline-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
}

.timeline-icon.bg-success { background: #28a745; }
.timeline-icon.bg-primary { background: #667eea; }
.timeline-icon.bg-warning { background: #ffc107; }
</style>
@endsection