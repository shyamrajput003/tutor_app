@php
$user = Auth::user();
// Sample notifications for testing
$notifications = [
    [
        'id' => 1,
        'title' => 'New Assignment Posted',
        'message' => 'Mathematics assignment due tomorrow',
        'time' => '10 minutes ago',
        'type' => 'assignment',
        'read' => false,
        'icon' => 'fa-tasks',
        'color' => 'warning'
    ],
    [
        'id' => 2,
        'title' => 'Grade Updated',
        'message' => 'Your Science quiz grade has been updated',
        'time' => '1 hour ago',
        'type' => 'grade',
        'read' => false,
        'icon' => 'fa-star',
        'color' => 'success'
    ],
    [
        'id' => 3,
        'title' => 'Live Class Reminder',
        'message' => 'English live class starts in 30 minutes',
        'time' => '2 hours ago',
        'type' => 'calendar',
        'read' => true,
        'icon' => 'fa-video',
        'color' => 'info'
    ],
    [
        'id' => 4,
        'title' => 'System Update',
        'message' => 'Platform maintenance scheduled for Sunday',
        'time' => '1 day ago',
        'type' => 'system',
        'read' => true,
        'icon' => 'fa-cogs',
        'color' => 'primary'
    ],
    [
        'id' => 5,
        'title' => 'Course Certificate',
        'message' => 'Your Web Development course certificate is ready',
        'time' => '2 days ago',
        'type' => 'certificate',
        'read' => true,
        'icon' => 'fa-award',
        'color' => 'success'
    ]
];

$unreadNotifications = collect($notifications)->where('read', false)->count();

// Sample messages for testing
$messages = [
    [
        'id' => 1,
        'sender' => 'Dr. Sharma',
        'subject' => 'Regarding Assignment',
        'message' => 'Please submit your assignment by tomorrow',
        'time' => '30 minutes ago',
        'read' => false,
        'avatar' => 'https://ui-avatars.com/api/?name=Dr+Sharma&background=4ECDC4&color=fff'
    ],
    [
        'id' => 2,
        'sender' => 'Study Group',
        'subject' => 'Group Discussion',
        'message' => 'Meeting at 4 PM today for project discussion',
        'time' => '2 hours ago',
        'read' => false,
        'avatar' => 'https://ui-avatars.com/api/?name=Study+Group&background=96CEB4&color=fff'
    ],
    [
        'id' => 3,
        'sender' => 'Admin',
        'subject' => 'Payment Confirmation',
        'message' => 'Your payment for the course has been confirmed',
        'time' => '1 day ago',
        'read' => true,
        'avatar' => 'https://ui-avatars.com/api/?name=Admin&background=FF6B6B&color=fff'
    ]
];

$unreadMessages = collect($messages)->where('read', false)->count();
@endphp

