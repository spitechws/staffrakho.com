@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="    color: #fff;
      font-size: 2.5rem;">{{ $page_title }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a>
                <span class="sep"> > <a href="{{ route('search') }}">{{ __('message.jobs') }}</a>
                </span> <span><span class="sep m-0"> ></span> {{ $button_action }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            @if (isProfileCompleted())
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        @php
                            $action = route('job.save', 0);
                            if (!empty($model->id)) {
                                $action = route('job.save', $model->id);
                            }
                            $extra = ['action' => $action, 'method' => 'post', 'enctype' => 'multipart/form-data'];
                            echo SPS\Form::open($extra);
                        @endphp
                        @csrf
                        <div class="card">
                            <div class="card-header">
                                <h3>{{ __('message.create_new_job') }}</h3>
                            </div>

                            <div class="card-body">

                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            {!! SPS\Form::label(__('message.title'), 'title', true) !!}
                                            @php
                                                $value = SPS\Form::value('title', $model);
                                                echo SPS\Form::input('title', $value);
                                            @endphp
                                            {!! SPS\Form::error($errors, 'title') !!}
                                        </div>
                                        <div class="col-md-6">
                                            {!! SPS\Form::label(__('message.profile_looking_for'), 'profile_type', true) !!}
                                            @php
                                                $value = SPS\Form::value('profile_type', $model);
                                                echo SPS\Form::select('profile_type', PROFILE_TYPE, $value);
                                            @endphp
                                            {!! SPS\Form::error($errors, 'profile_type') !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            {!! SPS\Form::label(__('message.position'), 'position', true) !!}
                                            @php
                                                $value = SPS\Form::value('position', $model);
                                                echo SPS\Form::input('position', $value);
                                            @endphp
                                            {!! SPS\Form::error($errors, 'position') !!}
                                        </div>
                                        <div class="col-md-6">
                                            {!! SPS\Form::label(__('message.experience'), 'experience', true) !!}
                                            @php
                                                $value = SPS\Form::value('experience', $model);
                                                echo SPS\Form::select('experience', EXPERIENCE_ARRAY, $value);
                                            @endphp
                                            {!! SPS\Form::error($errors, 'experience') !!}
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.category'), 'category_id', true) !!}
                                        @php
                                            $value = SPS\Form::value('category_id', $model);
                                            $aOption = ['' => '--Select--'];
                                            foreach ($aCategory as $item) {
                                                $aOption[$item->id] = $item->name;
                                            }
                                            $extra = [
                                                'class' => 'form-control form-select',
                                                'onchange' => 'getSubCategory(this.value,\'sub_category_id\')',
                                            ];
                                            echo SPS\Form::select('category_id', $aOption, $value, $extra);
                                        @endphp
                                        {!! SPS\Form::error($errors, 'category_id') !!}
                                    </div>

                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.sub_category'), 'sub_category_id', true) !!}
                                        @php
                                            $value = SPS\Form::value('sub_category_id', $model);
                                            $aOption = ['' => '--Select--'];
                                            foreach ($aSubCategory as $item) {
                                                $aOption[$item->id] = $item->name;
                                            }
                                            $extra = ['class' => 'form-control form-select'];
                                            echo SPS\Form::select('sub_category_id', $aOption, $value, $extra);
                                        @endphp
                                        {!! SPS\Form::error($errors, 'sub_category_id') !!}
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.number_of_vacancy'), 'number_of_vacancy', true) !!}
                                        @php
                                            $value = SPS\Form::value('number_of_vacancy', $model);
                                            $extra = [
                                                'type' => 'number',
                                                'class' => 'form-control',
                                            ];
                                            echo SPS\Form::input('number_of_vacancy', $value, $extra);
                                        @endphp
                                        {!! SPS\Form::error($errors, 'number_of_vacancy') !!}
                                    </div>

                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.gender_preference'), 'gender', true) !!}
                                        @php
                                            $value = SPS\Form::value('gender', $model);
                                            $aOption = [
                                                'any' => 'Any',
                                                'male' => 'Male',
                                                'female' => 'Female',
                                            ];
                                            $extra = ['class' => 'form-control form-select'];
                                            echo SPS\Form::select('gender', $aOption, $value, $extra);
                                        @endphp
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.job_apply_last_date'), 'last_date', true) !!}
                                        @php
                                            $value = SPS\Form::value('last_date', $model);
                                            $extra = ['type' => 'date', 'class' => 'form-control'];
                                            echo SPS\Form::input('last_date', $value, $extra);
                                        @endphp
                                        {!! SPS\Form::error($errors, 'last_date') !!}
                                    </div>
                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.salary'), 'salary', true) !!}
                                        @php
                                            $value = SPS\Form::value('salary', $model);
                                            echo SPS\Form::select('salary', SALARY_RANGE, $value);
                                        @endphp
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.job_type'), 'type', true) !!}
                                        @php
                                            $value = SPS\Form::value('type', $model);
                                            $aOption = JOB_TYPE;
                                            $extra = ['class' => 'form-control form-select'];
                                            echo SPS\Form::select('type', $aOption, $value, $extra);
                                        @endphp
                                    </div>
                                    <div class="col-md-6 col-12 mt-3">
                                        {!! SPS\Form::label(__('message.status'), 'status', true) !!}
                                        @php
                                            $value = SPS\Form::value('status', $model);
                                            echo SPS\Form::select('status', STATUS, $value);
                                        @endphp
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6 col-12 mt-3">
                                            <label for="state_id">{{ __('message.state') }}:<span
                                                    class="required">*</span></label>
                                            @php
                                                $value = SPS\Form::value('state_id', $model);
                                                $aOptions = [];
                                                foreach ($aState as $item) {
                                                    $aOptions[$item->id] = $item->state_name;
                                                }
                                                $htmlOptions = [
                                                    'class' => 'form-control form-select',
                                                    'onchange' => "getCity(this.value,'city_id')",
                                                ];
                                                echo SPS\Form::select('state_id', $aOptions, $value, $htmlOptions);
                                            @endphp
                                        </div>
                                        <div class="col-md-6 col-12 mt-3">
                                            <label for="city_id">{{ __('message.city') }}:<span
                                                    class="required">*</span></label>
                                            @php
                                                $value = SPS\Form::value('city_id', $model);
                                                $aOptions = [];
                                                foreach ($aCity as $item) {
                                                    $aOptions[$item->id] = $item->city_name;
                                                }
                                                $htmlOptions = [
                                                    'class' => 'form-control form-select',
                                                ];
                                                echo SPS\Form::select('city_id', $aOptions, $value, $htmlOptions);
                                            @endphp
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.address'), 'address', true) !!}
                                    @php
                                        $value = SPS\Form::value('address', $model);
                                        echo SPS\Form::input('address', $value);
                                    @endphp
                                    {!! SPS\Form::error($errors, 'address') !!}
                                </div>
                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.role'), 'roles') !!}
                                    @php
                                        $value = SPS\Form::value('roles', $model);
                                        echo SPS\Form::textarea('roles', $value);
                                    @endphp
                                    {!! SPS\Form::error($errors, 'roles') !!}
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.description'), 'description') !!}
                                    @php
                                        $value = SPS\Form::value('description', $model);
                                        echo SPS\Form::textarea('description', $value);
                                    @endphp
                                    {!! SPS\Form::error($errors, 'description') !!}
                                </div>

                                <div class="form-group mt-3">
                                    <button class=" btn btn-dark" type="submit">{{ $button_action }}</button>
                                </div>

                                @if (Session::has('message'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        <strong>Wow great !</strong> {{ Session::get('message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                            </div>
                        </div>
                        {!! SPS\Form::close() !!}
                    </div>
                </div>
            @else
                <div class="row">
                    <span class="text-danger">To post new jobs, company profile must be completed. <a
                            href="{{ route('company.create') }}"> Click here </a> to complete your company
                        profile.</span>
                </div>
            @endif

        </div>
    </div>
@endsection
