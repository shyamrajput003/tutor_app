@extends('school.layouts.app')
@section('content')
<style>
    /* Modern Color Scheme & Variables */
    :root {
        --primary-gradient-start: #4e54c8;
        --primary-gradient-end: #8f94fb;
        --secondary-color: #ff6b6b;
        --success-color: #51cf66;
        --warning-color: #ffd43b;
        --info-color: #339af0;
        --dark-color: #212529;
        --light-bg: #f8f9fa;
        --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        --hover-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    /* Dashboard Box Icons */
    .dashboard-box-icon {
        width: 55px;
        height: 55px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        transition: transform 0.2s ease;
    }
    
    .dashboard-box-icon.bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .dashboard-box-icon.bg-secondary { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .dashboard-box-icon.bg-warning { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
    .dashboard-box-icon.bg-success { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
    .dashboard-box-icon.bg-info { background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%); }
    
    /* Stats Cards */
    .stats-card {
        border: none;
        border-radius: 24px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        overflow: hidden;
        position: relative;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }
    
    .stats-card .card-body {
        padding: 1.5rem;
    }
    
    .quick-stats {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--dark-color);
        line-height: 1.2;
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    
    /* Welcome Card */
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 28px;
        border: none;
        overflow: hidden;
        position: relative;
    }
    
    .welcome-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        pointer-events: none;
    }
    
    .welcome-card .card-body {
        padding: 2rem;
    }
    
    .welcome-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }
    
    .welcome-subtitle {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 1.5rem;
    }
    
    .btn-explore {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border-radius: 40px;
        transition: all 0.3s;
    }
    
    .btn-explore:hover {
        background: white;
        color: #764ba2;
        transform: translateX(5px);
    }
    
    /* Progress Section */
    .course-item {
        margin-bottom: 1.25rem;
    }
    
    .course-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    
    .progress-custom {
        height: 8px;
        border-radius: 10px;
        background-color: #e9ecef;
        overflow: hidden;
    }
    
    .progress-bar-custom {
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 10px;
        transition: width 0.6s ease;
    }
    
    /* Activity List */
    .activity-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .activity-item {
        display: flex;
        align-items: flex-start;
        padding: 1rem 0;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
    }
    
    .activity-item:last-child {
        border-bottom: none;
    }
    
    .activity-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: white;
        flex-shrink: 0;
    }
    
    .activity-content {
        flex: 1;
    }
    
    .activity-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: #2c3e50;
    }
    
    .activity-desc {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }
    
    .activity-time {
        font-size: 0.7rem;
        color: #adb5bd;
    }
    
    /* Quick Links */
    .quick-link-card {
        text-decoration: none;
        display: block;
        padding: 1.25rem;
        border-radius: 20px;
        background: white;
        transition: all 0.3s;
        text-align: center;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .quick-link-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow);
        border-color: transparent;
    }
    
    .quick-link-icon {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        display: inline-block;
    }
    
    .quick-link-title {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0;
    }
    
    /* Section Headers */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .section-header h5 {
        font-weight: 700;
        margin: 0;
        position: relative;
        padding-left: 12px;
    }
    
    .section-header h5:before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 4px;
    }
    
    .view-all {
        font-size: 0.85rem;
        font-weight: 500;
        color: #667eea;
        transition: color 0.2s;
    }
    
    .view-all:hover {
        color: #764ba2;
    }
    
    /* Additional Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-up {
        animation: fadeInUp 0.5s ease forwards;
    }
    
    .card {
        border: none;
        border-radius: 24px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s;
        background: #ffffff;
    }
    
    .card:hover {
        box-shadow: var(--hover-shadow);
    }
    
    .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1.25rem 1.5rem;
        font-weight: 600;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .welcome-title {
            font-size: 1.5rem;
        }
        .quick-stats {
            font-size: 1.8rem;
        }
        .stats-card .card-body {
            padding: 1rem;
        }
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title mb-4">
            <div class="row align-items-center">
                <div class="col-xl-4 col-sm-7">
                    <h3 class="fw-bold">Student Dashboard</h3>
                </div>
                <div class="col-xl-3 col-sm-5 ms-auto">
                    <ol class="breadcrumb justify-content-sm-end mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('school/dashboard') }}">
                                <svg class="stroke-icon" width="18" height="18">
                                    <use href="https://admin.pixelstrap.net/zono/assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid default-dashboard">
        <!-- Welcome Card -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card welcome-card mb-4 animate-fade-up">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h1 class="welcome-title">Welcome back, {{ Auth::user()->name ?? 'Student' }}! 👋</h1>
                                <p class="welcome-subtitle">Ready to continue your learning journey? You're doing great! Keep pushing forward.</p>
                                <a class="btn btn-explore" href="{{ url('school/courses') }}">
                                    Explore Courses <i class="fa fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                            <div class="col-md-4 text-end d-none d-md-block">
                                <i class="fa fa-graduation-cap" style="font-size: 100px; opacity: 0.2;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards Row -->
        <div class="row g-4 mb-4">
            <!-- Enrolled Courses -->
            <div class="col-xl-3 col-sm-6 animate-fade-up" style="animation-delay: 0.1s;">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="dashboard-box-icon bg-primary">
                                <i class="fa fa-book-open"></i>
                            </div>
                            <span class="stat-label">Active Enrollments</span>
                        </div>
                        <div class="quick-stats">{{ $enrolledCourses ?? '0' }}</div>
                        <p class="text-muted small mb-3">Total courses enrolled</p>
                        <a href="{{ url('school/my-courses') }}" class="btn btn-sm btn-outline-primary rounded-pill w-100">View Courses →</a>
                    </div>
                </div>
            </div>
            
            <!-- Completed Courses -->
            <div class="col-xl-3 col-sm-6 animate-fade-up" style="animation-delay: 0.2s;">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="dashboard-box-icon bg-success">
                                <i class="fa fa-trophy"></i>
                            </div>
                            <span class="stat-label">Achievements</span>
                        </div>
                        <div class="quick-stats">{{ $completedCourses ?? '0' }}</div>
                        <p class="text-muted small mb-3">Courses completed</p>
                        <a href="{{ url('school/completed-courses') }}" class="btn btn-sm btn-outline-success rounded-pill w-100">Certificates →</a>
                    </div>
                </div>
            </div>
            
            <!-- Pending Assignments -->
            <div class="col-xl-3 col-sm-6 animate-fade-up" style="animation-delay: 0.3s;">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="dashboard-box-icon bg-warning">
                                <i class="fa fa-clipboard-list"></i>
                            </div>
                            <span class="stat-label">Pending Tasks</span>
                        </div>
                        <div class="quick-stats">{{ $pendingAssignments ?? '0' }}</div>
                        <p class="text-muted small mb-3">Assignments to submit</p>
                        <a href="{{ url('school/assignments') }}" class="btn btn-sm btn-outline-warning rounded-pill w-100">Submit Now →</a>
                    </div>
                </div>
            </div>
            
            <!-- Study Hours -->
            <div class="col-xl-3 col-sm-6 animate-fade-up" style="animation-delay: 0.4s;">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="dashboard-box-icon bg-info">
                                <i class="fa fa-hourglass-half"></i>
                            </div>
                            <span class="stat-label">This Week</span>
                        </div>
                        <div class="quick-stats">{{ $studyHours ?? '0' }}<span style="font-size: 1rem;">h</span></div>
                        <p class="text-muted small mb-3">Total study time</p>
                        <a href="{{ url('school/analytics') }}" class="btn btn-sm btn-outline-info rounded-pill w-100">Analytics →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle Section: Course Progress & Recent Activity -->
        <div class="row g-4 mb-4">
            <!-- Course Progress -->
            <div class="col-xl-6 col-lg-12">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="section-header">
                            <h5>Your Learning Progress</h5>
                            <a href="{{ url('school/learning-progress') }}" class="view-all">View All →</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(isset($courseProgress) && count($courseProgress) > 0)
                            @foreach($courseProgress as $course)
                                <div class="course-item">
                                    <div class="course-info">
                                        <span class="fw-semibold">{{ $course['name'] }}</span>
                                        <span class="text-primary fw-bold">{{ $course['progress'] }}%</span>
                                    </div>
                                    <div class="progress-custom">
                                        <div class="progress-bar-custom" style="width: {{ $course['progress'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="fa fa-rocket fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No active courses found. Start your learning journey!</p>
                                <a href="{{ url('school/courses') }}" class="btn btn-primary rounded-pill">Browse Courses</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-xl-6 col-lg-12">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="section-header">
                            <h5>Recent Activity</h5>
                            <a href="{{ url('school/activity') }}" class="view-all">View History →</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <ul class="activity-list">
                            <li class="activity-item">
                                <div class="activity-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                                    <i class="fa fa-play-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Started new lesson</div>
                                    <div class="activity-desc">Web Development Basics - Chapter 3: JavaScript Fundamentals</div>
                                    <div class="activity-time"><i class="fa fa-clock-o me-1"></i>2 hours ago</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon" style="background: linear-gradient(135deg, #51cf66, #94d82d);">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Completed quiz</div>
                                    <div class="activity-desc">Python Programming Quiz - Score: 85% (Excellent!)</div>
                                    <div class="activity-time"><i class="fa fa-clock-o me-1"></i>Yesterday, 4:30 PM</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon" style="background: linear-gradient(135deg, #ffd43b, #ff922b);">
                                    <i class="fa fa-upload"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Submitted assignment</div>
                                    <div class="activity-desc">Mobile App Design Project - Waiting for review</div>
                                    <div class="activity-time"><i class="fa fa-clock-o me-1"></i>2 days ago</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon" style="background: linear-gradient(135deg, #339af0, #5c7cfa);">
                                    <i class="fa fa-comments"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">New forum reply</div>
                                    <div class="activity-desc">In "JavaScript Best Practices" discussion thread</div>
                                    <div class="activity-time"><i class="fa fa-clock-o me-1"></i>3 days ago</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links & Resources -->
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="section-header">
                            <h5>Quick Access</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-4 text-center">
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ url('school/library') }}" class="quick-link-card">
                                    <div class="quick-link-icon text-primary">
                                        <i class="fa fa-book fa-2x"></i>
                                    </div>
                                    <h6 class="quick-link-title">Digital Library</h6>
                                    <small class="text-muted">eBooks & Resources</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ url('school/live-classes') }}" class="quick-link-card">
                                    <div class="quick-link-icon text-success">
                                        <i class="fa fa-video-camera fa-2x"></i>
                                    </div>
                                    <h6 class="quick-link-title">Live Classes</h6>
                                    <small class="text-muted">Join session now</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ url('school/discussions') }}" class="quick-link-card">
                                    <div class="quick-link-icon text-warning">
                                        <i class="fa fa-users fa-2x"></i>
                                    </div>
                                    <h6 class="quick-link-title">Discussion Forums</h6>
                                    <small class="text-muted">Ask & answer</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ url('school/support') }}" class="quick-link-card">
                                    <div class="quick-link-icon text-info">
                                        <i class="fa fa-headphones fa-2x"></i>
                                    </div>
                                    <h6 class="quick-link-title">Support Center</h6>
                                    <small class="text-muted">Get help 24/7</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optional: Motivational Quote Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card bg-light border-0">
                    <div class="card-body text-center py-3">
                        <p class="mb-0 fst-italic text-muted">"The beautiful thing about learning is that no one can take it away from you." - B.B. King</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection