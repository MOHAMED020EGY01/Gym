@extends('dashboard.layouts.app')

@section('content')
<form action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="container rtl">
        <div class="row">
            <div class="col-md-6">
                <label for="name" class="form-label">{{ __('tableEmployee/employee.NAME') }}</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="{{ __('tableEmployee/employee.EMPLOYEE_NAME_ENTER') }}" value="{{ old('name') }}">
                @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('tableEmployee/employee.PASSWORD') }}</label>
                    <input type="password" class="form-control" placeholder="{{ __('tableEmployee/employee.EMPLOYEE_PASSWORD_ENTER') }}" name="password">
                    @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="phone" class="form-label">{{ __('tableEmployee/employee.PHONE') }}</label>
                    <input type="phone" class="form-control" placeholder="{{ __('tableEmployee/employee.EMPLOYEE_PHONE_ENTER') }}" name="phone" value="{{ old('phone') }}">
                    @error('phone')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <label for="amount_due" class="form-label">{{ __('tableEmployee/employee.Amount_due') }}</label>
                <input type="number" class="form-control" id="amount_due" name="amount_due" placeholder="{{ __('tableEmployee/employee.Amount_due_ENTER') }}" value="{{ old('amount_due') }}">
                @error('amount_due')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="image" class="form-label">{{ __('tableEmployee/employee.IMAGE') }}</label>
                    <input type="file" class="form-control" name="image">
                    @error('image')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>


            <div class="col-md-6">
                <div class="mb-3">
                    <label for="branche_id" class="form-label">{{ __('tableEmployee/employee.BRANCH') }}</label>
                    <select name="branche_id" id="branche_id" class="form-control">
                        <option selected disabled value="">Choose Branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branche_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="type_salary" class="form-label"> <span style="font-size: 20px; color: rgb(199, 9, 10);">*</span> {{ __('tableEmployee/employee.TYPE_SALARY') }}</label>
                    <select name="type_salary" id="type_salary" class="form-control">
                        <option selected disabled value="">Choose type salary</option>
                        @foreach ($type_salaries as $type_salary)
                            <option value="{{ $type_salary }}">{{ $type_salary }}</option>
                        @endforeach
                    </select>
                    @error('type_salary')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>


        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">{{ __('tableEmployee/employee.EMPLOYEE_CREATE') }}</button>
        </div>
    </div>
</form>
@endsection