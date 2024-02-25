@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>
    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-12">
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

                                <div class="form-group mb-3">
                                    <label for="email" class="col-form-label">
                                        {{ __('message.email_or_mobile') }}
                                    </label>
                                    <input id="email" type="text" class="form-control" name="email"
                                        value="{{ old('email') }}" required>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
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

                                <div class="form-group mb-3">
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}">
                                            {{ __('message.forgot_your_password') }}
                                        </a>
                                    @endif
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-12 mb-3">
                                        <input type="submit" class="btn btn-primary" value="{{ __('message.login') }}">
                                    </div>
                                    <div class="col-md-6 col-12 mb-3 text-end">
                                        <a href="{{ route('google_login') }}" class="g-login-btn">
                                            <img src="{{ asset('external/images/g-1.png') }}"
                                                alt="{{ config('app.name') }}">
                                            {{ __('message.google_login') }}
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-12 text-center mt-3">
                                    <div>{{__('message.dont_have_acount')}}</div>
                                    <a href="/register">{{ __('message.as_jobseeker') }}</a>
                                    &nbsp;|&nbsp;
                                    <a href="{{ route('employer.register') }}">{{ __('message.as_employers') }}</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
