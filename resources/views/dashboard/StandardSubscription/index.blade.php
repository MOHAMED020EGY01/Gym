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
                    <div class="card-header pb-0">
                        <button id="openStandardSubscriptionCreate" type="button" class="btn btn-success mb-2">
                            <i class="fas fa-plus"></i>
                        </button>
                        <a href="{{ route('StandardSubscription.trashed') }}" class="btn btn-primary"> trashed </a>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        {{-- Disktop View --}}
                        @include('dashboard.StandardSubscription.view.table')

                        {{-- Mobile View --}}
                        @include('dashboard.StandardSubscription.view.mobile')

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
                function loadStandardSubscriptionModalCreate() {
                    console.log("Sending request...");
                    $("#modal-container").html("");
                    $("#spinner-overlay").removeClass("d-none");

                    $.get(`/standardSubscription/modal/create`, function (html) {
                        $("#modal-container").html(html);
                        const modal = new bootstrap.Modal(
                            document.getElementById("createStandardSubscriptionModal")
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

                function loadStandardSubscriptionModalEdit(id) {
                    console.log("Sending request...");
                    $("#modal-container").html("");
                    $("#spinner-overlay").removeClass("d-none");

                    $.get(`/standardSubscription/modal/edit/${id}`, function (html) {
                        $("#modal-container").html(html);
                        const modal = new bootstrap.Modal(
                            document.getElementById("editStandardSubscriptionModal")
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

                function loadStandardSubscriptionModalDelete(id) {
                    console.log("Sending request...");
                    $("#modal-container").html("");
                    $("#spinner-overlay").removeClass("d-none");

                    $.get(`/standardSubscription/modal/delete/${id}`, function (html) {
                        $("#modal-container").html(html);
                        const modal = new bootstrap.Modal(
                            document.getElementById("deleteStandardSubscriptionModal")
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
                // Event listener for Create button
                $("#openStandardSubscriptionCreate").click(function () {
                    loadStandardSubscriptionModalCreate();
                })
                $(document).on("click", ".edit-StandardSubscription-modal", function () {
                    id = $(this).data('id');
                    loadStandardSubscriptionModalEdit(id);
                })
                $(document).on("click", ".delete-StandardSubscription-modal", function () {
                    id = $(this).data('id');
                    loadStandardSubscriptionModalDelete(id);
                })
            });
        </script>
    @endsection
@endsection