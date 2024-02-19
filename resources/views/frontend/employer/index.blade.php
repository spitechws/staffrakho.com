@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="color: #fff;
    font-size: 2.5rem;">{{ __('message.all_jobs') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span class="sep"> > </span> <span> {{__('message.dashboard')}}</span>
            </p>
        </div>
    </div>


    <div class="site-section bg-light">
        <div class="container">

        </div>
    </div>
@endsection
