$(document).ready(function () {
    $("#recordSubscriberModal").on("show.bs.modal", function (event) {
        //* Initialize variables
        const btnsSearch = $(".btn-search");
        const subscriberForm = $("#subscriberForm");
        const baseUrl = subscriberForm.attr("action");
        const recordSubscriberModal = document.getElementById('recordSubscriberModal');


        //* Reset Form After Hidden
        recordSubscriberModal.addEventListener('hidden.bs.modal',function(){
            subscriberForm[0].reset();
             $("#modalMessage").text('')
        })

        //* Create Attendance Record
        subscriberForm.on("submit", function (e) {
            e.preventDefault();
            
            const FormDataRecord = new FormData(subscriberForm[0]);
            $.ajax({
                type: "POST",
                url: baseUrl,
                data: FormDataRecord,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#recordSubscriberModal").modal("hide");
                    AlertMessage(
                        response.message,
                        "success",
                        "fa-check-circle"
                    );
                    $("#table")
                },
                error: function (xhr) {
                    $("#recordSubscriberModal").modal("hide");
                    AlertMessage(
                        xhr.responseJSON.message,
                        "danger",
                        "fa-exclamation-triangle"
                    );
                },
            });
        });

        //* Search Subscribers

        btnsSearch.each(function () {
            $(this).on("click", function () {
                const inputSearch = $(this).siblings("input");
                const urlSearch = $(this).data("url");
                $.get(
                    urlSearch,
                    {
                        [inputSearch.attr("name")]: inputSearch.val(),
                    },
                    function (data) {
                        console.log(data);
                        if (data.exists) {
                            $("#modalMessage")
                                .text(data.message)
                                .css("color", "green");
                        } else {
                            $("#modalMessage")
                                .text(data.message)
                                .css("color", "red");
                        }
                    }
                );
            });
        });
    });
});
