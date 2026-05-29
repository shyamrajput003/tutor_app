<!-- FontAwesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
/* Sidebar base */
.sidebar {
  background: #f9fafb;
  min-height: 100vh;
  padding-top: 15px;
  font-family: "Inter", sans-serif;
}

.sidebar .nav {
  padding: 0 10px;
}

/* Category text */
.sidebar .nav-category {
  font-size: 11px;
  letter-spacing: 1px;
  text-transform: uppercase;
  margin: 20px 10px 10px;
  color: #9ca3af;
}

/* Main links */
.sidebar .nav-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 14px;
  border-radius: 10px;
  color: #374151;
  transition: all 0.2s ease;
  font-weight: 500;
  text-decoration: none;
}

.sidebar .nav-link:hover {
  background: #eef2ff;
  color: #4338ca;
}

.sidebar .nav-link .menu-icon {
  font-size: 16px;
  width: 20px;
}

/* Active state */
.sidebar .nav-item.active > .nav-link,
.sidebar .nav-link.active {
  background: #4338ca;
  color: #fff;
}

.sidebar .nav-item.active > .nav-link i,
.sidebar .nav-link.active i {
  color: #fff;
}

/* Submenu container */
.sub-menu {
  margin: 8px 0 8px 10px;
  padding: 8px;
  background: #ffffff;
  border-radius: 10px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.05);
}

/* Submenu links */
.sub-menu .nav-link {
  padding: 8px 10px;
  font-size: 13px;
  border-radius: 6px;
  color: #374151;
}

.sub-menu .nav-link:hover {
  background: #f3f4f6;
  color: #4338ca;
}

/* Arrow */
.menu-arrow {
  margin-left: auto;
  transition: transform 0.2s ease;
  font-size: 12px;
}

.nav-link[aria-expanded="true"] .menu-arrow {
  transform: rotate(180deg);
}

/* Badge */
.nav-badge {
  background: #ef4444;
  color: white;
  font-size: 10px;
  padding: 2px 6px;
  border-radius: 12px;
  margin-left: 8px;
}

/* Button reset for logout */
.btn-link.nav-link {
  text-align: left;
  width: 100%;
  border: none;
  background: none;
}

