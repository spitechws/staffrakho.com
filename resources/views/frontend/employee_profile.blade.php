@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title text-white">{{ __('message.employee_profile') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span><span class="sep m-0"> ></span> {{ __('message.employee_profile') }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6 col-12">
                            {{ showImage($model->user->photo, ['class' => 'profile-photo']) }}
                        </div>
                        <div class="col-md-6 col-12 text-end">
                            @if ($model->profile && $model->resume)
                                <a href="{{ download($model->resume) }}" class="btn btn-primary">
                                    <span class="fa fa-download"></span>{{ __('message.resume_download') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-left">
                        <tr>
                            <th width="20%">{{ __('message.name') }}</th>
                            <td width="80%">{{ $model->user->name }}</td>
                        </tr>
                        @if (isset($model->user->mobile))
                            <tr>
                                <th width="20%">{{ __('message.mobile') }}</th>
                                <td width="80%">{{ $model->user->mobile }}</td>
                            </tr>
                        @endif
                        @if (isset($model->user->email))
                            <tr>
                                <th width="20%">{{ __('message.email') }}</th>
                                <td width="80%">{{ $model->user->email }}</td>
                            </tr>
                        @endif
                        @if (isset($model->city_id))
                            <tr>
                                <th width="20%">{{ __('message.address') }}</th>
                                <td width="80%">
                                    {{ $model->address }},{{ __('message.zip') }}-{{ $model->zip }}<br />
                                    {{ $model->city->city_name }},{{ $model->city->state->state_name }}
                                </td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
