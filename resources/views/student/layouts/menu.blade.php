@php
    $sidebarUser = Auth::user();
@endphp
<!-- Page Sidebar Start-->
<div class="sidebar-wrapper" data-layout="stroke-svg">
   <div>
      <div class="logo-wrapper">
         <a href="{{ route('student.dashboard') }}">
            <img style="width: 123px;height: 68px;" class="img-fluid for-light" src="{{ asset('assets/custom/images/logo/logo.jpeg')}}" alt="">
            <img style="width: 123px;height: 68px;" class="img-fluid for-dark" src="{{ asset('assets/custom/images/logo/logo.jpeg')}}" alt="">
        </a>
         <div class="toggle-sidebar">
            <i class="fa fa-bars sidebar-toggle" aria-hidden="true"></i>
         </div>
      </div>
      <div class="logo-icon-wrapper">
         <a href="{{ route('student.dashboard') }}">
            <img class="img-fluid" src="{{ asset('assets/custom/images/logo/logo-icon.png')}}" alt="">
         </a>
      </div>
      <nav class="sidebar-main">
         <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
         <div id="sidebar-menu">
            <ul class="sidebar-links" id="simple-bar">
                <li class="back-btn">
                    <a href="#">
                        <img class="img-fluid" src="{{ asset('assets/custom/images/logo/logo-icon.png') }}" alt="">
                    </a>
                    <div class="mobile-back text-end">
                        <span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
                    </div>
                </li>

                <!-- Mobile account (profile + logout at top of sidebar) -->
                <li class="sidebar-mobile-account">
                    <div class="sidebar-mobile-account__card">
                        <img src="{{ $sidebarUser->getAvatarUrl() }}" alt="{{ $sidebarUser->name }}"
                             onerror="this.src='{{ asset('assets/custom/images/dashboard/profile.png') }}'">
                        <div class="sidebar-mobile-account__info">
                            <strong>{{ $sidebarUser->name }}</strong>
                            <span>Student</span>
                        </div>
                    </div>
                    <div class="sidebar-mobile-account__actions">
                        <a href="{{ route('student.profile') }}" class="sidebar-mobile-account__btn">
                            <i class="fa fa-user"></i> Profile
                        </a>
                        <a href="{{ route('logout') }}" class="sidebar-mobile-account__btn sidebar-mobile-account__btn--logout"
                           onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                            <i class="fa fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                    <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

                <!-- General -->
                <li class="sidebar-main-title">
                    <div><h6 class="lan-1">General</h6></div>
                </li>

                <!-- Dashboard -->
                <li class="sidebar-list {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('student.dashboard') }}">
                        <i data-feather="home"></i>
                        <span class="lan-3">Dashboard</span>
                    </a>
                </li>

                <!-- Applications Title -->
                <li class="sidebar-main-title">
                    <div><h6 class="lan-8">Test Series</h6></div>
                </li>

                <!-- Test Series Dropdown -->
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-clipboard"></i>
                        <span class="lan-6">Test Series</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li class="{{ request()->routeIs('student.tests.index') ? 'active' : '' }}">
                            <a href="{{ route('student.tests.index') }}">
                                <i class="ti ti-list"></i>All Test Series
                                @if($newTestsCount ?? 0 > 0)
                                <span class="badge badge-danger badge-pill ms-2">{{ $newTestsCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('student.tests.ongoing') ? 'active' : '' }}">
                            <a href="#">
                                <i class="ti ti-clock"></i>Ongoing Tests
                                @if($ongoingTestsCount ?? 0 > 0)
                                <span class="badge badge-warning badge-pill ms-2">{{ $ongoingTestsCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('student.tests.upcoming') ? 'active' : '' }}">
                            <a href="#">
                                <i class="ti ti-calendar"></i>Upcoming Tests
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('student.tests.recommended') ? 'active' : '' }}">
                            <a href="#">
                                <i class="ti ti-star"></i>Recommended
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('student.tests.featured') ? 'active' : '' }}">
                            <a href="#">
                                <i class="ti ti-award"></i>Featured Tests
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Test History -->
                <li class="sidebar-list {{ request()->routeIs('student.tests.history') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('student.tests.history') }}">
                        <i class="ti ti-history"></i>
                        <span>Test History</span>
                        @if($recentAttemptsCount ?? 0 > 0)
                        <span class="badge badge-primary badge-pill ms-2">{{ $recentAttemptsCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Purchases & Subscriptions -->
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-shopping-cart"></i>
                        <span>Packages</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li class="{{ request()->routeIs('student.packages.index') ? 'active' : '' }}">
                            <a href="{{ route('student.packages.index') }}">
                                <i class="ti ti-gift"></i>Browse Packages
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('student.packages.my-subscriptions') ? 'active' : '' }}">
                            <a href="{{ route('student.packages.my-subscriptions') }}">
                                <i class="ti ti-receipt"></i>My Subscriptions
                                @if($activeSubscriptionsCount ?? 0 > 0)
                                <span class="badge badge-success badge-pill ms-2">{{ $activeSubscriptionsCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('student.packages.my-access') ? 'active' : '' }}">
                            <a href="{{ route('student.packages.my-access') }}">
                                <i class="ti ti-key"></i>My Access
                            </a>
                        </li>
                    </ul>
                </li>
            
                <!-- Requirements Menu -->
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-clipboard-list"></i>
                        <span>Requirements</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li class="{{ request()->routeIs('student.requirements.index') ? 'active' : '' }}">
                            <a href="{{ route('student.requirements.index') }}">
                                <i class="ti ti-list"></i>My Requirements
                                @if($pendingRequirementsCount ?? 0 > 0)
                                <span class="badge badge-warning badge-pill ms-2">{{ $pendingRequirementsCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('student.requirements.create') ? 'active' : '' }}">
                            <a href="{{ route('student.requirements.create') }}">
                                <i class="ti ti-plus"></i>Post New Requirement
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Performance Analytics -->
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-chart-bar"></i>
                        <span>Performance</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="#">
                                <i class="ti ti-trending-up"></i>Analytics
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-graph"></i>Progress Report
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-target"></i>Weak Areas
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-chart-pie"></i>Subject-wise
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Study Materials -->
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-book"></i>
                        <span>Study Materials</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="#">
                                <i class="ti ti-file-text"></i>PDF Notes
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-video"></i>Video Lectures
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-help"></i>Practice Questions
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-file"></i>Previous Papers
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Leaderboard & Rankings -->
                <li class="sidebar-list">
                    <a class="sidebar-link" href="#">
                        <i class="ti ti-trophy"></i>
                        <span>Leaderboard</span>
                        @if($userRank ?? 0 > 0)
                        <span class="badge badge-success badge-pill ms-2">#{{ $userRank }}</span>
                        @endif
                    </a>
                </li>

                <!-- Discussions & Forum -->
                <li class="sidebar-list">
                    <a class="sidebar-link" href="#">
                        <i class="ti ti-messages"></i>
                        <span>Discussions</span>
                        @if($unreadMessagesCount ?? 0 > 0)
                        <span class="badge badge-danger badge-pill ms-2">{{ $unreadMessagesCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Schedule & Planner -->
                <li class="sidebar-main-title">
                    <div><h6>Planning & Schedule</h6></div>
                </li>

                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-calendar-event"></i>
                        <span>Study Planner</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="#">
                                <i class="ti ti-calendar"></i>Daily Schedule
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-checklist"></i>To-Do List
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-alarm"></i>Reminders
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-chart-line"></i>Progress Tracker
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- My Account -->
                <li class="sidebar-main-title">
                    <div><h6>My Account</h6></div>
                </li>

                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-user"></i>
                        <span>Profile</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('student.profile') }}">
                                <i class="fa fa-user"></i>View Profile
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('student.profile') }}">
                                <i class="fa fa-edit"></i>Edit Profile
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-settings"></i>Account Settings
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-shield"></i>Privacy Settings
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Purchases & Subscriptions -->
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <i class="ti ti-shopping-cart"></i>
                        <span>Purchases</span>
                        <div class="according-menu">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="#">
                                <i class="ti ti-receipt"></i>Order History
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-credit-card"></i>Subscriptions
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-wallet"></i>Payment Methods
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="ti ti-gift"></i>Refer & Earn
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Support & Help -->
                <li class="sidebar-list">
                    <a class="sidebar-link" href="#">
                        <i class="ti ti-headset"></i>
                        <span>Support</span>
                    </a>
                </li>

                <!-- Notifications -->
                <li class="sidebar-list">
                    <a class="sidebar-link" href="#">
                        <i class="ti ti-bell"></i>
                        <span>Notifications</span>
                        @if($unreadNotificationsCount ?? 0 > 0)
                        <span class="badge badge-danger badge-pill ms-2">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Quick Stats Widget -->
                <li class="sidebar-main-title">
                    <div><h6>Quick Stats</h6></div>
                </li>

                <li class="sidebar-stats">
                    <div class="sidebar-stats-container">
                        <div class="stats-item">
                            <div class="stats-icon bg-primary">
                                <i class="ti ti-clipboard-check"></i>
                            </div>
                            <div class="stats-info">
                                <h6>{{ $stats['total_tests'] ?? 0 }}</h6>
                                <span>Tests Taken</span>
                            </div>
                        </div>

                        <div class="stats-item">
                            <div class="stats-icon bg-success">
                                <i class="ti ti-trophy"></i>
                            </div>
                            <div class="stats-info">
                                <h6>{{ $stats['passed_tests'] ?? 0 }}</h6>
                                <span>Passed</span>
                            </div>
                        </div>

                        <div class="stats-item">
                            <div class="stats-icon bg-info">
                                <i class="ti ti-chart-line"></i>
                            </div>
                            <div class="stats-info">
                                <h6>{{ number_format($stats['average_score'] ?? 0, 1) }}%</h6>
                                <span>Avg. Score</span>
                            </div>
                        </div>

                        <div class="stats-item">
                            <div class="stats-icon bg-warning">
                                <i class="ti ti-clock"></i>
                            </div>
                            <div class="stats-info">
                                @php
                                    $totalHours = floor(($stats['total_time_spent'] ?? 0) / 3600);
                                    $totalMinutes = floor((($stats['total_time_spent'] ?? 0) % 3600) / 60);
                                @endphp
                                <h6>{{ $totalHours }}h {{ $totalMinutes }}m</h6>
                                <span>Study Time</span>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Logout -->
                <li class="sidebar-list logout-item">
                    <a class="sidebar-link" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('sidebar-logout-form-bottom').submit();">
                        <i class="fa fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                    <form id="sidebar-logout-form-bottom" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
         </div>
         <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
      </nav>
   </div>
