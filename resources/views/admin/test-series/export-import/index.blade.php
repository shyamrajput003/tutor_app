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
                                <p class="text-muted mb-0">Manage questions import and export</p>
                            </div>
                            <div>
                                <a href="{{ route('admin.test-series.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Test Series
                                </a>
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
                                                <label for="category_id_export" class="form-label">Category *</label>
                                                <select class="form-select" id="category_id_export" name="category_id_export" required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="subcategory_id_export" class="form-label">Subcategory *</label>
                                                <select class="form-select" id="subcategory_id_export" name="subcategory_id_export" required>
                                                    <option value="">Select Subcategory</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="test_series_id" class="form-label">Select Test Series *</label>
                                                <select class="form-select" id="test_series_id" name="test_series_id" required>
                                                    <option value="">Select Test Series</option>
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
                                                                <small class="text-muted">Download with only 5 Example columns</small>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Export Format *</label>
                                                <div class="row">
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input format-type" type="radio" 
                                                                   name="format" id="formatExcel" value="xlsx" checked>
                                                            <label class="form-check-label" for="formatExcel">
                                                                <i class="fas fa-file-excel text-success"></i> Excel (.xlsx)
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input format-type" type="radio" 
                                                                   name="format" id="formatCsv" value="csv">
                                                            <label class="form-check-label" for="formatCsv">
                                                                <i class="fas fa-file-csv text-primary"></i> CSV (.csv)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Question Type Filter</label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="includeMcq" name="include_mcq" value="1" checked>
                                                    <label class="form-check-label" for="includeMcq">
                                                        <span class="badge bg-purple">MCQ Questions</span>
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="includeDescriptive" name="include_descriptive" value="1" checked>
                                                    <label class="form-check-label" for="includeDescriptive">
                                                        <span class="badge bg-teal">Descriptive Questions</span>
                                                    </label>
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
                                                <label for="category_id_import" class="form-label">Category *</label>
                                                <select class="form-select" id="category_id_import" name="category_id_import" required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="subcategory_id_import" class="form-label">Subcategory *</label>
                                                <select class="form-select" id="subcategory_id_import" name="subcategory_id_import" required>
                                                    <option value="">Select Subcategory</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="import_test_series_id" class="form-label">Select Test Series *</label>
                                                <select class="form-select" id="import_test_series_id" name="test_series_id" required>
                                                    <option value="">Select Test Series</option>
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
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="notifyCompletion" name="notify_completion" value="1" checked>
                                                    <label class="form-check-label" for="notifyCompletion">
                                                        Email notification on completion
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

                        <!-- Progress Section -->
                        <div class="card border-secondary mt-4" id="progressSection" style="display: none;">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-tasks me-2"></i> Import Progress
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="progress mb-3">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                         role="progressbar" style="width: 0%" id="importProgressBar">
                                        0%
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="mb-1">Total Rows</h6>
                                                <h4 class="mb-0" id="totalRows">0</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="mb-1">Processed</h6>
                                                <h4 class="mb-0 text-success" id="processedRows">0</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="mb-1">Errors</h6>
                                                <h4 class="mb-0 text-danger" id="errorRows">0</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3" id="errorList"></div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-file-excel"></i> Download Excel Template
                                </h5>
                            </div>
                            <div class="card-body">
                                <p>Download the Excel template with proper format for importing questions:</p>
                                
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> Template Features:</h6>
                                    <ul class="mb-0">
                                        <li>Correct column structure as per your requirements</li>
                                        <li>5 example rows (3 MCQ + 2 Descriptive)</li>
                                        <li>Data validation dropdowns</li>
                                        <li>Color coding for different question types</li>
                                        <li>Instructions sheet with guidelines</li>
                                    </ul>
                                </div>
                                
                                <a href="{{ route('admin.export-import.download-excel-template') }}" 
                                class="btn btn-success btn-sm">
                                    <i class="fas fa-download"></i> Download Excel Template
                                </a>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-history me-2"></i> Recent Import/Export Activities
                                </h5>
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
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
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
.bg-purple {
    background-color: #6f42c1 !important;
}
.bg-teal {
    background-color: #20c997 !important;
}
.progress-bar {
    transition: width 0.3s ease;
}
.import-error {
    font-size: 12px;
    padding: 5px;
    margin-bottom: 5px;
}
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
        // Initialize Select2
        $('.select2').select2({
            placeholder: 'Select Test Series',
            allowClear: true
        });

        // Prepare data for cascading selects (ensure plain arrays)
        const categories = @json(isset($categories) ? $categories->toArray() : []);
        const subcategories = @json(isset($subcategories) ? $subcategories->toArray() : []);
        const testSeriesList = @json(isset($testSeriesList) ? $testSeriesList->toArray() : []);

        function populateSubcategories(selectEl, categoryId) {
            $(selectEl).empty().append('<option value="">Select Subcategory</option>');
            const filtered = subcategories.filter(s => s.category_id == categoryId);
            filtered.forEach(s => {
                $(selectEl).append(`<option value="${s.id}">${s.name}</option>`);
            });
        }

        function populateTestSeries(selectEl, subcategoryId) {
            $(selectEl).empty().append('<option value="">Select Test Series</option>');
            const filtered = testSeriesList.filter(ts => ts.subcategory_id == subcategoryId);
            filtered.forEach(ts => {
                const cat = ts.category ? ts.category.name : 'N/A';
                const sub = ts.subcategory ? ts.subcategory.name : 'N/A';
                $(selectEl).append(`<option value="${ts.id}">${ts.title} — ${cat} / ${sub} (ID: ${ts.id})</option>`);
            });
        }

        // Export cascading handlers
        $('#category_id_export').change(function() {
            const catId = $(this).val();
            if (catId) {
                populateSubcategories('#subcategory_id_export', catId);
            } else {
                $('#subcategory_id_export').empty().append('<option value="">Select Subcategory</option>');
                $('#test_series_id').empty().append('<option value="">Select Test Series</option>');
            }
        });

        $('#subcategory_id_export').change(function() {
            const subId = $(this).val();
            if (subId) {
                populateTestSeries('#test_series_id', subId);
            } else {
                $('#test_series_id').empty().append('<option value="">Select Test Series</option>');
            }
        });

        // Import cascading handlers
        $('#category_id_import').change(function() {
            const catId = $(this).val();
            if (catId) {
                populateSubcategories('#subcategory_id_import', catId);
            } else {
                $('#subcategory_id_import').empty().append('<option value="">Select Subcategory</option>');
                $('#import_test_series_id').empty().append('<option value="">Select Test Series</option>');
            }
        });

        $('#subcategory_id_import').change(function() {
            const subId = $(this).val();
            if (subId) {
                populateTestSeries('#import_test_series_id', subId);
            } else {
                $('#import_test_series_id').empty().append('<option value="">Select Test Series</option>');
            }
        });

        // Export form submission
        $('#exportForm').submit(function(e) {
            e.preventDefault();
            
            const testSeriesId = $('#test_series_id').val();
            if (!testSeriesId) {
                showToast('error', 'Error!', 'Please select a test series.');
                return;
            }

            const exportType = $('input[name="export_type"]:checked').val();
            const format = $('input[name="format"]:checked').val();
            
            // Show loading using toast
            showToast('info', 'Preparing Export...', 'Please wait while we prepare your download file.', 30000);
            
            // Submit form
            this.submit();
        });

        // Import form submission with progress tracking
        $('#importForm').submit(function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const testSeriesId = $('#import_test_series_id').val();
            const importFile = $('#importFile')[0].files[0];
            
            // Validation
            if (!testSeriesId) {
                showToast('error', 'Error!', 'Please select a test series.');
                return;
            }
            
            if (!importFile) {
                showToast('error', 'Error!', 'Please select a file to import.');
                return;
            }

            // Check file size (10MB limit)
            if (importFile.size > 10 * 1024 * 1024) {
                showToast('error', 'Error!', 'File size must be less than 10MB.');
                return;
            }

            // Custom confirmation dialog
            const confirmationHtml = `
                <div class="text-start">
                    <p><strong>File:</strong> ${importFile.name}</p>
                    <p><strong>Size:</strong> ${(importFile.size / 1024 / 1024).toFixed(2)} MB</p>
                    <p><strong>Mode:</strong> ${$('input[name="import_mode"]:checked').val() === 'new' ? 'Add New' : 'Replace All'}</p>
                    <div class="alert alert-warning mt-2 p-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ${$('input[name="import_mode"]:checked').val() === 'replace' ? 
                        'This will delete all existing questions!' : 
                        'New questions will be added.'}
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <button id="cancelImport" class="btn btn-secondary">Cancel</button>
                        <button id="confirmImport" class="btn btn-primary">Start Import</button>
                    </div>
                </div>
            `;
            
            // Show custom modal for confirmation
            showToast('warning', 'Confirm Import', confirmationHtml, 30000);
            
            // Add event listeners to the buttons in the toast
            setTimeout(() => {
                const toastElement = document.querySelector('.toast:last-child');
                if (toastElement) {
                    $(toastElement).find('#confirmImport').click(function() {
                        startImport(formData);
                        $(toastElement).find('.btn-close').trigger('click');
                    });
                    
                    $(toastElement).find('#cancelImport').click(function() {
                        $(toastElement).find('.btn-close').trigger('click');
                    });
                }
            }, 100);
        });

        // Start import with progress tracking
        function startImport(formData) {
            // Show progress section
            $('#progressSection').show();
            $('#importProgressBar').css('width', '0%').text('0%');
            $('#totalRows').text('0');
            $('#processedRows').text('0');
            $('#errorRows').text('0');
            $('#errorList').empty();

            // Disable import button
            $('#importBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Importing...');

            // Show start message
            showToast('info', 'Import Started', 'Import process has started. Please wait...');

            // AJAX request with progress tracking
            $.ajax({
                url: '{{ route("admin.export-import.import") }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                xhr: function() {
                    const xhr = new window.XMLHttpRequest();
                    
                    // Progress tracking
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percentComplete = (e.loaded / e.total) * 100;
                            $('#importProgressBar').css('width', percentComplete + '%')
                                                .text(Math.round(percentComplete) + '%');
                        }
                    }, false);

                    // Download progress
                    xhr.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percentComplete = (e.loaded / e.total) * 100;
                            // You can add additional progress tracking here
                        }
                    }, false);

                    return xhr;
                },
                success: function(response) {
                    if (response.success) {
                        // Update progress bar to 100%
                        $('#importProgressBar').removeClass('progress-bar-animated')
                                            .css('width', '100%')
                                            .text('100%')
                                            .addClass('bg-success');
                        
                        // Update counters
                        const processedCount = response.data.success_rows || response.data.processed_rows || 0;
                        $('#totalRows').text(response.data.total_rows);
                        $('#processedRows').text(processedCount);
                        $('#errorRows').text(response.data.error_rows || 0);

                        // Show success message
                        let successMessage = `
                            <div class="text-start">
                                <p><strong>Total Rows:</strong> ${response.data.total_rows}</p>
                                <p><strong>Successfully Imported:</strong> ${processedCount}</p>
                                <p><strong>Errors:</strong> ${response.data.error_rows}</p>
                                ${response.data.error_rows > 0 ? 
                                '<p class="text-danger">Some rows failed to import. Check log for details.</p>' : 
                                '<p class="text-success">All rows imported successfully!</p>'}
                            </div>
                        `;
                        
                        showToast('success', 'Import Completed!', successMessage, 8000);

                        // Show errors if any
                        if (response.data.errors && response.data.errors.length > 0) {
                            let errorHtml = '<div class="mt-3"><h6>Import Errors:</h6><div class="list-group">';
                            response.data.errors.forEach(function(error, index) {
                                if (index < 5) { // Show only first 5 errors
                                    const msg = error.error || error.message || error.msg || '';
                                    errorHtml += `
                                        <div class="list-group-item list-group-item-danger p-2 mb-1">
                                            <strong>Row ${error.row}:</strong> ${msg}
                                        </div>
                                    `;
                                }
                            });
                            if (response.data.errors.length > 5) {
                                errorHtml += `<div class="list-group-item list-group-item-warning p-2">
                                    ... and ${response.data.errors.length - 5} more errors
                                </div>`;
                            }
                            errorHtml += '</div></div>';
                            $('#errorList').html(errorHtml);
                            
                            // Show error summary in toast
                            showToast('warning', 'Import Issues', 
                                `${response.data.error_rows} rows had errors. Check the error list below for details.`, 5000);
                        }

                        // Reload activities table after 3 seconds
                        setTimeout(() => {
                            loadActivities();
                        }, 3000);
                    } else {
                        showToast('error', 'Error!', response.message || 'Import failed. Please try again.');
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Import failed. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.status === 422) {
                        errorMessage = 'Validation error. Please check your file format.';
                    } else if (xhr.status === 413) {
                        errorMessage = 'File too large. Please use a smaller file.';
                    } else if (xhr.status === 404) {
                        errorMessage = 'Request URL not found.';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Server error. Please try again later.';
                    }
                    
                    showToast('error', 'Import Failed!', errorMessage);
                    $('#importProgressBar').addClass('bg-danger');
                },
                complete: function() {
                    // Re-enable import button
                    $('#importBtn').prop('disabled', false).html('<i class="fas fa-upload me-2"></i> Upload & Import Questions');
                    
                    // Hide progress section after 5 seconds if no errors
                    if ($('#errorRows').text() === '0') {
                        setTimeout(() => {
                            $('#progressSection').slideUp();
                        }, 5000);
                    }
                }
            });
        }

        // Download template button
        $('#downloadTemplateBtn').click(function() {
            const testSeriesId = $('#import_test_series_id').val();
            if (!testSeriesId) {
                showToast('error', 'Error!', 'Please select a test series first.');
                return;
            }

            // Custom template selection dialog
            const templateHtml = `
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
                    <div class="d-flex justify-content-between mt-3">
                        <button id="cancelTemplate" class="btn btn-secondary">Cancel</button>
                        <button id="downloadTemplate" class="btn btn-primary">Download</button>
                    </div>
                </div>
            `;
            
            showToast('info', 'Download Template', templateHtml, 30000);
            
            setTimeout(() => {
                const toastElement = document.querySelector('.toast:last-child');
                if (toastElement) {
                    $(toastElement).find('#downloadTemplate').click(function() {
                        const templateType = $(toastElement).find('input[name="template_type"]:checked').val();
                        if (!templateType) {
                            showToast('error', 'Error!', 'Please select a template type');
                            return;
                        }
                        downloadTemplate(testSeriesId, templateType);
                        $(toastElement).find('.btn-close').trigger('click');
                    });
                    
                    $(toastElement).find('#cancelTemplate').click(function() {
                        $(toastElement).find('.btn-close').trigger('click');
                    });
                }
            }, 100);
        });

        function downloadTemplate(testSeriesId, templateType) {
            const url = '{{ route("admin.export-import.download-template") }}' + 
                    `?test_series_id=${testSeriesId}&template_type=${templateType}`;
            
            // Show downloading message
            showToast('info', 'Downloading Template...', 'Please wait while we prepare your template.');

            // Trigger download
            const link = document.createElement('a');
            link.href = url;
            link.download = `Question_Template_${testSeriesId}_${templateType}.xlsx`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Show success message after download
            setTimeout(() => {
                showToast('success', 'Template Downloaded!', 'Template has been downloaded successfully.');
            }, 1000);
        }

        // View log button
        $(document).on('click', '.view-log-btn', function() {
            const activityId = $(this).data('id');
            
            showToast('info', 'Loading Log...', 'Please wait while we load the log file.');

            $.ajax({
                url: '{{ route("admin.export-import.view-log", ":id") }}'.replace(':id', activityId),
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        // Close loading toast
                        const toasts = document.querySelectorAll('.toast');
                        if (toasts.length > 0) {
                            const lastToast = toasts[toasts.length - 1];
                            $(lastToast).find('.btn-close').trigger('click');
                        }
                        
                        // Show log in a toast with scrollable content
                        const logHtml = `
                            <div class="log-content" style="max-height: 300px; overflow-y: auto; font-family: monospace; font-size: 12px;">
                                ${response.log.replace(/\n/g, '<br>')}
                            </div>
                            <div class="mt-2 text-end">
                                <button class="btn btn-sm btn-secondary" onclick="this.closest('.toast').querySelector('.btn-close').click()">
                                    Close
                                </button>
                            </div>
                        `;
                        showToast('info', 'Import/Export Log', logHtml, 15000);
                    } else {
                        showToast('error', 'Error!', response.message || 'Failed to load log.');
                    }
                },
                error: function(xhr) {
                    showToast('error', 'Error!', 'Failed to load log. Please try again.');
                }
            });
        });

        // Load activities
        function loadActivities() {
            $.ajax({
                url: '{{ route("admin.export-import.activities") }}',
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        let html = '';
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
                        $('#activitiesTable tbody').html(html);
                    }
                },
                error: function() {
                    showToast('error', 'Error!', 'Failed to load activities.');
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
                
                // Show file selected message
                showToast('success', 'File Selected', `${fileName} (${fileSize} MB) selected for import.`);
            }
        });

        // Export type change
        $('.export-type').change(function() {
            const exportType = $(this).val();
            if (exportType === 'without_data') {
                $('#limit').prop('disabled', true);
                $('input[name="include_mcq"], input[name="include_descriptive"]').prop('disabled', true);
                showToast('info', 'Export Type Changed', 'Template export selected. Only headers will be exported.');
            } else {
                $('#limit').prop('disabled', false);
                $('input[name="include_mcq"], input[name="include_descriptive"]').prop('disabled', false);
                showToast('info', 'Export Type Changed', 'Data export selected. Questions will be included.');
            }
        });

        // Format type change
        $('.format-type').change(function() {
            const format = $(this).val();
            const exportBtn = $('#exportBtn');
            
            if (format === 'csv') {
                exportBtn.html('<i class="fas fa-file-csv me-2"></i> Download CSV');
                showToast('info', 'Format Changed', 'CSV format selected for export.');
            } else {
                exportBtn.html('<i class="fas fa-file-excel me-2"></i> Download Excel');
                showToast('info', 'Format Changed', 'Excel format selected for export.');
            }
        });

        // Initial load activities
        loadActivities();
    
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