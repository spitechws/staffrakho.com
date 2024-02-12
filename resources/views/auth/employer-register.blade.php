@extends('layouts.main')

@section('content')
    <div style="height: 120px;"></div>


    <div class="site-section bg-light">

        <div class="container">
            <div class="row justify-content-center">

                @if (Session::has('message'))
                    <div class="alert alert-success mb-3 alert-dismissible fade show" role="alert">
                        <strong>{{ __('message.success') }} !</strong> {{ Session::get('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header text-center">
                            <h3 class="mt-1">{{ __('message.employer_register') }}</h3>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('employer.register') }}">
                                @csrf

                                <input type="hidden" id="user_type" name="user_type" value="employer">

                                <div class="row mb-3">
                                    <label for="cname" class="col-md-4 col-form-label text-md-end">
                                        {{ __('message.company_name') }}
                                    </label>

                                    <div class="col-md-6">

                                        <input id="cname" type="text"
                                            class="form-control @error('cname') is-invalid @enderror" name="cname"
                                            value="{{ old('cname') }}" autocomplete="cname" autofocus>

                                        @error('cname')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="email" class="col-md-4 col-form-label text-md-end">
                                        {{ __('message.email_or_mobile') }}
                                    </label>

                                    <div class="col-md-6">
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                            value="{{ old('email') }}" autocomplete="email">

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="password"
                                        class="col-md-4 col-form-label text-md-end">{{ __('message.password') }}</label>

                                    <div class="col-md-6">
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror" name="password"
                                            autocomplete="new-password">

                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="password-confirm"
                                        class="col-md-4 col-form-label text-md-end">{{ __('message.confirm_password') }}</label>

                                    <div class="col-md-6">
                                        <input id="password-confirm" type="password" class="form-control"
                                            name="password_confirmation" autocomplete="new-password">
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="col-md-6 offset-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('message.register_as_employer') }}
                                        </button>
                                    </div>
                                </div>

                                <div class="row mb-0 mt-4">
                                    <div class="col-md-8 offset-md-4">
                                        <a href="{{ route('google_login') }}" class="g-login-btn">
                                            <img src="{{ asset('external/images/g-1.png') }}"
                                                alt="{{ config('app.name') }}">
                                            {{ __('message.google_login') }}
                                        </a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
