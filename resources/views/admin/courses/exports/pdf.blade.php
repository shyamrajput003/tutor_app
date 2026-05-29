<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #4CAF50;
            margin: 0;
            font-size: 24px;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        
        .summary {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .summary h3 {
            color: #333;
            margin-top: 0;
            font-size: 16px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
        }
        
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #4CAF50;
        }
        
        .summary-label {
            font-size: 12px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table th {
            background: #4CAF50;
            color: white;
            text-align: left;
            padding: 10px;
            font-weight: bold;
        }
        
        table td {
            padding: 8px 10px;
            border-bottom: 1px solid #ddd;
        }
        
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .badge-active {
            background: #4CAF50;
            color: white;
        }
        
        .badge-inactive {
            background: #f44336;
            color: white;
        }
        
        .badge-free {
            background: #2196F3;
            color: white;
        }
        
        .badge-paid {
            background: #FF9800;
            color: white;
        }
        
        .filters {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px 15px;
            margin-bottom: 20px;
        }
        
        .filters h4 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 14px;
        }
        
        .filter-item {
            margin-bottom: 5px;
        }
        
        .filter-label {
            font-weight: bold;
            color: #666;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 11px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <div class="subtitle">{{ $title }}</div>
        <div>Generated on: {{ $date }}</div>
    </div>
    
    @if(!empty(array_filter($filters)))
    <div class="filters">
        <h4>Applied Filters:</h4>
        @if($filters['search'])
            <div class="filter-item">
                <span class="filter-label">Search:</span> {{ $filters['search'] }}
            </div>
        @endif
        @if($filters['category'])
            <div class="filter-item">
                <span class="filter-label">Category:</span> {{ $filters['category'] }}
            </div>
        @endif
        @if($filters['instructor'])
            <div class="filter-item">
                <span class="filter-label">Instructor:</span> {{ $filters['instructor'] }}
            </div>
        @endif
    </div>
    @endif
    
    <div class="summary">
        <h3>Report Summary</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-value">{{ $total }}</div>
                <div class="summary-label">Total Courses</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $totalActive }}</div>
                <div class="summary-label">Active Courses</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $totalFree }}</div>
                <div class="summary-label">Free Courses</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $totalWithPdf }}</div>
                <div class="summary-label">With PDF Material</div>
            </div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Course Title</th>
                <th>Category</th>
                <th>Instructor</th>
                <th>Price</th>
                <th>Type</th>
                <th>Status</th>
                <th>Students</th>
                <th>PDF</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->title }}</td>
                <td>{{ $course->category->name ?? 'N/A' }}</td>
                <td>{{ $course->instructor->name ?? 'N/A' }}</td>
                <td>
                    @if($course->is_free)
                        FREE
                    @else
                        ₹{{ number_format($course->final_price, 2) }}
                        @if($course->discount_price)
                            <br><small style="color: #f44336;">({{ $course->discount_percentage }}% OFF)</small>
                        @endif
                    @endif
                </td>
                <td>
                    @if($course->is_free)
                        <span class="badge badge-free">Free</span>
                    @else
                        <span class="badge badge-paid">Paid</span>
                    @endif
                </td>
                <td>
                    @if($course->status)
                        <span class="badge badge-active">Active</span>
                    @else
                        <span class="badge badge-inactive">Inactive</span>
                    @endif
                </td>
                <td>{{ $course->total_students }}</td>
                <td>
                    @if($course->has_course_pdf)
                        <span style="color: #4CAF50;">Yes</span>
                        <br><small>{{ ucfirst($course->course_pdf_access) }}</small>
                    @else
                        <span style="color: #999;">No</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Generated by {{ config('app.name') }} Admin Panel</p>
        <p>Page {{ $PAGE_NUM }} of {{ $PAGE_COUNT }}</p>
    </div>
</body>
</html>