<!-- Page Header Start-->
<div class="page-header">
    <div class="header-wrapper row m-0">
        <div class="header-logo-wrapper col-auto p-0">
            <div class="logo-wrapper">
                <a href="{{ url('student/dashboard') }}"> 
                    <img class="img-fluid for-light" src="{{ asset('assets/custom/images/logo/logo.png')}}" alt="Logo">
                    <img class="img-fluid for-dark" src="{{ asset('assets/custom/images/logo/logo_dark.png')}}" alt="Logo Dark">
                </a>
            </div>
            <div class="toggle-sidebar">
                <i class="fa fa-bars sidebar-toggle" style="position: relative;left: 12px;top: 5px;" aria-hidden="true"></i>
            </div>
        </div>
        
        <!-- Search Form -->
        <form class="col-sm-4 form-inline search-full d-none d-xl-block" action="#" method="get">
            <div class="form-group">
                <input type="text" class="form-control search-input" placeholder="Search courses, assignments, or messages..." 
                       aria-label="Search">
                <button type="submit" class="btn btn-search">
                    <i class="fa fa-search"></i>
                </button>
            </div>
        </form>
        
        <div class="nav-right col-xl-8 col-lg-12 col-auto pull-right right-header p-0">
            <ul class="nav-menus">
                <!-- Mobile Search Toggle -->
                <li class="serchinput d-xl-none">
                    <div class="serchbox" id="mobile-search-toggle">
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </div>
                    <div class="form-group search-form mobile-search-form d-none">
                        <input type="text" placeholder="Search here..." class="form-control">
                        <button type="button" class="btn-close-search">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </li>

                @if($user && $user->type === 'student' && $user->hasActiveStudentTrial())
                <li class="px-1 d-flex align-items-center flex-shrink-1" style="list-style: none; max-width: 100%;">
                    <span class="badge rounded-pill bg-info text-white px-2 px-sm-3 py-2 f-12 f-sm-14" style="white-space: nowrap; text-overflow: ellipsis; overflow: hidden; max-width: 58vw;">
                        <i class="fa fa-clock-o me-1"></i>
                        Trial · {{ $user->student_trial_ends_at->diffForHumans() }}
                    </span>
                </li>
                @endif

                <!-- Dashboard Quick Access -->
                <li class="d-none d-lg-inline-block">
                    <a href="{{ url('student/dashboard') }}" class="nav-link" title="Dashboard">
                        <i class="fa fa-home"></i>
                    </a>
                </li>

                <!-- Calendar -->
                <li class="onhover-dropdown">
                    <div class="notification-box">
                        <a href="{{ url('student/calendar') }}" class="nav-link" title="Calendar">
                            <i class="fa fa-calendar"></i>
                        </a>
                    </div>
                </li>

                <!-- Messages -->
                <li class="onhover-dropdown">
                    <div class="notification-box">
                        <a href="javascript:void(0)" class="nav-link" title="Messages">
                            <i class="fa fa-envelope"></i>
                            @if($unreadMessages > 0)
                                <span class="badge badge-pill badge-danger notification-badge">{{ $unreadMessages }}</span>
                            @endif
                        </a>
                        <div class="notification-dropdown onhover-show-div" id="messages-dropdown">
                            <div class="notification-heading">
                                <h6 class="f-18 mb-0 dropdown-title">Messages</h6>
                                <a href="{{ url('student/messages') }}" class="mark-read">View All</a>
                            </div>
                            <div class="notification-body">
                                @if(count($messages) > 0)
                                    @foreach($messages as $message)
                                        <a href="javascript:void(0)" class="d-flex align-items-center notification-item message-item {{ !$message['read'] ? 'unread' : '' }}" 
                                           data-message-id="{{ $message['id'] }}">
                                            <div class="notification-icon">
                                                <img src="{{ $message['avatar'] }}" alt="{{ $message['sender'] }}" 
                                                     class="img-fluid rounded-circle" style="width: 40px; height: 40px;">
                                            </div>
                                            <div class="notification-content flex-grow-1">
                                                <h6>{{ $message['sender'] }}</h6>
                                                <p class="mb-1">{{ $message['subject'] }}</p>
                                                <small class="text-muted">{{ Str::limit($message['message'], 40) }}</small>
                                                <span class="notification-time">{{ $message['time'] }}</span>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="text-center py-3">
                                        <i class="fa fa-envelope-open text-muted fa-2x mb-2"></i>
                                        <p class="text-muted mb-0">No messages</p>
                                    </div>
                                @endif
                            </div>
                            <div class="notification-footer">
                                <a href="{{ url('student/messages') }}" class="btn btn-primary btn-sm w-100">Go to Messages</a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Notifications (hidden on small screens to keep profile visible) -->
                <li class="onhover-dropdown nav-item-hide-mobile">
                    <div class="notification-box">
                        <a href="javascript:void(0)" class="nav-link" title="Notifications">
                            <i class="fa fa-bell"></i>
                            @if($unreadNotifications > 0)
                                <span class="badge badge-pill badge-danger notification-badge" id="notification-count">{{ $unreadNotifications }}</span>
                            @endif
                        </a>
                        <div class="notification-dropdown onhover-show-div" id="notifications-dropdown">
                            <div class="notification-heading">
                                <h6 class="f-18 mb-0 dropdown-title">Notifications</h6>
                                <a href="javascript:void(0)" class="mark-read" id="mark-all-read">Mark all as read</a>
                            </div>
                            <div class="notification-body">
                                @if(count($notifications) > 0)
                                    @foreach($notifications as $notification)
                                        <a href="javascript:void(0)" class="d-flex align-items-center notification-item {{ !$notification['read'] ? 'unread' : '' }}" 
                                           data-notification-id="{{ $notification['id'] }}">
                                            <div class="notification-icon bg-{{ $notification['color'] }}-light">
                                                <i class="fa {{ $notification['icon'] }} text-{{ $notification['color'] }}"></i>
                                            </div>
                                            <div class="notification-content flex-grow-1">
                                                <h6>{{ $notification['title'] }}</h6>
                                                <p>{{ $notification['message'] }}</p>
                                                <span class="notification-time">{{ $notification['time'] }}</span>
                                            </div>
                                            @if(!$notification['read'])
                                                <div class="notification-unread-dot"></div>
                                            @endif
                                        </a>
                                    @endforeach
                                @else
                                    <div class="text-center py-3">
                                        <i class="fa fa-bell-slash text-muted fa-2x mb-2"></i>
                                        <p class="text-muted mb-0">No notifications</p>
                                    </div>
                                @endif
                            </div>
                            <div class="notification-footer">
                                <a href="{{ url('student/notifications') }}" class="btn btn-primary btn-sm w-100">View All Notifications</a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Dark/Light Mode Toggle (hidden on small screens) -->
                <li class="nav-item-hide-mobile">
                    <div class="mode" id="theme-toggle" title="Toggle Theme">
                        <i class="fa fa-sun"></i>
                        <i class="fa fa-moon d-none"></i>
                    </div>
                </li>

                <!-- User Profile Dropdown -->
                <li class="profile-nav profile-nav-student onhover-dropdown pe-0 py-0">
                    <div class="d-flex align-items-center profile-media" title="Account menu">
                        <img class="b-r-25" src="{{ $user->getAvatarUrl() }}" alt="{{ $user->name }}" 
                             onerror="this.src='{{ asset('assets/custom/images/dashboard/profile.png') }}'">
                        <div class="flex-grow-1 user d-none d-md-block">
                            <span>{{ $user->name }}</span>
                            <p class="mb-0 font-nunito">
                                Student
                                <i class="fa fa-angle-down ms-1" aria-hidden="true"></i>
                            </p>
                        </div>
                    </div>
                    <ul class="profile-dropdown onhover-show-div">
                        <li>
                            <a href="{{ route('student.profile') }}">
                                <i class="fa fa-user"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('student/my-courses') }}">
                                <i class="fa fa-book"></i>
                                <span>My Courses</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('student/assignments') }}">
                                <i class="fa fa-file-text"></i>
                                <span>Assignments</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('student/settings') }}">
                                <i class="fa fa-cog"></i>
                                <span>Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('student/help') }}">
                                <i class="fa fa-question-circle"></i>
                                <span>Help & Support</span>
                            </a>
                        </li>
                        <li class="dropdown-divider"></li>
                        <li>
                            <a href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa fa-sign-out-alt"></i>
                                <span>Log Out</span>
                            </a>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- Page Header Ends-->

