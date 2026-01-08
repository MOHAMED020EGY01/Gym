@extends('dashboard.layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                @if (session('status') == 'two-factor-authentication-enabled')
                    <div class="mb-4 font-medium text-sm">
                        Please finish configuring two factor authentication below.
                    </div>
                @endif
                @if (Auth::user()->two_factor_secret && !Auth::user()->two_factor_confirmed_at)
                    {{-- مرحلة التأكيد --}}
                    <div class="py-4 bg-light text-center">
                        {!! Auth::user()->twoFactorQrCodeSvg() !!}
                    </div>

                    <form method="POST" action="{{ route('two-factor.confirm') }}">
                        @csrf
                        <input type="text" name="code" placeholder="Authenticator code" class="form-control my-3"
                            required>
                        <button class="btn btn-success">
                            Confirm Two-Factor Authentication
                        </button>
                    </form>
                @elseif (Auth::user()->two_factor_confirmed_at)
                    {{-- مفعل بالكامل --}}
                    <ul>
                        <h4>Recovery Codes</h4>
                        @foreach (Auth::user()->recoveryCodes() as $code)
                            <li>{{ $code }}</li>
                        @endforeach
                    </ul>

                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            Disable Two-Factor Authentication
                        </button>
                    </form>
                @else
                    {{-- غير مفعل --}}
                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        <button class="btn btn-primary">
                            Enable Two-Factor Authentication
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
