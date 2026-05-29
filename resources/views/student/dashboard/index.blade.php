@extends('student.layouts.app')
@section('content')
<style>
    .dashboard-box-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }
    
    .dashboard-box-icon.bg-primary {
        background-color: #7366ff;
    }
    
    .dashboard-box-icon.bg-secondary {
        background-color: #f73164;
    }
    
    .dashboard-box-icon.bg-warning {
        background-color: #ffaa05;
    }
    
    .dashboard-box-icon.bg-success {
        background-color: #54ba4a;
    }
    
    .dashboard-box-icon.bg-info {
        background-color: #17a2b8;
    }
    
    .progress-box {
        border-top: 1px solid #f1f1f1;
        padding-top: 15px;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .welcome-card h1 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .welcome-card .btn-light {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        font-weight: 600;
    }
    
    .welcome-card .btn-light:hover {
        background: rgba(255, 255, 255, 0.3);
    }
    
    .student-illustration {
        position: relative;
        height: 200px;
    }
    
    .student-img {
        max-height: 180px;
        position: absolute;
        bottom: 0;
        right: 20px;
    }
    
    .quick-stats {
        font-size: 24px;
        font-weight: 700;
        color: #333;
    }
    
    .stat-label {
        color: #666;
        font-size: 14px;
        font-weight: 500;
    }
    
    .course-progress {
        margin-top: 20px;
    }
    
    .progress {
        height: 8px;
        border-radius: 4px;
    }
    
    .recent-activity {
        list-style: none;
        padding-left: 0;
    }
    
    .recent-activity li {
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
    }
    
    .recent-activity li:last-child {
        border-bottom: none;
    }
    
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: white;
    }
    
    .activity-time {
        font-size: 12px;
        color: #999;
        margin-top: 2px;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title"> 
            <div class="row">
                <div class="col-xl-4 col-sm-7 box-col-3">
                    <h3>Student Dashboard</h3>
                </div>
                <div class="col-5 d-none d-xl-block"></div>
                <div class="col-xl-3 col-sm-5 box-col-4">
                    <ol class="breadcrumb"> 
                        <li class="breadcrumb-item">
                            <a href="{{ url('student/dashboard') }}">
                                <i class="fa fa-home" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Container-fluid starts -->
    <div class="container-fluid default-dashboard"> 
        <!-- Welcome Card -->
        <div class="row">
            <div class="col-xl-12 box-col-7 proorder-md-1"> 
                <div class="card welcome-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <h1>Welcome Back, {{ Auth::user()->name ?? 'Student' }}!</h1>
                                <p class="mb-4">Continue your learning journey with thousands of premium courses.</p>
                                <a class="btn btn-light btn-square f-w-700" href="{{ url('student/courses') }}">
                                    Explore Courses <i class="fa fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(Auth::user()->hasActiveStudentTrial())
        <div class="row mt-3">
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm mb-0" role="alert">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <strong><i class="fa fa-gift me-2"></i>Your {{ (int) config('student.trial_days', 3) }}-day free trial is active.</strong>
                            You currently have full access to premium test series during this period.
                        </div>
                        <div class="text-md-end">
                            <span class="badge bg-primary">Ends {{ Auth::user()->student_trial_ends_at->timezone(config('app.timezone'))->format('M j, Y') }}</span>
                            <a href="{{ route('student.packages.index') }}" class="btn btn-sm btn-outline-primary ms-2">View packages</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Student Statistics Boxes -->
        <div class="row">
            <!-- Enrolled Courses Box -->
            <div class="col-xl-3 col-sm-6 box-col-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="dashboard-box-icon bg-primary">
                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Enrolled Courses</h5>
                                <span class="f-light">Total: {{ $enrolledCourses ?? '0' }}</span>
                            </div>
                        </div>
                        <div class="quick-stats mt-2">{{ $enrolledCourses ?? '0' }}</div>
                        <div class="progress-box mt-3">
                            <a href="{{ url('student/my-courses') }}" class="btn btn-sm btn-primary">View My Courses</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Completed Courses Box -->
            <div class="col-xl-3 col-sm-6 box-col-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="dashboard-box-icon bg-success">
                                <i class="fa fa-check-circle" aria-hidden="true"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Completed</h5>
                                <span class="f-light">Courses: {{ $completedCourses ?? '0' }}</span>
                            </div>
                        </div>
                        <div class="quick-stats mt-2">{{ $completedCourses ?? '0' }}</div>
                        <div class="progress-box mt-3">
                            <a href="{{ url('student/completed-courses') }}" class="btn btn-sm btn-success">View Certificates</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Assignments Pending Box -->
            <div class="col-xl-3 col-sm-6 box-col-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="dashboard-box-icon bg-warning">
                                <i class="fa fa-tasks" aria-hidden="true"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Assignments</h5>
                                <span class="f-light">Pending: {{ $pendingAssignments ?? '0' }}</span>
                            </div>
                        </div>
                        <div class="quick-stats mt-2">{{ $pendingAssignments ?? '0' }}</div>
                        <div class="progress-box mt-3">
                            <a href="{{ url('student/assignments') }}" class="btn btn-sm btn-warning">Submit Now</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Study Hours Box -->
            <div class="col-xl-3 col-sm-6 box-col-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="dashboard-box-icon bg-info">
                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Study Hours</h5>
                                <span class="f-light">This Week: {{ $studyHours ?? '0' }}h</span>
                            </div>
                        </div>
                        <div class="quick-stats mt-2">{{ $studyHours ?? '0' }}h</div>
                        <div class="progress-box mt-3">
                            <a href="{{ url('student/analytics') }}" class="btn btn-sm btn-info">View Analytics</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Content Section -->
        <div class="row mt-4">
            <!-- Course Progress -->
            <div class="col-xl-6 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Course Progress</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($courseProgress) && count($courseProgress) > 0)
                            @foreach($courseProgress as $course)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ $course['name'] }}</span>
                                        <span>{{ $course['progress'] }}%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-primary" role="progressbar" 
                                             style="width: {{ $course['progress'] }}%"
                                             aria-valuenow="{{ $course['progress'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">No active courses found. <a href="{{ url('student/courses') }}">Enroll now!</a></p>
                        @endif
                        <div class="text-center mt-3">
                            <a href="{{ url('student/learning-progress') }}" class="btn btn-outline-primary btn-sm">View All Progress</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-xl-6 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <ul class="recent-activity">
                            <li>
                                <div class="activity-icon bg-primary">
                                    <i class="fa fa-play-circle"></i>
                                </div>
                                <div>
                                    <strong>Started new lesson</strong>
                                    <p class="mb-0">Web Development Basics - Chapter 3</p>
                                    <span class="activity-time">2 hours ago</span>
                                </div>
                            </li>
                            <li>
                                <div class="activity-icon bg-success">
                                    <i class="fa fa-check"></i>
                                </div>
                                <div>
                                    <strong>Completed quiz</strong>
                                    <p class="mb-0">Python Programming Quiz - Score: 85%</p>
                                    <span class="activity-time">Yesterday, 4:30 PM</span>
                                </div>
                            </li>
                            <li>
                                <div class="activity-icon bg-warning">
                                    <i class="fa fa-upload"></i>
                                </div>
                                <div>
                                    <strong>Submitted assignment</strong>
                                    <p class="mb-0">Mobile App Design Project</p>
                                    <span class="activity-time">2 days ago</span>
                                </div>
                            </li>
                            <li>
                                <div class="activity-icon bg-info">
                                    <i class="fa fa-comments"></i>
                                </div>
                                <div>
                                    <strong>New forum reply</strong>
                                    <p class="mb-0">In "JavaScript Best Practices" discussion</p>
                                    <span class="activity-time">3 days ago</span>
                                </div>
                            </li>
                        </ul>
                        <div class="text-center mt-3">
                            <a href="{{ url('student/activity') }}" class="btn btn-outline-secondary btn-sm">View All Activity</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3 col-sm-6 mb-3">
                                <a href="{{ url('student/library') }}" class="text-decoration-none">
                                    <div class="p-3 border rounded">
                                        <i class="fa fa-book fa-2x text-primary mb-2"></i>
                                        <h6>Digital Library</h6>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <a href="{{ url('student/live-classes') }}" class="text-decoration-none">
                                    <div class="p-3 border rounded">
                                        <i class="fa fa-video-camera fa-2x text-success mb-2"></i>
                                        <h6>Live Classes</h6>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <a href="{{ url('student/discussions') }}" class="text-decoration-none">
                                    <div class="p-3 border rounded">
                                        <i class="fa fa-users fa-2x text-warning mb-2"></i>
                                        <h6>Discussion Forums</h6>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <a href="{{ url('student/support') }}" class="text-decoration-none">
                                    <div class="p-3 border rounded">
                                        <i class="fa fa-headphones fa-2x text-info mb-2"></i>
                                        <h6>Support Center</h6>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends -->
</div>
@endsection