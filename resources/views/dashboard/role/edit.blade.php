@extends('dashboard.layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Edit Role</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('role.update', $role->id) }}" method="post">
                            @csrf
                            @method('PATCH')

                            {{-- Role Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Role Name</label>
                                <input id="name" class="form-control" type="text" name="name"
                                    value="{{ $role->name }}">
                            </div>
                            {{-- Abilities --}}
                            <div class="mb-3">
                                <h6 class="mb-3">Abilities</h6>

                                <div class="row">
                                    @foreach ($abilities as $key => $value)
                                        <div class="col-md-6 col-lg-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="abilities[]"
                                                    value="{{ $key }}" id="{{ $key }}"
                                                    {{ in_array($key, $role->abilities ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="{{ $key }}">
                                                    {{ $value }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="d-flex justify-content-end mt-4 gap-2">
                                <a href="{{ route('role.index') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                                <button class="btn btn-warning">
                                    Update Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
