<div class="mb-3">
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <span class="badge bg-dark">Total: {{ $summary['total'] }}</span>
        <span class="badge bg-success">Completed: {{ $summary['completed'] }}</span>
        <span class="badge bg-warning text-dark">Pending: {{ $summary['pending'] }}</span>
        <span class="badge bg-danger">Failed: {{ $summary['failed'] }}</span>
        <span class="badge bg-info text-dark">Completed Amount: ₹{{ number_format($summary['completed_amount'], 2) }}</span>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-sm table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Payer</th>
                <th>Teacher</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Gateway</th>
                <th>Txn / Payment ID</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $p->user?->name ?? 'N/A' }}</div>
                        <div class="small text-muted">
                            {{ $p->user?->email ?? '' }}
                            @if($p->user?->phone)
                                <div><i class="fas fa-phone fa-fw"></i> {{ $p->user?->phone }}</div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $p->teacher?->name ?? 'N/A' }}</div>
                        <div class="small text-muted">
                            {{ $p->teacher?->email ?? '' }}
                            @if($p->teacher?->phone)
                                <div><i class="fas fa-phone fa-fw"></i> {{ $p->teacher?->phone }}</div>
                            @endif
                        </div>
                    </td>
                    <td class="fw-bold">₹{{ number_format((float) $p->amount, 2) }}</td>
                    <td>
                        @php
                            $badge = match($p->status) {
                                'completed' => 'bg-success',
                                'pending' => 'bg-warning text-dark',
                                default => 'bg-danger',
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ strtoupper($p->status) }}</span>
                    </td>
                    <td class="text-muted small">{{ strtoupper((string) ($p->payment_gateway ?? 'razorpay')) }}</td>
                    <td class="text-muted small">
                        @if(($p->payment_gateway ?? null) === 'payu')
                            {{ $p->transaction_id ?? '-' }} / {{ $p->payment_gateway_transaction_id ?? '-' }}
                        @else
                            {{ $p->razorpay_order_id ?? '-' }} / {{ $p->razorpay_payment_id ?? '-' }}
                        @endif
                    </td>
                    <td class="small">{{ optional($p->created_at)->format('d M, Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        No payments found for this requirement.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

