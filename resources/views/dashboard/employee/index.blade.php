@extends('dashboard.layouts.app')
@section('content')
@section('title', __('title/title.EMPLOYEE'))
@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">

@endsection
<div class="container p-4">
    <div class="row">
        <div class="col-12">
            <x-search-tool :employees="$employees" />
            <div class="card-body px-0 pt-0 pb-2">
                {{-- Desktop View --}}
                <div class="table-responsive p-2 d-none d-md-block rtl">
                    <table id="tablePrint" class="table align-items-center mb-0">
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
                                    <img src="{{ $employee->default_image }}" alt="Employee Image" width="50" height="30" class="rounded-circle">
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
                                    <a href="{{ route('employee.edit', $employee->id) }}">
                                        <i class="fas fa-edit text-primary"></i>
                                    </a>
                                    <form action="{{ route('employee.delete', $employee->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none ; border: none;">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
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
                <div class="d-md-none p-2 rtl">
                    @forelse ($employees as $employee)
                    <div class="card mb-3 shadow-sm rounded-3">
                        <div class="card-body">
                            <div>
                                @if($employee->image)
                                <img src="{{ asset($employee->image) }}" alt="Employee Image" width="50" height="30" class="rounded-circle me-3">
                                @else
                                <img src="{{ asset('images/emplyee-icon.svg') }}" alt="Employee Image" width="50" height="30" class="rounded-circle me-3">
                                @endif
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
                                <a href="{{ route('employee.edit', $employee->id) }}" class="btn btn-sm btn-outline-primary m-2">
                                    <i class="fas fa-edit text-primary"></i>
                                </a>
                                <form action="{{ route('employee.delete', $employee->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger m-2">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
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
</div>




@section('scripts')
<script src="{{ asset(path: 'js/subscribe/print.js') }}"></script>
<script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>

@endsection
@endsection