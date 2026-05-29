<?php

namespace App\Exports;

use App\Models\Admin\Course\Course;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CoursesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $courses;

    public function __construct($courses)
    {
        $this->courses = $courses;
    }

    public function collection()
    {
        return $this->courses;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Course Title',
            'Category',
            'Subcategory',
            'Instructor',
            'Price (₹)',
            'Discount Price (₹)',
            'Type',
            'Status',
            'Level',
            'Duration',
            'Total Lessons',
            'Total Quizzes',
            'Total Students',
            'Rating',
            'Total Reviews',
            'Featured',
            'Popular',
            'Certificate',
            'Lifetime Access',
            'Has PDF',
            'PDF Access',
            'Created Date',
            'Last Updated'
        ];
    }

    public function map($course): array
    {
        return [
            $course->id,
            $course->title,
            $course->category->name ?? 'N/A',
            $course->subcategory->name ?? 'N/A',
            $course->instructor->name ?? 'N/A',
            $course->price,
            $course->discount_price ?? 'N/A',
            $course->is_free ? 'Free' : 'Paid',
            $course->status ? 'Active' : 'Inactive',
            ucfirst($course->level),
            $course->duration,
            $course->total_lessons,
            $course->total_quizzes,
            $course->total_students,
            $course->rating,
            $course->total_reviews,
            $course->is_featured ? 'Yes' : 'No',
            $course->is_popular ? 'Yes' : 'No',
            $course->certificate_available ? 'Yes' : 'No',
            $course->lifetime_access ? 'Yes' : 'No',
            $course->has_course_pdf ? 'Yes' : 'No',
            ucfirst($course->course_pdf_access ?? 'N/A'),
            $course->created_at->format('d/m/Y H:i'),
            $course->updated_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row styling
        $sheet->getStyle('A1:X1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4CAF50']
            ]
        ]);

        // Auto filter
        $sheet->setAutoFilter('A1:X1');

        // Set column widths
        return [
            'A' => 10,  // ID
            'B' => 40,  // Title
            'C' => 20,  // Category
            'D' => 20,  // Subcategory
            'E' => 25,  // Instructor
            'F' => 15,  // Price
            'G' => 20,  // Discount Price
            'H' => 10,  // Type
            'I' => 10,  // Status
            'J' => 15,  // Level
            'K' => 15,  // Duration
            'L' => 15,  // Lessons
            'M' => 15,  // Quizzes
            'N' => 15,  // Students
            'O' => 10,  // Rating
            'P' => 15,  // Reviews
            'Q' => 10,  // Featured
            'R' => 10,  // Popular
            'S' => 12,  // Certificate
            'T' => 15,  // Lifetime Access
            'U' => 10,  // Has PDF
            'V' => 15,  // PDF Access
            'W' => 20,  // Created
            'X' => 20,  // Updated
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 40,
            'C' => 20,
            'D' => 20,
            'E' => 25,
            'F' => 15,
            'G' => 20,
            'H' => 10,
            'I' => 10,
            'J' => 15,
            'K' => 15,
            'L' => 15,
            'M' => 15,
            'N' => 15,
            'O' => 10,
            'P' => 15,
            'Q' => 10,
            'R' => 10,
            'S' => 12,
            'T' => 15,
            'U' => 10,
            'V' => 15,
            'W' => 20,
            'X' => 20,
        ];
    }

    public function title(): string
    {
        return 'Courses Report';
    }
}