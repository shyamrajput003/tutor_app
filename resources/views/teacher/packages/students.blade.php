{{-- resources/views/teacher/packages/students.blade.php --}}
@extends('teacher.layouts.app')

@section('title', 'My Students')

@section('content')
<style>
    .students-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 30px 0;
        border-radius: 0 0 30px 30px;
        margin-bottom: 30px;
    }
    
    .student-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .student-card:hover {
        transform: translateX(5px);
        border-left-color: #28a745;
        box-shadow: 0 10px 30px rgba(40, 167, 69, 0.1);
    }
    
    .student-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
    }
    
    .student-info h5 {
        margin-bottom: 5px;
        color: #333;
    }
    
    .student-info p {
        margin-bottom: 0;
        color: #666;
        font-size: 13px;
    }
    
    .package-badge {
        background: #e8f5e9;
        color: #28a745;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .stats-filters {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }
    
    .stat-box {
        text-align: center;
        padding: 15px;
        border-right: 1px solid #f0f0f0;
    }
    
    .stat-box:last-child {
        border-right: none;
    }
    
    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #28a745;
    }
    
    .stat-label {
        font-size: 13px;
        color: #666;
    }
    
    .search-box {
        position: relative;
    }
    
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }
    
    .search-box input {
        padding-left: 40px;
    }
    
    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }
    
    .empty-state-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
    }
</style>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="students-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-4 mb-2">My Students</h1>
                        <p class="lead mb-0">Manage and track your students' progress</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button class="btn btn-light me-2">
                            <i class="fas fa-download me-2"></i> Export List
                        </button>
                        <button class="btn btn-light">
                            <i class="fas fa-envelope me-2"></i> Message All
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <!-- Quick Stats -->
            <div class="stats-filters">
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-box">
                            <div class="stat-number">{{ $students->total() }}</div>
                            <div class="stat-label">Total Students</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box">
                            <div class="stat-number">
                                {{ $students->where('enrolled_at', '>=', now()->subDays(30))->count() }}
                            </div>
                            <div class="stat-label">New (30 days)</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box">
                            <div class="stat-number">
                                {{ $students->filter(function($s) { return $s->expires_at && $s->expires_at > now(); })->count() }}
                            </div>
                            <div class="stat-label">Active Now</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box">
                            <div class="stat-number">
                                {{ round($students->avg('progress') ?? 0) }}%
                            </div>
                            <div class="stat-label">Avg Progress</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="stats-filters">
                <form method="GET" action="{{ route('teacher.packages.students') }}" class="row g-3">
                    <div class="col-md-4">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" name="search" 
                                placeholder="Search by name or email..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="package">
                            <option value="">All Packages</option>
                            @foreach($packages ?? [] as $package)
                                <option value="{{ $package->id }}">{{ $package->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="expired">Expired</option>
                            <option value="expiring">Expiring Soon</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i> Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Students List -->
            @if($students->count() > 0)
            <div class="row">
                @foreach($students as $student)
                <div class="col-lg-6">
                    <div class="student-card">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="student-avatar">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="col">
                                <div class="student-info">
                                    <h5 class="mb-1">{{ $student->name }}</h5>
                                    <p class="mb-1">{{ $student->email }}</p>
                                    <p class="mb-0">{{ $student->phone ?? 'No phone' }}</p>
                                </div>
                            </div>
                            <div class="col-auto text-end">
                                <span class="package-badge mb-2 d-inline-block">
                                    {{ $student->package_name }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    Enrolled: {{ \Carbon\Carbon::parse($student->enrolled_at)->format('d M Y') }}
                                </small>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    <i class="fas fa-clock me-1"></i>
                                    @if($student->expires_at)
                                        Expires: {{ \Carbon\Carbon::parse($student->expires_at)->format('d M Y') }}
                                        @if(\Carbon\Carbon::parse($student->expires_at)->isFuture())
                                            <span class="text-success">
                                                ({{ \Carbon\Carbon::parse($student->expires_at)->diffForHumans() }})
                                            </span>
                                        @else
                                            <span class="text-danger">(Expired)</span>
                                        @endif
                                    @else
                                        Lifetime access
                                    @endif
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Send Message">
                                    <i class="fas fa-envelope"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success me-1" title="View Progress">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        @php
                            $progress = rand(20, 100); // Replace with actual progress
                        @endphp
                        <div class="mt-2">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Course Progress</small>
                                <small>{{ $progress }}%</small>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($students->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        {{ $students->links() }}
                    </nav>
                </div>
            </div>
            @endif

            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h5>No Students Found</h5>
                <p class="text-muted mb-4">You haven't enrolled any students yet.</p>
            </div>
            @endif
        </div>
    </div>

@endsection