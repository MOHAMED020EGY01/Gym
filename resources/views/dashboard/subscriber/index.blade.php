@extends('dashboard.layouts.app')

@section('content')
@section('title', __('title/title.SUBSCRIBERS') . ' - ' . $branche->name)
{{-- Styles --}}
@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
</link>
<link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
@endsection
<x-alert />
<div class="container p-4">
    <div class="row">
        <div class="col-12">

                        {{------------ Toolbar ---------------}}
            <x-searchTool.toolbar
            filter="true"
            print="true" 
            add="true"
            />
            {{------------ Search Tool ---------------}}
            <form id="search-form" class="search-tool-hide rtl" action="{{ URL::current() }}" method="GET" class="row gy-3">
                <div class="card shadow-sm p-4 rounded-3">
                    <x-searchTool.search-tool
                        SearchByName="true"
                        SearchByPhone="true"
                        SearchByGender="true"
                        SearchByCode="true"
                        :gender="$gender"
                        widthName="col-lg-6 col-md-6 col-12"
                        widthPhone="col-lg-6 col-md-6 col-12" />
                </div>
            </form>
        
            <!-- ============ END Search Tool =============== -->
            <div class="card-body px-0 pt-0 pb-2 rtl">
                <table id="tablePrint" class="d-none d-md-table table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('subscribers/subscriber.CODE') }}</th>
                            <th>{{ __('subscribers/subscriber.NAME') }}</th>
                            <th>{{ __('subscribers/subscriber.PHONE') }}</th>
                            <th>{{ __('subscribers/subscriber.OPERATIONS') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($subscribers->count() > 0)
                        @foreach ($subscribers as $subscriber)
                        <tr>
                            <td>{{ $subscriber->code }}</td>
                            <td>
                                @if(strtolower($subscriber->Gender) === 'male')
                                <i class="fas fa-male text-primary" title="{{ __('subscribers/subscriber.MALE') }}"></i>
                                @elseif(strtolower($subscriber->Gender) === 'female')
                                <i class="fas fa-female text-danger" title="{{ __('subscribers/subscriber.FEMALE') }}"></i>
                                @endif
                                {{ $subscriber->name }}

                            </td>
                            <td>{{ $subscriber->phone }}</td>
                            <td>
                                <a href="{{route('allPlan',[$subscriber->id])}}" title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                                    <i class="fas fa-calendar-check text-primary me-2"></i>
                                </a>
                                <button type="button" style="border: none; background: none;" data-bs-toggle="modal" data-bs-target="#editSubscriberModal"
                                    data-id="{{ $subscriber->id }}"
                                    data-name="{{ $subscriber->name }}"
                                    data-phone="{{ $subscriber->phone }}"
                                    data-gender="{{$subscriber->Gender}}"
                                    title="{{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}">
                                    <i class="fas fa-edit text-success fs-5"></i>
                                </button>
                                <form action="{{ route('subscriber.delete', $subscriber->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="{{ __('subscribers/subscriber.DELETE_SUBSCRIBER') }}" style="border: none; background: none;">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6" class="text-center">{{ __('subscribers/subscriber.NO_DATA_AVAILABLE') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>



                <div class="d-md-none p-2 bg-body-secondary text-body rounded-3 shadow-sm">
                    @if($subscribers->count() > 0)
                    @foreach ($subscribers as $subscriber)
                    <div class="card mb-3 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body">
                            <p><strong>{{ __('subscribers/subscriber.CODE') }}:</strong> {{ $subscriber->code }}</p>
                            <p><strong>{{ __('subscribers/subscriber.NAME') }}:</strong> {{ $subscriber->name }}</p>
                            <p><strong>{{ __('subscribers/subscriber.PHONE') }}:</strong> {{ $subscriber->phone }}</p>
                            <p><strong>{{ __('subscribers/subscriber.GENDER') }}:</strong> {{ $subscriber->Gender }}</p>
                            <div class="d-flex justify-content-end">
                                <a href="{{route('allPlan',[$subscriber->id])}}" title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                                    <i class="fas fa-calendar-check text-primary fs-5 me-3"></i>
                                </a>
                                <button type="button" style="border: none; background: none;" data-bs-toggle="modal" data-bs-target="#editSubscriberModal"
                                    data-id="{{ $subscriber->id }}"
                                    data-name="{{ $subscriber->name }}"
                                    data-phone="{{ $subscriber->phone }}"
                                    data-gender="{{$subscriber->Gender}}"
                                    title="{{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}">
                                    <i class="fas fa-edit text-success fs-5"></i>
                                </button>
                                <form action="{{ route('subscriber.delete', $subscriber->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="{{ __('subscribers/subscriber.DELETE_SUBSCRIBER') }}" style="border: none; background: none;">
                                        <i class="fas fa-trash-alt text-danger fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="text-center">{{ __('subscribers/subscriber.NO_DATA_AVAILABLE') }}</div>
                    @endif
                </div>
            </div>

        </div>
        <div class="mt-3 text-center d-flex justify-content-center">
                {{ $subscribers->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
    </div>
</div>









<!-- ==================== Model Subscriber Create ====================================== -->
<div class="modal fade rtl" id="createSubscriberModal" tabindex="-1" aria-labelledby="createSubscriberModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSubscriberModalLabel">{{ __('subscribers/subscriber.ADD_NEW_SUBSCRIBER') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('subscriber.store', $branche) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="subscriberName" class="form-label">{{ __('subscribers/subscriber.SUBSCRIBER_NAME') }}</label>
                        <input type="text" class="form-control" id="subscriberName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="subscriberPhone" class="form-label">{{ __('subscribers/subscriber.PHONE_NUMBER') }}</label>
                        <input type="text" class="form-control" id="subscriberPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="subscriberGender" class="form-label">{{ __('subscribers/subscriber.GENDER') }}</label>
                        <select class="form-control" id="subscriberGender" name="Gender">
                            <option value="male">{{ __('subscribers/subscriber.MALE') }}</option>
                            <option value="female">{{ __('subscribers/subscriber.FEMALE') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('subscribers/subscriber.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('subscribers/subscriber.CREATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== Modal Edit Subscriber ====================================== -->
<div class="modal fade" id="editSubscriberModal" tabindex="-1" aria-labelledby="editSubscriberModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSubscriberModalLabel">{{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form data-action-template="{{ route('subscriber.update', ['subscriber_id', $branche]) }}" action="{{ route('subscriber.update', ['subscriber_id', $branche]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="subscriberName" class="form-label">{{ __('subscribers/subscriber.SUBSCRIBER_NAME') }}</label>
                        <input type="text" class="form-control" id="subscriberName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="subscriberPhone" class="form-label">{{ __('subscribers/subscriber.PHONE_NUMBER') }}</label>
                        <input type="text" class="form-control" id="subscriberPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="subscriberGender" class="form-label">{{ __('subscribers/subscriber.GENDER') }}</label>
                        <select class="form-control" id="subscriberGender" name="Gender">
                            <option value="male">{{ __('subscribers/subscriber.MALE') }}</option>
                            <option value="female">{{ __('subscribers/subscriber.FEMALE') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('subscribers/subscriber.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('subscribers/subscriber.UPDATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== Print Subscriber  ====================================== -->

@section('scripts')
<script src="{{ asset('js/subscribe/index.js') }}"></script>
<script src="{{ asset(path: 'js/subscribe/print.js') }}"></script>
<script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
@endsection
@endsection