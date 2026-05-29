@extends('admin.layouts.app')

@section('title', 'Payments')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                            <div>
                                <h4 class="card-title mb-1">All Payments</h4>
                                <p class="text-muted mb-0">Unified list from Courses, E-Store, Requirements, Instructor unlocks, and Packages</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#paymentNotifySettingsModal">
                                    <i class="fas fa-bell me-1"></i> Notification Settings
                                </button>
                                <a href="{{ route('admin.payments.notifications.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-inbox me-1"></i> Payment Alerts
                                </a>
                            </div>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(!empty($loadError))
                            <div class="alert alert-danger">{{ $loadError }}</div>
                        @endif

                        <div class="row g-3 mb-4">
                            <div class="col-md-2 col-6">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Total</div>
                                    <div class="fs-5 fw-bold">{{ $summary['total'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Successful</div>
                                    <div class="fs-5 fw-bold text-success">{{ $summary['success'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Pending</div>
                                    <div class="fs-5 fw-bold text-warning">{{ $summary['pending'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Failed</div>
                                    <div class="fs-5 fw-bold text-danger">{{ $summary['failed'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Successful Revenue</div>
                                    <div class="fs-5 fw-bold">₹{{ number_format($summary['success_amount'], 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-2 align-items-end mb-3">
                            <div class="col-md-3">
                                <label class="form-label small text-muted mb-1">Search</label>
                                <input type="text" class="form-control form-control-sm" name="search"
                                       placeholder="Name, email, txn, ID..."
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">Source</label>
                                <select class="form-select form-select-sm" name="source">
                                    <option value="">All sources</option>
                                    @foreach($sources as $key => $label)
                                        <option value="{{ $key }}" {{ request('source') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">Status</label>
                                <select class="form-select form-select-sm" name="status">
                                    <option value="">All</option>
                                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">From</label>
                                <input type="date" class="form-control form-control-sm" name="date_from" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">To</label>
                                <input type="date" class="form-control form-control-sm" name="date_to" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Source</th>
                                        <th>Reference</th>
                                        <th>Payer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Gateway</th>
                                        <th>Transaction</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($payments as $p)
                                    <tr>
                                        <td><span class="text-muted small">{{ $p->uid }}</span></td>
                                        <td><span class="badge bg-primary">{{ $p->source_label }}</span></td>
                                        <td>
                                            <div class="fw-semibold">{{ $p->reference_label }}</div>
                                            <div class="text-muted small">Ref #{{ $p->reference_id }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $p->payer_display }}</div>
                                            @if($p->payer_email_display)
                                                <div class="text-muted small">{{ $p->payer_email_display }}</div>
                                            @endif
                                            @if($p->payer_phone_display)
                                                <div class="text-muted small"><i class="fas fa-phone fa-fw"></i> {{ $p->payer_phone_display }}</div>
                                            @endif
                                        </td>
                                        <td class="fw-bold">₹{{ number_format((float) $p->amount, 2) }}</td>
                                        <td>
                                            @php
                                                $badge = match($p->normalized_status) {
                                                    'success' => 'bg-success',
                                                    'pending' => 'bg-warning text-dark',
                                                    default => 'bg-danger',
                                                };
                                            @endphp
                                            <span class="badge {{ $badge }}">{{ strtoupper($p->normalized_status) }}</span>
                                            <div class="text-muted small">{{ strtoupper($p->raw_status) }}</div>
                                        </td>
                                        <td class="small">{{ strtoupper($p->payment_gateway ?: '-') }}</td>
                                        <td class="small text-muted">
                                            <div>{{ $p->transaction_id ?: '-' }}</div>
                                            @if($p->gateway_id)
                                                <div>{{ $p->gateway_id }}</div>
                                            @endif
                                        </td>
                                        <td class="small">{{ \Carbon\Carbon::parse($p->created_at)->format('d M, Y h:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-5">No payments found.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $payments->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="modal fade" id="paymentNotifySettingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.payments.notification-settings') }}" id="paymentNotifySettingsForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Payment Notification Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Choose which payment sources trigger admin bell notifications. Alerts appear in the top navbar for all admins.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_course" value="1" id="notify_course" {{ $settings->notify_course ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_course">Courses</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_estore" value="1" id="notify_estore" {{ $settings->notify_estore ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_estore">E-Store</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_instructor" value="1" id="notify_instructor" {{ $settings->notify_instructor ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_instructor">Instructor unlock</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_requirement" value="1" id="notify_requirement" {{ $settings->notify_requirement ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_requirement">Requirements</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_package_student" value="1" id="notify_package_student" {{ $settings->notify_package_student ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_package_student">Student packages</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_package_teacher" value="1" id="notify_package_teacher" {{ $settings->notify_package_teacher ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_package_teacher">Teacher packages</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_on_success" value="1" id="notify_on_success" {{ $settings->notify_on_success ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_on_success">Notify on successful payments</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_on_failed" value="1" id="notify_on_failed" {{ $settings->notify_on_failed ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_on_failed">Notify on failed payments</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="min_amount">Minimum amount (₹)</label>
                            <input type="number" step="0.01" min="0" class="form-control" name="min_amount" id="min_amount" value="{{ $settings->min_amount }}">
                            <div class="form-text">Only notify when payment amount is at least this value.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
