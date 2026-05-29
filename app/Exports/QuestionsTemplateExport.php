<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class QuestionsTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithEvents
{
    public function array(): array
    {
        // Example data matching your screenshot format
        return [
            [
                'mcq',
                'What is the capital of India?',
                'Delhi',
                'Mumbai',
                'Kolkata',
                'Chennai',
                '1',
                '1',
                'Delhi is the national capital of India',
                'Active',
                '1',
                '', // Expected Answer (empty for MCQ)
                '', // Answer Format (empty for MCQ)
                ''  // Word Limit (empty for MCQ)
            ],
            [
                'mcq',
                'Which planet is known as the Red Planet?',
                'Venus',
                'Mars',
                'Jupiter',
                'Saturn',
                '2',
                '1',
                'Mars appears red due to iron oxide on its surface',
                'Active',
                '2',
                '',
                '',
                ''
            ],
            [
                'descriptive',
                'Explain the water cycle in nature.',
                '', // Option 1
                '', // Option 2
                '', // Option 3
                '', // Option 4
                '', // Correct Option (empty for descriptive)
                '5',
                'The continuous movement of water on, above, and below Earth\'s surface',
                'Active',
                '3',
                'The water cycle involves evaporation, condensation, precipitation, and collection of water.',
                'long_answer',
                '200'
            ],
            [
                'mcq',
                'Who developed the theory of relativity?',
                'Isaac Newton',
                'Albert Einstein',
                'Galileo Galilei',
                'Stephen Hawking',
                '2',
                '2',
                'Albert Einstein published his theory of relativity in 1905',
                'Active',
                '4',
                '',
                '',
                ''
            ],
            [
                'descriptive',
                'What are the main features of democracy?',
                '',
                '',
                '',
                '',
                '',
                '3',
                'Democracy is a system of government by the whole population',
                'Active',
                '5',
                '1. Rule of law 2. Free and fair elections 3. Protection of human rights 4. Separation of powers 5. Citizen participation',
                'short_answer',
                '150'
            ]
        ];
    }

    public function headings(): array
    {
        // Your exact column headers
        return [
            'Question Type',
            'Question Text',
            'Option 1',
            'Option 2',
            'Option 3',
            'Option 4',
            'Correct Option',
            'Marks',
            'Explanation',
            'Status',
            'Sort Order',
            'Expected Answer',
            'Answer Format',
            'Word Limit'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:N1')->applyFromArray([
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
        $lastRow = 6; // 1 header + 5 data rows
        $sheet->getStyle('A2:N' . $lastRow)->applyFromArray([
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

        // Color coding based on question type
        foreach (range(2, $lastRow) as $row) {
            $questionType = $sheet->getCell('A' . $row)->getValue();
            if ($questionType === 'mcq') {
                $sheet->getStyle('A' . $row . ':N' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E8F5E9');
            } elseif ($questionType === 'descriptive') {
                $sheet->getStyle('A' . $row . ':N' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E3F2FD');
            }
        }

        // Add data validation
        $this->addDataValidations($sheet);

        // Freeze header row
        $sheet->freezePane('A2');

        return [];
    }

    private function addDataValidations(Worksheet $sheet)
    {
        // Question Type validation (A column)
        $validation = $sheet->getDataValidation('A2:A1000');
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Invalid Input');
        $validation->setError('Please select either "mcq" or "descriptive"');
        $validation->setPromptTitle('Question Type');
        $validation->setPrompt('Select: mcq or descriptive');
        $validation->setFormula1('"mcq,descriptive"');

        // Status validation (J column)
        $statusValidation = $sheet->getDataValidation('J2:J1000');
        $statusValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $statusValidation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $statusValidation->setAllowBlank(true);
        $statusValidation->setShowInputMessage(true);
        $statusValidation->setShowErrorMessage(true);
        $statusValidation->setShowDropDown(true);
        $statusValidation->setFormula1('"Active,Inactive"');

        // Correct Option validation (G column)
        $correctValidation = $sheet->getDataValidation('G2:G1000');
        $correctValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $correctValidation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $correctValidation->setAllowBlank(true);
        $correctValidation->setShowInputMessage(true);
        $correctValidation->setShowErrorMessage(true);
        $correctValidation->setShowDropDown(true);
        $correctValidation->setFormula1('"1,2,3,4"');

        // Answer Format validation (M column)
        $formatValidation = $sheet->getDataValidation('M2:M1000');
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
        return [
            'A' => 15,  // Question Type
            'B' => 40,  // Question Text
            'C' => 20,  // Option 1
            'D' => 20,  // Option 2
            'E' => 20,  // Option 3
            'F' => 20,  // Option 4
            'G' => 15,  // Correct Option
            'H' => 10,  // Marks
            'I' => 30,  // Explanation
            'J' => 10,  // Status
            'K' => 12,  // Sort Order
            'L' => 40,  // Expected Answer
            'M' => 20,  // Answer Format
            'N' => 12,  // Word Limit
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Add instructions sheet (simplified version)
                $this->addInstructionsSheet($event);
            },
        ];
    }

    private function addInstructionsSheet(AfterSheet $event)
    {
        try {
            $spreadsheet = $event->sheet->getDelegate()->getParent();
            
            // Create instructions sheet
            $instructionsSheet = $spreadsheet->createSheet();
            $instructionsSheet->setTitle('Instructions');
            
            // Add title
            $instructionsSheet->setCellValue('A1', 'IMPORT INSTRUCTIONS');
            $instructionsSheet->mergeCells('A1:E1');
            
            $instructionsSheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
            $instructionsSheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $instructionsSheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FF9800');
            
            $instructions = [
                ['1. REQUIRED FIELDS'],
                ['   • Question Type: Must be "mcq" or "descriptive"'],
                ['   • Question Text: Required for all questions'],
                ['   • Marks: Required for all questions (1-100)'],
                [''],
                ['2. FOR MCQ QUESTIONS:'],
                ['   • Fill at least Option 1 and Option 2'],
                ['   • Specify Correct Option (1-4)'],
                ['   • Options 3-4 are optional'],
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
                $instructionsSheet->setCellValue('A' . $row, $instruction[0]);
                $row++;
            }
            
            // Set column width
            $instructionsSheet->getColumnDimension('A')->setWidth(60);
            
            // Move instructions sheet to first position
            $sheetCount = $spreadsheet->getSheetCount();
            $spreadsheet->setActiveSheetIndex($sheetCount - 1);
            
        } catch (\Exception $e) {
            // Log error but don't break the export
            \Log::error('Error adding instructions sheet: ' . $e->getMessage());
        }
    }
}