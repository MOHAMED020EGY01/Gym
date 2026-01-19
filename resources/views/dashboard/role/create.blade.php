@extends('dashboard.layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Create New Role</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('role.store') }}" method="post">
                            @csrf

                            {{-- Role Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Role Name</label>
                                <input id="name" class="form-control" type="text" name="name" placeholder="Enter role name">
                            </div>
                            <hr>
                            {{-- Abilities --}}
                            <div class="mb-3">
                                <h6 class="mb-3">Abilities</h6>
                                <div class="row">
                                    @foreach ($abilities as $key => $value)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="abilities[]"
                                                    value="{{ $key }}" id="{{ $key }}">
                                                <label class="form-check-label" for="{{ $key }}">
                                                    {{ $value }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="text-end mt-4">
                                <button class="btn btn-primary">
                                    Save Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection