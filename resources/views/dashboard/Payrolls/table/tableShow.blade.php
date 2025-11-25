<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light:dark">
            <tr>
                <th>Employee Name</th>
                <th>phone</th>
                <th class="text-danger">Amount Due</th>
                <th class="text-success">Paid Salary</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody id="payrollTableBody">
            @foreach ($payrolls as $payroll)
                @php
                    $totalAmountDue = $totals[$payroll->employee_id]->total_amount_due ?? 0;
                    $totalPaidSalary = $totals[$payroll->employee_id]->total_paid_salary ?? 0;
                    $totalPayroll = $totalAmountDue - $totalPaidSalary;
                @endphp
                <tr>
                    <td>{{ $payroll->employee->name }}</td>
                    <td>{{ $payroll->employee->phone }}</td>
                    <td class="text-danger fw-semibold">{{ number_format($payroll->amount_due, 2) }}</td>
                    <td class="text-success fw-semibold">{{ number_format($payroll->paid_salary, 2) }}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#exampleModal"
                            data-id="{{ $payroll->id }}"
                            data-total_amount_due="{{ $totalAmountDue }}"
                            data-total_paid_salary="{{ $totalPaidSalary }}"
                            data-total_payroll="{{ $totalPayroll }}"
                            data-employee_name="{{ $payroll->employee->name }}"
                            data-date="{{ $payroll->date }}"
                            data-amount_due="{{ $payroll->amount_due }}"
                            data-paid_salary="{{ $payroll->paid_salary }}"
                            onclick="event.preventDefault();">
                            <i class="bi bi-wallet2 me-1"></i> Pay...
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div id="pagination">
        {{ $payrolls->withQueryString()->links() }}
    </div>
</div>
