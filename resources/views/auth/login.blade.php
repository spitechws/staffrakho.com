@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>
    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    @if (Session::has('message'))
                        <div class="alert alert-success mb-3 alert-dismissible fade show" role="alert">
                            <strong>{{ __('message.success') }} !</strong> {{ Session::get('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-header text-center">
                            <h3 class="mt-1">{{ __('message.login') }}</h3>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="col-md-12 mb-3">
                                    <label for="email" class="col-form-label">
                                        {{ __('message.email_or_mobile') }}
                                    </label>
                                    <input id="email" type="text"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" required>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="password" class="col-form-label">{{ __('message.password') }}</label>

                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>

                                        <label class="form-check-label" for="remember">
                                            {{ __('message.remember_me') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('message.login') }}
                                    </button>
                                </div>
                                <div class="col-md-12 mb-3">
                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link" href="{{ route('password.request') }}">
                                            {{ __('message.forgot_your_password') }}
                                        </a>
                                    @endif
                                </div>

                                <div class="col-md-12 mb-3">
                                    <a href="{{ route('google_login') }}" class="g-login-btn">
                                        <img src="{{ asset('external/images/g-1.png') }}" alt="{{ config('app.name') }}">
                                        {{ __('message.google_login') }}
                                    </a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
