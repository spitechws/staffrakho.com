@extends('layouts.main')

@section('content')
    <div style="height:94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title text-white">{{ __('message.employee_profile') }}</h1>
            <p class="mb-0 unit-6">
                <a href="/">{{ __('message.home') }}</a>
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
                        <div class="col-md-7 col-12 text-end mt-md-3">
                            <h4>{{ $model->user->name }}</h4>
                            <p> Mobile : {{ $model->user->mobile }}, Email : {{ $model->user->email }}</p>
                        </div>
                        <div class="col-md-2 col-12 d-flex justify-content-center align-items-center">
                            <a class="btn btn-primary" href="{{ route('messages') }}">Send Message</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-left">
                        <tr>
                            <th width="30%">{{ __('message.resume') }}</th>
                            <td width="*">
                                @if (!empty($model->resume))
                                    <a href="{{ download($model->resume) }}">{{ __('message.download') }}</a>
                                @else
                                    Resume Not Uploaded By Job Seeker
                                @endif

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
                            <td width="*">{{ date('d/M/Y', strtotime($model->dob)) }}</td>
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
                            <td width="*">{{ $model->physically_fit ? PHYSICALLY_FIT[$model->physically_fit] : '' }}
                            </td>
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
            <div class="card mt-3">
                <div class="card-header">{{ __('message.family_backgrounds') }}</div>
                <div class="card-body">
                    <table class="table-sm table-bordered full-width-table table-responsive-sm">
                        <thead>
                            <tr>
                                <th width="5%">{{ __('message.sn') }}</th>
                                <th>{{ __('message.name') }}</th>
                                <th>{{ __('message.relation') }}</th>
                                <th>{{ __('message.living_with_you') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($model->family as $item)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ RELATIONS_ARRAY[$item->relation] }}</td>
                                    <td>{{ $item->living_with_you }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-header">{{ __('message.work_experience') }}</div>
                <div class="card-body">
                    <table class="table-sm table-bordered full-width-table table-responsive-sm">
                        <thead>
                            <tr>
                                <th width="5%">{{ __('message.sn') }}</th>
                                <th>{{ __('message.job_category') }}</th>
                                <th>{{ __('message.job_sub_category') }}</th>
                                <th>{{ __('message.shop_name') }}</th>
                                <th>{{ __('message.reason_for_change') }}</th>
                                <th>{{ __('message.role') }}</th>
                                <th>{{ __('message.duration') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($model->jobExperience as $item)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>{{ $item->subCategory->name }}</td>
                                    <td>{{ $item->shop_name }}</td>
                                    <td>{{ $item->reason_for_change }}</td>
                                    <td>{{ $item->role }}</td>
                                    <td>{{ configDate($item->from_date) }}-to-{{ configDate($item->to_date) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
