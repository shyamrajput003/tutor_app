@extends('admin.layouts.app')

@section('title', 'Commission Reports')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Commission Reports</h4>
                                <p class="text-muted mb-0">Track revenue and payouts</p>
                            </div>
                            <button class="btn btn-success" onclick="exportReport()">
                                <i class="fas fa-file-excel me-2"></i> Export Report
                            </button>
                        </div>

                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <h6>Total Revenue</h6>
                                        <h3>₹{{ number_format($totalRevenue, 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <h6>Admin Commission (10%)</h6>
                                        <h3>₹{{ number_format($totalCommission, 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <h6>Teacher Payouts</h6>
                                        <h3>₹{{ number_format($totalTeacherPayout, 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h6>Transactions</h6>
                                        <h3>{{ $totalTransactions }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <form method="GET" action="{{ route('admin.requirements.commissions.reports') }}" class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">From Date</label>
                                        <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">To Date</label>
                                        <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Teacher</label>
                                        <select class="form-select" name="teacher_id">
                                            <option value="">All Teachers</option>
                                            @foreach($topTeachers as $teacher)
                                                <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                                    {{ $teacher->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-filter me-2"></i> Apply Filters
                                        </button>
                                        <a href="{{ route('admin.requirements.commissions.reports') }}" class="btn btn-secondary">
                                            <i class="fas fa-redo me-2"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Monthly Chart -->
                        @if($monthlyStats->count() > 0)
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Monthly Revenue</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" height="100"></canvas>
                            </div>
                        </div>
                        @endif

                        <!-- Top Teachers -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Top Earning Teachers</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Teacher</th>
                                                <th>Total Earned</th>
                                                <th>Transactions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($topTeachers as $teacher)
                                            <tr>
                                                <td>
                                                    <strong>{{ $teacher->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $teacher->email }}</small>
                                                </td>
                                                <td class="fw-bold text-success">₹{{ number_format($teacher->total_earned ?? 0, 2) }}</td>
                                                <td>{{ $teacher->total_transactions ?? 0 }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Transactions Table -->
                        <h5 class="mb-3">Recent Transactions</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Student</th>
                                        <th>Teacher</th>
                                        <th>Requirement</th>
                                        <th>Amount</th>
                                        <th>Commission</th>
                                        <th>Teacher Gets</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payments as $payment)
                                    <tr>
                                        <td>{{ $payment->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <strong>{{ $payment->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $payment->user->email }}</small>
                                        </td>
                                        <td>
                                            @if($payment->teacher)
                                                <strong>{{ $payment->teacher->name }}</strong>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.requirements.show', $payment->requirement_id) }}">
                                                #{{ $payment->requirement_id }}
                                            </a>
                                        </td>
                                        <td class="fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                                        <td class="text-warning">₹{{ number_format($payment->admin_commission, 2) }}</td>
                                        <td class="text-success">₹{{ number_format($payment->teacher_amount, 2) }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                            <h5>No Transactions Found</h5>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($payments->hasPages())
                        <div class="mt-4">
                            {{ $payments->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function exportReport() {
    const params = new URLSearchParams(window.location.search);
    window.location.href = '{{ route("admin.requirements.commissions.export") }}?' + params.toString();
}

@if($monthlyStats->count() > 0)
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyStats->map(function($stat) {
                return DateTime::createFromFormat('!m', $stat->month)->format('F') . ' ' . $stat->year;
            })) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($monthlyStats->pluck('revenue')) !!},
                backgroundColor: 'rgba(102, 126, 234, 0.5)',
                borderColor: '#667eea',
                borderWidth: 1
            }, {
                label: 'Commission',
                data: {!! json_encode($monthlyStats->pluck('commission')) !!},
                backgroundColor: 'rgba(245, 158, 11, 0.5)',
                borderColor: '#f59e0b',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value;
                        }
                    }
                }
            }
        }
    });
});
@endif
</script>
@endsection