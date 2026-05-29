@extends('student.layouts.app')

@section('title', 'My Access')

@section('content')
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>My Access</h3>
                    <p class="text-muted mb-0">Access is automatically based on the packages you purchased</p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}"><i class="fa fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.packages.index') }}">Packages</a></li>
                        <li class="breadcrumb-item active">My Access</li>
                    </ol>
                </div>
            </div>
        </div>

        @if($subscriptions->count() === 0)
            <div class="card">
                <div class="card-body text-center py-5">
                    <h5 class="mb-2">No active package access found</h5>
                    <p class="text-muted mb-4">Purchase a package to unlock test series and courses.</p>
                    <a href="{{ route('student.packages.index') }}" class="btn btn-primary">Browse Packages</a>
                </div>
            </div>
        @else
            @foreach($subscriptions as $subscription)
                @php
                    $tests = $subscription->accessItems->where('item_type', 'test_series')->values();
                    $courses = $subscription->accessItems->where('item_type', 'course')->values();
                    $expiresText = $subscription->expires_at ? $subscription->expires_at->format('d M Y') : 'Lifetime';
                @endphp

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1">{{ $subscription->package_name }}</h5>
                            <div class="text-muted small">
                                Valid till: <strong>{{ $expiresText }}</strong>
                                @if(!is_null($subscription->days_remaining))
                                    <span class="{{ $subscription->days_remaining >= 0 ? 'text-success' : 'text-danger' }}">
                                        ({{ $subscription->days_remaining }} days)
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            {!! $subscription->status_badge !!}
                            <a href="{{ route('student.packages.view-subscription', $subscription->id) }}" class="btn btn-outline-primary btn-sm">
                                View Subscription
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0"><i class="fas fa-layer-group me-2"></i>Test Series</h6>
                                    <span class="badge bg-light text-dark border">{{ $tests->count() }}</span>
                                </div>

                                @if($tests->count() === 0)
                                    <div class="text-muted">No test series in this package.</div>
                                @else
                                    <div class="list-group">
                                        @foreach($tests as $access)
                                            @php $item = $access->item; @endphp
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div class="me-3">
                                                    <div class="fw-semibold">{{ $item->title ?? ('Test #' . $access->item_id) }}</div>
                                                    <div class="text-muted small">
                                                        @if($item)
                                                            {{ $item->total_questions }} questions • {{ $item->duration }} min
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    @if($item)
                                                        <a href="{{ route('student.tests.show', $item->id) }}" class="btn btn-sm btn-primary">
                                                            Open
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="col-lg-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0"><i class="fas fa-book-open me-2"></i>Courses</h6>
                                    <span class="badge bg-light text-dark border">{{ $courses->count() }}</span>
                                </div>

                                @if($courses->count() === 0)
                                    <div class="text-muted">No courses in this package.</div>
                                @else
                                    <div class="list-group">
                                        @foreach($courses as $access)
                                            @php $item = $access->item; @endphp
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div class="me-3">
                                                    <div class="fw-semibold">{{ $item->title ?? ('Course #' . $access->item_id) }}</div>
                                                    <div class="text-muted small">
                                                        @if($item)
                                                            {{ \Illuminate\Support\Str::limit($item->description, 80) }}
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    @if($item && \Illuminate\Support\Facades\Route::has('student.courses.show'))
                                                        <a href="{{ route('student.courses.show', $item->id) }}" class="btn btn-sm btn-primary">
                                                            Open
                                                        </a>
                                                    @else
                                                        <button class="btn btn-sm btn-secondary" disabled>Open</button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection

