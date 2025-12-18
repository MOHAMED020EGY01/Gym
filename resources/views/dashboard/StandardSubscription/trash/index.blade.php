@extends('dashboard.layouts.app')

@section('content')
@section('title', __('title/title.STANDARD_SUBSCRIPTIONS'))
    @section('styles')
        <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
    @endsection
    <x-alert />
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-body px-0 pt-0 pb-2">
                        {{-- Disktop View --}}
                        @include('dashboard.StandardSubscription.trash.view.table')

                        {{-- Mobile View --}}
                        @include('dashboard.StandardSubscription.trash.view.mobile')

                        <div class="mt-3 d-flex justify-content-center">
                            {{ $StandardSubscriptions->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
                {{ $StandardSubscriptions->links() }}
            </div>
        </div>
    </div>


    <div id="modal-container"></div>


    <!-- =================== script add Number with days month  ============================ -->

    @section('scripts')
        <script src="{{ asset('js/standard/edit.js') }}"></script>
        <script>
            $(document).ready(function () {
                function loadStandardSubscriptionModalRestore(id) {
                    console.log("Sending request...");
                    $("#modal-container").html("");
                    $("#spinner-overlay").removeClass("d-none");

                    $.get(`/standardSubscription/trashed/modal/restore/${id}`, function (html) {
                        $("#modal-container").html(html);
                        const modal = new bootstrap.Modal(
                            document.getElementById("restoredStandardSubscriptionModal")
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

                function loadStandardSubscriptionModalForceDelete(id) {
                    console.log("Sending request...");
                    $("#modal-container").html("");
                    $("#spinner-overlay").removeClass("d-none");

                    $.get(`/standardSubscription/trashed/modal/forceDelete/${id}`, function (html) {
                        $("#modal-container").html(html);
                        const modal = new bootstrap.Modal(
                            document.getElementById("ForceDeleteStandardSubscriptionModal")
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

                $(document).on("click", ".restored-StandardSubscription-modal", function () {
                    id = $(this).data('id');
                    loadStandardSubscriptionModalRestore(id);
                })

                $(document).on("click", ".forceDelete-StandardSubscription-modal", function () {
                    id = $(this).data('id');
                    loadStandardSubscriptionModalForceDelete(id);
                })
            });
        </script>
    @endsection
@endsection