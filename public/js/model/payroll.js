$(document).ready(function() {
    let selectedEmployee = null;
    $('#exampleModal').on('show.bs.modal', function(event) {
      let button = $(event.relatedTarget);
      selectedEmployee = {
        employee_date: button.data('employee_date'),
        name: button.data('employee_name'),
        date: button.data('date'),
        amount_due: button.data('amount_due'),
        paid_salary: button.data('paid_salary'),
        total_amount_due: button.data('total_amount_due'),
        total_paid_salary: button.data('total_paid_salary'),
        total_payroll: button.data('total_payroll'),
      };
      console.log(selectedEmployee.employee_date);
      $('#total_amount_due').text(selectedEmployee.total_amount_due);
      $('#total_paid_salary').text(selectedEmployee.total_paid_salary);
      $('#total_payroll').text(selectedEmployee.total_payroll);
      $('#employee_name_pay').text(selectedEmployee.name);
      $('#employee_date_pay').text(selectedEmployee.date);
      $('#employee_amount_due').text(selectedEmployee.amount_due);
      $('#employee_paid_salary').text(selectedEmployee.paid_salary);
    });

    let formEmpyee = $("#payrollForm");
    formEmpyee.on('submit', function(event) {
      event.preventDefault();
      event.stopPropagation();
      event.stopImmediatePropagation();
      $.ajax({
        url: `/payrolls/${selectedEmployee.employee_date}/store`,
        method: 'POST',
        data: formEmpyee.serialize(),
        headers: {
          'Accept': 'application/json'
        },
        beforeSend: function() {
          formEmpyee.find('button[type="submit"]').prop('disabled', true);
          $(".is-invalid").removeClass("is-invalid");
          $(".invalid-feedback").remove();
        },

        success: function(response) {
          $('#exampleModal').modal('hide');
          formEmpyee.find('button[type="submit"]').prop('disabled', false);
          window.location.href = response.redirect;
        },

        error: function(error) {
          if (error.status === 422) {
            console.warn('Validation errors:', error.responseJSON.errors);
            let errors = error.responseJSON.errors;
            if (Object.prototype.toString.call(errors) !== '[object Object]') {
              let input = formEmpyee.find(`[name="paid_salary"]`);
              input.addClass("is-invalid");
              input.after(`<div class="invalid-feedback">${errors}</div>`);
            } else {
              Object.keys(errors).forEach(function(field) {
                let input = formEmpyee.find(`[name="${field}"]`);
                input.addClass("is-invalid");
                input.after(`<div class="invalid-feedback">${errors[field][0]}</div>`);
              });
            }
          } else {
            formEmpyee.prepend(
              `<div class="alert alert-danger mb-3">${error.responseJSON?.message || 'An unexpected error occurred.'}</div>`
            );
          }
          return false;
        },

        complete: function() {
          formEmpyee.find('button[type="submit"]').prop('disabled', false);
        }
      });
      return false;
    });
  });