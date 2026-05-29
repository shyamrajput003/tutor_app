@extends('admin.layouts.app')

@section('title', 'Subscription Details')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Subscription #{{ $subscription->subscription_number }}</h4>
                                <p class="text-muted mb-0">
                                    {!! $subscription->status_badge !!}
                                    <span class="ms-2 badge {{ $subscription->user_type === 'teacher' ? 'badge-warning' : 'badge-info' }}">
                                        {{ ucfirst($subscription->user_type ?? 'student') }}
                                    </span>
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.packages.show', $subscription->package_id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-box me-1"></i> Package
                                </a>
                                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back
                                </a>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">User</div>
                                    <div class="fw-bold">{{ $subscription->user->name ?? '—' }}</div>
                                    <div class="text-muted small">{{ $subscription->user->email ?? '' }}</div>
                                    @if(!empty($subscription->user?->phone))
                                        <div class="text-muted small">{{ $subscription->user->phone }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Package</div>
                                    <div class="fw-bold">{{ $subscription->package_name }}</div>
                                    <div class="text-muted small">#{{ $subscription->package_id }}</div>
                                    <div class="text-muted small">{{ $subscription->duration_name ?? $subscription->billing_cycle }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Payment</div>
                                    <div class="fw-bold">₹{{ number_format((float) $subscription->amount_paid, 0) }}</div>
                                    <div class="text-muted small">Method: {{ strtoupper($subscription->payment_method ?? '-') }}</div>
                                    <div class="text-muted small">Txn: {{ $subscription->transaction_id ?? '-' }}</div>
                                    @php $payuId = $subscription->metadata['payu']['mihpayid'] ?? null; @endphp
                                    @if($payuId)
                                        <div class="text-muted small">PayU ID: {{ $payuId }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Dates</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Created</span>
                                            <span class="fw-semibold">{{ $subscription->created_at?->format('d M Y, h:i A') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Starts</span>
                                            <span class="fw-semibold">{{ $subscription->starts_at?->format('d M Y, h:i A') ?? '—' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Expires</span>
                                            <span class="fw-semibold">{{ $subscription->expires_at?->format('d M Y, h:i A') ?? 'Lifetime' }}</span>
                                        </div>
                                        @if($subscription->cancelled_at)
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Cancelled</span>
                                                <span class="fw-semibold">{{ $subscription->cancelled_at->format('d M Y, h:i A') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Actions</h5>
                                        <span class="badge badge-secondary">Auto renew: {{ $subscription->auto_renew ? 'ON' : 'OFF' }}</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <form method="POST" action="{{ route('admin.subscriptions.toggle-auto-renew', $subscription->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-sync-alt me-1"></i> Toggle Auto Renew
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription->id) }}"
                                                  onsubmit="return confirm('Cancel this subscription?');">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-ban me-1"></i> Cancel
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Access Items</h5>
                            </div>
                            <div class="card-body">
                                @if($subscription->accessItems->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Type</th>
                                                    <th>Item ID</th>
                                                    <th>Granted</th>
                                                    <th>Expires</th>
                                                    <th>Active</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($subscription->accessItems as $i => $a)
                                                    <tr>
                                                        <td>{{ $i + 1 }}</td>
                                                        <td class="text-capitalize">{{ str_replace('_',' ', $a->item_type) }}</td>
                                                        <td>{{ $a->item_id }}</td>
                                                        <td>{{ $a->granted_at ? \Carbon\Carbon::parse($a->granted_at)->format('d M Y') : '—' }}</td>
                                                        <td>{{ $a->expires_at ? \Carbon\Carbon::parse($a->expires_at)->format('d M Y') : '—' }}</td>
                                                        <td>{{ $a->is_active ? 'Yes' : 'No' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-muted">No access items found.</div>
                                @endif
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Raw Metadata</h5>
                            </div>
                            <div class="card-body">
                                <pre class="mb-0" style="white-space: pre-wrap;">{{ json_encode($subscription->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

