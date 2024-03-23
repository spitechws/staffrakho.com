@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="page-title">{{ __('message.find_employee') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span><span class="sep m-0"> ></span> {{ __('message.matching_profiles') }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            @include('frontend.partials.employee_filter')
            <div class="row">
                <div class="col-md-12 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="mb-5 h3">{{ __('message.matching_profiles') }}</h2>
                    @if (!empty($aProfile))
                        <div class="jobs-wrap">
                            @foreach ($aProfile as $row)
                                
                            @endforeach
                        </div>
                        @if ($aProfile->links())
                            <div class="col-md-12 text-center mt-5">
                                {{ $aProfile->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
