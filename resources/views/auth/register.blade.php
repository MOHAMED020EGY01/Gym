<x-auth.layout>
    <div class="container p-4 vh-100 d-flex align-items-center justify-content-center">
        <div class="bg-dark text-white p-4 card col-lg-6 col-md-7 col-sm-11 list-group-horizontal-lg">
            <div class="card-header">
                <h2>register</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="cold-md-12">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="name">name</label>
                                <input class="bg-dark text-white form-control" value="{{ old('name') }}"
                                    type="text" name="name" id="name">
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="cold-md-12">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="phone">phone</label>
                                <input class="bg-dark text-white form-control" value="{{ old('phone') }}"
                                    type="text" name="phone" id="phone">
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="cold-md-12">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="type_salary">type_salary</label>
                                <select class="bg-dark text-white form-control" value="{{ old('type_salary') }}"
                                    name="type_salary" id="type_salary">
                                    <option value="daily">daily</option>
                                    <option value="weekly">weekly</option>
                                    <option value="monthly">monthly</option>
                                </select>
                                @error('type_salary')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="cold-md-12 my-2">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="amount_due">amount_due</label>
                                <input class="bg-dark text-white form-control" type="text" name="amount_due"
                                    id="amount_due">
                                @error('amount_due')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="cold-md-12 my-2">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="password">password</label>
                                <input class="bg-dark text-white form-control" type="text" name="password"
                                    id="password">
                                @error('password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="cold-md-12 my-2">
                            <div class="form-group d-flex flex-column">
                                <label class="form-label" for="password_confirmation">password_confirmation</label>
                                <input class="bg-dark text-white form-control" type="text" name="password_confirmation"
                                    id="password_confirmation">
                                @error('password_confirmation')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <hr>
                        <div class="d-grid cold-md-12">
                            <button class="btn btn-outline-primary mt-2" type="submit">register</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-auth.layout>
