@extends('dashboard.layouts.app')
@section('title', __('title/title.PAY_ROLLS') . ' - ' . $date)
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
@endsection

@section('content')

    <div class="container py-4">
        <!-- Search -->

        {{-- ---------- Toolbar ------------- --}}
        <x-searchTool.toolbar Total="" TotalPage="" filter="true" print="true" />
        {{-- ---------- Search Tool ------------- --}}
        <form id="search-form" class="search-tool-hide rtl" action="{{ URL::current() }}" method="GET" class="row gy-3">
            <div class="card shadow-sm p-4 rounded-3">
                <x-searchTool.search-tool SearchByName="true" 
                SearchByPhone="true" SearchByAmountDue="true" SearchByPaidSalary="true" />
            </div>
        </form>

        {{-- ---------- Payroll Details ------------- --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="bi bi-cash-coin fs-5 me-2"></i>
                <h5 class="mb-0">Payroll - {{ $date }}</h5>
            </div>
            <!-- table -->
            @include('dashboard.Payrolls.table.tableShow')

        </div>
    </div>

    @include('dashboard.Payrolls._model.payrollPay')

@section('scripts')
    <script src="{{ asset('js/payroll/model/payrollShow.js') }}"></script>
    <script src="{{ asset('js/General_Search/serah.js') }}"></script>
    <script src="{{ asset('js/payroll/search/searchPayrollShow.js') }}"></script>
@endsection
@endsection
