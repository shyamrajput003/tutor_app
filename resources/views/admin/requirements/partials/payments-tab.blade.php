<div class="row">
    <div class="col-12">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6 class="mb-1">Total Revenue</h6>
                        <h3>₹{{ number_format($requirement->total_earnings ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6 class="mb-1">Admin Commission (10%)</h6>
                        <h3>₹{{ number_format($requirement->admin_commission ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6 class="mb-1">Teacher Payout (90%)</h6>
                        <h3>₹{{ number_format($requirement->teacher_payout ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Teacher</th>
                                <th>Amount</th>
                                <th>Commission</th>
                                <th>Teacher Gets</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Payment ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requirement->payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>
                                    <strong>{{ $payment->user->name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $payment->user->email ?? '' }}</small>
                                </td>
                                <td>
                                    @if($payment->teacher)
                                        <strong>{{ $payment->teacher->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $payment->teacher->email }}</small>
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
                                <td>
                                    @if($payment->razorpay_payment_id)
                                        <small class="text-muted">{{ substr($payment->razorpay_payment_id, -8) }}</small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                                    <h5>No Payments Yet</h5>
                                    <p class="text-muted">No student has paid for this requirement yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($requirement->payments->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Payment Summary</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <canvas id="paymentChart" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Total Transactions:</th>
                                <td>{{ $requirement->payments->count() }}</td>
                            </tr>
                            <tr>
                                <th>Completed Payments:</th>
                                <td>{{ $requirement->payments->where('status', 'completed')->count() }}</td>
                            </tr>
                            <tr>
                                <th>Total Amount:</th>
                                <td class="fw-bold">₹{{ number_format($requirement->payments->sum('amount'), 2) }}</td>
                            </tr>
                            <tr>
                                <th>Admin Earned:</th>
                                <td class="text-warning">₹{{ number_format($requirement->payments->sum('admin_commission'), 2) }}</td>
                            </tr>
                            <tr>
                                <th>Teachers Earned:</th>
                                <td class="text-success">₹{{ number_format($requirement->payments->sum('teacher_amount'), 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('paymentChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Admin Commission (10%)', 'Teacher Payout (90%)'],
            datasets: [{
                data: [
                    {{ $requirement->payments->sum('admin_commission') }},
                    {{ $requirement->payments->sum('teacher_amount') }}
                ],
                backgroundColor: ['#f59e0b', '#10b981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endif