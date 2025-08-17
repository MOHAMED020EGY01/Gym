$(function() {
    $('#SearchForm').on('submit', function(e) {
      e.preventDefault();
      // Variables Search Form Button Table Body
      let SearchForm = $(this);
      let button = SearchForm.find("button[type='submit']");
      let payrollTableBody = $('#payrollTableBody');

      //Variables Amount & Paid & payroll
      let total_amount_due = 0;
      let total_paid_salary = 0;
      let total_payroll = 0;

      // Disable Button
      button.prop('disabled', true);

      // Ajax Start
      $.ajax({
        method: SearchForm.attr('method'),
        url: SearchForm.attr('action'),
        data: SearchForm.serialize(),
        beforeSend: function(xhr) {
          // Button Loading (Spinner)
          button.html(
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
          );
          //Clear Table
          payrollTableBody.html('');
        },
        success: function(respon) {
          // Loop Data & Total

          respon.data.forEach(function(payroll) {
            respon.totals.forEach(function(total) {
              // Check Total
              if (total.employee_id == payroll.employee.id) {
                total_amount_due = Number(total.total_amount_due).toFixed(2);
                total_paid_salary = Number(total.total_paid_salary).toFixed(2);
                total_payroll = Number(total_amount_due - total_paid_salary).toFixed(2);
              }
            });
            // Append Table Structure
            payrollTableBody.append(
              `
                <tr>
                  <td>${payroll.employee.name}</td>
                  <td>${payroll.employee.phone}</td>
                  <td class="text-danger fw-semibold">${payroll.amount_due.toFixed(2)}</td>
                  <td class="text-success fw-semibold">${payroll.paid_salary.toFixed(2)}</td>
                  <td>
                    <a href="#"
                      class="btn btn-sm btn-outline-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#exampleModal"
                      data-total_amount_due="${total_amount_due}"
                      data-total_paid_salary="${total_paid_salary}"
                      data-total_payroll="${total_payroll}"
                      data-employee_date="${payroll.employee_date}"
                      data-employee_name="${payroll.employee.name}"
                      data-date="${payroll.date}"
                      data-amount_due="${payroll.amount_due.toFixed(2)}"
                      data-paid_salary="${payroll.paid_salary.toFixed(2)}"
                      data-id="${payroll.id}"
                      onclick="event.preventDefault();">
                      <i class="bi bi-wallet2 me-1"></i> Pay...
                    </a>
                  </td>
                </tr>
                `
            );
          });

        },
        error: function(xhr, status, error) {
          console.log(xhr.responseJSON);
          console.log(status);
          console.log(error);
        },
        complete: function(xhr, status) {
          // Button Disable false & stop Loading button
          button.prop('disabled', false);
          button.html(
            '<i class="fa-solid fa-magnifying-glass"></i> Search'
          );
          // Remove Pagination
          $('#pagination').remove();
        },
      });
    });
  });