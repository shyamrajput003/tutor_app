@extends('admin.layouts.app')

@section('title', 'Expiring Subscriptions')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="card-title mb-1">Expiring Soon</h4>
                                <p class="text-muted mb-0">Active subscriptions expiring in next {{ $stats['days'] }} days</p>
                            </div>
                            <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        @include('admin.subscriptions.table', ['subscriptions' => $subscriptions])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

