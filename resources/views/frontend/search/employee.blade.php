@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ __('message.find_employee') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span><span class="sep m-0"> ></span> {{ __('message.matching_profiles') }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-3 col-12 mb-md-0">
                    @include('frontend.search.employee_sidebar')
                </div>
                <div class="col-md-9 col-12  mb-md-0">
                    @if (!empty($aProfile->items()))
                        <h2 class="h3">{{ __('message.matching_profiles') }}</h2>
                        <div class="jobs-wrap">
                            @include('frontend.partials.employee-list')
                        </div>
                        @if ($aProfile->links())
                            <div class="col-md-12 text-center mt-5">
                                {{ $aProfile->links() }}
                            </div>
                        @endif
                    @else
                        <h3 class="text-left">{{ __('message.no_candidate_found') }}</h3>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
