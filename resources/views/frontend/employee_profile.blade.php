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
                        <div class="col-md-2 col-12">
                            {{ showImage($model->avatar, ['class' => 'profile-photo']) }}
                        </div>
                        <div class="col-md-9 col-12 text-end">
                            <h4>{{ $model->user->name }}</h4>
                            <p> Mobile : {{ $model->user->mobile }}, Email : {{ $model->user->email }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-left">
                        <tr>
                            <th width="30%">{{ __('message.resume') }}</th>
                            <td width="*"><a href="{{ download($model->resume) }}">{{ __('message.download') }}</a>
                            </td>
                        </tr>
                        <tr>
                            <th width="30%">{{ __('message.about') }}</th>
                            <td width="*">{{ $model->bio }}</td>
                        </tr>
                        <tr>
                            <th width="30%">{{ __('message.gender') }}</th>
                            <td width="*">
                                {{ ucwords($model->gender) }}
                            </td>
                        </tr>
                        <tr>
                            <th width="30%">{{ __('message.dob') }}</th>
                            <td width="*">{{ date('d/M/Y',strtotime($model->dob)) }}</td>
                        </tr>
                        <tr>
                            <th width="30%">{{ __('message.address') }}</th>
                            <td width="*">
                                {{ address($model, true) }}
                            </td>
                        </tr>
                      
                        <tr>
                            <th width="30%">{{ __('message.skills') }}</th>
                            <td width="*">{{ $model->skills }}</td>
                        </tr>
            
                        <tr>
                            <th width="30%">{{ __('message.transport_facility') }}</th>
                            <td width="*">
                                {{ $model->transport_facility ? TRANSPORT_FACILITY[$model->transport_facility] : '' }}
                            </td>
                        </tr>
                        <tr>
                            <th width="30%">{{ __('message.physically_fit') }}</th>
                            <td width="*">{{ $model->physically_fit ? PHYSICALLY_FIT[$model->physically_fit] : '' }}</td>
                        </tr>
                        <tr>
                            <th width="30%">{{ __('message.profile_type') }}</th>
                            <td width="*">{{ PROFILE_TYPE[$model->profile_type] }}</td>
                        </tr>            
                        <tr>
                            <th width="30%">{{ __('message.disability') }}</th>
                            <td width="*">{{ $model->disability }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
