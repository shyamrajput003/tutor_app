<!-- partial:partials/_navbar.html -->
<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <div class="me-3">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
                <span class="fas fa-bars"></span>
            </button>
        </div>
        <div>
            <a class="navbar-brand brand-logo" href="{{ url('admin/dashboard') }}">
                <img src="{{ asset('assets/frontend/images/resources/logo-1.jpeg') }}" alt="logo" />
            </a>
            <a class="navbar-brand brand-logo-mini" href="{{ url('admin/dashboard') }}">
                <img src="{{ asset('assets/frontend/images/resources/logo-1.jpeg') }}" alt="logo" />
            </a>
        </div>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-top">
        <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
                <h1 class="welcome-text">Hello, <span class="text-black fw-bold">Admin</span></h1>
                <h3 class="welcome-sub-text">Your performance summary this week </h3>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown d-none d-lg-block">
                <a class="nav-link dropdown-bordered dropdown-toggle dropdown-toggle-split" id="messageDropdown" href="#"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-filter me-1"></i> Select Category
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                    aria-labelledby="messageDropdown">
                    <a class="dropdown-item py-3">
                        <p class="mb-0 fw-medium float-start">Select category</p>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item preview-item">
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">Bootstrap Bundle </p>
                            <p class="fw-light small-text mb-0">This is a Bundle featuring 16 unique dashboards</p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">Angular Bundle</p>
                            <p class="fw-light small-text mb-0">Everything you'll ever need for your Angular projects</p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">VUE Bundle</p>
                            <p class="fw-light small-text mb-0">Bundle of 6 Premium Vue Admin Dashboard</p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">React Bundle</p>
                            <p class="fw-light small-text mb-0">Bundle of 8 Premium React Admin Dashboard</p>
                        </div>
                    </a>
                </div>
            </li>
            <li class="nav-item d-none d-lg-block">
                <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
                    <span class="input-group-addon input-group-prepend border-right">
                        <span class="fas fa-calendar-alt input-group-text calendar-icon"></span>
                    </span>
                    <input type="text" class="form-control">
                </div>
            </li>
            <li class="nav-item">
                <form class="search-form" action="#">
                    <i class="fas fa-search"></i>
                    <input type="search" class="form-control" placeholder="Search Here" title="Search here">
                </form>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator position-relative" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
                    <i class="fas fa-bell"></i>
                    @if(($unreadPaymentNotifications ?? 0) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px;">
                            {{ $unreadPaymentNotifications > 99 ? '99+' : $unreadPaymentNotifications }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                    aria-labelledby="notificationDropdown" style="min-width: 320px; max-width: 380px;">
                    <div class="dropdown-item py-3 border-bottom d-flex justify-content-between align-items-center">
                        <p class="mb-0 fw-medium">Payment Notifications</p>
                        @if(($unreadPaymentNotifications ?? 0) > 0)
                            <button type="button" class="btn btn-link btn-sm p-0 text-primary" id="markAllNavbarNotifications">Mark all read</button>
                        @endif
                    </div>
                    <div style="max-height: 360px; overflow-y: auto;">
                        @forelse($paymentNotifications ?? [] as $notification)
                            <a href="{{ route('admin.payments.notifications.index') }}" class="dropdown-item preview-item py-3 {{ $notification->read_at ? '' : 'bg-light' }}">
                                <div class="preview-thumbnail">
                                    <i class="fas fa-indian-rupee-sign m-auto {{ $notification->read_at ? 'text-muted' : 'text-success' }}"></i>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject fw-normal text-dark mb-1">{{ $notification->title }}</h6>
                                    <p class="fw-light small-text mb-0 text-truncate" style="max-width: 260px;">{{ $notification->message }}</p>
                                    <p class="fw-light small-text mb-0 text-muted">{{ $notification->created_at?->diffForHumans() }}</p>
                                </div>
                                @if(!$notification->read_at)
                                    <span class="badge bg-primary rounded-circle" style="width:8px;height:8px;padding:0;">&nbsp;</span>
                                @endif
                            </a>
                        @empty
                            <div class="dropdown-item py-4 text-center text-muted small">No payment notifications yet.</div>
                        @endforelse
                    </div>
                    <a class="dropdown-item py-3 text-center fw-medium text-primary border-top" href="{{ route('admin.payments.notifications.index') }}">
                        View all payment alerts
                    </a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator" id="countDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-envelope"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                    aria-labelledby="countDropdown">
                    <a class="dropdown-item py-3">
                        <p class="mb-0 fw-medium float-start">You have 7 unread mails </p>
                        <span class="badge badge-pill badge-primary float-end">View all</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <img src="{{ asset('assets/admin/images/faces/face10.jpg') }}" alt="image" class="img-sm profile-pic">
                        </div>
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">Marian Garner </p>
                            <p class="fw-light small-text mb-0"> The meeting is cancelled </p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <img src="{{ asset('assets/admin/images/faces/face12.jpg') }}" alt="image" class="img-sm profile-pic">
                        </div>
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">David Grey </p>
                            <p class="fw-light small-text mb-0"> The meeting is cancelled </p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <img src="{{ asset('assets/admin/images/faces/face1.jpg') }}" alt="image" class="img-sm profile-pic">
                        </div>
                        <div class="preview-item-content flex-grow py-2">
                            <p class="preview-subject ellipsis fw-medium text-dark">Travis Jenkins </p>
                            <p class="fw-light small-text mb-0"> The meeting is cancelled </p>
                        </div>
                    </a>
                </div>
            </li>
            <li class="nav-item dropdown d-none d-lg-block user-dropdown">
                <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <img class="img-xs rounded-circle" src="{{ asset('assets/admin/images/faces/face8.jpg') }}" alt="Profile image"> 
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                    <div class="dropdown-header text-center">
                        <img class="img-md rounded-circle" src="{{ asset('assets/admin/images/faces/face8.jpg') }}" alt="Profile image">
                        <p class="mb-1 mt-3 fw-semibold">Allen Moreno</p>
                        <p class="fw-light text-muted mb-0">allenmoreno@gmail.com</p>
                    </div>
                    <a class="dropdown-item" href="{{url('admin/profile')}}">
                        <i class="fas fa-user-circle text-primary me-2"></i> My Profile
                    </a>
                    <a class="dropdown-item">
                        <i class="fas fa-comment-alt text-primary me-2"></i> Messages
                    </a>
                    <a class="dropdown-item">
                        <i class="fas fa-calendar-check text-primary me-2"></i> Activity
                    </a>
                    <a class="dropdown-item">
                        <i class="fas fa-question-circle text-primary me-2"></i> FAQ
                    </a>
                    <a class="dropdown-item">
                        <i class="fas fa-sign-out-alt text-primary me-2"></i> Sign Out
                    </a>
                </div>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-bs-toggle="offcanvas">
            <span class="fas fa-bars"></span>
        </button>
    </div>
</nav>