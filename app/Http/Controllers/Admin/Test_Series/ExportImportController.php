<?php

namespace App\Http\Controllers\Admin\Test_Series;

use App\Http\Controllers\Controller;
use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestQuestion;
use App\Models\Admin\Test_Series\TestSubcategory;
use App\Models\Admin\Test_Series\ExportImportActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\QuestionsExport;
use App\Exports\QuestionsTemplateExport;
use App\Imports\QuestionsImport;
use Carbon\Carbon;

class ExportImportController extends Controller
{
    // Main Import/Export Page
    public function index()
    {
        // Ensure Draupad category and subcategory exist (created once)
        $category = TestCategory::firstOrCreate(
            ['slug' => 'draupad'],
            ['name' => 'Draupad', 'status' => true]
        );

        TestSubcategory::firstOrCreate(
            ['slug' => 'draupad', 'category_id' => $category->id],
            ['name' => 'Draupad', 'status' => true]
        );

        $testSeriesList = TestSeries::with(['category','subcategory'])->withCount('questions')
            ->orderBy('title')
            ->get();

        $categories = categories_for_type(TestCategory::TYPE_TEST_SERIES);
        $subcategories = TestSubcategory::active()->orderBy('name')->get();

        $activities = ExportImportActivity::with(['testSeries', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return view('admin.test-series.export-import.index', compact('testSeriesList', 'activities', 'categories', 'subcategories'));
    }

    // Export from main page
    public function exportTemplate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_series_id' => 'required|exists:test_series,id',
            'export_type' => 'required|in:with_data,without_data',
            'format' => 'required|in:xlsx,csv,pdf',
            'limit' => 'nullable|integer|min:1|max:1000',
            'include_mcq' => 'nullable|boolean',
            'include_descriptive' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $testSeries = TestSeries::findOrFail($request->test_series_id);
        $exportType = $request->export_type;
        $format = $request->format;
        $limit = $request->limit ?? 10;
        $includeMcq = $request->boolean('include_mcq', true);
        $includeDescriptive = $request->boolean('include_descriptive', true);

        // Log export activity
        $activity = ExportImportActivity::create([
            'user_id' => Auth::id(),
            'test_series_id' => $testSeries->id,
            'activity_type' => 'export',
            'file_name' => "questions_export_{$testSeries->id}_{$exportType}_{$format}",
            'status' => 'processing',
            'records_processed' => 0,
            'metadata' => [
                'export_type' => $exportType,
                'format' => $format,
                'limit' => $limit,
                'include_mcq' => $includeMcq,
                'include_descriptive' => $includeDescriptive,
                'filters' => $request->all()
            ]
        ]);

        try {
            if ($exportType === 'with_data') {
                $export = new QuestionsExport($testSeries->id, $limit, $includeMcq, $includeDescriptive);
            } else {
                $export = 'questions_import_template_' . date('Y_m_d_His') . '.xlsx';
                return Excel::download(new QuestionsTemplateExport(), $export);
            }

            $fileName = "questions_export_{$testSeries->id}_" . Carbon::now()->format('Y_m_d_His') . ".{$format}";

            // Log success
            $activity->update([
                'status' => 'completed',
                'file_path' => $fileName,
                'records_processed' => $export->getRowCount(),
                'has_file' => true
            ]);

            if ($format === 'csv') {
                return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::CSV);
            } elseif ($format === 'pdf') {
                return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::MPDF);
            } else {
                return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::XLSX);
            }

        } catch (\Exception $e) {
            $activity->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'log_file' => $this->createLogFile($e)
            ]);

            return redirect()->back()
                ->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function importQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_series_id' => 'required|exists:test_series,id',
            'import_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'import_mode' => 'required|in:new,replace',
            'validate_data' => 'nullable|boolean',
            'skip_errors' => 'nullable|boolean',
            'notify_completion' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $testSeries = TestSeries::findOrFail($request->test_series_id);
        $importMode = $request->import_mode;
        $validateData = $request->boolean('validate_data', true);
        $skipErrors = $request->boolean('skip_errors', false);

        $activity = ExportImportActivity::create([
            'user_id' => Auth::id(),
            'test_series_id' => $testSeries->id,
            'activity_type' => 'import',
            'file_name' => $request->file('import_file')->getClientOriginalName(),
            'status' => 'processing',
            'records_processed' => 0,
            'metadata' => [
                'import_mode' => $importMode,
                'validate_data' => $validateData,
                'skip_errors' => $skipErrors,
                'file_size' => $request->file('import_file')->getSize(),
                'test_series_title' => $testSeries->title
            ]
        ]);

        DB::beginTransaction();
        try {
            if ($importMode === 'replace') {
                $deletedCount = $testSeries->questions()->delete();
                $activity->metadata = array_merge($activity->metadata, [
                    'deleted_questions' => $deletedCount
                ]);
            }

            $import = new QuestionsImport(
                $testSeries->id,
                $importMode,
                $validateData,
                $skipErrors,
                $activity->id
            );

            Excel::import($import, $request->file('import_file'));

            $results = $import->getResults();
            
            $activity->update([
                'status' => 'completed',
                'records_processed' => $results['success_rows'],
                'error_count' => $results['error_rows'],
                'metadata' => array_merge($activity->metadata, [
                    'total_rows' => $results['total_rows'],
                    'success_rows' => $results['success_rows'],
                    'error_rows' => $results['error_rows'],
                    'import_results' => $results
                ])
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully!',
                'data' => [
                    'total_rows' => $results['total_rows'],
                    'success_rows' => $results['success_rows'],
                    'error_rows' => $results['error_rows'],
                    'errors' => $results['errors'],
                    'activity_id' => $activity->id
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            $activity->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'log_file' => $this->createLogFile($e)
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage(),
                'error_details' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function downloadTemplate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_series_id' => 'required|exists:test_series,id',
            'template_type' => 'required|in:with_data,without_data'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $testSeries = TestSeries::findOrFail($request->test_series_id);
        $templateType = $request->template_type;
        
        $fileName = "question_template_{$testSeries->id}_{$templateType}_" . Carbon::now()->format('Y_m_d_His') . ".xlsx";

        if ($templateType === 'with_data') {
            $export = new QuestionsExport($testSeries->id, 10, true, true);
        } else {
            $export = new QuestionsTemplateExport();
        }

        return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::XLSX);
    }

    public function downloadExcelTemplate()
    {
        $fileName = 'questions_import_template_' . date('Y_m_d_His') . '.xlsx';
        
        return Excel::download(new QuestionsTemplateExport(), $fileName);
    }

    // ===========================================
    // Methods for specific test series (from questions page)
    // ===========================================

    // Export for specific test series
    public function exportForTestSeries(Request $request, TestSeries $testSeries)
    {
        $exportType = $request->get('type', 'with_data');
        $format = $request->get('format', 'excel');
        $limit = $request->get('limit', 10);

        if ($exportType === 'with_data') {
            $export = new QuestionsExport($testSeries->id, $limit, true, true);
        } else {
            $export = new QuestionsTemplateExport();
        }

        $fileName = "questions_export_{$testSeries->id}_" . Carbon::now()->format('Y_m_d_His') . ".{$format}";

        // Log activity
        ExportImportActivity::create([
            'user_id' => Auth::id(),
            'test_series_id' => $testSeries->id,
            'activity_type' => 'export',
            'activity_subtype' => $exportType,
            'file_name' => $fileName,
            'status' => 'completed',
            'records_processed' => $export->getRowCount(),
            'has_file' => true,
            'metadata' => [
                'test_series' => $testSeries->title,
                'export_type' => $exportType,
                'format' => $format,
                'limit' => $limit
            ]
        ]);

        if ($format === 'csv') {
            return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::CSV);
        } elseif ($format === 'pdf') {
            return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::MPDF);
        } else {
            return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::XLSX);
        }
    }

    // Import for specific test series
    public function importForTestSeries(Request $request, TestSeries $testSeries)
    {
        $validator = Validator::make($request->all(), [
            'import_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'import_mode' => 'required|in:new,replace',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $importMode = $request->import_mode;

        // Log import activity
        $activity = ExportImportActivity::create([
            'user_id' => Auth::id(),
            'test_series_id' => $testSeries->id,
            'activity_type' => 'import',
            'file_name' => $request->file('import_file')->getClientOriginalName(),
            'status' => 'processing',
            'metadata' => [
                'import_mode' => $importMode,
                'test_series' => $testSeries->title
            ]
        ]);

        DB::beginTransaction();
        try {
            // Delete existing questions if replace mode
            if ($importMode === 'replace') {
                $testSeries->questions()->delete();
            }

            // Import questions
            $import = new QuestionsImport(
                $testSeries->id,
                $importMode,
                true, // validate_data
                false, // skip_errors
                $activity->id
            );

            Excel::import($import, $request->file('import_file'));

            // Get import results
            $results = $import->getResults();
            $successRows = $results['processed'] - $results['errors'];

            // Update activity
            $activity->update([
                'status' => 'completed',
                'records_processed' => $successRows,
                'error_count' => $results['errors'],
                'metadata' => array_merge($activity->metadata, [
                    'success_rows' => $successRows,
                    'error_rows' => $results['errors']
                ])
            ]);

            DB::commit();

            return redirect()->route('admin.test-series.questions.index', $testSeries->id)
                ->with('success', "Successfully imported {$successRows} questions!");

        } catch (\Exception $e) {
            DB::rollBack();
            
            $activity->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Import failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Download template for specific test series
    public function downloadTemplateForTestSeries(Request $request, TestSeries $testSeries)
    {
        $templateType = $request->get('type', 'with_data');
        
        $fileName = "question_template_{$testSeries->id}_{$templateType}_" . Carbon::now()->format('Y_m_d_His') . ".xlsx";

        if ($templateType === 'with_data') {
            $export = new QuestionsExport($testSeries->id, 10, true, true);
        } else {
            $export = new QuestionsTemplateExport();
        }

        // Log template download
        ExportImportActivity::create([
            'user_id' => Auth::id(),
            'test_series_id' => $testSeries->id,
            'activity_type' => 'export',
            'activity_subtype' => 'template',
            'file_name' => $fileName,
            'status' => 'completed',
            'records_processed' => 0,
            'metadata' => [
                'template_type' => $templateType,
                'test_series' => $testSeries->title
            ]
        ]);

        return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::XLSX);
    }

    // ===========================================
    // Helper Methods
    // ===========================================

    public function viewLog($id)
    {
        $activity = ExportImportActivity::findOrFail($id);
        
        if (!$activity->log_file || !Storage::exists($activity->log_file)) {
            return response()->json([
                'success' => false,
                'message' => 'Log file not found'
            ], 404);
        }

        $logContent = Storage::get($activity->log_file);

        return response()->json([
            'success' => true,
            'log' => $logContent
        ]);
    }

    public function downloadFile($id)
    {
        $activity = ExportImportActivity::findOrFail($id);
        
        if (!$activity->file_path || !Storage::exists($activity->file_path)) {
            abort(404, 'File not found');
        }

        return Storage::download($activity->file_path);
    }

    public function getActivities()
    {
        $activities = ExportImportActivity::with(['testSeries', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get()
            ->map(function($activity) {
                return [
                    'id' => $activity->id,
                    'created_at' => $activity->created_at->format('d M Y h:i A'),
                    'activity_type' => $activity->activity_type,
                    'test_series_title' => $activity->testSeries->title ?? 'N/A',
                    'status' => $activity->status,
                    'records_processed' => $activity->records_processed,
                    'user_name' => $activity->user->name ?? 'System',
                    'has_file' => $activity->has_file,
                    'log_file' => $activity->log_file,
                    'download_url' => route('admin.export-import.download', $activity->id)
                ];
            });

        return response()->json([
            'success' => true,
            'activities' => $activities
        ]);
    }

    public function getImportProgress($activityId)
    {
        $activity = ExportImportActivity::findOrFail($activityId);
        
        return response()->json([
            'success' => true,
            'progress' => [
                'total_rows' => $activity->metadata['total_rows'] ?? 0,
                'processed_rows' => $activity->metadata['processed_rows'] ?? 0,
                'error_rows' => $activity->metadata['error_rows'] ?? 0,
                'status' => $activity->status,
                'percentage' => $activity->status === 'completed' ? 100 : 
                                ($activity->metadata['total_rows'] > 0 ? 
                                 round(($activity->metadata['processed_rows'] ?? 0) / $activity->metadata['total_rows'] * 100) : 0)
            ]
        ]);
    }

    private function createLogFile($data)
    {
        try {
            $logContent = is_string($data) ? $data : json_encode($data, JSON_PRETTY_PRINT);
            $fileName = 'logs/export_import/' . date('Y_m_d_His') . '_' . uniqid() . '.log';
            
            Storage::put($fileName, $logContent);
            return $fileName;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function questionsImportExport()
    {
        $testSeriesList = TestSeries::withCount('questions')
            ->orderBy('title')
            ->get();

        $activities = ExportImportActivity::with(['testSeries', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.test-series.export-import.questions-import-export', compact('testSeriesList', 'activities'));
    }

}