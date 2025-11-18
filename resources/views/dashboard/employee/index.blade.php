@extends('dashboard.layouts.app')
@section('content')
@section('title', __('title/title.EMPLOYEE'))

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
@endsection
<div class="container-fluid">
    <div class="row" style="justify-content: space-between;">
        <div class="col-12">
            {{------------ Toolbar ---------------}}
            <x-searchTool.toolbar
                Total="{{ $TotalEmployee }}"
                TotalPage="{{$employees->count()}}"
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
                <div class="table-responsive p-2 d-none d-lg-block rtl">
                    <table id="tablePrint" class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('tableEmployee/employee.IMAGE') }}</th>
                                <th>{{ __('tableEmployee/employee.NAME') }}</th>
                                <th>{{ __('tableEmployee/employee.PHONE') }}</th>
                                <th>{{ __('tableEmployee/employee.STATUS') }}</th>
                                <th>{{ __('tableEmployee/employee.TYPE_SALARY') }}</th>
                                <th>{{ __('tableEmployee/employee.BRANCHES') }}</th>
                                <th>{{ __('tableEmployee/employee.Amount_due') }}</th>
                                <th>{{ __('tableEmployee/employee.OPERATIONS') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                            <tr>
                                <td>
                                    <img src="{{ $employee->default_image }}" alt="Employee Image" width="50" height="50" class="rounded-circle object-fit-cover">
                                </td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->phone }}</td>
                                <td>
                                    @if($employee->status)
                                    <span class="badge bg-success">{{ __('tableEmployee/employee.ACTIVE') }}</span>
                                    @else
                                    <span class="badge bg-danger">{{ __('tableEmployee/employee.INACTIVE') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $employee->type_salary }}
                                </td>
                                <td>
                                    {{ $employee->branche->name }}
                                </td>
                                <td>
                                    {{ $employee->amount_due }}
                                </td>
                                <td>
                                    <button class="edit-form-Employee" type="button" modal="true"
                                        data-id="{{ $employee->id }}"
                                        style="outline: none; background: transparent; border: none;">
                                        <i class="fas fa-edit text-primary"></i>
                                    </button>

                                    <button class="delete-form-Employee" type="button" modal="true"
                                        data-id="{{ $employee->id }}" style="outline: none; background: transparent; border: none;">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ __('tableEmployee/employee.NO_DATA_AVAILABLE') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{------------ Card View ---------------}}
                {{-- Mobile View --}}
                <div class="d-lg-none p-2 rtl">
                    @forelse ($employees as $employee)
                    <div class="card mb-3 shadow-sm rounded-3">
                        <div class="card-body">
                            <div>
                                <img src="{{ $employee->default_image }}" alt="Employee Image" width="50" height="50" class="rounded-circle object-fit-cover">
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div>
                                    <h6 class="mb-0"><strong>{{ __('tableEmployee/employee.NAME') }} :</strong> {{ $employee->name }}</h6>
                                    <small><strong>{{ __('tableEmployee/employee.PHONE') }} :</strong> {{ $employee->phone }}</small>
                                </div>
                            </div>
                            <p><strong>{{ __('tableEmployee/employee.STATUS') }}:</strong>
                                @if($employee->status)
                                <span class="badge bg-success">{{ __('tableEmployee/employee.ACTIVE') }}</span>
                                @else
                                <span class="badge bg-danger">{{ __('tableEmployee/employee.INACTIVE') }}</span>
                                @endif
                            </p>
                            <p><strong>{{ __('tableEmployee/employee.TYPE_SALARY') }}:</strong> {{ $employee->type_salary }}</p>
                            <p><strong>{{ __('tableEmployee/employee.BRANCHES') }}:</strong> {{ $employee->branche->name }}</p>
                            <p><strong>{{ __('tableEmployee/employee.Amount_due') }}:</strong> {{ $employee->amount_due }}</p>
                            <div class="d-flex justify-content-end">
                                <button class="edit-form-Employee" type="button" modal="true"
                                    data-id="{{ $employee->id }}"
                                    style="outline: none; background: transparent; border: none;">
                                    <i class="fas fa-edit text-primary"></i>
                                </button>

                                <button class="delete-form-Employee" type="button" modal="true"
                                    data-id="{{ $employee->id }}" style="outline: none; background: transparent; border: none;">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center">{{ __('tableEmployee/employee.NO_DATA_AVAILABLE') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    {{-- Pagination Desktop View & Mobile View --}}
    <div class="mt-3">
        {{ $employees->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>


<!-- Full Page Spinner Overlay -->
 <x-spinner/>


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