<style>
    /* Header Custom Styles */
    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        font-size: 10px;
        padding: 3px 6px;
        min-width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .notification-box {
        position: relative;
    }
    
    .notification-dropdown {
        width: 350px;
        max-width: 90vw;
        padding: 0;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 1px solid #eee;
    }
    
    .notification-heading {
        padding: 15px;
        border-bottom: 1px solid #f1f1f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f9fa;
        border-radius: 10px 10px 0 0;
    }
    
    .notification-heading .mark-read {
        font-size: 12px;
        color: #7366ff;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .notification-heading .mark-read:hover {
        color: #5a4dff;
    }
    
    .notification-body {
        max-height: 400px;
        overflow-y: auto;
        padding: 5px 0;
    }
    
    .notification-item {
        padding: 12px 15px;
        border-bottom: 1px solid #f9f9f9;
        color: #666;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .notification-item:hover {
        background: #f8f9fa;
        transform: translateX(5px);
    }
    
    .notification-item.unread {
        background: rgba(115, 102, 255, 0.05);
    }
    
    .notification-item.unread::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 6px;
        background: #7366ff;
        border-radius: 50%;
    }
    
    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
    }
    
    .notification-icon.bg-primary-light {
        background: rgba(115, 102, 255, 0.1);
    }
    
    .notification-icon.bg-success-light {
        background: rgba(84, 186, 74, 0.1);
    }
    
    .notification-icon.bg-warning-light {
        background: rgba(255, 170, 5, 0.1);
    }
    
    .notification-icon.bg-info-light {
        background: rgba(23, 162, 184, 0.1);
    }
    
    .notification-icon i {
        font-size: 16px;
    }
    
    .notification-content {
        flex: 1;
        min-width: 0;
    }
    
    .notification-content h6 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 3px;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .notification-content p {
        font-size: 12px;
        margin-bottom: 5px;
        color: #666;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .notification-time {
        font-size: 11px;
        color: #999;
        display: block;
        margin-top: 2px;
    }
    
    .notification-unread-dot {
        width: 8px;
        height: 8px;
        background: #7366ff;
        border-radius: 50%;
        flex-shrink: 0;
        margin-left: 10px;
        animation: blink 1.5s infinite;
    }
    
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .notification-footer {
        padding: 15px;
        border-top: 1px solid #f1f1f1;
        background: #f8f9fa;
        border-radius: 0 0 10px 10px;
    }
    
    .message-item .notification-icon {
        padding: 0;
        overflow: hidden;
    }
    
    .message-item .notification-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-media img {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border: 2px solid #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .profile-media:hover img {
        border-color: #7366ff;
        transform: scale(1.05);
    }
    
    .profile-dropdown {
        width: 230px;
        padding: 10px 0;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 1px solid #eee;
    }
    
    .profile-dropdown li a {
        padding: 10px 20px;
        display: flex;
        align-items: center;
        color: #666;
        transition: all 0.3s ease;
        border-radius: 0;
    }
    
    .profile-dropdown li a:hover {
        background: linear-gradient(90deg, rgba(115, 102, 255, 0.1), transparent);
        color: #7366ff;
        padding-left: 25px;
    }
    
    .profile-dropdown li a i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
        font-size: 14px;
    }
    
    .profile-dropdown .dropdown-divider {
        margin: 8px 0;
        border-top: 1px solid #f1f1f1;
    }
    
    .nav-menus li .nav-link {
        padding: 15px;
        color: #666;
        position: relative;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    
    .nav-menus li .nav-link:hover {
        color: #7366ff;
        transform: translateY(-2px);
    }
    
    .mode {
        cursor: pointer;
        padding: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .mode:hover {
        transform: rotate(15deg);
    }
    
    .mode i {
        font-size: 18px;
        color: #666;
        transition: color 0.3s ease;
    }
    
    .mode:hover i {
        color: #7366ff;
    }
    
    .search-input {
        padding: 10px 15px;
        border-radius: 25px;
        border: 1px solid #ddd;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: #7366ff;
        box-shadow: 0 0 0 0.2rem rgba(115, 102, 255, 0.25);
    }
    
    .btn-search {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #666;
        transition: color 0.3s ease;
    }
    
    .btn-search:hover {
        color: #7366ff;
    }
    
    .mobile-search-form {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.98);
        z-index: 9999;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }
    
    .mobile-search-form .form-control {
        padding: 15px;
        font-size: 16px;
        border-radius: 10px;
        border: 2px solid #7366ff;
    }
    
    .btn-close-search {
        position: absolute;
        top: 30px;
        right: 30px;
        background: none;
        border: none;
        font-size: 24px;
        color: #666;
        transition: color 0.3s ease;
    }
    
    .btn-close-search:hover {
        color: #f73164;
    }
    
    /* Responsive adjustments */
    @media (max-width: 1199px) {
        .notification-dropdown {
            position: fixed !important;
            left: 50% !important;
            top: 80px !important;
            transform: translateX(-50%) !important;
            width: 90vw;
            max-width: 400px;
        }
    }

    /* Keep profile visible on mobile — hide extra header icons */
    @media (max-width: 991px) {
        .nav-item-hide-mobile {
            display: none !important;
        }

        .page-wrapper .page-header .header-wrapper .nav-right > ul {
            position: relative !important;
            top: auto !important;
        }

        .page-header .header-wrapper .nav-right {
            overflow: visible;
            flex: 1 1 auto;
            min-width: 0;
        }

        .page-header .header-wrapper .nav-menus {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: flex-end;
            gap: 0;
            width: 100%;
        }

        .page-header .header-wrapper .profile-nav-student {
            flex-shrink: 0;
            margin-left: 4px;
        }

        .page-header .header-wrapper .profile-nav-student .profile-media img {
            width: 36px !important;
            height: 36px !important;
            min-width: 36px;
        }

        .page-header .header-wrapper .profile-nav-student .profile-dropdown {
            right: 0;
            left: auto;
        }

        .page-header .header-wrapper .profile-nav-student .profile-dropdown.active {
            display: block;
            opacity: 1;
            visibility: visible;
            top: 52px;
        }
    }

    @media (max-width: 575px) {
        .page-header .header-wrapper .nav-menus > li:not(.profile-nav-student) .nav-link,
        .page-header .header-wrapper .nav-menus > li.serchinput .serchbox {
            padding: 10px 8px;
        }
    }
</style>

<script>
    // Theme Toggle
    document.getElementById('theme-toggle')?.addEventListener('click', function() {
        const html = document.documentElement;
        const sunIcon = this.querySelector('.fa-sun');
        const moonIcon = this.querySelector('.fa-moon');
        
        if (html.getAttribute('data-bs-theme') === 'dark') {
            html.removeAttribute('data-bs-theme');
            localStorage.setItem('theme', 'light');
            sunIcon.classList.remove('d-none');
            moonIcon.classList.add('d-none');
            showToast('Light mode activated', 'success');
        } else {
            html.setAttribute('data-bs-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            sunIcon.classList.add('d-none');
            moonIcon.classList.remove('d-none');
            showToast('Dark mode activated', 'info');
        }
    });
    
    // Check saved theme on load
    document.addEventListener('DOMContentLoaded', function() {
        const savedTheme = localStorage.getItem('theme');
        const toggle = document.getElementById('theme-toggle');
        const sunIcon = toggle?.querySelector('.fa-sun');
        const moonIcon = toggle?.querySelector('.fa-moon');
        
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
            sunIcon?.classList.add('d-none');
            moonIcon?.classList.remove('d-none');
        }
        
        // Initialize notifications and messages
        initializeTestingFeatures();
    });
    
    // Mobile Search Toggle
    document.getElementById('mobile-search-toggle')?.addEventListener('click', function() {
        const searchForm = document.querySelector('.mobile-search-form');
        searchForm.classList.toggle('d-none');
        if (!searchForm.classList.contains('d-none')) {
            searchForm.querySelector('.form-control').focus();
        }
    });
    
    document.querySelector('.btn-close-search')?.addEventListener('click', function() {
        document.querySelector('.mobile-search-form').classList.add('d-none');
    });
    
    // Close mobile search on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelector('.mobile-search-form').classList.add('d-none');
        }
    });
    
    // Testing Features Initialization
    function initializeTestingFeatures() {
        // Mark notification as read on click
        document.querySelectorAll('.notification-item[data-notification-id]').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const notificationId = this.dataset.notificationId;
                
                if (this.classList.contains('unread')) {
                    // Mark as read visually
                    this.classList.remove('unread');
                    const unreadDot = this.querySelector('.notification-unread-dot');
                    if (unreadDot) unreadDot.remove();
                    
                    // Update notification count
                    updateNotificationCount(-1);
                    
                    // Show success message
                    showToast('Notification marked as read', 'success');
                    
                    // Simulate server update
                    simulateServerUpdate('notification', notificationId, 'read');
                }
            });
        });
        
        // Mark message as read on click
        document.querySelectorAll('.message-item[data-message-id]').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const messageId = this.dataset.messageId;
                
                if (this.classList.contains('unread')) {
                    // Mark as read visually
                    this.classList.remove('unread');
                    
                    // Update message count (you would need to track this separately)
                    showToast('Message opened', 'info');
                    
                    // Simulate server update
                    simulateServerUpdate('message', messageId, 'read');
                }
            });
        });
        
        // Mark all notifications as read
        document.getElementById('mark-all-read')?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const unreadItems = document.querySelectorAll('.notification-item.unread');
            const unreadCount = unreadItems.length;
            
            if (unreadCount > 0) {
                unreadItems.forEach(item => {
                    item.classList.remove('unread');
                    const unreadDot = item.querySelector('.notification-unread-dot');
                    if (unreadDot) unreadDot.remove();
                });
                
                // Update notification count
                updateNotificationCount(-unreadCount);
                
                showToast(`Marked ${unreadCount} notifications as read`, 'success');
                simulateServerUpdate('notifications', 'all', 'read');
            } else {
                showToast('No unread notifications', 'info');
            }
        });
        
        // Simulate new notification every 2 minutes for testing
        setInterval(simulateNewNotification, 120000);
        
        // Simulate new message every 3 minutes for testing
        setInterval(simulateNewMessage, 180000);
    }
    
    // Update notification count
    function updateNotificationCount(change) {
        const badge = document.getElementById('notification-count');
        const currentCount = badge ? parseInt(badge.textContent) : 0;
        const newCount = Math.max(0, currentCount + change);
        
        if (badge) {
            if (newCount > 0) {
                badge.textContent = newCount;
                badge.style.display = 'flex';
                badge.classList.add('animate-pulse');
                setTimeout(() => badge.classList.remove('animate-pulse'), 1000);
            } else {
                badge.style.display = 'none';
            }
        }
    }
    
    // Simulate new notification for testing
    function simulateNewNotification() {
        const notifications = [
            {
                title: 'New Course Available',
                message: 'Check out the new Python Programming course',
                type: 'course',
                icon: 'fa-graduation-cap',
                color: 'primary'
            },
            {
                title: 'Assignment Graded',
                message: 'Your Mathematics assignment has been graded',
                type: 'grade',
                icon: 'fa-star',
                color: 'success'
            },
            {
                title: 'Live Session Starting',
                message: 'Join the live session on Web Development in 10 minutes',
                type: 'live',
                icon: 'fa-video',
                color: 'info'
            }
        ];
        
        const randomNotif = notifications[Math.floor(Math.random() * notifications.length)];
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        // Create new notification element
        const notificationHtml = `
            <a href="javascript:void(0)" class="d-flex align-items-center notification-item unread" 
               data-notification-id="new-${Date.now()}">
                <div class="notification-icon bg-${randomNotif.color}-light">
                    <i class="fa ${randomNotif.icon} text-${randomNotif.color}"></i>
                </div>
                <div class="notification-content flex-grow-1">
                    <h6>${randomNotif.title}</h6>
                    <p>${randomNotif.message}</p>
                    <span class="notification-time">${timestamp}</span>
                </div>
                <div class="notification-unread-dot"></div>
            </a>
        `;
        
        // Add to notifications dropdown
        const notificationBody = document.querySelector('#notifications-dropdown .notification-body');
        if (notificationBody) {
            const emptyDiv = notificationBody.querySelector('.text-center');
            if (emptyDiv) emptyDiv.remove();
            
            notificationBody.insertAdjacentHTML('afterbegin', notificationHtml);
            
            // Update count
            updateNotificationCount(1);
            
            // Show desktop notification if allowed
            if (Notification.permission === 'granted') {
                new Notification(randomNotif.title, {
                    body: randomNotif.message,
                    icon: '{{ asset("assets/custom/images/logo/logo.png") }}'
                });
            }
            
            // Show toast
            showToast(`New notification: ${randomNotif.title}`, 'info');
        }
        
        // Add click handler to new notification
        const newItem = notificationBody.querySelector('.notification-item:first-child');
        if (newItem) {
            newItem.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.classList.contains('unread')) {
                    this.classList.remove('unread');
                    const unreadDot = this.querySelector('.notification-unread-dot');
                    if (unreadDot) unreadDot.remove();
                    updateNotificationCount(-1);
                }
            });
        }
    }
    
    // Simulate new message for testing
    function simulateNewMessage() {
        const senders = ['Dr. Sharma', 'Study Group', 'Course Mentor', 'Admin'];
        const subjects = [
            'Important Announcement',
            'Assignment Update',
            'Course Material',
            'Meeting Reminder'
        ];
        const messages = [
            'Please check the updated course schedule',
            'Your submission has been received',
            'New study material has been uploaded',
            'Don\'t forget about tomorrow\'s session'
        ];
        
        const randomSender = senders[Math.floor(Math.random() * senders.length)];
        const randomSubject = subjects[Math.floor(Math.random() * subjects.length)];
        const randomMessage = messages[Math.floor(Math.random() * messages.length)];
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(randomSender)}&background=${Math.floor(Math.random()*16777215).toString(16)}&color=fff`;
        
        const messageHtml = `
            <a href="javascript:void(0)" class="d-flex align-items-center notification-item message-item unread" 
               data-message-id="new-${Date.now()}">
                <div class="notification-icon">
                    <img src="${avatarUrl}" alt="${randomSender}" 
                         class="img-fluid rounded-circle" style="width: 40px; height: 40px;">
                </div>
                <div class="notification-content flex-grow-1">
                    <h6>${randomSender}</h6>
                    <p class="mb-1">${randomSubject}</p>
                    <small class="text-muted">${randomMessage}</small>
                    <span class="notification-time">${timestamp}</span>
                </div>
            </a>
        `;
        
        const messageBody = document.querySelector('#messages-dropdown .notification-body');
        if (messageBody) {
            const emptyDiv = messageBody.querySelector('.text-center');
            if (emptyDiv) emptyDiv.remove();
            
            messageBody.insertAdjacentHTML('afterbegin', messageHtml);
            
            // Update message badge
            const messageBadge = document.querySelector('.fa-envelope').parentElement.querySelector('.notification-badge');
            if (messageBadge) {
                const currentCount = parseInt(messageBadge.textContent) || 0;
                messageBadge.textContent = currentCount + 1;
                messageBadge.style.display = 'flex';
            } else {
                const envelopeLink = document.querySelector('.fa-envelope').parentElement;
                envelopeLink.insertAdjacentHTML('beforeend', 
                    '<span class="badge badge-pill badge-danger notification-badge">1</span>');
            }
            
            showToast(`New message from ${randomSender}`, 'info');
        }
    }
    
    // Simulate server update
    function simulateServerUpdate(type, id, action) {
        console.log(`Simulating server update: ${type} ${id} ${action}`);
        // In real application, you would make an AJAX call here
        // fetch(`/student/${type}/${id}/${action}`, { method: 'POST' });
    }
    
    // Toast notification function
    function showToast(message, type = 'info') {
        const toastId = 'toast-' + Date.now();
        const toastHtml = `
            <div id="${toastId}" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
                <div class="toast show align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fa ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', toastHtml);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            const toast = document.getElementById(toastId);
            if (toast) toast.remove();
        }, 3000);
        
        // Add click to dismiss
        const closeBtn = document.querySelector(`#${toastId} .btn-close`);
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                const toast = document.getElementById(toastId);
                if (toast) toast.remove();
            });
        }
    }
    
    // Request notification permission on click
    document.querySelector('.fa-bell').parentElement.addEventListener('click', function() {
        if (Notification.permission === 'default') {
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    showToast('Desktop notifications enabled!', 'success');
                }
            });
        }
    });
</script>