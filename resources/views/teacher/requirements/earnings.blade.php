@extends('teacher.layouts.app')

@section('title', 'My Earnings')

@section('content')
<style>
    .earnings-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        border-left: 4px solid;
        transition: all 0.3s ease;
    }

    .earnings-card.total { border-left-color: #667eea; }
    .earnings-card.month { border-left-color: #10b981; }
    .earnings-card.students { border-left-color: #f59e0b; }

    .earnings-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 10px 0;
        color: #333;
    }

    .transaction-item {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }

    .transaction-item:hover {
        background: #f8f9fa;
    }

    .transaction-item:last-child {
        border-bottom: none;
    }

    .badge-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-paid {
        background: #d4edda;
        color: #155724;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
    }

    .monthly-chart-bar {
        height: 8px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
        background: white;
        border-radius: 12px;
        border: 2px dashed #ddd;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">My Earnings</h4>
                                <p class="text-muted mb-0">Track your income from requirements</p>
                            </div>
                            <a href="{{ route('teacher.requirements.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i> Browse Requirements
                            </a>
                        </div>

                        <!-- Stats Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="earnings-card total">
                                    <p class="text-muted mb-2">Total Earnings</p>
                                    <div class="earnings-value">₹{{ number_format($totalEarnings, 2) }}</div>
                                    <p class="text-muted small mb-0">Lifetime earnings</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="earnings-card month">
                                    <p class="text-muted mb-2">This Month</p>
                                    <div class="earnings-value">₹{{ number_format($thisMonthEarnings, 2) }}</div>
                                    <p class="text-muted small mb-0">{{ now()->format('F Y') }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="earnings-card students">
                                    <p class="text-muted mb-2">Total Students</p>
                                    <div class="earnings-value">{{ $totalStudents }}</div>
                                    <p class="text-muted small mb-0">Unique students paid</p>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Chart -->
                        @if($monthlyStats->count() > 0)
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Monthly Earnings</h5>
                            </div>
                            <div class="card-body">
                                @foreach($monthlyStats as $stat)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ DateTime::createFromFormat('!m', $stat->month)->format('F') }} {{ $stat->year }}</span>
                                        <span class="fw-bold">₹{{ number_format($stat->total, 2) }}</span>
                                    </div>
                                    <div class="monthly-chart-bar" style="width: {{ ($stat->total / $totalEarnings) * 100 }}%"></div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Transactions List -->
                        <h5 class="mb-3">Recent Transactions</h5>
                        
                        @if($payments->count() > 0)
                        <div class="transactions-list">
                            @foreach($payments as $payment)
                            <div class="transaction-item">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="student-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                {{ substr($payment->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-bold">{{ $payment->user->name }}</p>
                                                <p class="mb-0 small text-muted">{{ $payment->user->email }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="mb-0 small text-muted">Requirement</p>
                                        <p class="mb-0 fw-bold">{{ $payment->requirement->subject ?? 'General' }}</p>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="mb-0 small text-muted">Date</p>
                                        <p class="mb-0">{{ $payment->created_at->format('d M, Y') }}</p>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="mb-0 small text-muted">Amount</p>
                                        <p class="mb-0 fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</p>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="mb-0 small text-muted">Your Share</p>
                                        <p class="mb-0 fw-bold text-primary">₹{{ number_format($payment->teacher_amount, 2) }}</p>
                                    </div>
                                    <div class="col-md-1">
                                        <span class="badge-status badge-paid">Paid</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($payments->hasPages())
                        <div class="row mt-4">
                            <div class="col-12">
                                {{ $payments->links() }}
                            </div>
                        </div>
                        @endif
                        @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <h5>No Earnings Yet</h5>
                            <p class="text-muted mb-4">
                                Start expressing interest in requirements to earn money.
                            </p>
                            <a href="{{ route('teacher.requirements.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i> Browse Requirements
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<style>
.student-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>
@endsection