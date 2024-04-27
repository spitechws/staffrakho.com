@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="color: #fff;font-size: 2.5rem;">{{ __('message.company_details') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a> <span class="sep"> > <a
                        href="{{ route('search') }}">{{ __('message.company') }}</a>
                </span> <span><span class="sep m-0"> ></span> {{ SPS\Form::value('cname', $model) }}</span></p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h5>Profile Completed: {{ Auth::user()->profile_completion_percent }} %</h5>
                </div>
                <div class="col-md-12">
                    @include('frontend.employer.company.details')
                    @include('frontend.employer.company.photos')
                </div>
            </div>
        </div>
    </div>
@endsection
