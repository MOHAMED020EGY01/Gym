function loadSubscriberModalCreate(BrancheId) {
    
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/subscriber/modal/create/${BrancheId}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("createSubscriberModal")
        );
        modal.show();
    })
        .fail(function (xhr, status, error) {
            console.error("Error loading modal:", error);
            console.error("XHR:", xhr);
            console.error("Status:", status);
        })
        .always(function () {
            console.log("Request completed.");
            $("#spinner-overlay").addClass("d-none");
        });
}

function loadSubscriberModalEdit(id) {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/subscriber/modal/edit/${id}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("editSubscriberModal")
        );
        modal.show();
    })
        .fail(function (xhr, status, error) {
            console.error("Error loading modal:", error);
            console.error("XHR:", xhr);
            console.error("Status:", status);
        })
        .always(function () {
            console.log("Request completed.");
            $("#spinner-overlay").addClass("d-none");
        });
}

function loadSubscriberModalDelete(id) {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/subscriber/modal/delete/${id}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("deleteSubscriberModal")
        );
        modal.show();
    })
        .fail(function (xhr, status, error) {
            console.error("Error loading modal:", error);
            console.error("XHR:", xhr);
            console.error("Status:", status);
        })
        .always(function () {
            console.log("Request completed.");
            $("#spinner-overlay").addClass("d-none");
        });
}

$(document).on("click", "#btnAddSubscriber", function () {
    const BrancheId = $("#btnAddSubscriber").data("branche");
    loadSubscriberModalCreate(BrancheId);
});

$(document).on("click", ".edit-form-Subscriber", function () {
    const id = $(this).data("id");
    loadSubscriberModalEdit(id);
});

$(document).on("click", ".delete-form-Subscriber", function () {
    const id = $(this).data("id");
    loadSubscriberModalDelete(id);
});
