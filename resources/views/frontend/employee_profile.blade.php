@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="page-title">{{ __('message.employee_profile') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span><span class="sep m-0"> ></span> {{ __('message.employee_profile') }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-3">
                    {{ showImage($model->avatar, ['class' => 'profile-photo']) }}
                </div>
                <div class="col-md-12 text-center mb-3">
                    <table class="table table-bordered text-left">
                        <tr>
                            <th width="20%">Name</th>
                            <td width="80%">{{ $model->name }}</td>
                        </tr>
                        <tr>
                            <th width="20%">Mobile</th>
                            <td width="80%">{{ $model->mobile }}</td>
                        </tr>
                        <tr>
                            <th width="20%">Email</th>
                            <td width="80%">{{ $model->email }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
