$(document).ready(function () {
    const FormEmployeeModel = $("#FormEmployeeModel");
    const PathUrl = FormEmployeeModel.attr("action");
    const CsrfToken = FormEmployeeModel.attr("data-csrf");

    //* togglePassword
    const togglePassword = $(".password-toggle");
    togglePassword.each(function () {
        $(this).click(function () {
            const passwordInput = $(`#${$(this).attr("for")}`);
            if (passwordInput.attr("type") === "password") {
                passwordInput.attr("type", "text");
                $(this).find("i").addClass("fa-eye");
                $(this).find("i").removeClass("fa-eye-slash");
            } else {
                passwordInput.attr("type", "password");
                $(this).find("i").addClass("fa-eye-slash");
                $(this).find("i").removeClass("fa-eye");
            }
        });
    });

    //* After Submit
    FormEmployeeModel.on("submit", function (event) {
        event.preventDefault();
        console.log("Submitting form model employee AJAX...");
        
        //* Remove is-invalid class
        if (FormEmployeeModel.find(".is-invalid").length > 0) {
            FormEmployeeModel.find(".is-invalid").removeClass("is-invalid");
        }
        //* Fetch Data Form
        let formData = new FormData(FormEmployeeModel[0]);
        formData.forEach((value, key) => {
            console.log("key =>", key, "value =>", value);
        });
        $.ajax({
            url: PathUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": CsrfToken,
            },
            beforeSend: function () {
                console.log("Sending request...");
                $("#spinner-overlay").removeClass("d-none");
            },
            success: function (response) {
                console.log("Success:", response);
                if (response.status == 200) {
                    // * Success
                    FormEmployeeModel.trigger("reset");
                    $("#createEmployeeModal").modal("hide");
                    location.href = response.location;
                    console.log(location.href);
                }
                //* Validation Error
                else if (response.status == 422) {

                    for (let field in response.errors) {
                        console.log($(`#error-${field}`));

                        $(`#error-${field}`).text(response.errors[field][0]);
                        $(`#${field}`).addClass("is-invalid");
                        $(`#${field}`).removeClass("is-valid");
                    }
                }
            },
            error: function (xhr) {
                let contentType = xhr.getResponseHeader("content-type") || "";
                FormEmployeeModel.trigger("reset");

                if (!contentType.includes("application/json")) {
                    let newWindow = window.open("", "_blank");
                    newWindow.document.open();
                    newWindow.document.write(xhr.responseText);
                    newWindow.document.close();
                } else {
                    console.error("Error JSON:", xhr.responseJSON);
                }
            },
            complete: function () {
                console.log("Request completed.");
                $("#spinner-overlay").addClass("d-none");
            },
        });
    });
});
