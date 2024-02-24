@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ __('message.welcome') }}</h1>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">

            <div class="row justify-center">
                <div class="col-md-3 col-12 mb-3">
                    <div class="card text-center">
                        <div class="card-header">{{ __('message.jobs') }}</div>
                        <div class="card-body">
                            <a href="{{route('myjobs')}}">
                                <h2>{{$count->myJobs}}</h2>
                            </a>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-3 col-12 mb-3">
                    <div class="card text-center">
                        <div class="card-header">{{ __('message.applications') }}</div>
                        <div class="card-body">
                            <a href="{{route('applicant')}}">
                                <h2>{{$count->applications}}</h2>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-12 mb-3">
                    <div class="card text-center">
                        <div class="card-header">{{ __('message.my_subscriptions') }}</div>
                        <div class="card-body">
                            <a href="{{route('employer.subscriptions')}}">
                                <h2>0</h2>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
