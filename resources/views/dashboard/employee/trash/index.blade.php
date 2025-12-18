@extends('dashboard.layouts.app')
@section('content')
@section('title', __('title/title.EMPLOYEE'). " " . "($TotalEmployee)")

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
@endsection
<div class="container-fluid">
    <div class="row" style="justify-content: space-between;">
        <div class="col-12">
            
            {{------------ Body Data View Desktop & Mobile ---------------}}
            <div class="card card-body px-0 pt-0 pb-2 shadow-sm rounded-3 p-2">
                {{-- Pagination Mobile View --}}
                <div class="mt-3 d-block d-lg-none">
                    {{ $employees->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
                {{-- Desktop View --}}
                @include('dashboard.employee.trash.view.table')
                {{------------ Card View ---------------}}
                {{-- Mobile View --}}
                @include('dashboard.employee.trash.view.mobile')
            </div>
        </div>
    </div>
    {{-- Pagination Desktop View & Mobile View --}}
    <div class="mt-3">
        {{ $employees->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>




<div id="modal-container"></div>

@section('scripts')
<script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>

<script>

function loadEmployeeModalRetore(id) {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/employee/trashed/modal/restored/${id}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("restoredEmployeeModal")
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

function loadEmployeeModalForceDelete(id) {
    console.log("Sending request...");
    $("#modal-container").html("");
    $("#spinner-overlay").removeClass("d-none");

    $.get(`/employee/trashed/modal/forceDelete/${id}`, function (html) {
        $("#modal-container").html(html);
        const modal = new bootstrap.Modal(
            document.getElementById("forceDeleteEmployeeModal")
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

    $(document).on("click", ".restored-form-Employee", function () {
        const id = $(this).data("id");
        loadEmployeeModalRetore(id);
    });

    $(document).on("click", ".force-delete-form-Employee", function () {
        const id = $(this).data("id");
        loadEmployeeModalForceDelete(id);
    });

</script>

@endsection
@endsection