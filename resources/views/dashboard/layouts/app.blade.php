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
    <link rel="stylesheet" href="{{ asset('lib/fontawesome-free-7.1.0-web/css/all.min.css') }}">

    <!-- Custom CSS -->
    @if (app()->getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('cssRtl/styles.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    @endif
    @yield('styles')

    <!-- Bootstrap Bundle with Popper -->
    <script src="{{ asset('lib/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- Chart.js -->
    <script src="{{ asset('lib/chartjs/chart.js') }}"></script>
    <!-- JQ CDN -->
    <script src="{{ asset('lib/jq/jquery-3.7.1.min.js') }}"></script>
    <!-- Global JS -->
    <script src="{{ asset('js/glopal.js') }}"></script>
</head>

<body>
    <x-spinner />

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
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
                    <a class="nav-link {{ request()->routeIs('members.index') ? 'active' : '' }}"
                        href="{{ route('members.index') }}">
                        <i class="fas fa-users me-2"></i> {{ __('navbar/navbar.MEMBERS') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('standardSubscription.index') ? 'active' : '' }}"
                        href="{{ route('standardSubscription.index') }}">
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
                    <a class="nav-link {{ request()->routeIs('trashed.dashboard') ? 'active' : '' }}"
                        href="{{ route('trashed.dashboard') }}">
                        <i class="fas fa-trash me-2"></i> {{ __('navbar/navbar.TRASHED') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('role.index') ? 'active' : '' }}"
                        href="{{ route('role.index') }}">
                        <i class="fas fa-cog me-2"></i> roles
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('setting') ? 'active' : '' }}"
                        href="{{ route('setting') }}">
                        <i class="fas fa-cog me-2"></i> {{ __('navbar/navbar.SETTINGS') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);" class="nav-link"
                        onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                    <form id="logout-form" class="d-none" action="{{ route('logout') }}" method="post">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <!-- Top Navbar -->
            <nav class="navbar rtl navbar-expand-lg top-navbar">
                <!-- Mobile navbar toggle button -->
                <button class="navbar-toggler d-lg-none" type="button" id="mobile-toggle-sidebar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="d-flex gap-1 my-2">
                    <div class="input-group">
                        <form method="POST" action="{{ route('set.locale') }}">
                            @csrf
                            <button
                                class="btn btn-{{ app()->getLocale() == 'ar' ? 'success' : 'outline-success' }} p-2 mx-2"
                                name="locale" value="ar">AR</button>
                            <button
                                class="btn btn-{{ app()->getLocale() == 'en' ? 'success' : 'outline-success' }} p-2 mx-2"
                                name="locale" value="en">EN</button>
                        </form>
                    </div>
                    <button class="btn btn-dark p-2 mx-2" id="toggleDarkMode">
                        <i id="moon" class="fa-solid fa-moon fa-2xl"></i>
                    </button>
                </div>

            </nav>

            <!-- Main Content Page-->
            <div class="container-fluid mt-2 rtl">
                <div class="row mb-4">
                    <div class="col-12">
                        <h1 class="h3 mb-1">@yield('title', 'Laravel')</h1>
                        <p class="text-muted">@yield('description', 'Laravel description')</p>
                    </div>
                </div>
            </div>
            @if (!auth()->check())
                @yield('check')
            @endif
            @yield('content')
        </div>
    </div>

    <!-- Alerts -->
    <div id="AlertApend"></div>


    <script>
        $(function() {
            $('body').on('click', 'a', function() {
                const href = $(this).attr('href');

                if (href && href.includes('#')) {
                    return;
                }

                $('#spinner-overlay').removeClass('d-none');
            });
        });
        $(window).on('pageshow', function(event) {
            $('#spinner-overlay').addClass('d-none');
        });
        $(window).on('beforeunload', function() {
            $('#spinner-overlay').removeClass('d-none');
        });
    </script>

    <script>
        const sidebar = document.getElementById('mobile-toggle-sidebar');
        const sidebarElement = document.getElementById('sidebar');

        sidebar.addEventListener('click', function() {
            sidebarElement.classList.toggle('show');
        });
        sidebarElement.addEventListener('click', function() {
            sidebarElement.classList.remove('show');
        });
    </script>
    <!-- Custom Scripts -->
    @yield('scripts')
</body>

</html>
