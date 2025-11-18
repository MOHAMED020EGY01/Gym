@extends('dashboard.layouts.app')

@section('title', __('title/title.PAY_ROLLS'))
@section('content')
<div class="container-fluid">
  {{-- Search    --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <div class="row">
        <div class="col-md-10">
          <form action="{{ URL::current() }}" method="get">
            <div class="row g-3 align-items-end">
              <div class="col-md-4">
                <label for="date_to" class="form-label fw-semibold">Search To</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                  <input
                    id="date_to"
                    type="date"
                    name="date_to"
                    class="form-control"
                    value="{{ request('date_to') }}">
                </div>
              </div>

              <div class="col-md-4">
                <label for="date_from" class="form-label fw-semibold">Search From</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                  <input
                    id="date_from"
                    type="date"
                    name="date_from"
                    class="form-control"
                    value="{{ request('date_from') }}">
                </div>
              </div>

              <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
              </div>

              <div class="col-md-2 d-grid">
                <a href="{{ URL::current() }}" class="btn btn-outline-secondary">
                  <i class="fa-solid fa-rotate"></i> Reset
                </a>
              </div>
            </div>
          </form>
        </div>
        <div class="col-md-2" style="display: flex; align-items: end;">
          <a href="{{ route('payroll.pdf') }}" class="btn btn-success">
            <i class="fa-solid fa-print"></i> Print
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- Table   --}}
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-primary text-white d-flex align-items-center">
      <i class="fa-solid fa-cash-stack fs-5 me-2"></i>
      <h5 class="mb-0">Payroll Summary</h5>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light:dark">
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Total Amount Due</th>
            <th>Total Paid</th>
            <th>Total Empoyee</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($payrolls as $payroll)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $payroll->date }}</td>
            <td class="text-danger fw-semibold">{{ number_format($payroll->total_amount, 2) }}</td>
            <td class="text-success fw-semibold">{{ number_format($payroll->total_paid, 2) }}</td>
            <td>{{ $payroll->total_employee }}</td>
            <td>
              <a href="{{ route('payrolls.show', $payroll->date) }}" class="btn btn-sm btn-outline-primary">
              <i class="fa-solid fa-caret-right"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center text-muted py-4">
              <i class="fa-solid fa-info-circle me-1"></i> No payroll records found.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer bg-white:dark">
      {{ $payrolls->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection