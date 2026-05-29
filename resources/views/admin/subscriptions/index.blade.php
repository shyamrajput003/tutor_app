@extends('admin.layouts.app')

@section('title', 'Subscriptions')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Subscriptions</h4>
                                <p class="text-muted mb-0">All package purchases (students + teachers)</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.subscriptions.reports.revenue') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-chart-line me-1"></i> Revenue
                                </a>
                                <a href="{{ route('admin.subscriptions.reports.popular') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-fire me-1"></i> Popular
                                </a>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Total</div>
                                    <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Active/Trial</div>
                                    <div class="fs-4 fw-bold text-success">{{ $stats['active'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Pending</div>
                                    <div class="fs-4 fw-bold text-warning">{{ $stats['pending'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Revenue (Active/Trial)</div>
                                    <div class="fs-4 fw-bold">₹{{ number_format($stats['revenue'], 0) }}</div>
                                </div>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="row g-2 align-items-end mb-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Search</label>
                                <input type="text" class="form-control form-control-sm" name="search"
                                       placeholder="Subscription #, package, txn, user..."
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">Status</label>
                                <select class="form-select form-select-sm" name="status">
                                    <option value="">All</option>
                                    @foreach(['pending','active','trial','expired','cancelled','suspended'] as $st)
                                        <option value="{{ $st }}" {{ request('status')===$st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">User Type</label>
                                <select class="form-select form-select-sm" name="user_type">
                                    <option value="">All</option>
                                    <option value="student" {{ request('user_type')==='student' ? 'selected' : '' }}>Student</option>
                                    <option value="teacher" {{ request('user_type')==='teacher' ? 'selected' : '' }}>Teacher</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted mb-1">Payment</label>
                                <select class="form-select form-select-sm" name="payment_method">
                                    <option value="">All</option>
                                    <option value="payu" {{ request('payment_method')==='payu' ? 'selected' : '' }}>PayU</option>
                                    <option value="razorpay" {{ request('payment_method')==='razorpay' ? 'selected' : '' }}>Razorpay</option>
                                    <option value="stripe" {{ request('payment_method')==='stripe' ? 'selected' : '' }}>Stripe</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-grid">
                                <button class="btn btn-primary btn-sm" type="submit">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </form>

                        @include('admin.subscriptions.table', ['subscriptions' => $subscriptions])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

