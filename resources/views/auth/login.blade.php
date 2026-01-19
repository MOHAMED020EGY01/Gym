<x-auth.layout>
    <div class="container p-4 vh-100 d-flex align-items-center justify-content-center">
        <div class="bg-dark text-white p-4 card col-lg-6 col-md-7 col-sm-11 list-group-horizontal-lg">
            <div class="card-header">
                <h2>login</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="cold-md-12">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="name">name</label>
                                <input class="bg-dark text-white form-control" value="{{ old('name') }}" type="text" name="name"
                                    id="name">
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="cold-md-12 my-2">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="password">password</label>
                                <input class="bg-dark text-white form-control" type="password" name="password" id="password">
                                @error('password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <hr>
                        <div class="d-grid cold-md-12">
                            <button class="btn btn-outline-primary mt-2" type="submit">login</button>
                            <a class="btn btn-outline-success mt-2" href="{{ route('register') }}">register</a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-auth.layout>
