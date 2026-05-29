<div class="mb-3">
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <span class="badge bg-dark">Total: {{ $summary['total'] }}</span>
        <span class="badge bg-success">Success: {{ $summary['success'] }}</span>
        <span class="badge bg-warning text-dark">Pending: {{ $summary['pending'] }}</span>
        <span class="badge bg-danger">Failed: {{ $summary['failed'] }}</span>
        <span class="badge bg-info text-dark">Success Amount: ₹{{ number_format($summary['success_amount'], 2) }}</span>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-sm table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Payer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Txn ID</th>
                <th>Gateway ID</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $p)
                @php $u = $users[$p->user_id] ?? null; @endphp
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $u->name ?? $p->name ?? 'N/A' }}</div>
                        <div class="small text-muted">
                            {{ $u->email ?? $p->email ?? '' }}
                            @if(($u->phone ?? null) || $p->phone)
                                <div><i class="fas fa-phone fa-fw"></i> {{ $u->phone ?? $p->phone }}</div>
                            @endif
                        </div>
                    </td>
                    <td class="fw-bold">₹{{ number_format((float) $p->amount, 2) }}</td>
                    <td>
                        @php
                            $badge = match($p->status) {
                                'success' => 'bg-success',
                                'pending' => 'bg-warning text-dark',
                                default => 'bg-danger',
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ strtoupper($p->status) }}</span>
                    </td>
                    <td class="text-muted small">{{ $p->transaction_id }}</td>
                    <td class="text-muted small">{{ $p->gateway_payment_id ?? '-' }}</td>
                    <td class="small">{{ optional($p->created_at)->format('d M, Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No payments found for this product.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

