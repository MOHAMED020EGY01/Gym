@extends('dashboard.layouts.app')

@section('content')
@section('title', __('title/title.SUBSCRIBERS'))
    {{-- Styles --}}
    @section('styles')
        <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
    @endsection
    {{-- Alert --}}
    <x-alert />

    <div @class(['container-fuild'])>
        <div @class(['row'])>
            <div @class(['col-12'])>


                <!-- ============ END Search Tool =============== -->
                <div @class(['card-body', 'px-0', 'pt-0', 'pb-2', 'rtl'])>
                    {{-- Table View --}}
                    @include('dashboard.subscriber.trash.view.table')
                    {{-- Mobile View --}}
                    @include('dashboard.subscriber.trash.view.mobile')
                </div>

            </div>
            <div @class(['mt-3', 'text-center', 'd-flex', 'justify-content-center'])>
                {{ $subscribers->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    {{-- Spinner --}}
    <x-spinner />

    <div id="modal-container"></div>

    @section('scripts')
        <script src="{{ asset("js/Subscriber/loadModel.js") }}"></script>
        <script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
        <script>
            function loadSubscriberModalRetore(id) {
                console.log("Sending request...");
                $("#modal-container").html("");
                $("#spinner-overlay").removeClass("d-none");

                $.get(`/subscriber/trashed/modal/restore/${id}`, function (html) {
                    $("#modal-container").html(html);
                    const modal = new bootstrap.Modal(
                        document.getElementById("restoredSubscriberModal")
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

            function loadSubscriberModalForceDelete(id) {
                console.log("Sending request...");
                $("#modal-container").html("");
                $("#spinner-overlay").removeClass("d-none");

                $.get(`/subscriber/trashed/modal/forceDelete/${id}`, function (html) {
                    $("#modal-container").html(html);
                    const modal = new bootstrap.Modal(
                        document.getElementById("forceDeleteSubscriberModal")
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

            $(document).on("click", ".restored-form-Subscriber", function () {
                const id = $(this).data("id");
                loadSubscriberModalRetore(id);
            });

            $(document).on("click", ".force-delete-form-Subscriber", function () {
                const id = $(this).data("id");
                loadSubscriberModalForceDelete(id);
            });

        </script>
    @endsection
@endsection