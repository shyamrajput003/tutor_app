<!-- Page Sidebar Start-->
<div class="sidebar-wrapper" data-layout="stroke-svg">
   <div>
      <div class="logo-wrapper">
         <a href="{{ route('school.dashboard') }}">
            <img style="width: 123px;height: 68px;" class="img-fluid for-light" src="{{ asset('assets/custom/images/logo/logo.jpeg')}}" alt="">
            <img style="width: 123px;height: 68px;" class="img-fluid for-dark" src="{{ asset('assets/custom/images/logo/logo.jpeg')}}" alt="">
        </a>
         <div class="toggle-sidebar">
            <svg class="sidebar-toggle">
               <use href="https://admin.pixelstrap.net/zono/assets/svg/icon-sprite.svg#toggle-icon"></use>
            </svg>
         </div>
      </div>
      <div class="logo-icon-wrapper">
         <a href="{{ route('school.dashboard') }}">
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

                <!-- General -->
                <li class="sidebar-main-title">
                    <div><h6 class="lan-1">General</h6></div>
                </li>

                <!-- Dashboard -->
                <li class="sidebar-list {{ request()->routeIs('school.dashboard') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('school.dashboard') }}">
                        <i data-feather="home"></i>
                        <span class="lan-3">Dashboard</span>
                    </a>
                </li>

                <!-- Logout -->
                <li class="sidebar-list logout-item">
                    <a class="sidebar-link" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ti ti-logout"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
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