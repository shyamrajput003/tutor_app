@extends('admin.layouts.app')

@section('title', 'Import/Export Questions')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">Import & Export Questions</h4>
                                <p class="text-muted mb-0">Separate page for managing question imports and exports</p>
                            </div>
                            <div>
                                <a href="{{ route('admin.test-series.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Test Series
                                </a>
                                <a href="{{ route('admin.export-import.index') }}" class="btn btn-info btn-sm ms-2">
                                    <i class="fas fa-exchange-alt me-1"></i> Advanced Panel
                                </a>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="alert alert-info mb-4">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle fa-2x"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="alert-heading">About This Page</h5>
                                    <p class="mb-1">This is a separate page for importing and exporting questions. You can:</p>
                                    <ul class="mb-0">
                                        <li>Export questions with sample data or blank templates</li>
                                        <li>Import questions from Excel/CSV files</li>
                                        <li>Download templates in different formats</li>
                                        <li>Track all import/export activities</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Left Column - Export Section -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">
                                            <i class="fas fa-download me-2"></i> Export Questions
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="exportForm" action="{{ route('admin.export-import.export') }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="test_series_id" class="form-label">Select Test Series *</label>
                                                <select class="form-select select2" id="test_series_id" name="test_series_id" required>
                                                    <option value="">Select Test Series</option>
                                                    @foreach($testSeriesList as $series)
                                                        <option value="{{ $series->id }}">
                                                            {{ $series->title }} — {{ $series->category->name ?? 'N/A' }} / {{ $series->subcategory->name ?? 'N/A' }}
                                                            (ID: {{ $series->id }}, Questions: {{ $series->questions_count }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Export Type *</label>
                                                <div class="row">
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input export-type" type="radio" 
                                                                   name="export_type" id="withData" value="with_data" checked>
                                                            <label class="form-check-label" for="withData">
                                                                <span class="badge bg-success">With Sample Data</span><br>
                                                                <small class="text-muted">Download with 10 sample questions</small>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input export-type" type="radio" 
                                                                   name="export_type" id="withoutData" value="without_data">
                                                            <label class="form-check-label" for="withoutData">
                                                                <span class="badge bg-info">Template Only</span><br>
                                                                <small class="text-muted">Download with only columns</small>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Export Format *</label>
                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input format-type" type="radio" 
                                                                   name="format" id="formatExcel" value="excel" checked>
                                                            <label class="form-check-label" for="formatExcel">
                                                                <i class="fas fa-file-excel text-success"></i> Excel (.xlsx)
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input format-type" type="radio" 
                                                                   name="format" id="formatCsv" value="csv">
                                                            <label class="form-check-label" for="formatCsv">
                                                                <i class="fas fa-file-csv text-primary"></i> CSV (.csv)
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input format-type" type="radio" 
                                                                   name="format" id="formatPdf" value="pdf">
                                                            <label class="form-check-label" for="formatPdf">
                                                                <i class="fas fa-file-pdf text-danger"></i> PDF (.pdf)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="limit" class="form-label">Number of Records</label>
                                                <input type="number" class="form-control" id="limit" name="limit" 
                                                       value="10" min="1" max="1000">
                                                <small class="text-muted">For "With Sample Data" only</small>
                                            </div>

                                            <button type="submit" class="btn btn-success w-100" id="exportBtn">
                                                <i class="fas fa-download me-2"></i> Download Export File
                                            </button>
                                        </form>
                                    </div>
                                    <div class="card-footer bg-light">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Exports will include all questions in proper Excel format
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column - Import Section -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-warning">
                                    <div class="card-header bg-warning text-dark">
                                        <h5 class="mb-0">
                                            <i class="fas fa-upload me-2"></i> Import Questions
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="importForm" action="{{ route('admin.export-import.import') }}" 
                                              method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="import_test_series_id" class="form-label">Select Test Series *</label>
                                                <select class="form-select select2" id="import_test_series_id" 
                                                        name="test_series_id" required>
                                                    <option value="">Select Test Series</option>
                                                    @foreach($testSeriesList as $series)
                                                        <option value="{{ $series->id }}">
                                                            {{ $series->title }} — {{ $series->category->name ?? 'N/A' }} / {{ $series->subcategory->name ?? 'N/A' }} (ID: {{ $series->id }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="importFile" class="form-label">Select File *</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="importFile" 
                                                           name="import_file" accept=".xlsx,.xls,.csv" required>
                                                    <button type="button" class="btn btn-outline-info" id="downloadTemplateBtn">
                                                        <i class="fas fa-download"></i> Template
                                                    </button>
                                                </div>
                                                <small class="text-muted">
                                                    Supported formats: .xlsx, .xls, .csv (Max: 10MB)
                                                </small>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Import Options</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="import_mode" 
                                                           id="importNew" value="new" checked>
                                                    <label class="form-check-label" for="importNew">
                                                        <span class="badge bg-success">Add New Questions</span><br>
                                                        <small class="text-muted">Add new questions only</small>
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="import_mode" 
                                                           id="importReplace" value="replace">
                                                    <label class="form-check-label" for="importReplace">
                                                        <span class="badge bg-danger">Replace All Questions</span><br>
                                                        <small class="text-muted">Delete existing and add new</small>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Additional Options</label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="validateData" name="validate_data" value="1" checked>
                                                    <label class="form-check-label" for="validateData">
                                                        Validate data before import
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="skipErrors" name="skip_errors" value="1">
                                                    <label class="form-check-label" for="skipErrors">
                                                        Skip rows with errors
                                                    </label>
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-warning w-100" id="importBtn">
                                                <i class="fas fa-upload me-2"></i> Upload & Import Questions
                                            </button>
                                        </form>

                                        <div class="mt-4">
                                            <div class="alert alert-info">
                                                <h6 class="alert-heading">
                                                    <i class="fas fa-lightbulb me-2"></i>Import Instructions
                                                </h6>
                                                <ul class="mb-0">
                                                    <li>Download template first to understand the format</li>
                                                    <li>Required columns are marked with *</li>
                                                    <li>For MCQ: Fill options and correct option number</li>
                                                    <li>For Descriptive: Fill answer and format</li>
                                                    <li>Keep same format for smooth import</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light">
                                        <small class="text-muted">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            Backup your data before replacing questions
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card border-secondary">
                                    <div class="card-header bg-secondary text-white">
                                        <h5 class="mb-0">
                                            <i class="fas fa-link me-2"></i> Quick Access
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <div class="card bg-light h-100">
                                                    <div class="card-body text-center">
                                                        <i class="fas fa-file-export fa-2x text-primary mb-3"></i>
                                                        <h6>Advanced Export</h6>
                                                        <p class="text-muted small">More export options and filters</p>
                                                        <a href="{{ route('admin.export-import.index') }}" class="btn btn-sm btn-primary">
                                                            Go to Advanced
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="card bg-light h-100">
                                                    <div class="card-body text-center">
                                                        <i class="fas fa-history fa-2x text-info mb-3"></i>
                                                        <h6>Activity History</h6>
                                                        <p class="text-muted small">View all import/export activities</p>
                                                        <button class="btn btn-sm btn-info" id="viewActivitiesBtn">
                                                            View Activities
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="card bg-light h-100">
                                                    <div class="card-body text-center">
                                                        <i class="fas fa-question-circle fa-2x text-success mb-3"></i>
                                                        <h6>Need Help?</h6>
                                                        <p class="text-muted small">View documentation and guides</p>
                                                        <button class="btn btn-sm btn-success" id="helpBtn">
                                                            Get Help
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="card mt-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-history me-2"></i> Recent Import/Export Activities
                                </h5>
                                <button class="btn btn-sm btn-outline-primary" id="refreshActivitiesBtn">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="activitiesTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Test Series</th>
                                                <th>Status</th>
                                                <th>Records</th>
                                                <th>User</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($activities as $activity)
                                                <tr>
                                                    <td>{{ $activity->created_at->format('d M Y h:i A') }}</td>
                                                    <td>
                                                        @if($activity->activity_type == 'export')
                                                            <span class="badge bg-success">Export</span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">Import</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $activity->testSeries->title ?? 'N/A' }}</td>
                                                    <td>
                                                        @if($activity->status == 'completed')
                                                            <span class="badge bg-success">Completed</span>
                                                        @elseif($activity->status == 'failed')
                                                            <span class="badge bg-danger">Failed</span>
                                                        @else
                                                            <span class="badge bg-info">Processing</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $activity->records_processed }}</td>
                                                    <td>{{ $activity->user->name ?? 'System' }}</td>
                                                    <td>
                                                        @if($activity->has_file)
                                                            <a href="{{ route('admin.export-import.download', $activity->id) }}" 
                                                               class="btn btn-sm btn-info" title="Download">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @endif
                                                        @if($activity->log_file)
                                                            <button class="btn btn-sm btn-secondary view-log-btn" 
                                                                    data-id="{{ $activity->id }}" title="View Log">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                @if($activities->isEmpty())
                                    <div class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5>No activities found</h5>
                                        <p class="text-muted">Start by importing or exporting questions</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Log Modal -->
<div class="modal fade" id="logModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import/Export Log Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <pre id="logContent" class="bg-light p-3" style="max-height: 400px; overflow-y: auto;"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Styles -->
<style>
.select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
}
.progress-bar {
    transition: width 0.3s ease;
}
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: 'Select Test Series',
        allowClear: true
    });

    // Export form submission
    $('#exportForm').submit(function(e) {
        e.preventDefault();
        
        const testSeriesId = $('#test_series_id').val();
        if (!testSeriesId) {
            Swal.fire('Error!', 'Please select a test series.', 'error');
            return;
        }

        const exportType = $('input[name="export_type"]:checked').val();
        const format = $('input[name="format"]:checked').val();
        
        // Show loading
        Swal.fire({
            title: 'Preparing Export...',
            html: 'Please wait while we prepare your download file.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Submit form
        this.submit();
    });

    // Import form submission
    $('#importForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const testSeriesId = $('#import_test_series_id').val();
        const importFile = $('#importFile')[0].files[0];
        
        // Validation
        if (!testSeriesId) {
            Swal.fire('Error!', 'Please select a test series.', 'error');
            return;
        }
        
        if (!importFile) {
            Swal.fire('Error!', 'Please select a file to import.', 'error');
            return;
        }

        // Check file size (10MB limit)
        if (importFile.size > 10 * 1024 * 1024) {
            Swal.fire('Error!', 'File size must be less than 10MB.', 'error');
            return;
        }

        const importMode = $('input[name="import_mode"]:checked').val();
        
        // Show confirmation
        Swal.fire({
            title: 'Confirm Import',
            html: `
                <div class="text-start">
                    <p><strong>Test Series:</strong> ${$('#import_test_series_id option:selected').text()}</p>
                    <p><strong>File:</strong> ${importFile.name}</p>
                    <p><strong>Size:</strong> ${(importFile.size / 1024 / 1024).toFixed(2)} MB</p>
                    <p><strong>Mode:</strong> ${importMode === 'new' ? 'Add New' : 'Replace All'}</p>
                    <div class="alert ${importMode === 'replace' ? 'alert-danger' : 'alert-warning'} mt-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        ${importMode === 'replace' ? 
                          'This will delete all existing questions!' : 
                          'New questions will be added.'}
                    </div>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Start Import',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Importing...',
                    html: 'Please wait while we import your questions.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Submit form
                $.ajax({
                    url: '{{ route("admin.export-import.import") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.close();
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Import Successful!',
                                html: `
                                    <div class="text-start">
                                        <p>Successfully imported <strong>${response.data.processed_rows}</strong> questions.</p>
                                        ${response.data.error_rows > 0 ? 
                                            `<p class="text-danger"><strong>Errors:</strong> ${response.data.error_rows} rows failed</p>` : 
                                            `<p class="text-success">All rows imported successfully!</p>`}
                                    </div>
                                `,
                                showConfirmButton: true
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Import failed', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        
                        let errorMessage = 'Import failed. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            errorMessage = 'Validation error. Please check your file format.';
                        }
                        
                        Swal.fire('Error!', errorMessage, 'error');
                    }
                });
            }
        });
    });

    // Download template button
    $('#downloadTemplateBtn').click(function() {
        const testSeriesId = $('#import_test_series_id').val();
        if (!testSeriesId) {
            Swal.fire('Error!', 'Please select a test series first.', 'error');
            return;
        }

        // Show template options
        Swal.fire({
            title: 'Download Template',
            html: `
                <div class="text-start">
                    <p>Select template type:</p>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="template_type" 
                               id="templateWithData" value="with_data" checked>
                        <label class="form-check-label" for="templateWithData">
                            <span class="badge bg-success">With Sample Data</span><br>
                            <small class="text-muted">Includes 10 sample questions</small>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="template_type" 
                               id="templateWithoutData" value="without_data">
                        <label class="form-check-label" for="templateWithoutData">
                            <span class="badge bg-info">Blank Template</span><br>
                            <small class="text-muted">Only column headers</small>
                        </label>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Download',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const templateType = $('input[name="template_type"]:checked').val();
                if (!templateType) {
                    Swal.showValidationMessage('Please select a template type');
                    return false;
                }
                return { templateType: templateType };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                downloadTemplate(testSeriesId, result.value.templateType);
            }
        });
    });

    function downloadTemplate(testSeriesId, templateType) {
        const url = '{{ route("admin.export-import.download-template") }}' + 
                   `?test_series_id=${testSeriesId}&template_type=${templateType}`;
        
        Swal.fire({
            title: 'Downloading Template...',
            html: 'Please wait while we prepare your template.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Trigger download
        const link = document.createElement('a');
        link.href = url;
        link.download = `Question_Template_${testSeriesId}_${templateType}.xlsx`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        setTimeout(() => {
            Swal.close();
        }, 1000);
    }

    // View log button
    $(document).on('click', '.view-log-btn', function() {
        const activityId = $(this).data('id');
        
        Swal.fire({
            title: 'Loading Log...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '{{ route("admin.export-import.view-log", ":id") }}'.replace(':id', activityId),
            type: 'GET',
            success: function(response) {
                Swal.close();
                if (response.success) {
                    $('#logContent').text(response.log);
                    $('#logModal').modal('show');
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to load log.', 'error');
            }
        });
    });

    // Refresh activities button
    $('#refreshActivitiesBtn').click(function() {
        loadActivities();
    });

    // View activities button
    $('#viewActivitiesBtn').click(function() {
        loadActivities();
        Swal.fire({
            title: 'Activities Loaded',
            text: 'Recent activities are shown in the table below.',
            icon: 'info',
            timer: 2000
        });
    });

    // Help button
    $('#helpBtn').click(function() {
        Swal.fire({
            title: 'Import/Export Help',
            html: `
                <div class="text-start">
                    <h6>Export Types:</h6>
                    <ul>
                        <li><strong>With Sample Data:</strong> Includes 10 sample questions</li>
                        <li><strong>Template Only:</strong> Only column headers for importing</li>
                    </ul>
                    
                    <h6>File Formats:</h6>
                    <ul>
                        <li><strong>Excel (.xlsx):</strong> Recommended for most users</li>
                        <li><strong>CSV (.csv):</strong> Simple text format</li>
                        <li><strong>PDF (.pdf):</strong> For printing or sharing</li>
                    </ul>
                    
                    <h6>Import Tips:</h6>
                    <ul>
                        <li>Always download template first</li>
                        <li>Don't modify column headers</li>
                        <li>Save as .xlsx or .csv format</li>
                        <li>Max file size: 10MB</li>
                    </ul>
                </div>
            `,
            width: 600,
            confirmButtonText: 'Got it!'
        });
    });

    // Load activities function
    function loadActivities() {
        $.ajax({
            url: '{{ route("admin.export-import.activities") }}',
            type: 'GET',
            beforeSend: function() {
                $('#activitiesTable tbody').html(`
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading activities...</p>
                        </td>
                    </tr>
                `);
            },
            success: function(response) {
                if (response.success) {
                    let html = '';
                    if (response.activities.length > 0) {
                        response.activities.forEach(function(activity) {
                            html += `
                                <tr>
                                    <td>${activity.created_at}</td>
                                    <td>
                                        ${activity.activity_type == 'export' ? 
                                          '<span class="badge bg-success">Export</span>' : 
                                          '<span class="badge bg-warning text-dark">Import</span>'}
                                    </td>
                                    <td>${activity.test_series_title || 'N/A'}</td>
                                    <td>
                                        ${activity.status == 'completed' ? 
                                          '<span class="badge bg-success">Completed</span>' : 
                                          activity.status == 'failed' ? 
                                          '<span class="badge bg-danger">Failed</span>' : 
                                          '<span class="badge bg-info">Processing</span>'}
                                    </td>
                                    <td>${activity.records_processed}</td>
                                    <td>${activity.user_name || 'System'}</td>
                                    <td>
                                        ${activity.has_file ? 
                                          `<a href="${activity.download_url}" class="btn btn-sm btn-info" title="Download">
                                            <i class="fas fa-download"></i>
                                           </a>` : ''}
                                        ${activity.log_file ? 
                                          `<button class="btn btn-sm btn-secondary view-log-btn" 
                                                   data-id="${activity.id}" title="View Log">
                                            <i class="fas fa-eye"></i>
                                           </button>` : ''}
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html = `
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                    <h5>No activities found</h5>
                                    <p class="text-muted">Start by importing or exporting questions</p>
                                </td>
                            </tr>
                        `;
                    }
                    $('#activitiesTable tbody').html(html);
                }
            },
            error: function() {
                $('#activitiesTable tbody').html(`
                    <tr>
                        <td colspan="7" class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                            <h5>Failed to load activities</h5>
                            <p>Please try again</p>
                        </td>
                    </tr>
                `);
            }
        });
    }

    // File input change
    $('#importFile').change(function() {
        const file = this.files[0];
        if (file) {
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            
            // Update UI with file info
            $(this).next('.custom-file-label').html(`
                ${fileName} <span class="badge bg-info">${fileSize} MB</span>
            `);
        }
    });

    // Export type change
    $('.export-type').change(function() {
        const exportType = $(this).val();
        if (exportType === 'without_data') {
            $('#limit').prop('disabled', true);
        } else {
            $('#limit').prop('disabled', false);
        }
    });

    // Format type change
    $('.format-type').change(function() {
        const format = $(this).val();
        const exportBtn = $('#exportBtn');
        
        if (format === 'pdf') {
            exportBtn.html('<i class="fas fa-file-pdf me-2"></i> Generate PDF Report');
        } else if (format === 'csv') {
            exportBtn.html('<i class="fas fa-file-csv me-2"></i> Download CSV');
        } else {
            exportBtn.html('<i class="fas fa-file-excel me-2"></i> Download Excel');
        }
    });
});
</script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--single {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    height: 38px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: 12px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
}
</style>
@endsection