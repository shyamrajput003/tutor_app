@extends('teacher.layouts.app')

@section('title', 'Package Details')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">{{ $subscription->package_name }}</h4>
                                <p class="text-muted mb-0">
                                    Status: <span class="fw-semibold">{{ ucfirst($subscription->status) }}</span>
                                </p>
                            </div>
                            <a href="{{ route('teacher.packages.my-packages') }}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i> Back
                            </a>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <div class="text-muted small">Paid Amount</div>
                                    <div class="fs-4 fw-bold">₹{{ number_format($subscription->amount_paid ?? 0, 0) }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <div class="text-muted small">Duration</div>
                                    <div class="fw-semibold">{{ $subscription->duration_name ?? $subscription->billing_cycle }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <div class="text-muted small">Validity</div>
                                    <div class="fw-semibold">
                                        @if($subscription->expires_at)
                                            {{ $subscription->starts_at?->format('d M Y') ?? $subscription->created_at->format('d M Y') }}
                                            - {{ $subscription->expires_at->format('d M Y') }}
                                        @else
                                            Lifetime
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($subscription->expires_at)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Usage</span>
                                    <span class="fw-semibold">{{ $usagePercentage }}%</span>
                                </div>
                                <div class="progress" style="height:8px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $usagePercentage }}%"></div>
                                </div>
                            </div>
                        @endif

                        <h5 class="mb-3">Included Access</h5>
                        @if($accessItems->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Type</th>
                                            <th>Item</th>
                                            <th>Valid Till</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($accessItems as $access)
                                            <tr>
                                                <td class="text-capitalize">{{ str_replace('_', ' ', $access->item_type) }}</td>
                                                <td>
                                                    @if($access->item_type === 'test_series')
                                                        {{ $access->item_details->title ?? ('#' . $access->item_id) }}
                                                    @elseif($access->item_type === 'course')
                                                        {{ $access->item_details->title ?? ('#' . $access->item_id) }}
                                                    @else
                                                        #{{ $access->item_id }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($access->expires_at)
                                                        {{ \Carbon\Carbon::parse($access->expires_at)->format('d M Y') }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                No access items found for this package yet.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

