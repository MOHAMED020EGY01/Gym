$(document).ready(function () {
    const FormSubscriberModel = $("#FormSubscriberModel");
    const PathUrl = FormSubscriberModel.attr("action");
    const CsrfToken = FormSubscriberModel.attr("data-csrf");
    


    //* After Submit
    FormSubscriberModel.on("submit", function (event) {
        event.preventDefault();
        console.log("Submitting form model subscriber AJAX...");
        
        //* Remove is-invalid class
        if (FormSubscriberModel.find(".is-invalid").length > 0) {
            FormSubscriberModel.find(".is-invalid").removeClass("is-invalid");
        }
        //* Fetch Data Form
        let formData = new FormData(FormSubscriberModel[0]);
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
                if (response.status == 201) {
                    // * Success
                    FormSubscriberModel.trigger("reset");
                    $("#createSubscriberModal").modal("hide");
                    location.reload();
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
                console.log(xhr);
                
            },
            complete: function () {
                console.log("Request completed.");
                $("#spinner-overlay").addClass("d-none");
            },
        });
    });
});
