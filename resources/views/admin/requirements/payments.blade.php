@extends('admin.layouts.app')

@section('title', 'Payments for Requirement #' . $requirement->id)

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
                                <h4 class="card-title mb-1">Payments for Requirement</h4>
                                <p class="text-muted mb-0">
                                    <a href="{{ route('admin.requirements.show', $requirement->id) }}">
                                        #{{ $requirement->id }} - {{ $requirement->subject ?? 'Requirement' }}
                                    </a>
                                </p>
                            </div>
                            <a href="{{ route('admin.requirements.show', $requirement->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Requirement
                            </a>
                        </div>

                        <!-- Stats Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <h6 class="mb-1">Total Revenue</h6>
                                        <h3>₹{{ number_format($totalEarnings, 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <h6 class="mb-1">Admin Commission (10%)</h6>
                                        <h3>₹{{ number_format($adminCommission, 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h6 class="mb-1">Teacher Payout (90%)</h6>
                                        <h3>₹{{ number_format($teacherPayout, 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payments Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Student</th>
                                        <th>Teacher</th>
                                        <th>Amount</th>
                                        <th>Commission</th>
                                        <th>Teacher Gets</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payments as $payment)
                                    <tr>
                                        <td>#{{ $payment->id }}</td>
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
                                        <td class="fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                                        <td class="text-warning">₹{{ number_format($payment->admin_commission, 2) }}</td>
                                        <td class="text-success">₹{{ number_format($payment->teacher_amount, 2) }}</td>
                                        <td>{{ $payment->created_at->format('d M, Y') }}</td>
                                        <td>
                                            @if($payment->status == 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($payment->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Failed</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                                            <h5>No Payments Found</h5>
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
@endsection