</div>
<!-- Page Sidebar Ends-->

<style>
/* Mobile sidebar account block */
.sidebar-mobile-account {
    display: none;
    padding: 12px 16px 8px;
    margin: 0 12px 12px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    list-style: none;
}

.sidebar-mobile-account__card {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.sidebar-mobile-account__card img {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #7366ff;
}

.sidebar-mobile-account__info strong {
    display: block;
    font-size: 15px;
    color: #1f2f3e;
    line-height: 1.3;
}

.sidebar-mobile-account__info span {
    font-size: 12px;
    color: #86909c;
}

.sidebar-mobile-account__actions {
    display: flex;
    gap: 8px;
}

.sidebar-mobile-account__btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    background: rgba(115, 102, 255, 0.1);
    color: #7366ff;
    border: 1px solid rgba(115, 102, 255, 0.2);
}

.sidebar-mobile-account__btn--logout {
    background: rgba(255, 107, 107, 0.1);
    color: #ff6b6b;
    border-color: rgba(255, 107, 107, 0.25);
}

@media (max-width: 1199.98px) {
    .sidebar-mobile-account {
        display: block;
    }
}

.sidebar-stats {
    padding: 15px;
    margin-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.sidebar-stats-container {
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
    padding: 15px;
}

.stats-item {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.stats-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.stats-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    color: white;
}

.stats-icon.bg-primary { background: var(--primary-color); }
.stats-icon.bg-success { background: var(--success-color); }
.stats-icon.bg-info { background: var(--info-color); }
.stats-icon.bg-warning { background: var(--warning-color); }

.stats-info h6 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 2px;
    color: black;
}

