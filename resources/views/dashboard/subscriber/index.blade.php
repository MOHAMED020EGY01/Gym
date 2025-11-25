@extends('dashboard.layouts.app')

@section('content')
@section('title', __('title/title.SUBSCRIBERS') . ' - ' . $branche->name)
{{-- Styles --}}
@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
@endsection
<x-alert />
<div @class(['container-fuild'])>
    <div @class(['row'])>
        <div @class(['col-12'])>
            {{------------ Toolbar ---------------}}
            <x-searchTool.toolbar
            filter="true"
            print="true" 
            add="true"
            id="btnAddSubscriber"
            title="{{ __('subscribers/subscriber.ADD_SUBSCRIBER') }}"
            data-branche="{{ $branche->id }}"
            />
            {{------------ Search Tool ---------------}}
            <form id="search-form" @class(['search-tool-hide', 'rtl']) action="{{ URL::current() }}" method="GET" @class(['row', 'gy-3'])>
                <div @class(['card', 'shadow-sm', 'p-4', 'rounded-3'])>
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
            <div @class(['card-body', 'px-0', 'pt-0', 'pb-2', 'rtl'])>
                <table id="tablePrint" @class(['d-none', 'd-md-table', 'table', 'align-items-center', 'mb-0'])>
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
                                <i @class(['fas', 'fa-male', 'text-primary']) title="{{ __('subscribers/subscriber.MALE') }}"></i>
                                @elseif(strtolower($subscriber->Gender) === 'female')
                                <i @class(['fas', 'fa-female', 'text-danger']) title="{{ __('subscribers/subscriber.FEMALE') }}"></i>
                                @endif
                                {{ $subscriber->name }}

                            </td>
                            <td>{{ $subscriber->phone }}</td>
                            <td>
                                <a href="{{route('allPlan',[$subscriber->id])}}" title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                                    <i @class(['fas', 'fa-calendar-check', 'text-primary', 'me-2'])></i>
                                </a>
                                    <button @class(['edit-form-Subscriber']) type="button" modal="true"
                                        data-id="{{ $subscriber->id }}"
                                        style="outline: none; background: transparent; border: none;">
                                        <i @class(['fas', 'fa-edit', 'text-primary'])></i>
                                    </button>

                                    <button @class(['delete-form-Subscriber']) type="button" modal="true"
                                        data-id="{{ $subscriber->id }}" style="outline: none; background: transparent; border: none;">
                                        <i @class(['fas', 'fa-trash-alt', 'text-danger'])></i>
                                    </button>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6" @class(['text-center','py-4','text-muted'])>
                                <i class="fa-solid fa-info-circle me-1"></i> {{ __('subscribers/subscriber.NO_DATA_AVAILABLE') }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>



                <div @class(['d-md-none', 'p-2', 'bg-body-secondary', 'text-body', 'rounded-3', 'shadow-sm'])>
                    @if($subscribers->count() > 0)
                    @foreach ($subscribers as $subscriber)
                    <div @class(['card', 'mb-3', 'shadow-sm']) style="border-radius: 15px;">
                        <div @class(['card-body'])>
                            <p><strong>{{ __('subscribers/subscriber.CODE') }}:</strong> {{ $subscriber->code }}</p>
                            <p><strong>{{ __('subscribers/subscriber.NAME') }}:</strong> {{ $subscriber->name }}</p>
                            <p><strong>{{ __('subscribers/subscriber.PHONE') }}:</strong> {{ $subscriber->phone }}</p>
                            <p><strong>{{ __('subscribers/subscriber.GENDER') }}:</strong> {{ $subscriber->Gender }}</p>
                            <div @class(['d-flex', 'justify-content-end'])>
                                <a href="{{route('allPlan',[$subscriber->id])}}" title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                                    <i @class(['fas', 'fa-calendar-check', 'text-primary', 'fs-5', 'me-3'])></i>
                                </a>
                                <button @class(['edit-form-Subscriber']) type="button" modal="true"
                                    data-id="{{ $subscriber->id }}"
                                    style="outline: none; background: transparent; border: none;">
                                    <i @class(['fas', 'fa-edit', 'text-primary'])></i>
                                </button>

                                <button @class(['delete-form-Subscriber']) type="button" modal="true"
                                    data-id="{{ $subscriber->id }}" style="outline: none; background: transparent; border: none;">
                                    <i @class(['fas', 'fa-trash-alt', 'text-danger', 'fs-5'])></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div @class(['text-center'])>{{ __('subscribers/subscriber.NO_DATA_AVAILABLE') }}</div>
                    @endif
                </div>
            </div>

        </div>
        <div @class(['mt-3', 'text-center', 'd-flex', 'justify-content-center'])>
                {{ $subscribers->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
    </div>
</div>


<x-spinner/>

<div id="modal-container"></div>

@section('scripts')
<script src="{{ asset("js/Subscriber/loadModel.js") }}"></script>
<script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
@endsection
@endsection