@extends('dashboard.layouts.app')

@section('content')
@section('breadcrumb')
    <a href="{{ route('Home') }}">{{ __('branches.BRANCHES') }}</a>
    @parent
@endsection
@section('title', __('title/title.HOME'))
    <!-- ======================= Content ======================= -->

    <div class="container p-4 .dashboard-container">
        <div class="tab-content">
            <!-- Dashboard Overview Tab -->
            <div class="tab-pane fade show active" id="dashboard" role="tabpanel">


                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div onClick="document.getElementById('totamMember').click()" class="col-xl-3 col-md-6"
                        style="cursor: pointer;">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase fw-bold mb-1">Total Members</h6>
                                        <h2 class="mb-0">{{ $TotalMember }}</h2>
                                        <div class="small"><i class="fas fa-arrow-up me-1"></i> 12% increase</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a id="totamMember" href="{{ route('StandardSubscription.index') }}"
                                    class="text-white text-decoration-none small">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase fw-bold mb-1">Revenue</h6>
                                        <h2 class="mb-0">$15,940</h2>
                                        <div class="small">This month</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-dollar-sign fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a href="#reports" class="text-white text-decoration-none small">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div onClick="document.getElementById('branchesRoute').click()"
                            class="card bg-warning text-white h-100" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase fw-bold mb-1"> Branches</h6>
                                        <h2 class="mb-0">{{ $Totalbranches }}</h2>
                                        <div class="small">12 fully booked</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-building fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a id="branchesRoute" href="{{ route('branches') }}"
                                    class="text-white text-decoration-none small">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase fw-bold mb-1">Expiring Soon</h6>
                                        <h2 class="mb-0">18</h2>
                                        <div class="small">Memberships this week</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-calendar-times fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a href="#subscriptions" class="text-white text-decoration-none small">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Subscriber Growth</h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                        id="growthDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        This Year
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="growthDropdown">
                                        <li><a class="dropdown-item" href="#" onclick="loadGrowthChart('month')">This
                                                Month</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="loadGrowthChart('quarter')">This
                                                Quarter</a></li>
                                        <li><a class="dropdown-item active" href="#" onclick="loadGrowthChart('year')">This
                                                Year</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="loadGrowthChart('all')">All Time</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="subscriberGrowthChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Membership Types</h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                        id="membershipTypeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        Current
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="membershipTypeDropdown">
                                        <li><a class="dropdown-item active" href="#">Current</a></li>
                                        <li><a class="dropdown-item" href="#">Last Month</a></li>
                                        <li><a class="dropdown-item" href="#">Last Quarter</a></li>
                                        <li><a class="dropdown-item" href="#">Last Year</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="membershipTypeChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @section('scripts')
        <script src="{{ asset('js/chart.js') }}"></script>
    @endsection
@endsection