.stats-info span {
    font-size: 12px;
    color: black;
}

.logout-item .sidebar-link {
    color: #ff6b6b;
}

.logout-item .sidebar-link:hover {
    color: #ff5252;
    background: rgba(255, 107, 107, 0.1);
}

.badge-pill {
    font-size: 10px;
    padding: 3px 7px;
}

/* Active state for menu items */
.sidebar-list.active > .sidebar-link {
    background: rgba(102, 126, 234, 0.1);
    color: var(--primary-color);
}

.sidebar-list.active > .sidebar-link i {
    color: var(--primary-color);
}

.sidebar-submenu li.active a {
    color: var(--primary-color);
    background: rgba(102, 126, 234, 0.05);
}

/* Hover effects */
.sidebar-link:hover {
    background: rgba(255,255,255,0.05);
}

.sidebar-submenu a:hover {
    color: var(--primary-color);
    padding-left: 30px;
}
</style>

<script>
// Add active class to current page
$(document).ready(function() {
    // Get current URL path
    var currentPath = window.location.pathname;
    
    // Find matching sidebar links
    $('.sidebar-link').each(function() {
        var linkPath = $(this).attr('href');
        if (linkPath && currentPath.includes(linkPath.replace('{{ url("") }}', ''))) {
            $(this).closest('.sidebar-list').addClass('active');
            $(this).closest('.sidebar-submenu').parent().addClass('active');
        }
    });
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    // Auto-collapse other menus when one is opened
    $('.sidebar-title').click(function() {
        var parent = $(this).parent();
        var isActive = parent.hasClass('active');
        
        // Close all other submenus
        $('.sidebar-list').not(parent).removeClass('active');
        $('.sidebar-submenu').slideUp();
        
        // Toggle current
        if (!isActive) {
            parent.addClass('active');
            $(this).siblings('.sidebar-submenu').slideDown();
        } else {
            parent.removeClass('active');
            $(this).siblings('.sidebar-submenu').slideUp();
        }
    });
});
</script>