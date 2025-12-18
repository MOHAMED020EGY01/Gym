@extends('dashboard.layouts.app')
@section('content')
@section('title', __('title/title.EMPLOYEE'). " " . "($TotalEmployee)")

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
@endsection
<div class="container-fluid">
    <div class="row" style="justify-content: space-between;">
        <div class="col-12">
            <a class="btn btn-primary" href="{{ route('employee.trashed') }}">trashed</a>
            {{------------ Toolbar ---------------}}
            <x-searchTool.toolbar
                filter="true"
                print="true"
                add="true"
                id="btnAddEmployee" 
                title="{{ __('tableEmployee/employee.ADD_EMPLOYEE') }}"/>
            {{------------ Search Tool ---------------}}
            <form id="search-form" class="search-tool-hide rtl" action="{{ URL::current() }}" method="GET" class="row gy-3">
                <div class="card shadow-sm p-4 rounded-3">
                    <x-searchTool.search-tool
                        SearchByBranch="true"
                        SearchByName="true"
                        SearchByPhone="true"
                        :branches="$branches"
                        widthBranch="col-lg-6 col-md-6 col-12"
                        widthName="col-lg-6 col-md-6 col-12"
                        widthPhone="col-lg-6 col-md-6 col-12" />
                </div>
            </form>
            {{------------ Body Data View Desktop & Mobile ---------------}}
            <div class="card card-body px-0 pt-0 pb-2 shadow-sm rounded-3 p-2">
                {{-- Pagination Mobile View --}}
                <div class="mt-3 d-block d-lg-none">
                    {{ $employees->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
                {{-- Desktop View --}}
                @include('dashboard.employee.view.table')
                {{------------ Card View ---------------}}
                {{-- Mobile View --}}
                @include('dashboard.employee.view.mobile')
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
<script src="{{ asset(path: 'js/Employee/loadModel.js') }}"></script>
<script>
    const spliceTd = document.querySelectorAll('td');
    spliceTd.forEach(td => {
        if (td.textContent.trim().length > 12) {
            td.textContent = td.textContent.trim().substring(0, 12) + '...';
        }
    });
</script>
@endsection
@endsection