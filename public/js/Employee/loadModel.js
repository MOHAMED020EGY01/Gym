function loadEmployeeModalCreate() {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/employee/modal/create`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("createEmployeeModal")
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

function loadEmployeeModalEdit(id) {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/employee/modal/edit/${id}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("editEmployeeModal")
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

function loadEmployeeModalDelete(id) {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/employee/modal/delete/${id}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("deleteEmployeeModal")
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

$(document).on("click", "#btnAddEmployee", function () {
    loadEmployeeModalCreate();
});

$(document).on("click", ".edit-form-Employee", function () {
    const id = $(this).data("id");
    loadEmployeeModalEdit(id);
});

$(document).on("click", ".delete-form-Employee", function () {
    const id = $(this).data("id");
    loadEmployeeModalDelete(id);
});
