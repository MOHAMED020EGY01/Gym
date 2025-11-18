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
    @if (app()->getLocale() == 'ar')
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
                        <label class="input-group-text" for="categorySelect">{{ __('navbar/navbar.LANGUAGE') }}</label>
                        <select class="form-select" id="categorySelect" onchange="changeLanguage(this)">
                            @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <option value="{{ $localeCode }}"
                                    {{ app()->getLocale() == $localeCode ? 'selected' : '' }}>
                                    {{ $properties['native'] }}
                                </option>
                            @endforeach
                        </select>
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
