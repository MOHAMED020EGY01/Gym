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
                    <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#createStandardSubscriptionModal">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0 d-none d-md-block">
                        <table class="table align-items-center mb-0 rtl">
                            <thead>
                                <tr>
                                    <th>{{ __('standard/standard.NAME') }}</th>
                                    <th>{{ __('standard/standard.LESSONS') }}</th>
                                    <th>{{ __('standard/standard.PRICE') }}</th>
                                    <th>{{ __('standard/standard.DURATION') }}</th>
                                    <th>{{ __('standard/standard.DURATION_UNIT') }}</th>
                                    <th class="text-end">{{ __('standard/standard.OPERATIONS') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($StandardSubscriptions as $StandardSubscription)
                                <tr>
                                    <td>{{ $StandardSubscription->name }}</td>
                                    <td>{{ $StandardSubscription->lessons }}</td>
                                    <td>{{ $StandardSubscription->price }}</td>
                                    <td>{{ $StandardSubscription->duration }}</td>
                                    <td>{{ $StandardSubscription->duration_unit }}</td>
                                    <td class="text-end">
                                    <button type="button"style="background:none;border:none;"data-bs-toggle="modal" data-bs-target="#editStandardSubscriptionModal"
                                    data-id="{{ $StandardSubscription->id }}"
                                    data-name="{{ $StandardSubscription->name }}"
                                    data-lessons="{{ $StandardSubscription->lessons }}"
                                    data-duration_unit="{{$StandardSubscription->duration_unit}}"
                                    data-duration="{{$StandardSubscription->duration}}"
                                    data-price="{{$StandardSubscription->price}}"
                                    data-route="{{ route('StandardSubscription.update', $StandardSubscription->id) }}"
                                    title="{{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}">
                                    <i class="fas fa-edit text-warning"></i>
                                </button>
                                <form action="{{ route('StandardSubscription.destroy', $StandardSubscription->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button style="background:none;border:none;"  type="submit" title="{{ __('standard/standard.DELETE') }}">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">{{ __('standard/standard.NO_DATA_AVAILABLE') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-md-none p-2 bg-body-secondary text-body rounded-3 shadow-sm rtl">
                        @forelse ($StandardSubscriptions as $StandardSubscription)
                        <div class="card mb-3 shadow-sm rounded-3 rtl">
                            <div class="card-body">
                                <p><strong>{{ __('standard/standard.NAME') }}:</strong> {{ $StandardSubscription->name }}</p>
                                <p><strong>{{ __('standard/standard.LESSONS') }}:</strong> {{ $StandardSubscription->lessons }}</p>
                                <p><strong>{{ __('standard/standard.PRICE') }}:</strong> {{ $StandardSubscription->price }}</p>
                                <p><strong>{{ __('standard/standard.DURATION') }}:</strong> {{ $StandardSubscription->duration }} {{ $StandardSubscription->duration_unit }}</p>
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editStandardSubscriptionModal"
                                    data-id="{{ $StandardSubscription->id }}"
                                    data-name="{{ $StandardSubscription->name }}"
                                    data-lessons="{{ $StandardSubscription->lessons }}"
                                    data-duration_unit="{{$StandardSubscription->duration_unit}}"
                                    data-duration="{{$StandardSubscription->duration}}"
                                    data-price="{{$StandardSubscription->price}}"
                                    data-route="{{ route('StandardSubscription.update', $StandardSubscription->id) }}"
                                    title="{{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}">
                                    <i class="fas fa-edit text-success"></i>
                                </button>
                                    <form action="{{ route('StandardSubscription.destroy', $StandardSubscription->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit" title="{{ __('standard/standard.DELETE') }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center">{{ __('standard/standard.NO_DATA_AVAILABLE') }}</div>
                        @endforelse
                    </div>

                    <div class="mt-3 d-flex justify-content-center">
                        {{ $StandardSubscriptions->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>


            </div>
            {{ $StandardSubscriptions->links() }}
        </div>
    </div>
</div>

<!-- ============================ Create Standard Subscription Modal ============================= -->

<div class="modal fade" id="createStandardSubscriptionModal" tabindex="-1" aria-labelledby="createStandardSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createStandardSubscriptionModalLabel">{{ __('standard/standard.ADD_NEW_STANDARD_SUBSCRIPTION') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('StandardSubscription.store') }}" method="POST">
                @csrf
                <div class="modal-body rtl">
                    <div class="mb-3">
                        <label for="standardSubscriptionName" class="form-label">{{ __('standard/standard.ADD_NEW_STANDARD_SUBSCRIPTION') }}</label>
                        <input type="text" class="form-control" id="standardSubscriptionName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="standardSubscriptionPrice" class="form-label">{{ __('standard/standard.PRICE') }}</label>
                        <input type="text" class="form-control" id="standardSubscriptionPrice" name="price">
                    </div>
                    <div class="mb-3">
                        <label for="standardSubscriptionLessons" class="form-label">{{ __('standard/standard.LESSONS') }}</label>
                        <input type="text" class="form-control" id="standardSubscriptionLessons" name="lessons">
                    </div>

                    <div class="mb-3">
                        <label for="standardSubscriptionDuration_unit" class="form-label">{{ __('standard/standard.DURATION_UNIT') }}</label>
                        <select class="form-control" id="standardSubscriptionDuration_unit" name="duration_unit" onchange="updateDurationValues()">
                            <option value="day" selected>{{ __('standard/standard.DAYS') }}</option>
                            <option value="week">{{ __('standard/standard.WEEKS') }}</option>
                            <option value="month">{{ __('standard/standard.MONTHS') }}</option>
                            <option value="year">{{ __('standard/standard.YEARS') }}</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="standardSubscriptionDuration" class="form-label">{{ __('standard/standard.DURATION_VALUE') }}</label>
                        <select class="form-control" id="standardSubscriptionDuration" name="duration">

                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('standard/standard.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('standard/standard.CREATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =================== EDIT Model   ============================ -->

<!-- Edit Subscription Modal -->
<div class="modal fade" id="editStandardSubscriptionModal" tabindex="-1" aria-labelledby="editStandardSubscriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editStandardSubscriptionForm" method="POST">
      @csrf
      @method('PUT')
      <input type="hidden" name="id" id="edit-id">
      <div class="modal-content">
        <div class="modal-header ">
          <h5 class="modal-title" id="editStandardSubscriptionModalLabel">{{ __('standard/standard.EDIT_STANDARD_SUBSCRIPTION') }}</h5>
          <button type="button" class=" btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body rtl">
          <div class="mb-3">
            <label for="edit-name" class="form-label">{{ __('standard/standard.NAME') }}</label>
            <input type="text" class="form-control" id="edit-name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="edit-lessons" class="form-label">{{ __('standard/standard.LESSONS') }}</label>
            <input type="number" class="form-control" id="edit-lessons" name="lessons" required>
          </div>
          <div class="mb-3">
            <label for="edit-duration" class="form-label">{{ __('standard/standard.DURATION_VALUE') }}</label>
            <input type="number" class="form-control" id="edit-duration" name="duration" required>
          </div>
          <div class="mb-3">
            <label for="edit-duration-unit" class="form-label">{{ __('standard/standard.DURATION_UNIT') }}</label>
            <select class="form-select" id="edit-duration-unit" name="duration_unit" required>
              <option value="day">{{ __('standard/standard.DAYS') }}</option>
              <option value="week">{{ __('standard/standard.WEEKS') }}</option>
              <option value="month">{{ __('standard/standard.MONTHS') }}</option>
              <option value="year">{{ __('standard/standard.YEARS') }}</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit-price" class="form-label">{{ __('standard/standard.PRICE') }}</label>
            <input type="text" class="form-control" id="edit-price" name="price" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('standard/standard.CANCEL') }}</button>
          <button type="submit" class="btn btn-primary">{{ __('standard/standard.UPDATE') }}</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- =================== script add Number with days month  ============================ -->

@section('scripts')
<script src="{{ asset('js/standard/edit.js') }}"></script>
@endsection
@endsection