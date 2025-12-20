@extends('dashboard.layouts.app')

@section('content')
@section('title', __('title/title.SUBSCRIBERS'))
{{-- Styles --}}
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
@endsection


<div @class(['container-fuild'])>
    <div @class(['row'])>
        <div @class(['col-12'])>


            <div @class(['card-body', 'px-0', 'pt-0', 'pb-2', 'rtl'])>
                {{-- Table View --}}
                @include('dashboard.branches.trash.view.table')
                {{-- Mobile View --}}
                @include('dashboard.branches.trash.view.mobile')
            </div>

        </div>
        <div @class(['mt-3', 'text-center', 'd-flex', 'justify-content-center'])>
            {{ $branches->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>


<div id="modal-container"></div>

@section('scripts')
    <script>
        function loadBranchesModalRestore(id) {
            console.log("Sending request...");
            $("#modal-container").html("");
            $("#spinner-overlay").removeClass("d-none");

            $.get(`/dashboard/modal/branches/trashed/restored/${id}`, function(html) {
                    $("#modal-container").html(html);
                    const modal = new bootstrap.Modal(
                        document.getElementById("restoredBrancheModal")
                    );
                    modal.show();
                })
                .fail(function(xhr, status, error) {
                    console.error("Error loading modal:", error);
                    console.error("XHR:", xhr);
                    console.error("Status:", status);
                })
                .always(function() {
                    console.log("Request completed.");
                    $("#spinner-overlay").addClass("d-none");
                });
        }

        function loadBranchesModalForceDelete(id) {
            console.log("Sending request...");
            $("#modal-container").html("");
            $("#spinner-overlay").removeClass("d-none");

            $.get(`/dashboard/modal/branches/trashed/forceDelete/${id}`, function(html) {
                    $("#modal-container").html(html);
                    const modal = new bootstrap.Modal(
                        document.getElementById("forceDeleteBrancheModal")
                    );
                    modal.show();
                })
                .fail(function(xhr, status, error) {
                    console.error("Error loading modal:", error);
                    console.error("XHR:", xhr);
                    console.error("Status:", status);
                })
                .always(function() {
                    console.log("Request completed.");
                    $("#spinner-overlay").addClass("d-none");
                });
        }

        $(document).on("click", ".restored-form-Branche", function() {
            const id = $(this).data("id");
            loadBranchesModalRestore(id);
        });

        $(document).on("click", ".force-delete-form-Branche", function() {
            const id = $(this).data("id");
            loadBranchesModalForceDelete(id);
        });
    </script>
@endsection
@endsection
