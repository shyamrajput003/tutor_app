@extends('admin.layouts.app')

@section('title', 'Test Series: ' . $teacher->name)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <div class="page-header">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.teachers.index') }}">Teachers</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.teachers.show', $teacher->id) }}">{{ $teacher->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Test Series</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Test Series Created by
                                <small class="text-muted">{{ $teacher->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Total Test Series</h6>
                                        <h3 class="mb-0">{{ $stats['total_test_series'] }}</h3>
                                    </div>
                                    <i class="fas fa-file-alt fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Active</h6>
                                        <h3 class="mb-0">{{ $stats['active_test_series'] }}</h3>
                                    </div>
                                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Pending</h6>
                                        <h3 class="mb-0">{{ $stats['pending_test_series'] }}</h3>
                                    </div>
                                    <i class="fas fa-clock fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Total Questions</h6>
                                        <h3 class="mb-0">{{ $stats['total_questions'] }}</h3>
                                    </div>
                                    <i class="fas fa-question-circle fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow-sm border-light">
                            <div class="card-body py-3">
                                <form id="filterForm" class="row g-3 align-items-end">
                                    <!-- Search -->
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        <label class="form-label fw-medium text-dark">Search</label>
                                        <input type="text" class="form-control form-control-sm" 
                                               name="search" placeholder="Title, Description...">
                                    </div>

                                    <!-- Category -->
                                    <div class="col-xl-2 col-lg-3 col-md-6">
                                        <label class="form-label fw-medium text-dark">Category</label>
                                        <select class="form-select form-select-sm" name="category_id">
                                            <option value="">All Categories</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Subcategory -->
                                    <div class="col-xl-2 col-lg-3 col-md-6">
                                        <label class="form-label fw-medium text-dark">Subcategory</label>
                                        <select class="form-select form-select-sm" name="subcategory_id">
                                            <option value="">All Subcategories</option>
                                            @foreach($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-xl-2 col-lg-3 col-md-6">
                                        <label class="form-label fw-medium text-dark">Status</label>
                                        <select class="form-select form-select-sm" name="status">
                                            <option value="">All Status</option>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>

                                    <!-- Date From -->
                                    <div class="col-xl-2 col-lg-3 col-md-6">
                                        <label class="form-label fw-medium text-dark">Created From</label>
                                        <input type="date" class="form-control form-control-sm datepicker" 
                                               name="date_from" placeholder="Start Date">
                                    </div>

                                    <!-- Date To -->
                                    <div class="col-xl-2 col-lg-3 col-md-6">
                                        <label class="form-label fw-medium text-dark">Created To</label>
                                        <input type="date" class="form-control form-control-sm datepicker" 
                                               name="date_to" placeholder="End Date">
                                    </div>

                                    <!-- Filter Buttons -->
                                    <div class="col-xl-1 col-lg-3 col-md-6 d-flex gap-2">
                                        <div class="d-grid w-100">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-filter me-1"></i> Filter
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Series Table -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Test Series</th>
                                        <th>Category</th>
                                        <th>Questions</th>
                                        <th>Attempts</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($testSeries as $series)
                                    <tr>
                                        <td>#{{ $series->id }}</td>
                                        <td>
                                            <strong>{{ $series->title }}</strong>
                                            <div class="small text-muted">{{ Str::limit($series->description, 60) }}</div>
                                            @if($series->max_attempts)
                                            <div class="small">
                                                <span class="text-muted">Max Attempts:</span>
                                                <span class="fw-medium">{{ $series->max_attempts }}</span>
                                            </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small">
                                                <div>{{ $series->category->name ?? 'N/A' }}</div>
                                                @if($series->subcategory)
                                                    <div class="text-muted">{{ $series->subcategory->name }}</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small text-center">
                                                <div class="fw-bold">{{ $series->question_count ?? 0 }}</div>
                                                @if($series->questions_count)
                                                    <div class="text-muted">Questions</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small text-center">
                                                <div class="fw-bold">{{ $series->test_attempts_count ?? 0 }}</div>
                                                <div class="text-muted">Attempts</div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($series->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small">
                                                <div>{{ $series->created_at->format('d M, Y') }}</div>
                                                <div class="text-muted">{{ $series->created_at->diffForHumans() }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.test-series.show', $series->id) }}" 
                                               class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.test-series.edit', $series->id) }}" 
                                               class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-file-alt fa-3x mb-3"></i>
                                                <h5>No test series found</h5>
                                                <p>This teacher hasn't created any test series yet</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($testSeries->hasPages())
                            <div class="mt-4">
                                {{ $testSeries->links('vendor.pagination') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function() {
    // Initialize flatpickr
    $('.datepicker').flatpickr({
        dateFormat: 'Y-m-d',
    });

    // Filter form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        loadTestSeries();
    });

    function loadTestSeries() {
        const formData = $('#filterForm').serialize();
        const url = '{{ route("admin.teachers.test-series", $teacher->id) }}?' + formData;
        
        window.location.href = url;
    }
});
</script>
@endsection