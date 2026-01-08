<x-auth.layout>
    <div class="container p-4 vh-100 d-flex align-items-center justify-content-center">
        <div class="bg-dark text-white p-4 card col-lg-6 col-md-7 col-sm-11 list-group-horizontal-lg">
            <div class="card-header">
                <h2>two factor challenge</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('two-factor.login') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="cold-md-12 my-2">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="code">code</label>
                                <input class="bg-dark text-white form-control" type="password" name="code" id="code">
                                @error('code')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="cold-md-12 my-2">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="recovery_code">recovery_code</label>
                                <input class="bg-dark text-white form-control" type="password" name="recovery_code" id="recovery_code">
                                @error('recovery_code')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <hr>
                        <div class="d-grid cold-md-12">
                            <button class="btn btn-outline-primary mt-2" type="submit">verify</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-auth.layout>
