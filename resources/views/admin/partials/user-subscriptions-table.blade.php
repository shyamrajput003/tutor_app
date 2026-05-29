<div class="mb-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <div class="fw-bold">{{ $title ?? 'Purchases' }}</div>
            <div class="text-muted small">{{ $userLabel ?? '' }}</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge bg-secondary">Total: {{ $stats['total'] ?? 0 }}</span>
            <span class="badge bg-success">Active/Trial: {{ $stats['active'] ?? 0 }}</span>
            <span class="badge bg-warning text-dark">Pending: {{ $stats['pending'] ?? 0 }}</span>
            <span class="badge bg-primary">Revenue: ₹{{ number_format($stats['revenue'] ?? 0, 0) }}</span>
        </div>
    </div>
</div>

@php
    $contextLabels = [
        'packages' => 'Frontend Package',
        'student_packages' => 'Student Dashboard Package',
        'teacher_packages' => 'Teacher Dashboard Package',
    ];
@endphp

<div class="table-responsive">
    <table class="table table-sm table-bordered">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Purpose</th>
                <th>Package</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Txn</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        @forelse($subscriptions as $i => $sub)
            @php
                $ctx = $sub->metadata['purchase_context'] ?? '';
                $purpose = $contextLabels[$ctx] ?? ($ctx ?: '—');
                $payuId = $sub->metadata['payu']['mihpayid'] ?? null;
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <div class="fw-semibold">{{ $purpose }}</div>
                    @if(!empty($sub->metadata['slug']))
                        <div class="text-muted small">{{ $sub->metadata['slug'] }}</div>
                    @endif
                </td>
                <td>
                    <div class="fw-semibold">{{ $sub->package_name }}</div>
                    <div class="text-muted small">#{{ $sub->package_id }} @if($sub->duration_name) • {{ $sub->duration_name }} @endif</div>
                </td>
                <td>
                    <div class="fw-bold">₹{{ number_format((float) $sub->amount_paid, 0) }}</div>
                    @if((float) $sub->discount_amount > 0)
                        <div class="text-muted small">Disc: ₹{{ number_format((float) $sub->discount_amount, 0) }}</div>
                    @endif
                </td>
                <td>{!! $sub->status_badge !!}</td>
                <td>
                    <span class="badge bg-secondary">{{ strtoupper($sub->payment_method ?? '-') }}</span>
                </td>
                <td>
                    <div class="small">{{ $sub->transaction_id ?? '-' }}</div>
                    @if($payuId)
                        <div class="text-muted small">PayU: {{ $payuId }}</div>
                    @endif
                </td>
                <td class="text-muted small">{{ $sub->created_at?->format('d M Y, h:i A') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center text-muted">No purchases found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