.btn-link.nav-link:hover {
  background: #eef2ff;
  color: #4338ca;
}
</style>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link" href="{{ url('admin/dashboard') }}">
        <i class="fa-solid fa-house menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <!-- Management Category -->
    <li class="nav-item nav-category">Management</li>

    <!-- Packages -->
    <li class="nav-item">
      <a class="nav-link" href="{{ url('admin/packages') }}">
        <i class="fa-solid fa-gift menu-icon"></i>
        <span class="menu-title">Packages</span>
      </a>
    </li>

    <!-- Test Series -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#adminTestSeriesMenu" aria-expanded="false">
        <i class="fa-solid fa-layer-group menu-icon"></i>
        <span class="menu-title">Test Series</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>
      <div class="collapse" id="adminTestSeriesMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a href="{{ route('admin.test-categories.index') }}" class="nav-link">
              <i class="fa-solid fa-list me-2"></i> Categories
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.test-subcategories.index') }}" class="nav-link">
              <i class="fa-solid fa-tags me-2"></i> Subcategories
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('admin/test-series') }}" class="nav-link">
              <i class="fa-solid fa-file-lines me-2"></i> All Test Series
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Courses -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#adminCoursesMenu" aria-expanded="false">
        <i class="fa-solid fa-book-open menu-icon"></i>
        <span class="menu-title">Courses</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>
      <div class="collapse" id="adminCoursesMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a href="{{ route('admin.courses.categories.index') }}" class="nav-link">
              <i class="fa-solid fa-list me-2"></i> Categories
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.courses.subcategories.index') }}" class="nav-link">
              <i class="fa-solid fa-tags me-2"></i> Subcategories
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('admin/courses') }}" class="nav-link">
              <i class="fa-solid fa-book me-2"></i> All Courses
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- E-Store -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.estore.index') }}">
        <i class="fa-solid fa-store menu-icon"></i>
        <span class="menu-title">E-Store</span>
      </a>
    </li>

    <!-- Users Category -->
    <li class="nav-item nav-category">Users</li>

    <!-- Students -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.students.index') }}">
        <i class="fa-solid fa-user-graduate menu-icon"></i>
        <span class="menu-title">Students</span>
      </a>
    </li>

    <!-- Teachers -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.teachers.index') }}">
        <i class="fa-solid fa-chalkboard-user menu-icon"></i>
        <span class="menu-title">Teachers</span>
      </a>
    </li>

    <!-- Requirements -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.requirements.index') }}">
        <i class="fa-solid fa-clipboard-list menu-icon"></i>
        <span class="menu-title">Requirements</span>
        @php $pendingRequirements = \App\Models\Requirement::where('status', 'pending')->count(); @endphp
        @if($pendingRequirements > 0)
          <span class="nav-badge">{{ $pendingRequirements }}</span>
        @endif
      </a>
    </li>

    <!-- Leads Category -->
    <li class="nav-item nav-category">Leads</li>

    <!-- User Leads -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.leads.index') }}">
        <i class="fas fa-users menu-icon"></i>
        <span class="menu-title">User Leads</span>
      </a>
    </li>

    <!-- Subscriptions Category -->
    <li class="nav-item nav-category">Subscriptions</li>

    <!-- Payments -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.payments.index') }}">
        <i class="fa-solid fa-indian-rupee-sign menu-icon"></i>
        <span class="menu-title">Payments</span>
        @php $unreadPaymentAlerts = \App\Models\AdminNotification::payment()->unread()->count(); @endphp
        @if($unreadPaymentAlerts > 0)
          <span class="nav-badge">{{ $unreadPaymentAlerts > 99 ? '99+' : $unreadPaymentAlerts }}</span>
        @endif
      </a>
    </li>

    <!-- Teacher Withdrawals -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#withdrawalsMenu" aria-expanded="false">
        <i class="fa-solid fa-hand-holding-dollar menu-icon"></i>
        <span class="menu-title">Withdrawals</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>
      <div class="collapse" id="withdrawalsMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.withdrawals.pending') }}">
              <i class="fa-solid fa-hourglass-half me-2"></i> Pending Requests
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.withdrawals.completed') }}">
              <i class="fa-solid fa-circle-check me-2"></i> Completed Payouts
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.reports.payment.commission') }}">
              <i class="fa-solid fa-percent me-2"></i> Commission Settings
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Subscriptions -->
    <li class="nav-item">
      <a class="nav-link" href="{{ url('admin/subscriptions') }}">
        <i class="fa-solid fa-credit-card menu-icon"></i>
        <span class="menu-title">Subscriptions</span>
      </a>
    </li>

    <!-- Frontend Category -->
    <li class="nav-item nav-category">Frontend</li>

    <!-- About Us -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.about-us.index') }}">
        <i class="fa-solid fa-address-card menu-icon"></i>
        <span class="menu-title">About Us</span>
      </a>
    </li>

    <!-- Why Choose Us -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.why-choose-us.index') }}">
        <i class="fa-solid fa-question-circle menu-icon"></i>
        <span class="menu-title">Why Choose Us</span>
      </a>
    </li>

    <!-- Footer Pages -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.footer-pages.index') }}">
        <i class="fa-solid fa-file-lines menu-icon"></i>
        <span class="menu-title">Footer Pages</span>
      </a>
    </li>

    <!-- Blogs -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.blogs.index') }}">
        <i class="fa-solid fa-blog menu-icon"></i>
        <span class="menu-title">Blogs</span>
      </a>
    </li>

    <!-- Testimonials -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.testimonials.index') }}">
        <i class="fa-solid fa-comment-dots menu-icon"></i>
        <span class="menu-title">Testimonials</span>
      </a>
    </li>
    
    <!--Sliding Text-->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.sliding-texts.index') }}">
            <i class="fa-solid fa-sliders-h menu-icon"></i>
            <span class="menu-title">Sliding Text</span>
        </a>
    </li>

    <!-- Account Category -->
    <li class="nav-item nav-category">Account</li>

    <!-- Profile -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.admin.profile') }}">
        <i class="fa-solid fa-user menu-icon"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>

    <!-- Logout -->
    <li class="nav-item">
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="nav-link btn btn-link text-start w-100">
          <i class="fa-solid fa-right-from-bracket menu-icon"></i>
          <span class="menu-title">Logout</span>
        </button>
      </form>
    </li>

  </ul>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const currentUrl = window.location.href;
  
  // Remove active class from all links first
  document.querySelectorAll(".sidebar .nav-link").forEach(link => {
    link.classList.remove("active");
  });
  
  // Remove active class from parent li
  document.querySelectorAll(".sidebar .nav-item").forEach(item => {
    item.classList.remove("active");
  });
  
  // Find and activate current link
  document.querySelectorAll(".sidebar .nav-link").forEach(link => {
    const linkUrl = link.getAttribute("href");
    
    if (linkUrl && linkUrl !== "#" && linkUrl !== "" && currentUrl.includes(linkUrl)) {
      link.classList.add("active");
      
      // Add active class to parent li
      const parentLi = link.closest(".nav-item");
      if (parentLi) {
        parentLi.classList.add("active");
      }
    }
  });
  
  // Special handling for index routes (like /admin/courses, /admin/test-series)
  // Remove active from parent when it's just a prefix match
  document.querySelectorAll(".sidebar .nav-link").forEach(link => {
    const linkUrl = link.getAttribute("href");
    
    if (linkUrl && linkUrl !== "#" && linkUrl !== "") {
      // If current URL is exactly the link or starts with link + /
      if (currentUrl === linkUrl || currentUrl.startsWith(linkUrl + "/")) {
        link.classList.add("active");
        const parentLi = link.closest(".nav-item");
        if (parentLi) {
          parentLi.classList.add("active");
        }
      }
    }
  });
});
</script>