@extends('layouts.main')

@section('content')
    <div style="height:95px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }})">
        <div class="container text-center">
            <h1 class="mb-0" style="    color: #fff;
      font-size: 2.5rem;">Profile</strong></h1>
            <p class="mb-0 unit-6">
                <a href="/">{{ __('message.home') }}</a> <span class="sep"> >
                    <a href="{{ route('alljobs') }}">{{ __('message.jobs') }}</a>
                </span> <span><span class="sep m-0"> ></span>{{ formValue($model, 'name') }}</span>
            </p>
        </div>
    </div>
    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    @include('frontend.profile.personal-details.index')
                    @include('frontend.profile.work-experience.index')
                    @include('frontend.profile.family.index')
                    @include('frontend.profile.account.index')
                </div>
                <div class="col-md-4">
                    @include('frontend.profile.sidebar')
                </div>
            </div>
        </div>
    </div>
@endsection
