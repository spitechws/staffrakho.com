@extends('layouts.main')

@section('content')
    <div style="height: 95px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }})">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ $model->title }}</strong></h1>
            <p class="mb-0 unit-6">
                <a href="/">{{ __('message.home') }}</a>
                <span class="sep"> > <span class="sep m-0">></span>{{ __('message.post') }}
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                <h2>{{ $model->title }}</h2>
            </div>
            <div class="row">
                {!! $model->description !!}
            </div>
        </div>
    </div>
@endsection
