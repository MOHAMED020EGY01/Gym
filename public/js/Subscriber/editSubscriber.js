$(document).ready(function () {
    const FormSubscriberEdit = $("#FormSubscriberModelEdit");

    //* Get the action URL and CSRF token from the form attributes
    const baseUrl = FormSubscriberEdit.attr("action");
    const CsrfToken = FormSubscriberEdit.attr("data-csrf");

    //* Handle form submission
    FormSubscriberEdit.on("submit", function (event) {
        event.preventDefault();
        const form = $(this);
        const formData = new FormData(form[0]);

        //* Remove invalid class
        form.find(".is-invalid").removeClass("is-invalid");
        $.ajax({
            url: baseUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": CsrfToken,
                "X-HTTP-Method-Override": "PATCH",
            },

            beforeSend: function () {
                console.log("Sending request...");
                $("#spinner-overlay").removeClass("d-none");
            },
            //* Success Request
            success: function (response) {
                if (response.status === 202) {
                    FormSubscriberEdit.trigger("reset");
                    $("#editSubscriberModal").modal("hide");
                    window.location.href = response.location;
                }
                //* Error Validation
                else if (response.status === 422) {
                    console.log(response.errors);
                    for (let field in response.errors) {
                        const inputError = $(`#error-${field}`);
                        const inputField = $(`#${field}`);

                        inputError.text(response.errors[field][0]);
                        inputField
                            .addClass("is-invalid")
                            .removeClass("is-valid");
                    }
                }
            },
            //* Error Request
            error: function (xhr) {
                const contentType = xhr.getResponseHeader("content-type") || "";
                FormSubscriberEdit.trigger("reset");

                if (!contentType.includes("application/json")) {
                    const newWindow = window.open("", "_blank");
                    newWindow.document.open();
                    newWindow.document.write(xhr.responseText);
                    newWindow.document.close();
                } else {
                    console.error("Error JSON:", xhr.responseJSON);
                }
            },
            //* Finsh Request
            complete: function () {
                console.log("Request completed.");
                $("#spinner-overlay").addClass("d-none");
            },
        });
    });
});
