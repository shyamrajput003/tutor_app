@extends('admin.layouts.app')

@section('title', 'Revenue Report')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="card-title mb-1">Revenue Report</h4>
                                <p class="text-muted mb-0">Last {{ $totals['days'] }} days</p>
                            </div>
                            <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Orders</div>
                                    <div class="fs-4 fw-bold">{{ $totals['orders'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="text-muted small">Revenue</div>
                                    <div class="fs-4 fw-bold">₹{{ number_format($totals['revenue'], 0) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Orders</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rows as $r)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($r->day)->format('d M Y') }}</td>
                                            <td>{{ $r->orders }}</td>
                                            <td>₹{{ number_format((float) $r->revenue, 0) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

