@extends('admin.layouts.app')

@section('title', 'Payment Notifications')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Payment Notifications</h4>
                                <p class="text-muted mb-0">All payment alerts for the admin panel</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="markAllPaymentNotifications">
                                    Mark all as read
                                </button>
                                <a href="{{ route('admin.payments.index') }}" class="btn btn-primary btn-sm">All Payments</a>
                            </div>
                        </div>

                        <div class="list-group">
                            @forelse($notifications as $n)
                                <div class="list-group-item {{ $n->read_at ? '' : 'border-start border-primary border-4' }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $n->title }}</h6>
                                            <p class="mb-1 text-muted">{{ $n->message }}</p>
                                            <small class="text-muted">
                                                {{ \App\Services\AdminPaymentAggregatorService::SOURCES[$n->source_type] ?? $n->source_type }}
                                                · {{ $n->created_at?->format('d M Y, h:i A') }}
                                                @if(isset($n->meta['amount']))
                                                    · ₹{{ number_format((float) $n->meta['amount'], 2) }}
                                                @endif
                                            </small>
                                        </div>
                                        @if(!$n->read_at)
                                            <span class="badge bg-primary">New</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5">No payment notifications yet.</div>
                            @endforelse
                        </div>

                        <div class="mt-3">{{ $notifications->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
document.getElementById('markAllPaymentNotifications')?.addEventListener('click', function () {
    fetch('{{ route('admin.payments.notifications.mark-all-read') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
    }).then(() => window.location.reload());
});
</script>
@endsection
