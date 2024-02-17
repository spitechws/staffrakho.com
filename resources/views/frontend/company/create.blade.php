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
                    <div class="card bg-white">
                        <div class="card-header">
                            {{ __('message.update_company_profile') }}

                        </div>
                        <div class="card-body">
                            <form action="{{ route('company.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="">{{ __('message.address') }}<span class="required">*</span></label>
                                    <input type="text" class="form-control" name="address"
                                        value="{{ formValue($model, 'address') }}">
                                    {{ formError($errors, 'address') }}
                                </div>

                                <div class="form-group">
                                    <label for="business_type">{{ __('message.type_of_business') }}:<span
                                            class="required">*</span></label>
                                    @php
                                        $htmlOptions = [
                                            'class' => 'form-control form-select',
                                        ];
                                        echo formDropdown('business_type', BUSINESS_TYPES, formValue($model, 'business_type'), $htmlOptions);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    <label for="">{{ __('message.phone') }}<span class="required">*</span></label>
                                    <input type="text" class="form-control" name="phone"
                                        value="{{ formValue($model, 'phone') }}">

                                    {{ formError($errors, 'phone') }}

                                </div>

                                <div class="form-group">
                                    <label for="state_id">{{ __('message.state') }}:<span class="required">*</span></label>
                                    @php
                                    $aOptions = [];
                                        foreach ($aState as $item) {
                                            $aOptions[$item->id] = $item->state_name;
                                        }
                                        $htmlOptions = [
                                            'class' => 'form-control form-select',
                                            'onchange' => "getCity(this.value,'city_id')",
                                        ];
                                        echo formDropdown('state_id', $aOptions, formValue($model, 'state_id'), $htmlOptions);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <label for="city_id">{{ __('message.city') }}:<span
                                                    class="required">*</span></label>
                                            @php
                                            $aOptions = [];
                                                foreach ($aCity as $item) {
                                                    $aOptions[$item->id] = $item->city_name;
                                                }
                                                $htmlOptions = [
                                                    'class' => 'form-control form-select',
                                                ];
                                                echo formDropdown('city_id', $aOptions, formValue($model, 'city_id'), $htmlOptions);
                                            @endphp
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <label for="zip">{{ __('message.zip Code') }}<span
                                                    class="required">*</span></label>
                                            <input type="text" class="form-control" name="zip"
                                                value="{{ formValue($model, 'zip') }}">
                                            {{ formError($errors, 'zip') }}
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group mt-3">
                                    <label for="">{{ __('message.website') }}</label>
                                    <input type="text" class="form-control" name="website"
                                        value="{{ formValue($model, 'website') }}">
                                    {{ formError($errors, 'website') }}
                                </div>

                                <div class="form-group mt-3">
                                    <label for="">{{ __('message.slogan') }}</label>
                                    <input type="text" class="form-control" name="slogan" id="slogan"
                                        value="{{ formValue($model, 'slogan') }}">
                                    {{ formError($errors, 'slogan') }}
                                </div>

                                <div class="form-group mt-3">
                                    <label for="">{{ __('message.description') }}<span
                                            class="required">*</span></label>
                                    <textarea name="description" class="form-control" rows="10">{{ formValue($model, 'description') }}</textarea>
                                    {{ formError($errors, 'description') }}
                                </div>

                                <div class="form-group mt-3">
                                    <button class="btn btn-success">{{ __('message.update') }}</button>
                                </div>

                                {{ formMessage('message') }}
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <form action="{{ route('logo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-header  mb-3">
                                {{ __('message.company_ogo') }}
                            </div>

                            {{ showImage(formValue($model, 'logo'), ['class' => 'logo']) }}

                            <div class="card-body p-0 text-center">

                                <input type="file" class="form-control" name="logo" accept="images/*">
                                <button class="btn btn-success w-100 mt-3">{{ __('message.update') }}</button>

                                {{ formError($errors, 'logo') }}

                                {{ formMessage('logo') }}

                            </div>
                        </div>

                    </form>


                    <form action="{{ route('banner') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card mt-3">
                            <div class="card-header">
                                {{ __('message.upload_banner') }}
                            </div>
                            <div class="card-body">
                                <div>
                                    {{ showImage(formValue($model, 'banner'), ['class' => 'banner']) }}
                                </div>
                                <input type="file" class="form-control" name="banner" accept="image/*">
                                <button class="btn btn-success mt-3">{{ __('message.update') }}</button>

                                {{ formError($errors, 'banner') }}

                                {{ formMessage('banner') }}

                            </div>
                        </div>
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
                                <p>{{ __('message.company_website') }}: <strong
                                        class="badge bg-secondary badge-primary "><a target="_blank" class="text-white"
                                            href="{{ formValue($model, 'website') }}">
                                            {{ formValue($model, 'website') }}</a> </strong></p>
                                <p>{{ __('message.company_jobs') }}: <strong class="badge bg-secondary badge-primary "><a
                                            target="_blank" class="text-white"
                                            href="company/{{ formValue($model, 'slug') }}">
                                            {{ __('message.view_jobs') }}</a> </strong></p>
                                <p><strong
                                        class="badge bg-secondary badge-primary ">{{ __('message.company_description') }}:
                                    </strong>
                                    {{ formValue($model, 'description') }}</p>

                            </div>
                        </div>
                    </form>



                </div>
            </div>
        </div>
    </div>
@endsection
