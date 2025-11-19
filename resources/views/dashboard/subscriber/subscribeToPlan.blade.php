@extends('dashboard.layouts.app')
@section('content')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
        </link>
    @endsection
    <x-alert />

    <div class="container-fluid py-4 rtl">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0">
                        <button id="btnAddPlan" data-id="{{ $subscriber->id }}" type="button" class="btn btn-success">
                            {{ __('allPlan/allPlan.ADD_NEW_STANDARD_SUBSCRIPTION') }}
                        </button>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th>Plan Name</th>
                                        <th>Lessons</th>
                                        <th>Paid</th>
                                        <th>Start Data</th>
                                        <th>End Date</th>
                                        <th>PAY</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($subscriber->StandardSubscriptions->count() > 0)
                                        @foreach ($subscriber->StandardSubscriptions as $StandardSubscription)
                                            <tr class="{{ $StandardSubscription->pivot->is_active ? 'table-success' : '' }}">
                                                <td>{{ $StandardSubscription->name }}</td>

                                                <td>{{ $StandardSubscription->pivot->AttendanceLessons }}/
                                                    {{ $StandardSubscription->lessons }}
                                                </td>

                                                <td>
                                                    {{ $StandardSubscription->pivot->paid }}/
                                                    {{ $StandardSubscription->price }}
                                                </td>

                                                <td>{{ $StandardSubscription->pivot->start_date }}</td>
                                                <td>{{ $StandardSubscription->pivot->end_date }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-success edit-form-Plan"
                                                        data-id="{{ $StandardSubscription->id }}"
                                                        data-paid="{{ $StandardSubscription->pivot->paid }}"
                                                        data-subscriber-id="{{ $subscriber->id }}">
                                                        {{ __('allPlan/allPlan.PAID') }}
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                {{ __('allPlan/allPlan.NO_DATA_AVAILABLE') }}
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    <div id="modal-container"></div>



@endsection

<x-spinner />

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    function loadModelAddPlan(id) {
        console.log("Sending request...");
        $("#modal-container").html("");
        $("#spinner-overlay").removeClass("d-none");

        $.get(`/subscriber/plan/modal/add/${id}`, function (html) {
            $("#modal-container").html(html);
            const modal = new bootstrap.Modal(
                document.getElementById("addStandardSubscriptionModal")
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

    function loadModelEditPlan(subscriberId, id) {
        console.log("Sending request...");
        $("#modal-container").html("");
        $("#spinner-overlay").removeClass("d-none");

        $.get(`/subscriber/plan/modal/edit/${subscriberId}/${id}`, function (html) {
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


    $(document).on("click", "#btnAddPlan", function () {
        const id = $(this).data("id");
        loadModelAddPlan(id);
    });

    $(document).on("click", ".edit-form-Plan", function () {
        const id = $(this).data("id");
        const subscriberId = $(this).data("subscriber-id");
        loadModelEditPlan(subscriberId, id);
    });
</script>