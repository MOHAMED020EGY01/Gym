@extends('dashboard.layouts.app')
@section('title', __('title/title.PAY_ROLLS') . " - " . $date)
@section('content')

<div class="container py-4">
  <!-- Search -->
  @include('dashboard.Payrolls.search.searchShow')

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
<script src="{{ asset('js/payroll/search/searchPayrollShow.js') }}"></script>
@endsection
@endsection