{{-- Payroll Modal --}}
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">

      {{-- Header --}}
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold" id="exampleModalLabel">Employee Payroll Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      {{-- Body --}}
      <div class="modal-body p-4">

        {{--  Card Data Employee  --}}
        <div class="card p-3 mb-4 shadow-sm border-0 rounded-3">
          <h5 class="mb-3 text-primary"><i class="bi bi-person-badge me-2"></i> Employee Info</h5>
          <div class="d-flex flex-column gap-2">
            <span><strong>Name:</strong> <span id="employee_name_pay"></span></span>
            <span><strong>Date:</strong> <span id="employee_date_pay"></span></span>
            <span><strong>Amount Due:</strong> <span class="text-danger fw-bold" id="employee_amount_due">N/A</span></span>
            <hr>
            <h5 class="text-primary"><i class="bi bi-cash-stack me-2"></i> Payroll Summary</h5>
            <span><strong>Paid Salary:</strong> <span class="text-success fw-bold" id="employee_paid_salary">N/A</span></span>
            <span><strong>Total Amount Due:</strong> <span class="text-danger fw-bold" id="total_amount_due">N/A</span></span>
            <span><strong>Total Paid Salary:</strong> <span class="text-success fw-bold" id="total_paid_salary">N/A</span></span>
            <span><strong>Total Payroll:</strong> <span class="text-warning fw-bold" id="total_payroll">N/A</span></span>
          </div>
        </div>

        {{-- Form Payroll --}}
        <form id="payrollForm" method="post" action="javascript:void(0)" class="p-4 rounded-4 shadow-sm bg-light:dark">
          @csrf
          <h5 class="mb-4 text-primary fw-bold">💰 Make a Payment</h5>

          {{-- Field Payroll --}}
          <div class="mb-3">
            <label for="paid_salary" class="form-label fw-semibold">Paid Salary</label>
            <input type="number"
              class="form-control @error('paid_salary') is-invalid @enderror"
              name="paid_salary"
              id="paid_salary"
              placeholder="Enter amount to pay">
            @error('paid_salary')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Buttons --}}
          <div class="d-flex justify-content-end gap-2">
            <button type="reset" class="btn btn-outline-secondary px-4">Reset</button>
            <button type="submit" class="btn btn-primary px-4">💳 Pay Now</button>
          </div>
        </form>

      </div>

      {{-- Footer --}}
      <div class="modal-footer bg-light:dark">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>