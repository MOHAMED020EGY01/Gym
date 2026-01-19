@extends('dashboard.layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <a href="{{ route('role.create') }}" class="btn btn-primary">Create</a>
            </div>
            <div class="col-12">
                <table class="table table-hover">
                    <tr>
                        <th>name</th>
                        <th>Personal Have</th>
                        <th>action</th>
                    </tr>
                    @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->name }}</td>
                            <td>
                                @foreach ($role->employees as $employee)
                                    {{ $employee->name }}
                                @endforeach
                            </td>
                            <td>
                                <a href="{{ route('role.edit', $role->id) }}" class="btn btn-primary">Edit</a>
                                <a href="{{ route('role.destroy', $role->id) }}" class="btn btn-danger">delete</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection
