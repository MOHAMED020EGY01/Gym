<!DOCTYPE html>
<html lang="{{ config('app.locale') }}" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PowerFit Gym</title>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('lib/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" /> <!-- Chart.js -->
    <script src="{{ asset('lib/chartjs/chart.js') }}"></script>

    <!-- Flag -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.4.3/css/flag-icon.min.css">

    <!-- Custom CSS -->
    @if(app()->getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('cssRtl/styles.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    @endif
    @yield('styles')
    

    <!-- JQ CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="index.html" class="d-flex align-items-center text-decoration-none">
                    <svg class="me-2" width="30" height="30" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M20.24 12.24c-1.79 0-3.24-1.45-3.24-3.24s1.45-3.24 3.24-3.24 3.24 1.45 3.24 3.24-1.45 3.24-3.24 3.24zm-16.5 0c-1.79 0-3.24-1.45-3.24-3.24s1.45-3.24 3.24-3.24 3.24 1.45 3.24 3.24-1.44 3.24-3.24 3.24z"
                            fill="currentColor" />
                        <path
                            d="M8.4 19.19c-1.79 0-3.24-1.45-3.24-3.24S6.61 12.7 8.4 12.7s3.24 1.45 3.24 3.24-1.45 3.25-3.24 3.25zm7.2 0c-1.79 0-3.24-1.45-3.24-3.24s1.45-3.24 3.24-3.24 3.24 1.45 3.24 3.24-1.45 3.25-3.24 3.25z"
                            fill="currentColor" />
                    </svg>
                    <span class="fs-5 fw-semibold">{{ __('navbar/navbar.HOME') }}</span>
                </a>
                <button class="btn-close btn-close-white  d-lg-none " id="close-sidebar" aria-label="Close"></button>
            </div>
            <hr class="sidebar-divider">
            <ul class="rtlUl nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Home') ? 'active' : '' }}" href="{{ route('Home') }}">
                        <i class="fas fa-home me-2"></i> {{ __('navbar/navbar.HOME') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('branches') ? 'active' : '' }}"
                        href="{{ route('branches') }}">
                        <i class="fas fa-store me-2"></i> {{ __('navbar/navbar.BRANCHES') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('MembersAll') ? 'active' : '' }}"
                        href="{{ route('MembersAll') }}">
                        <i class="fas fa-users me-2"></i> {{ __('navbar/navbar.MEMBERS') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('StandardSubscription.index') ? 'active' : '' }}" 
                    href="{{ route('StandardSubscription.index') }}">
                        <i class="fas fa-credit-card me-2"></i> {{ __('navbar/navbar.STANDARD') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendanceRecord') ? 'active' : '' }}" 
                    href="{{ route('attendanceRecord') }}">
                        <i class="fas fa-dumbbell me-2"></i> {{ __('navbar/navbar.ATTENDANCE_RECORD') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('employee.index') ? 'active' : '' }}" 
                    href="{{ route('employee.index') }}">
                        <i class="fas fa-user-tie me-2"></i> {{ __('navbar/navbar.EMPLOYEE') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('payrolls.index') ? 'active' : '' }}" 
                    href="{{ route('payrolls.index') }}">
                        <i class="fas fa-money-bill me-2"></i> {{ __('navbar/navbar.PAY_ROLLS') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#reports">
                        <i class="fas fa-chart-bar me-2"></i> {{ __('navbar/navbar.REPORTS') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#settings">
                        <i class="fas fa-cog me-2"></i> {{ __('navbar/navbar.SETTINGS') }}
                    </a>
                </li>
            </ul>
            <hr class="sidebar-divider">
            <div class="sidebar-footer">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="sidebarDarkModeToggle" checked>
                    <label class="form-check-label" for="sidebarDarkModeToggle">
                        <i class="fas fa-moon me-2"></i> {{ __('navbar/navbar.DARK_MODE') }}
                    </label>
                </div>
                <a href="index.html" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-sign-out-alt me-2"></i> {{ __('navbar/navbar.BACK_TO_WEBSITE') }}
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <!-- Top Navbar -->
            <nav class="navbar rtl navbar-expand-lg navbar-light bg-light top-navbar">
                <div class="container-fluid">
                    <button class="navbar-toggler d-lg-none" type="button" id="mobile-toggle-sidebar">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <!-- Mobile navbar toggle button -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#topNavbarContent" aria-controls="topNavbarContent" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="topNavbarContent">
                        <div>
                            <div class="input-group">
                                <label class="input-group-text"
                                    for="categorySelect">{{ __('navbar/navbar.LANGUAGE') }}</label>
                                <select class="form-select" id="categorySelect" onchange="changeLanguage(this)">
                                    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                        <option value="{{ $localeCode }}" {{ app()->getLocale() == $localeCode ? 'selected' : '' }}>
                                            {{ $properties['native'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-bell"></i>
                                    <span class="badge bg-danger rounded-pill">5</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end notification-dropdown"
                                    aria-labelledby="notificationsDropdown">
                                    <li>
                                        <h6 class="dropdown-header">{{ __('navbar/navbar.NOTIFICATIONS') }}</h6>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex align-items-center">
                                                <div class="notification-icon bg-primary">
                                                    <i class="fas fa-user-plus"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <div class="notification-title">New Member Registration</div>
                                                    <div class="notification-text small text-muted">Sarah Johnson has
                                                        registered</div>
                                                    <div class="notification-time small text-muted">5 minutes ago</div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex align-items-center">
                                                <div class="notification-icon bg-success">
                                                    <i class="fas fa-credit-card"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <div class="notification-title">Payment Received</div>
                                                    <div class="notification-text small text-muted">$49.00 from Michael
                                                        Brown</div>
                                                    <div class="notification-time small text-muted">30 minutes ago</div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex align-items-center">
                                                <div class="notification-icon bg-warning">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <div class="notification-title">Subscription Expiring</div>
                                                    <div class="notification-text small text-muted">5 memberships expire
                                                        tomorrow</div>
                                                    <div class="notification-time small text-muted">1 hour ago</div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex align-items-center">
                                                <div class="notification-icon bg-danger">
                                                    <i class="fas fa-calendar-times"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <div class="notification-title">Class Cancellation</div>
                                                    <div class="notification-text small text-muted">Evening Yoga class
                                                        canceled</div>
                                                    <div class="notification-time small text-muted">2 hours ago</div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex align-items-center">
                                                <div class="notification-icon bg-info">
                                                    <i class="fas fa-comment"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <div class="notification-title">New Review</div>
                                                    <div class="notification-text small text-muted">Jason Smith left a
                                                        5-star review</div>
                                                    <div class="notification-time small text-muted">5 hours ago</div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item text-center" href="#">View All Notifications</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-1"></i> Admin User
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a>
                                    </li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="index.html"><i
                                                class="fas fa-sign-out-alt me-2"></i> Log Out</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Main Content Page-->
             <div class="container-fluid mt-2 rtl">
                 <div class="row mb-4">
                     <div class="col-12">
                         <h1 class="h3 mb-1">@yield('title','Laravel')</h1>
                         <p class="text-muted">@yield('description','Laravel description')</p>
                     </div>
                 </div>
             </div>
            @yield('content')
        </div>
    </div>


    <!-- Bootstrap Bundle with Popper -->
    <script src="{{ asset('lib/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- Custom Scripts -->
    <script src="{{ asset('js/darkmode.js') }}"></script>
    <script src="{{ asset('js/responsive-tables.js') }}"></script>
    <script src="{{ asset('js/translate.js') }}"></script>

    @yield('scripts')
</body>

</html>