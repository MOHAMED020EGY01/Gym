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
                <a class="btn btn-primary" href="{{ route('subscriber.trashed') }}">trashed</a>
                {{------------ Toolbar ---------------}}
                <x-searchTool.toolbar filter="true" print="true" add="true" id="btnAddSubscriber"
                    title="{{ __('subscribers/subscriber.ADD_SUBSCRIBER') }}" data-branche="{{ $branche->id }}" />
                {{------------ Search Tool ---------------}}
                <form id="search-form" @class(['search-tool-hide', 'rtl']) action="{{ URL::current() }}" method="GET"
                    @class(['row', 'gy-3'])>
                    <div @class(['card', 'shadow-sm', 'p-4', 'rounded-3'])>
                        <x-searchTool.search-tool SearchByName="true" SearchByPhone="true" SearchByGender="true"
                            SearchByCode="true" :gender="$gender" widthName="col-lg-6 col-md-6 col-12"
                            widthPhone="col-lg-6 col-md-6 col-12" />
                    </div>
                </form>

                <!-- ============ END Search Tool =============== -->
                <div @class(['card-body', 'px-0', 'pt-0', 'pb-2', 'rtl'])>

                    {{-- Desktop View --}}
                    @include('dashboard.subscriber.view.table')

                    {{-- Mobile View --}}
                    @include('dashboard.subscriber.view.mobile')

                </div>
            </div>
            <div @class(['mt-3', 'text-center', 'd-flex', 'justify-content-center'])>
                {{ $subscribers->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>


    <x-spinner />

    <div id="modal-container"></div>

    @section('scripts')
        <script src="{{ asset("js/Subscriber/loadModel.js") }}"></script>
        <script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
    @endsection
@endsection