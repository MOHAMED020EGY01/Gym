$(document).ready(function () {
    const FormDeleteEmployeeModel = $("#FormDeleteEmployeeModel");
    const baseUrl = FormDeleteEmployeeModel.attr("action");

    //* Submit Form Delete Employee
    FormDeleteEmployeeModel.submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: baseUrl,
            method: "DELETE",
            data: FormDeleteEmployeeModel.serialize(),
            beforeSend: function () {
                console.log("Sending request...");
                $("#spinner-overlay").removeClass("d-none");
            },
            success: function (response) {
                console.log(response);
                FormDeleteEmployeeModel.trigger("reset");
                if (response.status == 202) {
                    location.href = response.location;
                }
            },
            error: function (response) {
                console.log(response);
            },
            complete: function () {
                console.log("Request completed.");
                $("#spinner-overlay").addClass("d-none");
            },
        });
    });

    //* Reset Form Delete Employee
    $("#deleteEmployeeModal").on("hidden.bs.modal", function () {
        FormDeleteEmployeeModel.trigger("reset");
    });
});
