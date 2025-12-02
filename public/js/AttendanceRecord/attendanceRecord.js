$(document).ready(function () {
    (() => {
        const date_time = $("#date_time");
        const urlGetAttendance =
            $("#urlGetAttendance").data("urlGetAttendance");

        date_time.on("change", function () {
            $.ajax({
                type: "GET",
                url: urlGetAttendance,
                data: {
                    date_time: date_time.val(),
                },
                success: function (response) {
                    $(".notFound").remove();
                    $("#tableAttendanceRecord  tbody").html("");
                    $("#mobileAttendanceRecord").html("");
                    response.records.data.forEach((element) => {
                        let icon = null;
                        console.log(element);
                        element.subscriber.Gender == "male"
                            ? (icon = "fa-male text-primary")
                            : (icon = "fa-female text-danger");
                        $("#tableAttendanceRecord  tbody").prepend(
                            `
                            <tr>
                                <td>${element.subscriber.code}</td>
                                <td>
                                <i class="fas ${icon}"></i>
                                ${element.subscriber.name}
                                </td>
                                <td>${element.subscriber.phone}</td>
                                <td>${element.branche.name}</td>
                                <td>${element.date_time}</td>
                            </tr>
                            `
                        );
                        $("#mobileAttendanceRecord").prepend(
                            `
                            <div class="card mb-3 shadow-sm rounded-3">
                                <div class="card-body">
                                    <p><strong>Code:</strong> ${element.subscriber.code}</p>
                                    <p><strong>Name:</strong> ${element.subscriber.name}</p>
                                    <p><strong>Phone:</strong> ${element.subscriber.phone}</p>
                                    <p><strong>Gender:</strong> ${element.subscriber.Gender}</p>
                                    <p><strong>Join In:</strong> ${element.date_time}</p>
                                </div>
                            </div>
                            `
                        );
                    });
                },
            });
        });
    })();

    $("#recordSubscriberModal").on("show.bs.modal", function (event) {
        //* Initialize variables
        const btnsSearch = $(".btn-search");
        const subscriberForm = $("#subscriberForm");
        const baseUrl = subscriberForm.attr("action");
        const recordSubscriberModal = document.getElementById(
            "recordSubscriberModal"
        );
        const date_time = $("#date_time").val();
        const branch_id = $("#branch_id").val();
        console.log("date_time , branch_id", date_time, branch_id);

        //* Reset Form After Hidden
        recordSubscriberModal.addEventListener("hidden.bs.modal", function () {
            subscriberForm[0].reset();
            $("#modalMessage").text("");
        });

        //* Create Attendance Record
        subscriberForm.off("submit").on("submit", function (e) {
            e.preventDefault();

            const FormDataRecord = new FormData(subscriberForm[0]);

            console.log(date_time);
            if (date_time) {
                FormDataRecord.append("date_time", date_time);
            }
            if (branch_id) {
                FormDataRecord.append("branch_id", branch_id);
            }
            for (let [key, val] of FormDataRecord.entries()) {
                console.log(key, val);
            }

            $.ajax({
                type: "POST",
                url: baseUrl,
                data: FormDataRecord,
                contentType: false,
                processData: false,
                success: function (response) {
                    if (response.status == 201) {
                        $("#recordSubscriberModal").modal("hide");
                        AlertMessage(
                            response.message,
                            `${response.color}`,
                            "fa-check-circle"
                        );
                        $(".notFound").remove();
                        let icon = null;
                        console.log(response.data.gender);

                        response.data.gender == "male"
                            ? (icon = "fa-male text-primary")
                            : (icon = "fa-female text-danger");

                        $("#tableAttendanceRecord  tbody").prepend(
                            `
                            <tr class="bg-success">
                                <td>${response.data.code}</td>
                                <td>
                                <i class="fas ${icon}"></i>
                                ${response.data.name}
                                </td>
                                <td>${response.data.phone}</td>
                                <td>${response.data.branche}</td>
                                <td>${response.data.join_in}</td>
                            </tr>
                        `
                        );
                        $("#mobileAttendanceRecord").prepend(
                            `
                            <div class="card mb-3 shadow-sm rounded-3">
                                <div class="card-body bg-success">
                                    <p><strong>Code:</strong> ${response.data.code}</p>
                                    <p><strong>Name:</strong> ${response.data.name}</p>
                                    <p><strong>Phone:</strong> ${response.data.phone}</p>
                                    <p><strong>Gender:</strong> ${response.data.gender}</p>
                                    <p><strong>Join In:</strong> ${response.data.join_in}</p>
                                </div>
                            </div>
                            `
                        );
                    } else {
                        $("#recordSubscriberModal").modal("hide");
                        AlertMessage(
                            response.message,
                            `${response.color}`,
                            "fa-exclamation-triangle"
                        );
                    }
                },
                error: function (xhr) {
                    $("#recordSubscriberModal").modal("hide");
                    AlertMessage(
                        xhr.responseJSON.message,
                        `${xhr.responseJSON.color}`,
                        "fa-exclamation-triangle"
                    );
                },
            });
        });

        //* Search Subscribers

        btnsSearch.each(function () {
            $(this)
                .off("click")
                .on("click", function (e) {
                    e.preventDefault();
                    const inputSearch = $(this).siblings("input");
                    const urlSearch = $(this).data("url");
                    $.get(
                        urlSearch,
                        {
                            [inputSearch.attr("name")]: inputSearch.val(),
                        },
                        function (data) {
                            console.log(data);
                            if (data.status == 200) {
                                $("#modalMessage")
                                    .text(data.message)
                                    .removeClass("text-danger")
                                    .addClass(`text-${data.color}`);
                            } else {
                                $("#modalMessage")
                                    .text(data.message)
                                    .removeClass("text-success")
                                    .addClass(`text-${data.color}`);
                            }
                        }
                    );
                });
        });
    });
});
