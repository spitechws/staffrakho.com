@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ __('message.notifications') }}</h1>
            <p class="mb-0 unit-6">
                <a href="{{ route('home') }}">{{ __('message.home') }}</a>
                <span class="sep m-0"> ></span> {{ __('message.all_notifications') }}</span>

            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-5 mb-md-0">
                    @if (!empty($notifications['messages']))
                        <h2 class="h3">{{ __('message.notifications') }}</h2>
                        @foreach ($notifications['messages'] as $row)
                            <div class="card mb-2">
                                <div class="card-header">{{ $row->summary }}</div>
                                <div class="card-body">
                                    <div class="text-right notification-date">Date : {{date('d/m/Y h:i A',strtotime($row->created_at))}}</div>
                                    {{ $row->message }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <h3 class="mb-5 h3">{{ __('message.no_record_found') }}</h3>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
