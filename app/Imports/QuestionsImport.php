<?php

namespace App\Imports;

use App\Models\Admin\Test_Series\TestQuestion;
use App\Models\Admin\Test_Series\TestOption;
use App\Models\Admin\Test_Series\ExportImportActivity;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuestionsImport implements ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    private $testSeriesId;
    private $importMode;
    private $validateData;
    private $skipErrors;
    private $activityId;
    
    private $importErrors = [];
    private $processed = 0;
    private $successCount = 0;
    private $errorCount = 0;

    public function __construct($testSeriesId, $importMode = 'new', $validateData = true, $skipErrors = false, $activityId = null)
    {
        $this->testSeriesId = $testSeriesId;
        $this->importMode = $importMode;
        $this->validateData = $validateData;
        $this->skipErrors = $skipErrors;
        $this->activityId = $activityId;
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        
        try {
            foreach ($rows as $rowIndex => $row) {
                $this->processed++;
                
                try {
                    // Skip if row is empty
                    if (empty($row['question_type']) || empty($row['question_text'])) {
                        Log::info('Skipping empty row: ' . ($rowIndex + 2));
                        continue;
                    }

                    // Clean and validate data
                    $cleanedRow = $this->cleanRowData($row);
                    
                    // Validate row data
                    $validationErrors = $this->validateRowData($cleanedRow);
                    if (!empty($validationErrors)) {
                        throw new \Exception(implode(', ', $validationErrors));
                    }
                    
                    // Create question data
                    $questionData = $this->mapRowToQuestionData($cleanedRow);
                    
                    // Create question
                    $question = TestQuestion::create($questionData);
                    
                    // Create options if MCQ
                    if ($questionData['question_type'] === 'mcq') {
                        $this->createOptions($question->id, $cleanedRow);
                    }

                    $this->successCount++;
                    
                    // Update activity progress
                    $this->updateActivityProgress();

                } catch (\Exception $e) {
                    $this->errorCount++;
                    $this->importErrors[] = [
                        'row' => $rowIndex + 2,
                        'error' => $e->getMessage(),
                        'question' => $row['question_text'] ?? 'N/A'
                    ];

                    Log::error('Import error at row ' . ($rowIndex + 2) . ': ' . $e->getMessage());
                    
                    if (!$this->skipErrors) {
                        throw $e;
                    }
                    
                    continue;
                }
            }
            
            DB::commit();
            Log::info('Import completed successfully. Processed: ' . $this->processed . ', Success: ' . $this->successCount);

        } catch (\Exception $e) {
            DB::rollBack();
            
            $this->importErrors[] = [
                'row' => 'General',
                'error' => $e->getMessage(),
                'question' => 'Transaction failed'
            ];
            
            Log::error('Import transaction failed: ' . $e->getMessage());
            throw $e;
        }
    }

    private function cleanRowData($row)
    {
        $cleaned = [];
        
        // Clean all column values
        foreach ($row as $key => $value) {
            // Convert to string if it's numeric or boolean
            if (is_numeric($value) || is_bool($value)) {
                $value = (string)$value;
            }
            
            // Trim and handle null values
            $cleaned[$key] = $value !== null ? trim($value) : null;
        }
        
        return $cleaned;
    }

    private function validateRowData($row)
    {
        $errors = [];
        
        // Check question type
        if (empty($row['question_type'])) {
            $errors[] = 'Question type is required';
        } elseif (!in_array(strtolower($row['question_type']), ['mcq', 'descriptive'])) {
            $errors[] = 'Question type must be either "mcq" or "descriptive"';
        }
        
        // Check question text
        if (empty($row['question_text'])) {
            $errors[] = 'Question text is required';
        } elseif (strlen($row['question_text']) > 5000) {
            $errors[] = 'Question text cannot exceed 5000 characters';
        }
        
        // Check marks
        if (empty($row['marks'])) {
            $errors[] = 'Marks are required';
        } else {
            $marks = (int)$row['marks'];
            if ($marks < 1 || $marks > 100) {
                $errors[] = 'Marks must be between 1 and 100';
            }
        }
        
        $questionType = strtolower($row['question_type'] ?? '');
        
        // MCQ validation
        if ($questionType === 'mcq') {
            $option1 = trim($row['option_1'] ?? '');
            $option2 = trim($row['option_2'] ?? '');
            
            if (empty($option1) || empty($option2)) {
                $errors[] = 'MCQ questions require at least Option 1 and Option 2';
            }
            
            if (empty($row['correct_option'])) {
                $errors[] = 'Correct option is required for MCQ questions';
            } else {
                $correctOption = (int)$row['correct_option'];
                if ($correctOption < 1 || $correctOption > 6) {
                    $errors[] = 'Correct option must be between 1-6';
                } else {
                    // Check if the specified correct option has value
                    $correctOptionKey = 'option_' . $correctOption;
                    $correctOptionValue = trim($row[$correctOptionKey] ?? '');
                    if (empty($correctOptionValue)) {
                        $errors[] = "Correct option {$correctOption} is empty";
                    }
                }
            }
            
            // Validate option lengths
            for ($i = 1; $i <= 6; $i++) {
                $optionKey = 'option_' . $i;
                if (isset($row[$optionKey]) && strlen($row[$optionKey]) > 2000) {
                    $errors[] = "Option {$i} cannot exceed 2000 characters";
                }
            }
        }
        
        // Descriptive validation
        if ($questionType === 'descriptive') {
            if (empty($row['expected_answer'])) {
                $errors[] = 'Expected answer is required for descriptive questions';
            } elseif (strlen($row['expected_answer']) > 10000) {
                $errors[] = 'Expected answer cannot exceed 10000 characters';
            }
            
            // Validate answer format if provided
            if (!empty($row['answer_format'])) {
                $validFormats = ['text', 'number', 'date', 'short_answer', 'long_answer'];
                if (!in_array(strtolower($row['answer_format']), $validFormats)) {
                    $errors[] = 'Answer format must be one of: text, number, date, short_answer, long_answer';
                }
            }
        }
        
        // Validate sort order
        if (!empty($row['sort_order']) && !is_numeric($row['sort_order'])) {
            $errors[] = 'Sort order must be a number';
        }
        
        // Validate word limit if provided
        if (!empty($row['word_limit']) && (!is_numeric($row['word_limit']) || $row['word_limit'] < 0)) {
            $errors[] = 'Word limit must be a positive number';
        }
        
        return $errors;
    }

    private function mapRowToQuestionData($row)
    {
        $questionType = strtolower(trim($row['question_type']));
        $status = isset($row['status']) ? 
            (strtolower(trim($row['status'])) === 'active') : true;
        
        // For descriptive questions, get answer from expected_answer
        $answer = null;
        if ($questionType === 'descriptive' && !empty($row['expected_answer'])) {
            $answer = trim($row['expected_answer']);
        }

        return [
            'test_series_id' => $this->testSeriesId,
            'question_type' => $questionType,
            'question' => trim($row['question_text']),
            'marks' => (int)$row['marks'],
            'status' => $status,
            'sort_order' => isset($row['sort_order']) ? (int)$row['sort_order'] : 999,
            'explanation' => !empty($row['explanation']) ? trim($row['explanation']) : null,
            
            // Descriptive fields
            'answer' => $answer,
            'word_limit' => !empty($row['word_limit']) ? (int)$row['word_limit'] : null,
            'answer_format' => !empty($row['answer_format']) ? 
                strtolower(trim($row['answer_format'])) : null,
        ];
    }

    private function createOptions($questionId, $row)
    {
        $options = [];
        $correctOption = (int)$row['correct_option'];
        
        // Create options 1-6
        for ($i = 1; $i <= 6; $i++) {
            $optionKey = 'option_' . $i;
            if (isset($row[$optionKey]) && !empty(trim($row[$optionKey]))) {
                $options[] = [
                    'question_id' => $questionId,
                    'option_text' => trim($row[$optionKey]),
                    'is_correct' => ($i === $correctOption),
                    'sort_order' => $i,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        // Validate at least 2 options for MCQ
        if (count($options) < 2) {
            throw new \Exception('MCQ questions require at least 2 options');
        }

        // Insert options
        if (!empty($options)) {
            TestOption::insert($options);
        }
    }

    private function updateActivityProgress()
    {
        if ($this->activityId) {
            try {
                $activity = ExportImportActivity::find($this->activityId);
                if ($activity) {
                    $activity->update([
                        'records_processed' => $this->successCount,
                        'error_count' => $this->errorCount,
                        'metadata' => array_merge($activity->metadata ?? [], [
                            'processed_rows' => $this->processed,
                            'success_rows' => $this->successCount,
                            'error_rows' => $this->errorCount,
                            'errors' => $this->importErrors
                        ])
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to update activity progress: ' . $e->getMessage());
            }
        }
    }

    public function batchSize(): int
    {
        return 50;
    }

    public function chunkSize(): int
    {
        return 50;
    }

    public function getResults()
    {
        return [
            'total_rows' => $this->processed,
            'success_rows' => $this->successCount,
            'error_rows' => $this->errorCount,
            'errors' => $this->importErrors
        ];
    }

    public function getErrors()
    {
        return $this->importErrors;
    }

    public function getProcessedCount()
    {
        return $this->processed;
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getErrorCount()
    {
        return $this->errorCount;
    }
}