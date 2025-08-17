<div class="mb-3">
    <div class="row d-flex justify-content-start">
      <div class="col-md-10">
        <form id="SearchForm" action="{{ URL::current() }}" method="get">
          <div class="row">
            <div class="col-md-4">
              <x-dashboard.form.input
                id="name"
                name="name"
                type="text"
                class="form-control"
                placeholder="Search by name"
                value="{{ request('name') }}"
                label="Name"
                prefix="<i class='fa-solid fa-circle-user'></i>" />
            </div>
            <div class="col-md-5">
              <x-dashboard.form.input
                id="amount_due"
                name="amount_due"
                type="number"
                class="form-control"
                placeholder="Search by Amount Due"
                value="{{ request('amount_due') }}"
                label="Amount Due"
                prefix='<i class="fa-solid fa-magnifying-glass-dollar"></i>' />
            </div>
            <div class="col-md-3 gap-2" style="display: flex; align-items: end;">
              <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-magnifying-glass"></i> Search
              </button>
              <button type="reset" class="btn btn-secondary" onclick="SearchForm.reset();">
              <i class="fa-solid fa-rotate"></i> Reset
              </button>
            </div>
          </div>
        </form>
      </div>
      <div class="col-md-2 d-flex d-grid align-items-end justify-content-start">
        <a href="{{ route('payroll.pdf.date', $date) }}" class="btn btn-success shadow-sm">
        <i class="fa-solid fa-print"></i> Print PDF
        </a>
      </div>
    </div>
  </div>