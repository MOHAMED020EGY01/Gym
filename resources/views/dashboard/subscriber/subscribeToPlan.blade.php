@extends('dashboard.layouts.app')
@section('content')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}"></link>

@endsection
<x-alert />

<div class="container-fluid py-4 rtl">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStandardSubscriptionModal">
                        {{ __('allPlan/allPlan.ADD_NEW_STANDARD_SUBSCRIPTION') }}
                    </button>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('allPlan/allPlan.NAME') }}</th>
                                    <th>{{ __('allPlan/allPlan.LESSONS') }}</th>
                                    <th>{{ __('allPlan/allPlan.PAID') }}</th>
                                    <th>{{ __('allPlan/allPlan.DATA_FROM') }}</th>
                                    <th>{{ __('allPlan/allPlan.DATA_TO') }}</th>
                                    <th>{{ __('allPlan/allPlan.PAY') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($subscriber->StandardSubscriptions->count() > 0)
                                @foreach ($subscriber->StandardSubscriptions as $StandardSubscription)
                                <tr class="{{ $StandardSubscription->pivot->is_active ? 'table-success' : '' }}">
                                    <td>{{ $StandardSubscription->name }}</td>
                                    <td>{{ $StandardSubscription->lessons }}</td>
                                    <td>{{ $StandardSubscription->pivot->paid }}/ {{ $StandardSubscription->price }}</td>
                                    <td>{{ $StandardSubscription->pivot->start_date }}</td>
                                    <td>{{ $StandardSubscription->pivot->end_date}}</td>
                                    <td>
                                        <button type="button" class="btn btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editStandardSubscriptionModal"
                                            data-id="{{ $StandardSubscription->id }}"
                                            data-paid="{{ $StandardSubscription->pivot->paid }}">
                                            {{ __('allPlan/allPlan.PAID') }}
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="6" class="text-center">{{ __('allPlan/allPlan.NO_DATA_AVAILABLE') }}</td>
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

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif



<!-- =========================================Model Add Standard Subscription =================================================== -->
<div class="modal fade" id="addStandardSubscriptionModal" tabindex="-1" aria-labelledby="addStandardSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStandardSubscriptionModalLabel">{{ __('allPlan/allPlan.ADD_NEW_STANDARD_SUBSCRIPTION') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('addStandardSubscription') }}" method="POST" class="rtl">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="standardSubscriptionDuration" class="form-label">{{ __('allPlan/allPlan.SELECT_SUBSCRIPTION_PLAN') }}</label>
                        <select class="form-control" id="standardSubscriptionDuration" name="standardSubscription_id" required>
                            @foreach ($standardSubscriptions as $standardSubscription)
                            <option value="{{ $standardSubscription->id }}">
                                {{ $standardSubscription->name }} | {{ $standardSubscription->duration_unit }} - {{ $standardSubscription->duration }}
                            </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3">
                        <label for="startDate" class="form-label">{{ __('allPlan/allPlan.START_DATE') }}</label>
                        <input type="date" class="form-control" id="startDate" value="{{ now()->format('Y-m-d') }}" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="endDate" class="form-label">{{ __('allPlan/allPlan.END_DATE') }}</label>
                        <input type="text" class="form-control" id="endDate" name="end_date" value="{{ $subscriber->standardSubscription?->end_date }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="paid" class="form-label">{{ __('allPlan/allPlan.PAID') }}</label>
                        <input type="text" class="form-control" id="paid" name="paid">
                    </div>


                    <input type="hidden" name="subscriber_id" value="{{ $subscriber->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('allPlan/allPlan.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('allPlan/allPlan.CREATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- =========================================Model edit Standard Subscription =================================================== -->

<div class="modal fade" id="editStandardSubscriptionModal" tabindex="-1"
    aria-labelledby="editStandardSubscriptionModalLabel" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editStandardSubscriptionModalLabel">
                    {{ __('allPlan/allPlan.EDIT_STANDARD_SUBSCRIPTION') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('editStandardSubscription', compact('subscriber')) }}" method="POST" class="rtl">
                @csrf

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="paid" class="form-label">{{ __('allPlan/allPlan.PAID') }}</label>
                        <input type="text" class="form-control" id="paid" name="paid" required>
                    </div>


                    <input type="hidden" id="standardSubscriptionId" name="standard_subscription_id" value="">


                    <input type="hidden" name="subscriber_id" value="{{ $subscriber->id }}">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('allPlan/allPlan.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('allPlan/allPlan.EDIT') }}</button>
                </div>
            </form>

        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        var editModal = document.getElementById('editStandardSubscriptionModal');

        editModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var subscriptionId = button.getAttribute('data-id');
            var paidAmount = button.getAttribute('data-paid');


            document.getElementById('standardSubscriptionId').value = subscriptionId;


            document.getElementById('paid').value = paidAmount;
        });
    });
</script>



@endsection