@extends('admin.layouts.app')

@section('title', 'Test History: ' . $student->name)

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
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Students</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.students.show', $student->id) }}">{{ $student->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Test History</li>
                        </ol>
                    </nav>
                </div>

                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="page-title mb-0">
                                Test History
                                <small class="text-muted">{{ $student->name }}</small>
                            </h3>
                            <div>
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Profile
                                </a>
                                <a href="{{ route('admin.students.performance-report', $student->id) }}" class="btn btn-info">
                                    <i class="fas fa-chart-line me-1"></i> Performance Report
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
                                        <h6 class="mb-1">Total Tests</h6>
                                        <h3 class="mb-0">{{ $stats['total_attempts'] }}</h3>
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
                                        <h6 class="mb-1">Passed</h6>
                                        <h3 class="mb-0">{{ $stats['passed_attempts'] }}</h3>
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
                                        <h6 class="mb-1">Failed</h6>
                                        <h3 class="mb-0">{{ $stats['failed_attempts'] }}</h3>
                                    </div>
                                    <i class="fas fa-times-circle fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Avg Score</h6>
                                        <h3 class="mb-0">{{ number_format($stats['avg_score'], 1) }}%</h3>
                                    </div>
                                    <i class="fas fa-chart-line fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body py-3">
                        <form id="filterForm" class="row g-3 align-items-end">
                            <!-- Search -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Search Test</label>
                                <input type="text" class="form-control form-control-sm" 
                                       name="search" placeholder="Test title..." value="{{ request('search') }}">
                            </div>

                            <!-- Test Series -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Test Series</label>
                                <select class="form-select form-select-sm" name="test_series_id">
                                    <option value="">All Series</option>
                                    @foreach($testSeries as $series)
                                        <option value="{{ $series->id }}" {{ request('test_series_id') == $series->id ? 'selected' : '' }}>
                                            {{ $series->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Category</label>
                                <select class="form-select form-select-sm" name="category_id" id="filterCategory">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Subcategory -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Subcategory</label>
                                <select class="form-select form-select-sm" name="subcategory_id" id="filterSubcategory">
                                    <option value="">All Subcategories</option>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Status</label>
                                <select class="form-select form-select-sm" name="status">
                                    <option value="">All</option>
                                    <option value="passed" {{ request('status') == 'passed' ? 'selected' : '' }}>Passed</option>
                                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>

                            <!-- Score Range -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Score From</label>
                                <input type="number" class="form-control form-control-sm" 
                                       name="score_from" placeholder="0" min="0" max="100" value="{{ request('score_from') }}">
                            </div>

                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Score To</label>
                                <input type="number" class="form-control form-control-sm" 
                                       name="score_to" placeholder="100" min="0" max="100" value="{{ request('score_to') }}">
                            </div>

                            <!-- Date Range -->
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Date From</label>
                                <input type="date" class="form-control form-control-sm" 
                                       name="date_from" value="{{ request('date_from') }}">
                            </div>

                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <label class="form-label fw-medium">Date To</label>
                                <input type="date" class="form-control form-control-sm" 
                                       name="date_to" value="{{ request('date_to') }}">
                            </div>

                            <!-- Filter Buttons -->
                            <div class="col-xl-2 col-lg-3 col-md-4 d-flex gap-2">
                                <div class="d-grid w-50">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-filter me-1"></i> Filter
                                    </button>
                                </div>
                                <div class="d-grid w-50">
                                    <a href="{{ route('admin.students.test-history', $student->id) }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-redo me-1"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Test History Table -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        @if($testAttempts->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Test Series</th>
                                            <th>Category</th>
                                            <th>Date & Time</th>
                                            <th>Score</th>
                                            <th>Status</th>
                                            <th>Duration</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($testAttempts as $attempt)
                                            <tr>
                                                <td>{{ $loop->iteration + (($testAttempts->currentPage() - 1) * $testAttempts->perPage()) }}</td>
                                                <td>
                                                    <strong>{{ $attempt->testSeries->title ?? 'Test' }}</strong>
                                                    @if($attempt->testSeries->description)
                                                        <div class="small text-muted">{{ Str::limit($attempt->testSeries->description, 50) }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="small">
                                                        <div>{{ $attempt->testSeries->category->name ?? 'N/A' }}</div>
                                                        <div class="text-muted">{{ $attempt->testSeries->subcategory->name ?? '' }}</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small">
                                                        <div>{{ $attempt->created_at->format('d M, Y') }}</div>
                                                        <div class="text-muted">{{ $attempt->created_at->format('h:i A') }}</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                            <div class="progress-bar {{ $attempt->percentage >= 60 ? 'bg-success' : ($attempt->percentage >= 40 ? 'bg-warning' : 'bg-danger') }}" 
                                                                 role="progressbar" 
                                                                 style="width: {{ $attempt->percentage }}%">
                                                            </div>
                                                        </div>
                                                        <strong>{{ number_format($attempt->percentage, 1) }}%</strong>
                                                    </div>
                                                    <div class="small text-muted">
                                                        {{ $attempt->total_marks_obtained }}/{{ $attempt->testSeries->total_marks }} marks
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($attempt->is_passed)
                                                        <span class="badge bg-success">Passed</span>
                                                    @else
                                                        <span class="badge bg-danger">Failed</span>
                                                    @endif
                                                    <div class="small text-muted mt-1">
                                                        Pass: {{ $attempt->testSeries->passing_marks }} marks
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small">
                                                        <div>{{ floor($attempt->time_spent/60) }}:{{ sprintf('%02d', $attempt->time_spent%60) }}</div>
                                                        <div class="text-muted">of {{ $attempt->selected_duration }}m</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.students.test-attempt.show', [$student->id, $attempt->id]) }}" 
                                                       class="btn btn-sm btn-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-danger delete-attempt-btn" 
                                                            data-id="{{ $attempt->id }}" 
                                                            data-student-id="{{ $student->id }}"
                                                            title="Delete Attempt">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if($testAttempts->hasPages())
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="text-muted">
                                        Showing {{ $testAttempts->firstItem() }} to {{ $testAttempts->lastItem() }} of {{ $testAttempts->total() }} attempts
                                    </div>
                                    <div>
                                        {{ $testAttempts->links('vendor.pagination.bootstrap-5') }}
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h5>No Test Attempts Found</h5>
                                <p class="text-muted">This student hasn't attempted any tests yet or no results match your filters.</p>
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Profile
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Delete Attempt Modal -->
<div class="modal fade" id="deleteAttemptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Test Attempt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this test attempt? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteAttemptBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Load subcategories based on category
    $('#filterCategory').change(function() {
        const categoryId = $(this).val();
        const selectedSubcategory = "{{ request('subcategory_id') }}";
        
        if (!categoryId) {
            $('#filterSubcategory').html('<option value="">All Subcategories</option>');
            return;
        }

        $.ajax({
            url: '{{ url("admin/test-series/get-subcategories") }}/' + categoryId,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">All Subcategories</option>';
                    response.subcategories.forEach(function(subcategory) {
                        let selected = (selectedSubcategory == subcategory.id) ? 'selected' : '';
                        options += `<option value="${subcategory.id}" ${selected}>${subcategory.name}</option>`;
                    });
                    $('#filterSubcategory').html(options);
                }
            }
        });
    });

    // Initialize subcategory filter if category is selected
    @if(request('category_id'))
        $('#filterCategory').trigger('change');
    @endif

    // Delete test attempt
    let deleteAttemptUrl = '';
    
    $(document).on('click', '.delete-attempt-btn', function() {
        const attemptId = $(this).data('id');
        const studentId = $(this).data('student-id');
        deleteAttemptUrl = '{{ url("admin/test-attempts") }}/' + attemptId;
        
        $('#deleteAttemptModal').modal('show');
    });

    $('#confirmDeleteAttemptBtn').click(function() {
        $.ajax({
            url: deleteAttemptUrl,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('#confirmDeleteAttemptBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Deleting...');
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteAttemptModal').modal('hide');
                    showToast('success', response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
            },
            error: function() {
                showToast('error', 'Failed to delete attempt');
                $('#confirmDeleteAttemptBtn').prop('disabled', false).html('Delete');
            }
        });
    });

    // Toast function
    function showToast(type, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        
        Toast.fire({
            icon: type,
            title: message
        });
    }
});
</script>
@endsection