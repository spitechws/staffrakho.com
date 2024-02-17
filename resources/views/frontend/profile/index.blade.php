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
                    <div class="card mb-3">
                        <div class="card-header">
                            {{ __('message.personal_details') }}
                        </div>
                        <div class="card-body">
                            <table width="100%">
                                <tr>
                                    <th width="30%">{{ __('message.name') }}</th>
                                    <td width="*">{{ SPS\Form::value('name', $model) }}</td>
                                </tr>
                                <tr>
                                    <th width="30%">{{ __('message.gender') }}</th>
                                    <td width="*">{{ SPS\Form::value('gender', $model) }}</td>
                                </tr>
                                <tr>
                                    <th width="30%">{{ __('message.dob') }}</th>
                                    <td width="*">{{ SPS\Form::value('dob', $model) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-header">
                            {{ __('message.work_experience') }}
                        </div>
                        <div class="card-body">

                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-header">
                           <div class="row">
                            <div class="col-md-6 col-12">
                                {{ __('message.family_background') }}
                            </div>
                            <div class="col-md-6 col-12 text-end">
                                <button type="button" class="btn btn-primary"
                                    onclick="loadCommonModal('{{ route('user.family.add', [0]) }}', '{{__('message.add_family_member')}}')">+{{__('message.add')}}</button>
                            </div>
                           </div>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('message.sn') }}</th>
                                        <th>{{ __('message.name') }}</th>
                                        <th>{{ __('message.relation') }}</th>
                                        <th>{{ __('message.living_with_you') }}</th>
                                        <th>{{ __('message.action') }}</th>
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
                                            <td>{{ $item->relation }}</td>
                                            <td>{{ $item->living_with_you }}</td>
                                            <td>
                                                <button type="button" class="btn btn-warning"
                                                    onclick="loadCommonModal('{{ route('user.family.add', [$item->id]) }}', '{{__('message.edit_family_member')}}')">
                                                    {{ __('message.edit') }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-header">
                            {{ __('message.account_details') }}
                        </div>
                        <div class="card-body">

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
