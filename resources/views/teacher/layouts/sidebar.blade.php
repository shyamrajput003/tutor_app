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
}

.sidebar .nav-link:hover {
  background: #eef2ff;
  color: #4338ca;
}

.sidebar .nav-link .menu-icon {
  font-size: 16px;
  width: 20px;
}

/* Active */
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
}

.nav-link[aria-expanded="true"] .menu-arrow {
  transform: rotate(180deg);
}
</style>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link" href="{{ url('teacher/dashboard') }}">
        <i class="fa-solid fa-house menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <!-- Management -->
    <li class="nav-item nav-category">Management</li>

    <!-- ================= Reports ================= -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#reportsMenu" aria-expanded="false">
        <i class="fa-solid fa-chart-pie menu-icon"></i>
        <span class="menu-title">Reports</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>
      <div class="collapse" id="reportsMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a href="{{ route('teacher.reports.payment') }}" class="nav-link">
              <i class="fa-solid fa-indian-rupee-sign me-2"></i> Payments
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('teacher.payout.account') }}" class="nav-link">
              <i class="fa-solid fa-building-columns me-2"></i> Payout Account
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- ================= Test Series ================= -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#testSeriesMenu" aria-expanded="false">
        <i class="fa-solid fa-layer-group menu-icon"></i>
        <span class="menu-title">Test Series</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>

      <div class="collapse" id="testSeriesMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a href="{{ url('teacher/test-series/categories') }}" class="nav-link">
              <i class="fa-solid fa-list me-2"></i> Categories
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('teacher/test-series/subcategories') }}" class="nav-link">
              <i class="fa-solid fa-tags me-2"></i> Sub Categories
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('teacher/test-series') }}" class="nav-link">
              <i class="fa-solid fa-file-lines me-2"></i> Test Series
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- ================= Courses ================= -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#teacherCoursesMenu" aria-expanded="false">
        <i class="fa-solid fa-book menu-icon"></i>
        <span class="menu-title">Courses</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>
      <div class="collapse" id="teacherCoursesMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a href="{{ route('teacher.courses.categories.index') }}" class="nav-link">
              <i class="fa-solid fa-list me-2"></i> Categories
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('teacher.courses.subcategories.index') }}" class="nav-link">
              <i class="fa-solid fa-tags me-2"></i> Subcategories
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('teacher.courses.index') }}" class="nav-link">
              <i class="fa-solid fa-book-open me-2"></i> All Courses
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- ================= Export / Import ================= -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#exportImportMenu" aria-expanded="false">
        <i class="fa-solid fa-arrow-right-arrow-left menu-icon"></i>
        <span class="menu-title">Export / Import</span>
        <i class="fa-solid fa-chevron-down menu-arrow"></i>
      </a>

      <div class="collapse" id="exportImportMenu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a href="{{ url('teacher/export-import') }}" class="nav-link">
              <i class="fa-solid fa-file-export me-2"></i> Test Series
            </a>
          </li>
        </ul>
      </div>
    </li>

    <!-- ================= Packages ================= -->
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#packagesMenu" aria-expanded="false">
            <i class="fa-solid fa-gift menu-icon"></i>
            <span class="menu-title">Packages</span>
            <span class="badge bg-danger ms-2">NEW</span>
            <i class="fa-solid fa-chevron-down menu-arrow"></i>
        </a>

        <div class="collapse" id="packagesMenu">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a href="{{ route('teacher.packages.index') }}" class="nav-link">
                        <i class="fa-solid fa-store me-2"></i> Browse Packages
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.packages.my-packages') }}" class="nav-link">
                        <i class="fa-solid fa-box me-2"></i> My Packages
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.packages.analytics') }}" class="nav-link">
                        <i class="fa-solid fa-chart-line me-2"></i> Analytics
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.packages.students') }}" class="nav-link">
                        <i class="fa-solid fa-users me-2"></i> My Students
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <!-- ================= Requirements ================= -->
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#requirementsMenu" aria-expanded="false">
            <i class="fa-solid fa-clipboard-list menu-icon"></i>
            <span class="menu-title">Requirements</span>
            <span class="badge bg-danger ms-2">NEW</span>
            <i class="fa-solid fa-chevron-down menu-arrow"></i>
        </a>
    
        <div class="collapse" id="requirementsMenu">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a href="{{ route('teacher.requirements.index') }}" class="nav-link">
                        <i class="fa-solid fa-magnifying-glass me-2"></i> Browse Requirements
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.requirements.my-interests') }}" class="nav-link">
                        <i class="fa-solid fa-heart me-2"></i> My Interests
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.requirements.earnings') }}" class="nav-link">
                        <i class="fa-solid fa-rupee-sign me-2"></i> My Earnings
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#hiddenDetailsModal">
                        <i class="fa-solid fa-lock me-2"></i> Hidden Details
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <!-- ================= E-Store ================= -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('teacher.estore.index') }}">
            <i class="fa-solid fa-store menu-icon"></i>
            <span class="menu-title">E-Store</span>
        </a>
    </li>

    <!-- ================= Account ================= -->
    <li class="nav-item nav-category">Account</li>

    <li class="nav-item">
      <a class="nav-link" href="{{ url('teacher/profile') }}">
        <i class="fa-solid fa-user menu-icon"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>

    <li class="nav-item">
      <form method="POST" action="{{ url('teacher/logout') }}">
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

  document.querySelectorAll(".sidebar a.nav-link").forEach(link => {
    if (link.href && currentUrl.includes(link.href)) {
      link.classList.add("active");

      const collapse = link.closest(".collapse");
      if (collapse) {
        collapse.classList.add("show");
        collapse.previousElementSibling?.setAttribute("aria-expanded", "true");
      }
    }
  });
});
</script>
