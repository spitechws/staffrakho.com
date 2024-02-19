@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="color: #fff;font-size: 2.5rem;">{{ __('message.profile') }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a> <span class="sep"> > <a
                        href="{{ route('alljobs') }}">{{ __('message.jobs') }}</a>
                </span> <span><span class="sep m-0"> ></span> {{ formValue($model, 'cname') }}</span></p>
        </div>
    </div>

    <div class="site-section bg-light">

        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    @include('frontend.employer.company.details')
                    @include('frontend.employer.company.photos')
                </div>
                <div class="col-md-4">
                    <form id="company_logo" action="{{ route('logo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-header  mb-3">
                                {{ __('message.company_ogo') }}
                            </div>
                            {{ showImage($model->logo, ['class' => 'logo']) }}
                            <div class="card-body p-0 text-center">
                                <input type="file" class="form-control" name="logo" accept="images/*"
                                    onchange="submitForm('company_logo')">
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                {{ __('message.upload_banner') }}
                            </div>
                            <div class="card-body">
                                <div>
                                    {{ showImage($model->banner, ['class' => 'banner']) }}
                                </div>
                                <input type="file" class="form-control" name="banner" accept="image/*"
                                    onchange="submitForm('company_logo')">
                            </div>
                        </div>
                    </form>

                    <div class="card mt-3">
                        <div class="card-header">
                            {{ __('message.company_info') }}
                        </div>
                        <div class="card-body">
                            <p><strong class="badge bg-secondary badge-primary">{{ __('message.slogan') }}: </strong>
                                {{ formValue($model, 'slogan') }}</p>
                            <p>{{ __('message.company_name') }}: <strong class="badge bg-secondary badge-primary">
                                    {{ formValue($model, 'cname') }}</p></strong></p>
                            <p>{{ __('message.company_address') }} : <strong class="badge bg-secondary badge-primary">
                                    {{ formValue($model, 'address') }}</strong></p>
                            <p>{{ __('message.company_email') }} : <strong class="badge bg-secondary badge-primary">
                                    {{ formValue($model, 'email') }}</strong></p>
                            <p>{{ __('message.company_phone') }} : <strong class="badge bg-secondary badge-primary">
                                    {{ formValue($model, 'phone') }}</strong></p>
                            <p>{{ __('message.company_website') }}: <strong class="badge bg-secondary badge-primary "><a
                                        target="_blank" class="text-white" href="{{ formValue($model, 'website') }}">
                                        {{ formValue($model, 'website') }}</a> </strong></p>
                            <p>{{ __('message.company_jobs') }}: <strong class="badge bg-secondary badge-primary "><a
                                        target="_blank" class="text-white" href="company/{{ formValue($model, 'slug') }}">
                                        {{ __('message.view_jobs') }}</a> </strong></p>
                            <p><strong class="badge bg-secondary badge-primary ">{{ __('message.company_description') }}:
                                </strong>
                                {{ formValue($model, 'description') }}</p>

                        </div>
                    </div>




                </div>
            </div>
        </div>
    </div>
@endsection
