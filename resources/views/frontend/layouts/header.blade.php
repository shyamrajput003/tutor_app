<header class="main-header">
    <div class="main-menu__top">
        <div class="container">
            <div class="main-menu__top-inner">
                <ul class="list-unstyled main-menu__contact-list">
                    <li>
                        <div class="icon">
                            <i class="icon-email"></i>
                        </div>
                        <div class="text">
                            <p><a href="mailto:Info@etutorwale.com">Info@etutorwale.com</a>
                            </p>
                        </div>
                    </li>
                    <li>
                        <div class="icon">
                            <i class="icon-contact"></i>
                        </div>
                        <div class="text">
                            <p><a href="tel:09643 430 430">09643 430 430</a></p>
                        </div>
                    </li>
                </ul>
                <ul class="list-unstyled main-menu__contact-list main-menu__location">
                    <li>
                        <div class="icon">
                            <i class="icon-location"></i>
                        </div>
                        <div class="text">
                            <p>Mayur Vihar 3 Delhi, 110096 India</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <nav class="main-menu">
        <div class="main-menu__wrapper">
            <div class="container">
                <div class="main-menu__wrapper-inner">
    
                    <!-- Logo -->
                    <div class="main-menu__left">
                        <div class="main-menu__logo">
                            <a href="{{ url('/') }}">
                                <img style="width:145px;height:45px;" src="{{ asset('assets/frontend/images/resources/logo-1.jpeg') }}" alt="">
                            </a>
                        </div>
                    </div>
    
                    <!-- Menu -->
                    <div class="main-menu__main-menu-box">
                        <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
    
                        <ul class="main-menu__list">
    
                            <li><a href="{{ url('/') }}">Home</a></li>
    
                            <li><a href="{{ url('test-series') }}">Test Series</a></li>
    
                            <li><a href="{{ route('estore.index') }}">E-Store</a></li>
    
                            <li><a href="{{ url('courses') }}">Course</a></li>
    
                            <li><a href="{{ url('instructor') }}">Instructor</a></li>
    
                            <li><a href="{{ route('requirements.index') }}">Jobs</a></li>
    
                            <li><a href="{{ url('packages') }}">Packages</a></li>
    
                            <li><a href="{{ url('contact') }}">Contact</a></li>
    
                        </ul>
                    </div>
    
                    <!-- Right Button -->
                    <div class="main-menu__right">
                        <div class="main-menu__btn-boxes">
                            @guest
                                <a href="{{ route('login') }}" class="thm-btn">Login / Register</a>
                            @endguest

                            @auth
                                @php
                                    $type = auth()->user()->type ?? null;
                                    $dashboardRoutes = [
                                        'student' => 'student.dashboard',
                                        'teacher' => 'teacher.dashboard',
                                        'parent' => 'parent.dashboard',
                                        'staff' => 'staff.dashboard',
                                        'school' => 'school.dashboard',
                                        'admin' => 'admin.dashboard',
                                    ];
                                    $dashboardRoute = $dashboardRoutes[$type] ?? null;
                                @endphp

                                @if($dashboardRoute)
                                    <a href="{{ route($dashboardRoute) }}" class="thm-btn">Dashboard</a>
                                @endif

                                <form method="POST" action="{{ route('logout') }}" style="display:inline-block;margin-left:10px;">
                                    @csrf
                                    <button type="submit" class="thm-btn" style="background:#ef4444;border-color:#ef4444;">
                                        Logout
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
    
                </div>
            </div>
        </div>
    </nav>
</header>

<style>
/* Category Box Styles */
.main-menu__category-box {
    position: relative;
    margin-left: 30px;
}

.main-menu__category-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    transition: all 0.3s ease;
}

.main-menu__category-btn i {
    font-size: 18px;
}

.main-menu__category-btn p {
    margin: 0;
    font-weight: 600;
}

