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
                    <div class="card">
                        <div class="card-header">
                            {{ __('message.personal_details') }}
                        </div>
                        <div class="card-body">
                            <form action="{{ route('profile.create') }}" method="POST">
                                @csrf

                                @include('frontend.profile.personal_details')

                                <div class="form-group mt-3">
                                    <button class="btn btn-success">{{ __('message.update') }}</button>
                                </div>
                                @if (Session::has('message'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        <strong>Wow awesome !</strong> {{ Session::get('message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    @include('frontend.profile.sidebar')
                </div>
            </div>
        </div>
    </div>
@endsection
