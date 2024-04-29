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
                                    <div class="d-inline-block d-lg-none ml-md-0 mr-auto py-3"><a href="#" class="site-menu-toggle js-menu-toggle text-black"><span class="icon-menu h3"></span></a></div>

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

                                        <li class="has-children notification-sec px-4">
                                            <img width="24" height="24" src="{{ asset('external/images/notification.png') }}" alt="notification">
                                            <span class="notification-counter">4</span>
                                            <ul class="notification-dropdown dropdown">
                                                <div class="notification-heading">
                                                    You have 4 new notifications <button>View All</button>
                                                </div>
                                                <hr />
                                                <div class="notification-content">
                                                    <div class="notification-main d-flex justify-content-center align-items-center">
                                                        <div class="notification-logo pe-4">
                                                        <img width="28" height="28" src="{{ asset('external/images/warning.png') }}" alt="warning-img">
                                                        </div>
                                                        <div class="notification-matter">
                                                            <h4>Lorem Ipsum</h4>
                                                            <div class="notification-recieved">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tempore, numquam?</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr/>
                                                <div class="notification-content">
                                                    <div class="notification-main d-flex justify-content-center align-items-center">
                                                        <div class="notification-logo pe-4">
                                                        <img width="28" height="28" src="{{ asset('external/images/danger.png') }}" alt="danger-img">
                                                        </div>
                                                        <div class="notification-matter">
                                                            <h4>Lorem Ipsum</h4>
                                                            <div class="notification-recieved">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tempore, numquam?</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr/>
                                                <div class="notification-content">
                                                    <div class="notification-main d-flex justify-content-center align-items-center">
                                                        <div class="notification-logo pe-4">
                                                        <img width="28" height="28" src="{{ asset('external/images/check.png') }}" alt="check-img">
                                                        </div>
                                                        <div class="notification-matter">
                                                            <h4>Lorem Ipsum</h4>
                                                            <div class="notification-recieved">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tempore, numquam?</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr/>
                                                <div class="notification-content">
                                                    <div class="notification-main d-flex justify-content-center align-items-center">
                                                        <div class="notification-logo pe-4">
                                                        <img width="28" height="28" src="{{ asset('external/images/warning.png') }}" alt="warning-img">
                                                        </div>
                                                        <div class="notification-matter">
                                                            <h4>Lorem Ipsum</h4>
                                                            <div class="notification-recieved">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tempore, numquam?</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr/>

                                                <div class="text-center">Show All Notifications</div>
                                            </ul>
                                        </li>

                                        <li class="has-children message-sec px-4">
                                            <img width="28" height="28" src="{{ asset('external/images/message.png') }}" alt="message">
                                            <span class="message-counter">2</span>
                                        </li>

                                        <li class="user-sec px-1">
                                            <img width="28" height="28" src="{{ asset('external/images/user.png') }}" alt="user-img">
                                        </li>

                                        @if (isEmployer() || isJobSeeker())
                                        <li class="has-children">

                                            <a href="#">
                                                {{ Auth::user()->name }}
                                            </a>

                                            <ul class="dropdown arrow-top">

                                                <li>
                                                    @if (isEmployer())
                                                    <a href="{{ route('employer.dashboard') }}">
                                                        {{ __('message.dashboard') }}
                                                    </a>
                                                    @else
                                                    <a href="{{ route('seeker.dashboard') }}">
                                                        {{ __('message.dashboard') }}
                                                    </a>
                                                    @endif
                                                </li>
                                                @if (isEmployer())
                                                <li><a href="{{ route('job.manage',[0]) }}">
                                                        {{ __('message.post_job') }}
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
                                                <li><a class="text-danger" onclick="return confirm('Are you sure want to delete your account? Once account deleted can\'t be restored.')" href="{{ route('user.delete_my_account') }}">
                                                        {{ __('message.delete_my_account') }}
                                                    </a></li>
                                                <li>
                                                    <a class="text-danger" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                            document.getElementById('logout-form').submit();">
                                                        {{ __('message.logout') }}
                                                    </a>
                                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                        @csrf
                                                    </form>
                                                </li>

                                            </ul>
                                        </li>
                                        @endif



                                        <li class="has-children lang px-4">
                                            <img width="38" height="38" src="{{ asset('external/images/lang.png') }}" alt="language switch">
                                            <ul class="dropdown arrow-top">
                                                <li><a href="{{ url('/switch-lang/hi') }}"> <img width="25" height="25" src="{{ asset('external/images/india.png') }}" alt="india" /> &nbsp; हिंदी</a></li>
                                                <li><a href="{{ url('/switch-lang/en') }}"> <img width="25" height="25" src="{{ asset('external/images/usa.png') }}" alt="english"> &nbsp;English</a></li>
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
