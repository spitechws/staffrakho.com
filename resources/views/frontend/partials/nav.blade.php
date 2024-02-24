<div class="site-wrap">

    <div class="site-mobile-menu">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close mt-3">
                <span class="icon-close2 js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div> <!-- .site-mobile-menu -->


    <div class="site-navbar-wrap js-site-navbar bg-white">

        <div class="container">
            <div class="site-navbar bg-light">
                <div class="py-1">
                    <div class="row align-items-center">
                        <div class="col-2">
                            <h2 class="mb-0 site-logo">
                                @if (Auth::check())
                                    <a href="{{ route('home') }}">StaffRakho</a>
                                @else
                                    <a href="/">StaffRakho</a>
                                @endif
                            </h2>
                        </div>
                        <div class="col-10">
                            <nav class="site-navigation text-right" role="navigation">
                                <div class="container pr-0">
                                    <div class="d-inline-block d-lg-none ml-md-0 mr-auto py-3"><a href="#"
                                            class="site-menu-toggle js-menu-toggle text-black"><span
                                                class="icon-menu h3"></span></a></div>

                                    <ul class="site-menu js-clone-nav d-none d-lg-block">
                                        <li class="{{ request()->routeIs('find') ? 'active' : '' }}">
                                            @if (isEmployer())
                                                <a href="{{ route('home') }}">
                                                    {{ __('message.find_perfect_employee') }}
                                                </a>
                                            @elseif (isJobSeeker())
                                                <a href="{{ route('home') }}">{{ __('message.find_perfect_job') }}</a>
                                            @endif
                                        </li>
                                        @if (isJobSeeker())
                                            <li class="{{ request()->routeIs('company') ? 'active' : '' }}">
                                                <a href="{{ route('company') }}">{{ __('message.company') }}</a>
                                            </li>
                                        @endif
                                        @if (!Auth::check())
                                            <li class="{{ request()->routeIs('/register') ? 'active' : '' }}"><a
                                                    href="/register">{{ __('message.for_jobseeker') }}</a></li>
                                            <li class="{{ request()->routeIs('employer.register') ? 'active' : '' }}">
                                                <a
                                                    href="{{ route('employer.register') }}">{{ __('message.for_employers') }}</a>
                                            </li>
                                        @else
                                            @if (isEmployer() || isJobSeeker())
                                                <li class="has-children">
                                                    @if (isEmployer())
                                                        <a href="{{ route('employer.dashboard') }}">
                                                            {{ __('message.dashboard') }}
                                                        </a>
                                                    @else
                                                        <a href="{{ route('seeker.dashboard') }}">
                                                            {{ __('message.dashboard') }}
                                                        </a>
                                                    @endif
                                                    <ul class="dropdown arrow-top">

                                                        @if (isEmployer())
                                                            <li><a href="{{ route('job.manage', 0) }}">
                                                                    {{ __('message.create_new_job') }}
                                                                </a>
                                                            </li>
                                                            <li><a href="{{ route('myjobs') }}">
                                                                    {{ __('message.my_jobs') }}
                                                                </a>
                                                            </li>
                                                            <li><a href="{{ route('employer.profile') }}">
                                                                    {{ __('message.profile') }}
                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a href="{{ route('applicant') }}">
                                                                    {{ __('message.applicants') }}
                                                                </a>
                                                            </li>
                                                            <li><a href="{{ route('employer.subscriptions') }}">
                                                                    {{ __('message.my_subscriptions') }}
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if (isJobSeeker())
                                                            <li><a href="{{ route('user.profile') }}">
                                                                    {{ __('message.profile') }}
                                                                </a></li>
                                                            <li><a href="{{ route('user.saved_jobs') }}">
                                                                    {{ __('message.saved_jobs') }}
                                                                </a></li>
                                                        @endif





                                                    </ul>
                                                </li>
                                            @endif
                                        @endif
                                        @if (!Auth::check())
                                            <li>
                                                <a href="{{ config('app.url') }}login">
                                                    <span class="bg-primary text-white py-3 px-3 rounded">
                                                        <span class="icon-sign-in mr-3"></span>
                                                        {{ __('message.login') }}
                                                    </span>
                                                </a>
                                            </li>
                                        @else
                                            <li>
                                                <a class="bg-primary text-white py-3 px-3 rounded"
                                                    href="{{ route('logout') }}"
                                                    onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                                                    <span class="icon-sign-out mr-3"></span>{{ __('message.logout') }}
                                                </a>
                                            </li>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                        @endif

                                        <li class="has-children lang px-4">
                                            <img width="38" height="38"
                                                src="{{ asset('external/images/lang.png') }}" alt="language switch">
                                            <ul class="dropdown arrow-top">
                                                <li><a href="{{ url('/switch-lang/hi') }}"> <img width="25"
                                                            height="25"
                                                            src="{{ asset('external/images/india.png') }}"
                                                            alt="india" /> &nbsp; हिंदी</a></li>
                                                <li><a href="{{ url('/switch-lang/en') }}"> <img width="25"
                                                            height="25" src="{{ asset('external/images/usa.png') }}"
                                                            alt="english"> &nbsp;English</a></li>
                                            </ul>
                                        </li>


                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <div style="height: 100px;"></div> --}}


    <!-- Login Modal -->
    <div class="modal fade" id="login-modal" tabindex="-1" role="dialog" aria-labelledby="login-modal"
        aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content pb-4">
                <div class="modal-header mt-2 mb-2">
                    <h5 class="modal-title" id="login-modal">{{ __('User/Employee/Admin') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card">

                        <div class="card-body">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="row mb-3">
                                    <label for="email"
                                        class="col-md-12 col-form-label text-md-start">{{ __('message.email_or_mobile') }}</label>

                                    <div class="col-md-12">
                                        <input id="email" type="email" class="form-control" name="email"
                                            value="{{ old('email') }}" required autocomplete="email" autofocus>

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="password"
                                        class="col-md-12 col-form-label text-md-start">{{ __('message.password') }}</label>

                                    <div class="col-md-12">
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="current-password">

                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-12 ">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember"
                                                id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="remember">
                                                {{ __('message.remember_me') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="col-md-12 ">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('message.login') }}
                                        </button>

                                        @if (Route::has('password.request'))
                                            <a class="btn btn-link" href="{{ route('password.request') }}">
                                                {{ __('message.forgot_your_password?') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> --}}
            </div>
        </div>
    </div>
    <!-- Modal -->
