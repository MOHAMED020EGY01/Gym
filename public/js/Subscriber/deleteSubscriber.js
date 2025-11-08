$(document).ready(function () {
    const FormDeleteSubscriberModel = $("#FormDeleteSubscriberModel");
    const baseUrl = FormDeleteSubscriberModel.attr("action");

    //* Submit Form Delete Subscriber
    FormDeleteSubscriberModel.submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: baseUrl,
            method: "DELETE",
            data: FormDeleteSubscriberModel.serialize(),
            beforeSend: function () {
                console.log("Sending request...");
                $("#spinner-overlay").removeClass("d-none");
            },
            success: function (response) {
                console.log(response);
                FormDeleteSubscriberModel.trigger("reset");
                if (response.status == 203) {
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

    //* Reset Form Delete Subscriber
    $("#deleteSubscriberModal").on("hidden.bs.modal", function () {
        FormDeleteSubscriberModel.trigger("reset");
    });
});
