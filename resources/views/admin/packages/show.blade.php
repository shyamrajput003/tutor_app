@extends('admin.layouts.app')
@section('title', $package->name . ' - Package Details')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Header Section -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">{{ $package->name }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge {{ $package->is_active ? 'badge-success' : 'badge-danger' }} status-badge" 
                                          data-id="{{ $package->id }}" style="cursor: pointer;">
                                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    @if($package->is_popular)
                                        <span class="badge badge-success">Popular</span>
                                    @endif
                                    @if($package->is_featured)
                                        <span class="badge badge-warning">Featured</span>
                                    @endif
                                    <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $package->package_type)) }}</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back
                                </a>
                            </div>
                        </div>

                        <!-- Package Details -->
                        <div class="row">
                            <!-- Left Column - Basic Info -->
                            <div class="col-md-8">
                                <!-- Basic Information Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Package Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-medium text-dark">Package Name</label>
                                                <div class="form-control bg-light">{{ $package->name }}</div>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-medium text-dark">Package Type</label>
                                                <div class="form-control bg-light">
                                                    {{ ucfirst(str_replace('_', ' ', $package->package_type)) }}
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label fw-medium text-dark">Description</label>
                                                <div class="form-control bg-light" style="min-height: 100px;">
                                                    {{ $package->description ?: 'No description provided' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pricing Details Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Pricing Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-medium">Billing Type</label>
                                                <div class="border rounded p-3 text-center">
                                                    <h5 class="mb-1">{{ ucfirst($package->billing_type) }}</h5>
                                                    <small class="text-muted">{{ $package->billing_cycle_label }}</small>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-medium">Original Price</label>
                                                <div class="border rounded p-3 text-center">
                                                    <h5 class="mb-1 text-muted">
                                                        <del>₹{{ number_format($package->price, 2) }}</del>
                                                    </h5>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-medium">Final Price</label>
                                                <div class="border rounded p-3 text-center bg-success text-white">
                                                    <h5 class="mb-1">₹{{ number_format($package->final_price, 2) }}</h5>
                                                    @if($package->discount_percentage > 0)
                                                        <small>{{ $package->discount_percentage }}% OFF</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        @if($package->discount_type)
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <div class="alert alert-info">
                                                    <i class="fas fa-tag me-2"></i>
                                                    <strong>Discount Applied:</strong> 
                                                    @if($package->discount_type == 'percentage')
                                                        {{ $package->discount_value }}% off
                                                    @else
                                                        ₹{{ number_format($package->discount_value, 2) }} off
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <table class="table table-sm">
                                                    <tr>
                                                        <td><strong>Validity Days:</strong></td>
                                                        <td>{{ $package->validity_days ?? 'Lifetime' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Trial Days:</strong></td>
                                                        <td>{{ $package->trial_days ? $package->trial_days . ' days' : 'No trial' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Durations Card -->
                                @if($package->durations)
                                <div class="card mb-4">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Package Durations & Pricing</h5>
                                        <span class="badge badge-info">{{ ucfirst($package->target_type ?? 'student') }} Package</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th>Duration</th>
                                                        <th>Days</th>
                                                        <th>Actual Price</th>
                                                        <th>Discount Price</th>
                                                        <th>Final Price</th>
                                                        <th>Discount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $durationsList = $package->durations_list;
                                                    @endphp
                                                    
                                                    @foreach($durationsList as $duration)
                                                        <tr>
                                                            <td><strong>{{ $duration->name }}</strong></td>
                                                            <td>{{ $duration->days }} days</td>
                                                            <td class="text-muted">
                                                                <del>₹{{ number_format($duration->pivot_actual_price, 2) }}</del>
                                                            </td>
                                                            <td>₹{{ number_format($duration->pivot_discount_price, 2) }}</td>
                                                            <td class="fw-bold text-success">₹{{ number_format($duration->pivot_discount_price, 2) }}</td>
                                                            <td>
                                                                @php
                                                                    $discountPercent = $duration->pivot_actual_price > 0 ? 
                                                                        round((($duration->pivot_actual_price - $duration->pivot_discount_price) / $duration->pivot_actual_price) * 100) : 0;
                                                                @endphp
                                                                @if($discountPercent > 0)
                                                                    <span class="badge badge-success">{{ $discountPercent }}% OFF</span>
                                                                @else
                                                                    <span class="badge badge-secondary">No Discount</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Included Items Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Included Items ({{ $package->included_items_count }})</h5>
                                        <span class="badge badge-primary">{{ ucfirst($package->package_type) }}</span>
                                    </div>
                                    <div class="card-body">
                                        @if($package->package_type == 'test_series')
                                            @php $items = $package->included_test_series; @endphp
                                            @if($items->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Test Series</th>
                                                                <th>Category</th>
                                                                <th>Questions</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($items as $item)
                                                            <tr>
                                                                <td>{{ $item->id }}</td>
                                                                <td>
                                                                    <a href="{{ route('admin.test-series.show', $item->id) }}" target="_blank">
                                                                        {{ $item->title }}
                                                                    </a>
                                                                </td>
                                                                <td>{{ $item->category->name ?? 'N/A' }}</td>
                                                                <td>{{ $item->total_questions }}</td>
                                                                <td>
                                                                    <span class="badge {{ $item->status ? 'badge-success' : 'badge-danger' }}">
                                                                        {{ $item->status ? 'Active' : 'Inactive' }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <p class="text-muted">No test series included</p>
                                            @endif
                                            
                                        @elseif($package->package_type == 'course')
                                            @php $items = $package->included_courses; @endphp
                                            @if($items->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Course</th>
                                                                <th>Category</th>
                                                                <th>Lessons</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($items as $item)
                                                            <tr>
                                                                <td>{{ $item->id }}</td>
                                                                <td>
                                                                    <a href="{{ route('admin.courses.show', $item->id) }}" target="_blank">
                                                                        {{ $item->title }}
                                                                    </a>
                                                                </td>
                                                                <td>{{ $item->category->name ?? 'N/A' }}</td>
                                                                <td>{{ $item->lessons_count ?? 0 }}</td>
                                                                <td>
                                                                    <span class="badge {{ $item->status ? 'badge-success' : 'badge-danger' }}">
                                                                        {{ $item->status ? 'Active' : 'Inactive' }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <p class="text-muted">No courses included</p>
                                            @endif
                                            
                                        @elseif($package->package_type == 'bundle')
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Test Series in Bundle:</h6>
                                                    @php $testSeries = $package->included_test_series; @endphp
                                                    @if($testSeries->count() > 0)
                                                        <ul class="list-group">
                                                            @foreach($testSeries as $item)
                                                            <li class="list-group-item">
                                                                <a href="{{ route('admin.test-series.show', $item->id) }}" target="_blank">
                                                                    {{ $item->title }}
                                                                </a>
                                                            </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-muted">No test series</p>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Courses in Bundle:</h6>
                                                    @php $courses = $package->included_courses; @endphp
                                                    @if($courses->count() > 0)
                                                        <ul class="list-group">
                                                            @foreach($courses as $item)
                                                            <li class="list-group-item">
                                                                <a href="{{ route('admin.courses.show', $item->id) }}" target="_blank">
                                                                    {{ $item->title }}
                                                                </a>
                                                            </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-muted">No courses</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Features Card -->
                                @if($package->features)
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Features</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach($package->features as $feature)
                                            <div class="col-md-6 mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                {{ $feature }}
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Right Column - Stats & Actions -->
                            <div class="col-md-4">
                                <!-- Statistics Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Statistics</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mb-4">
                                            <h1 class="display-4 text-primary">{{ $package->active_subscriptions_count }}</h1>
                                            <p class="text-muted">Active Subscriptions</p>
                                        </div>
                                        
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>Total Subscriptions:</strong></td>
                                                <td>{{ $package->subscriptions_count ?? 0 }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Created On:</strong></td>
                                                <td>{{ $package->created_at->format('d M, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Last Updated:</strong></td>
                                                <td>{{ $package->updated_at->format('d M, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sort Order:</strong></td>
                                                <td>{{ $package->sort_order }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Quick Actions Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Quick Actions</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-warning" id="toggleStatusBtn">
                                                <i class="fas fa-toggle-{{ $package->is_active ? 'on' : 'off' }} me-2"></i>
                                                {{ $package->is_active ? 'Deactivate' : 'Activate' }} Package
                                            </button>
                                            
                                            <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-primary">
                                                <i class="fas fa-edit me-2"></i> Edit Package
                                            </a>
                                            
                                            <button class="btn btn-danger" id="deletePackageBtn">
                                                <i class="fas fa-trash me-2"></i> Delete Package
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Subscriptions Card -->
                                @if(isset($subscriptions) && $subscriptions->count() > 0)
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Recent Subscriptions</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="list-group list-group-flush">
                                            @foreach($subscriptions->take(5) as $subscription)
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $subscription->user->name ?? 'N/A' }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $subscription->created_at->format('d M Y') }}</small>
                                                    </div>
                                                    <span class="badge {{ $subscription->status == 'active' ? 'badge-success' : 'badge-secondary' }}">
                                                        {{ ucfirst($subscription->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete "<strong>{{ $package->name }}</strong>"?
                @if($package->active_subscriptions_count > 0)
                <div class="alert alert-warning mt-2">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    This package has {{ $package->active_subscriptions_count }} active subscriptions!
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" action="{{ route('admin.packages.destroy', $package->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Toggle Status
    $('#toggleStatusBtn').click(function() {
        Swal.fire({
            title: '{{ $package->is_active ? "Deactivate" : "Activate" }} Package?',
            text: 'Are you sure you want to {{ $package->is_active ? "deactivate" : "activate" }} this package?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.packages.toggle-status", $package->id) }}',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            }
        });
    });

    // Delete Package
    $('#deletePackageBtn').click(function() {
        $('#deleteConfirmModal').modal('show');
    });

    // Submit delete form
    $('#deleteForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'DELETE',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route("admin.packages.index") }}';
                    });
                }
            },
            error: function(xhr) {
                Swal.fire('Error!', xhr.responseJSON.message || 'Failed to delete package', 'error');
            }
        });
    });
});
</script>
@endsection