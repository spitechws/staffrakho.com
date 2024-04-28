@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ __('message.all_jobs') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span class="sep"> > <a href="{{ route('search') }}">{{ __('message.jobs') }}</a>
                </span> <span><span class="sep m-0"> ></span> {{ __('message.jobs') }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-12 mb-5 mb-md-0">
                    @include('frontend.search.job_sidebar')
                </div>
                <div class="col-md-9 col-12 mb-5 mb-md-0">
                    @if (!empty($jobs->items()))
                        <h2 class="h3">{{ __('message.matched_jobs') }}</h2>
                        @include('frontend.partials.job_list')
                        @if ($jobs->links())
                            <div class="col-md-12 text-center mt-5">
                                {{ $jobs->links() }}
                            </div>
                        @endif
                    @else
                        <h3 class="mb-5 h3">{{ __('message.no_matching_jobs_found_try_again') }}</h3>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
