<?php

namespace App\Exports;

use App\Models\Admin\Test_Series\TestSeries;
use App\Models\Admin\Test_Series\TestQuestion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class QuestionsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithEvents, ShouldAutoSize
{
    private $testSeriesId;
    private $limit;
    private $includeMcq;
    private $includeDescriptive;
    private $rowCount = 0;

    public function __construct($testSeriesId, $limit = 10, $includeMcq = true, $includeDescriptive = true)
    {
        $this->testSeriesId = $testSeriesId;
        $this->limit = $limit;
        $this->includeMcq = $includeMcq;
        $this->includeDescriptive = $includeDescriptive;
    }

    public function collection()
    {
        $query = TestQuestion::where('test_series_id', $this->testSeriesId)
            ->with(['options' => function($q) {
                return $q->orderBy('sort_order');
            }])
            ->orderBy('sort_order');

        if (!$this->includeMcq && !$this->includeDescriptive) {
            return collect([]);
        }

        if (!$this->includeMcq) {
            $query->where('question_type', '!=', 'mcq');
        }

        if (!$this->includeDescriptive) {
            $query->where('question_type', '!=', 'descriptive');
        }

        $questions = $query->limit($this->limit)->get();
        $this->rowCount = $questions->count();

        return $questions;
    }

    public function headings(): array
    {
        return [
            'Question ID',
            'Test Series ID',
            'Question Type*',
            'Question Text*',
            'Marks*',
            'Status',
            'Sort Order',
            'Explanation',
            'Answer (for descriptive)',
            'Word Limit (for descriptive)',
            'Answer Format (for descriptive)',
            'Option 1 (for MCQ)',
            'Option 2 (for MCQ)',
            'Option 3 (for MCQ)',
            'Option 4 (for MCQ)',
            'Correct Option (1-4 for MCQ)',
        ];
    }

    public function map($question): array
    {
        // Template ke exact same format me data
        $data = [
            $question->id, // Question ID
            $question->test_series_id, // Test Series ID
            $question->question_type, // Question Type*
            $question->question, // Question Text*
            $question->marks, // Marks*
            $question->status ? 'Active' : 'Inactive', // Status
            $question->sort_order, // Sort Order
            $question->explanation, // Explanation
        ];

        // Add descriptive fields
        if ($question->question_type === 'descriptive') {
            $data[] = $question->answer; // Answer (for descriptive)
            $data[] = $question->word_limit; // Word Limit (for descriptive)
            $data[] = $question->answer_format; // Answer Format (for descriptive)
            
            // MCQ columns empty rakho for descriptive questions
            for ($i = 0; $i < 4; $i++) {
                $data[] = ''; // Option 1-6 empty
            }
            $data[] = ''; // Correct Option empty
        } else {
            // MCQ question hai
            $data[] = ''; // Answer (for descriptive) - empty
            $data[] = ''; // Word Limit (for descriptive) - empty
            $data[] = ''; // Answer Format (for descriptive) - empty
            
            // Options add karo
            $options = $question->options->sortBy('sort_order');
            $correctOption = null;
            
            // Option 1 se 6 tak
            for ($i = 1; $i <= 4; $i++) {
                if (isset($options[$i-1])) {
                    $data[] = $options[$i-1]->option_text;
                    if ($options[$i-1]->is_correct) {
                        $correctOption = $i;
                    }
                } else {
                    $data[] = '';
                }
            }
            
            // Correct Option
            $data[] = $correctOption ? (string)$correctOption : '';
        }

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        // Set header style - template jaisa
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4CAF50']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Set header row height
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Data rows style
        $lastRow = $this->rowCount > 0 ? $this->rowCount + 1 : 2;
        $sheet->getStyle('A2:R' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DDDDDD'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true
            ],
        ]);

        // Color coding based on question type - template jaisa
        foreach (range(2, $lastRow) as $row) {
            $questionType = $sheet->getCell('C' . $row)->getValue(); // Column C is question_type
            if ($questionType === 'mcq') {
                $sheet->getStyle('A' . $row . ':R' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E8F5E9');
            } elseif ($questionType === 'descriptive') {
                $sheet->getStyle('A' . $row . ':R' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E3F2FD');
            }
        }

        // Style for required columns
        $sheet->getStyle('C2:D' . $lastRow)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF9C4'] // Light yellow
            ]
        ]);

        $sheet->getStyle('E2:E' . $lastRow)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF9C4'] // Light yellow
            ]
        ]);

        // Set wrap text for important columns
        $sheet->getStyle('D')->getAlignment()->setWrapText(true); // Question Text
        $sheet->getStyle('H')->getAlignment()->setWrapText(true); // Explanation
        $sheet->getStyle('I')->getAlignment()->setWrapText(true); // Answer
        $sheet->getStyle('L:R')->getAlignment()->setWrapText(true); // Options

        // Add data validation like template
        $this->addDataValidations($sheet, $lastRow);

        // Freeze header row
        $sheet->freezePane('A2');

        return [];
    }

    private function addDataValidations(Worksheet $sheet, $lastRow)
    {
        // Question Type validation
        $validationCell = 'C2:C' . ($lastRow + 100);
        $objValidation = $sheet->getDataValidation($validationCell);
        $objValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $objValidation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $objValidation->setAllowBlank(false);
        $objValidation->setShowInputMessage(true);
        $objValidation->setShowErrorMessage(true);
        $objValidation->setShowDropDown(true);
        $objValidation->setErrorTitle('Invalid Input');
        $objValidation->setError('Please select either "mcq" or "descriptive"');
        $objValidation->setPromptTitle('Question Type');
        $objValidation->setPrompt('Select: mcq or descriptive');
        $objValidation->setFormula1('"mcq,descriptive"');

        // Status validation
        $statusValidationCell = 'F2:F' . ($lastRow + 100);
        $statusValidation = $sheet->getDataValidation($statusValidationCell);
        $statusValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $statusValidation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $statusValidation->setAllowBlank(true);
        $statusValidation->setShowInputMessage(true);
        $statusValidation->setShowErrorMessage(true);
        $statusValidation->setShowDropDown(true);
        $statusValidation->setFormula1('"Active,Inactive"');

        // Correct Option validation
        $correctValidationCell = 'Q2:Q' . ($lastRow + 100);
        $correctValidation = $sheet->getDataValidation($correctValidationCell);
        $correctValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $correctValidation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $correctValidation->setAllowBlank(true);
        $correctValidation->setShowInputMessage(true);
        $correctValidation->setShowErrorMessage(true);
        $correctValidation->setShowDropDown(true);
        $correctValidation->setFormula1('"1,2,3,4,5,6"');

        // Answer Format validation
        $formatValidationCell = 'K2:K' . ($lastRow + 100);
        $formatValidation = $sheet->getDataValidation($formatValidationCell);
        $formatValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $formatValidation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $formatValidation->setAllowBlank(true);
        $formatValidation->setShowInputMessage(true);
        $formatValidation->setShowErrorMessage(true);
        $formatValidation->setShowDropDown(true);
        $formatValidation->setFormula1('"text,number,date,short_answer,long_answer"');
    }

    public function columnWidths(): array
    {
        // Template ke exact same column widths
        return [
            'A' => 15,  // Question ID
            'B' => 15,  // Test Series ID
            'C' => 20,  // Question Type
            'D' => 40,  // Question Text
            'E' => 10,  // Marks
            'F' => 12,  // Status
            'G' => 12,  // Sort Order
            'H' => 30,  // Explanation
            'I' => 40,  // Answer
            'J' => 15,  // Word Limit
            'K' => 20,  // Answer Format
            'L' => 20,  // Option 1
            'M' => 20,  // Option 2
            'N' => 20,  // Option 3
            'O' => 20,  // Option 4
            'Q' => 15,  // Correct Option
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Add info sheet - template wala hi use karo
                $this->addInfoSheet($event);
                
                // Sample data sheet nahi add karna because ye actual data hai
                // Lekin agar chahiye to conditional rakh sakte ho
            },
        ];
    }

    private function addInfoSheet(AfterSheet $event)
    {
        $spreadsheet = $event->sheet->getDelegate()->getParent();
        
        // Create info sheet
        $infoSheet = $spreadsheet->createSheet();
        $infoSheet->setTitle('Instructions');
        
        // Add instructions - template jaisa
        $infoSheet->setCellValue('A1', 'IMPORT INSTRUCTIONS');
        $infoSheet->mergeCells('A1:E1');
        
        $infoSheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $infoSheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $infoSheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FF9800');
        
        $instructions = [
            ['1. REQUIRED FIELDS'],
            ['   • Question Type: Must be "mcq" or "descriptive"'],
            ['   • Question Text: Required for all questions'],
            ['   • Marks: Required for all questions (1-100)'],
            [''],
            ['2. FOR MCQ QUESTIONS:'],
            ['   • Fill at least Option 1 and Option 2'],
            ['   • Specify Correct Option (1-6)'],
            ['   • Options 3-6 are optional'],
            [''],
            ['3. FOR DESCRIPTIVE QUESTIONS:'],
            ['   • Leave Option columns empty'],
            ['   • Fill Expected Answer'],
            ['   • Answer Format: text/number/date/short_answer/long_answer'],
            ['   • Word Limit: Optional'],
            [''],
            ['4. GENERAL:'],
            ['   • Status: Active/Inactive (default: Active)'],
            ['   • Sort Order: Lower number appears first'],
            ['   • Save as .xlsx format'],
        ];
        
        $row = 3;
        foreach ($instructions as $instruction) {
            $infoSheet->setCellValue('A' . $row, $instruction[0]);
            $row++;
        }
        
        // Set column width
        $infoSheet->getColumnDimension('A')->setWidth(60);
        
        // Move instructions sheet to first position
        $sheetCount = $spreadsheet->getSheetCount();
        $spreadsheet->setActiveSheetIndex($sheetCount - 1);
    }

    public function getRowCount()
    {
        return $this->rowCount;
    }
}