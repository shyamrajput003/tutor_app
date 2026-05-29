@extends('teacher.layouts.app')

@section('title', 'Manage Questions - ' . $testSeries->title)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Manage Questions</h4>
                                <p class="text-muted mb-0">
                                    Test Series: <strong>{{ $testSeries->title }}</strong> | 
                                    Category: {{ $testSeries->category->name }}
                                    @if($testSeries->subcategory)
                                        > {{ $testSeries->subcategory->name }}
                                    @endif
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('teacher.test-series.index') }}" class="btn btn-secondary btn-sm me-2">
                                    <i class="fas fa-arrow-left me-1"></i> Back to List
                                </a>
                                <a href="{{ route('teacher.test-series.questions.create', $testSeries->id) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus me-1"></i> Add Questions
                                </a>
                            </div>
                        </div>

                        <!-- Question Stats -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded p-3 me-3">
                                                <i class="fas fa-question-circle text-white fa-lg"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $testSeries->questions()->count() }}</h5>
                                                <small class="text-muted">Total Questions</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-warning">
                                    <div class="card-body py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded p-3 me-3">
                                                <i class="fas fa-list-ol text-white fa-lg"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $testSeries->questions()->mcq()->count() }}</h5>
                                                <small class="text-muted">MCQ Questions</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info">
                                    <div class="card-body py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded p-3 me-3">
                                                <i class="fas fa-edit text-white fa-lg"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $testSeries->questions()->descriptive()->count() }}</h5>
                                                <small class="text-muted">Descriptive Questions</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded p-3 me-3">
                                                <i class="fas fa-star text-white fa-lg"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $testSeries->total_marks }}</h5>
                                                <small class="text-muted">Total Marks</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Question Type Filter -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary active filter-btn" data-type="all">
                                        All Questions ({{ $testSeries->questions()->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-warning filter-btn" data-type="mcq">
                                        MCQ ({{ $testSeries->questions()->mcq()->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-info filter-btn" data-type="descriptive">
                                        Descriptive ({{ $testSeries->questions()->descriptive()->count() }})
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Questions Table -->
                        <div class="table-responsive">
                            <table class="table table-hover" id="questionsTable">
                                <thead>
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Question</th>
                                        <th>Type</th>
                                        <th>Marks</th>
                                        <th>Details</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($questions as $question)
                                        <tr class="question-row" data-type="{{ $question->question_type }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="question-text">
                                                    {!! Str::limit($question->question, 100) !!}
                                                </div>
                                                @if($question->explanation)
                                                    <small class="text-muted d-block mt-1">
                                                        <strong>Explanation:</strong> {{ Str::limit($question->explanation, 50) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($question->question_type === 'mcq')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-list-ol me-1"></i> MCQ
                                                    </span>
                                                @else
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-edit me-1"></i> Descriptive
                                                    </span>
                                                    @if($question->answer_format)
                                                        <small class="d-block text-muted">
                                                            Format: {{ $question->answer_format_text }}
                                                        </small>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $question->marks }} marks</span>
                                            </td>
                                            <td>
                                                @if($question->question_type === 'mcq')
                                                    <div class="options-list">
                                                        @foreach($question->options as $option)
                                                            <div class="option-item {{ $option->is_correct ? 'text-success fw-bold' : '' }}">
                                                                <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                                                {{ Str::limit($option->option_text, 30) }}
                                                                @if($option->is_correct)
                                                                    <i class="fas fa-check-circle text-success ms-1"></i>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="descriptive-details">
                                                        @if($question->answer)
                                                            <small class="text-muted">
                                                                <strong>Answer:</strong> {{ Str::limit($question->answer, 50) }}
                                                            </small>
                                                        @endif
                                                        @if($question->word_limit)
                                                            <small class="d-block text-muted">
                                                                <strong>Word Limit:</strong> {{ $question->word_limit }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $question->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $question->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <!-- View Button -->
                                                    <button type="button" class="btn btn-info view-question-btn" 
                                                            data-id="{{ $question->id }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    
                                                    <!-- Edit Button -->
                                                    <a href="{{ route('teacher.test-series.questions.edit', ['testSeries' => $testSeries->id, 'question' => $question->id]) }}" 
                                                       class="btn btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <!-- Toggle Status -->
                                                    <button type="button" class="btn {{ $question->status ? 'btn-warning' : 'btn-success' }} toggle-status-btn"
                                                            data-id="{{ $question->id }}" data-status="{{ $question->status }}">
                                                        <i class="fas {{ $question->status ? 'fa-ban' : 'fa-check' }}"></i>
                                                    </button>
                                                    
                                                    <!-- Delete Button -->
                                                    <button type="button" class="btn btn-danger delete-question-btn" 
                                                            data-id="{{ $question->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($questions->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-question-circle fa-4x text-muted mb-3"></i>
                                <h5>No questions found</h5>
                                <p class="text-muted mb-4">Add questions to this test series.</p>
                                <a href="{{ route('teacher.test-series.questions.create', $testSeries->id) }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i> Add Questions
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- View Question Modal -->
<div class="modal fade" id="viewQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Question Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="questionDetails">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $(document).ready(function() {
        // Filter questions by type
        $('.filter-btn').click(function() {
            const type = $(this).data('type');
            
            // Update active button
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
            
            // Show/hide rows
            if (type === 'all') {
                $('.question-row').show();
            } else {
                $('.question-row').hide();
                $(`.question-row[data-type="${type}"]`).show();
            }
        });

        // View question details
        $(document).on('click', '.view-question-btn', function() {
            const questionId = $(this).data('id');
            
            $.ajax({
                url: '{{ route("teacher.test-series.questions.view", ["testSeries" => $testSeries->id, "question" => ":questionId"]) }}'.replace(':questionId', questionId),
                type: 'GET',
                beforeSend: function() {
                    $('#questionDetails').html(`
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading question details...</p>
                        </div>
                    `);
                },
                success: function(response) {
                    $('#questionDetails').html(response.html);
                    $('#viewQuestionModal').modal('show');
                },
                error: function() {
                    Swal.fire('Error', 'Failed to load question details', 'error');
                }
            });
        });

        // Toggle question status
        $(document).on('click', '.toggle-status-btn', function() {
            const questionId = $(this).data('id');
            const currentStatus = $(this).data('status');
            const newStatus = !currentStatus;
            
            Swal.fire({
                title: 'Change Status?',
                text: `Are you sure you want to ${newStatus ? 'activate' : 'deactivate'} this question?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("teacher.test-series.questions.toggle-status", ["testSeries" => $testSeries->id, "question" => ":questionId"]) }}'.replace(':questionId', questionId),
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                // Update button appearance
                                const $btn = $(`button[data-id="${questionId}"]`);
                                $btn.data('status', newStatus);
                                $btn.removeClass(newStatus ? 'btn-success' : 'btn-warning')
                                    .addClass(newStatus ? 'btn-warning' : 'btn-success');
                                $btn.find('i').removeClass(newStatus ? 'fa-check' : 'fa-ban')
                                    .addClass(newStatus ? 'fa-ban' : 'fa-check');
                                
                                // Update status badge
                                const $statusBadge = $btn.closest('tr').find('.badge');
                                $statusBadge.removeClass(newStatus ? 'badge-danger' : 'badge-success')
                                        .addClass(newStatus ? 'badge-success' : 'badge-danger')
                                        .text(newStatus ? 'Active' : 'Inactive');
                                
                                Swal.fire('Success!', response.message, 'success');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Failed to update status', 'error');
                        }
                    });
                }
            });
        });

        // Delete question
        $(document).on('click', '.delete-question-btn', function() {
            const questionId = $(this).data('id');
            
            Swal.fire({
                title: 'Delete Question?',
                text: 'Are you sure you want to delete this question? This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("teacher.test-series.questions.delete", ["testSeries" => $testSeries->id, "question" => ":questionId"]) }}'.replace(':questionId', questionId),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                    timer: 1500
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Failed to delete question', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
@endsection