@extends('dashboard.layouts.app')
@section('title', __('title/title.PAY_ROLLS'))
@section('content')

<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">employee name</th>
      <th scope="col">date</th>
      <th scope="col">amount_due</th>
      <th scope="col">paid_salary</th>
      <th scope="col">operations</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($payrolls as $payroll)
    <tr>
      <th>{{ $loop->iteration }}</th>
      <td>{{ $payroll->employee->name }}</td>
      <td>{{ $payroll->date }}</td>
      <td>{{ $payroll->amount_due }}</td>
      <td>{{ $payroll->paid_salary }}</td>
      <td><a data-bs-toggle="modal" data-employee_date="{{ $payroll }}" data-bs-target="#exampleModal" href="#" onclick="event.preventDefault();">Pay...</a></td>
    </tr>
    @endforeach

  </tbody>
</table>


<!-- Show Model  -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">

      <!-- Header -->
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold" id="exampleModalLabel">Employee Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4" >

        <!-- Employee Card -->
        <div style="color: black;" class="card p-3 mb-4 shadow-sm rounded border-0 bg-light">
          <h5 class="mb-3 text-primary">Employee Details</h5>
          <div class="d-flex flex-column gap-2">
            <span><strong>Name:</strong> <span id="employee_name_pay"></span></span>
            <span><strong>Date:</strong> <span id="employee_date_pay"></span></span>
            <span><strong>Amount Due:</strong>
              <span class="text-success fw-bold" id="employee_amount_due"></span>
            </span>
          </div>
        </div>

        <!-- Form -->
        <form action="{{ route('payrolls.update', $payroll->employee_date) }}" method="POST">
          @csrf

        </form>

      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Pay</button>
      </div>
    </div>
  </div>
</div>

@section('scripts')

<script>
  $(document).ready(function() {
    $('#exampleModal').on('show.bs.modal', function(event) {
      let button = $(event.relatedTarget) // Button that triggered the modal
      let employee_date = button.data('employee_date') // Extract info from data-* attributes
      console.log(employee_date);
      $('#employee_name_pay').text(employee_date.employee.name);
      $('#employee_date_pay').text(employee_date.date);
      $('#employee_amount_due').text(employee_date.amount_due);
      
      let modal = $(this)
      modal.find('.modal-title').text('New message to ' + employee_date.employee.name)
    })
  })
</script>
@endsection
@endsection