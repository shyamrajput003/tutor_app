<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Subscription</th>
                <th>User</th>
                <th>Type</th>
                <th>Package</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Txn</th>
                <th>Dates</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($subscriptions as $sub)
            <tr>
                <td>{{ $sub->id }}</td>
                <td>
                    <div class="fw-semibold">{{ $sub->subscription_number }}</div>
                    <div class="text-muted small">{{ $sub->billing_cycle }}</div>
                </td>
                <td>
                    <div class="fw-semibold">{{ $sub->user->name ?? '—' }}</div>
                    <div class="text-muted small">{{ $sub->user->email ?? '' }}</div>
                    @if(!empty($sub->user?->phone))
                        <div class="text-muted small">{{ $sub->user->phone }}</div>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $sub->user_type === 'teacher' ? 'badge-warning' : 'badge-info' }}">
                        {{ ucfirst($sub->user_type ?? 'student') }}
                    </span>
                </td>
                <td>
                    <div class="fw-semibold">{{ $sub->package_name }}</div>
                    <div class="text-muted small">#{{ $sub->package_id }}</div>
                </td>
                <td>
                    <div class="fw-bold">₹{{ number_format((float) $sub->amount_paid, 0) }}</div>
                    @if((float) $sub->discount_amount > 0)
                        <div class="text-muted small">Discount: ₹{{ number_format((float) $sub->discount_amount, 0) }}</div>
                    @endif
                </td>
                <td>{!! $sub->status_badge !!}</td>
                <td>
                    <span class="badge badge-secondary">{{ strtoupper($sub->payment_method ?? '-') }}</span>
                </td>
                <td>
                    <div class="small">{{ $sub->transaction_id ?? '-' }}</div>
                    @php $payuId = $sub->metadata['payu']['mihpayid'] ?? null; @endphp
                    @if($payuId)
                        <div class="text-muted small">PayU: {{ $payuId }}</div>
                    @endif
                </td>
                <td>
                    <div class="text-muted small">Created: {{ $sub->created_at?->format('d M Y') }}</div>
                    @if($sub->expires_at)
                        <div class="text-muted small">Expires: {{ $sub->expires_at->format('d M Y') }}</div>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.subscriptions.show', $sub->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="11" class="text-center text-muted">No subscriptions found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@if($subscriptions->hasPages())
    <div class="mt-3">
        {{ $subscriptions->links('vendor.pagination') }}
    </div>
@endif

