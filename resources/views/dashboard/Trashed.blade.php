@extends('dashboard.layouts.app')

@section('title', __('title/title.Trashed_Dashboard'))
<!-- ======================= Content ======================= -->
@section('content')
<div class="container-fluid">
    <div class="tab-content">
        <!-- Dashboard Overview Tab -->
        <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 cd-12" style="cursor: pointer;">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase fw-bold mb-1">Subscriber Trashed</h6>
                                    <h2 class="mb-0">{{ $TotalSubscriber }}</h2>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a id="totamMember" href="{{ route('subscriber.trashed') }}"
                                class="text-white text-decoration-none small">View Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 cd-12">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase fw-bold mb-1">Employee Trashed</h6>
                                    <h2 class="mb-0">{{ $TotalEmployee }}</h2>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a href="{{ route('employee.trashed') }}" class="text-white text-decoration-none small">View
                                View Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 cd-12">
                    <div onClick="document.getElementById('branchesRoute').click()"
                        class="card bg-warning text-white h-100" style="cursor: pointer;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase fw-bold mb-1"> Branches</h6>
                                    <h2 class="mb-0">{{ $TotalBranches }}</h2>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-building fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a id="branchesRoute" href="{{ route('branches.trashed') }}"
                                class="text-white text-decoration-none small">View Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 cd-12">
                    <div class="card bg-danger text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase fw-bold mb-1">Standard Subscription Trashed</h6>
                                    <h2 class="mb-0">{{ $TotalStandardSubscription }}</h2>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-calendar-times fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a href="{{ route('StandardSubscription.trashed') }}"
                                class="text-white text-decoration-none small">View Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