.main-menu__category-sub-menu {
    position: absolute;
    top: 100%;
    left: 0;
    width: 320px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-radius: 12px;
    padding: 15px 0;
    margin-top: 10px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
    z-index: 1000;
}

.main-menu__category-box:hover .main-menu__category-sub-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.main-menu__category-sub-menu > li {
    position: relative;
    list-style: none;
}

.main-menu__category-sub-menu > li > a {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 20px;
    transition: all 0.3s ease;
    text-decoration: none;
    position: relative;
}

.main-menu__category-sub-menu > li > a:hover {
    background: #f8f9ff;
    padding-left: 25px;
}

.main-menu__category-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f3ff;
    flex-shrink: 0;
}

.main-menu__category-icon img {
    width: 35px;
    height: 35px;
    object-fit: contain;
}

.main-menu__category-icon i {
    font-size: 24px;
    color: #667eea;
}

.main-menu__category-content h5 {
    font-size: 15px;
    font-weight: 600;
    margin: 0 0 3px 0;
    color: #333;
}

.main-menu__category-content p {
    font-size: 12px;
    color: #999;
    margin: 0;
}

.category-arrow {
    margin-left: auto;
    font-size: 12px;
    color: #999;
}

/* Subcategory Dropdown - Hover Effect */
.subcategory-dropdown {
    position: absolute;
    top: 0;
    left: 100%;
    min-width: 260px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-radius: 12px;
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    transform: translateX(10px);
    transition: all 0.3s ease;
    z-index: 1001;
}

.main-menu__category-sub-menu > li:hover .subcategory-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.subcategory-dropdown li {
    list-style: none;
}

.subcategory-dropdown li a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    color: #555;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 14px;
}

.subcategory-dropdown li a i {
    font-size: 12px;
    color: #667eea;
    margin-right: 10px;
}

.subcategory-dropdown li a .count {
    background: #f0f3ff;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    color: #667eea;
}

.subcategory-dropdown li a:hover {
    background: #f8f9ff;
    padding-left: 25px;
    color: #667eea;
}

/* Main Menu Dropdown Styles */
.main-menu__list .dropdown {
    position: relative;
}

.main-menu__list .dropdown > a {
    display: flex;
    align-items: center;
    gap: 5px;
}

.main-menu__list .dropdown > a i {
    font-size: 12px;
    transition: transform 0.3s ease;
}

.main-menu__list .dropdown:hover > a i {
    transform: rotate(180deg);
}

.main-menu__list .dropdown ul {
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 220px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border-radius: 8px;
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
    z-index: 100;
}

.main-menu__list .dropdown:hover ul {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.main-menu__list .dropdown ul li {
    display: block;
    margin: 0;
    padding: 0;
}

.main-menu__list .dropdown ul li a {
    padding: 8px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #333;
    transition: all 0.2s ease;
    font-size: 14px;
}

.main-menu__list .dropdown ul li a i {
    width: 18px;
    font-size: 14px;
}

.main-menu__list .dropdown ul li a:hover {
    background: #f8f9fa;
    color: #667eea;
    padding-left: 25px;
}

.main-menu__list .dropdown ul li.divider {
    height: 1px;
    background: #e0e0e0;
    margin: 8px 0;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentUrl = window.location.pathname;
        
        document.querySelectorAll('.main-menu__list a').forEach(link => {
            if (link.getAttribute('href') === currentUrl) {
                link.classList.add('active');
                
                // If in dropdown, highlight parent
                const parentLi = link.closest('.dropdown');
                if (parentLi) {
                    parentLi.querySelector('> a').classList.add('active');
                }
            }
        });
        
        if (currentUrl.includes('/packages')) {
            const packagesLink = document.querySelector('a[href="{{ url("packages") }}"]');
            if (packagesLink) {
                packagesLink.classList.add('active');
            }
        }
    });
</script>

<div class="stricky-header stricked-menu main-menu">
    <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
</div><!-- /.stricky-header -->