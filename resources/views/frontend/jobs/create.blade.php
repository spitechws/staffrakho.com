@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="    color: #fff;
      font-size: 2.5rem;">Create new Job</h1>
            <p class="mb-0 unit-6"><a href="/">Home</a> <span class="sep"> > <a href="{{ route('alljobs') }}">Jobs</a>
                </span> <span><span class="sep m-0"> ></span> create</span></p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">


                    <form action="{{ route('job.store') }}" method="post">
                        @csrf
                        <div class="card">
                            <div class="card-header">
                                <h3>{{ __('message.create_new_job') }}</h3>
                            </div>

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="title">{{ __('message.title') }}:<span class="required">*</span></label>
                                    <input type="text" name="title" value="{{ old('title') }}"
                                        class="form-control{{ $errors->has('title') ? ' is-invalid' : '' }}">
                                    @if ($errors->has('title'))
                                        <div style="color:red">
                                            <p class="mb-0">{{ $errors->first('title') }}</p>
                                        </div>
                                    @endif

                                </div>
                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="position">{{ __('message.position') }}:<span
                                                    class="required">*</span></label>
                                            <input type="text" name="position" value="{{ old('position') }}"
                                                class="form-control{{ $errors->has('position') ? ' is-invalid' : '' }}">
                                            @if ($errors->has('position'))
                                                <div style="color:red">
                                                    <p class="mb-0">{{ $errors->first('position') }}</p>
                                                </div>
                                            @endif

                                        </div>
                                        <div class="col-md-6">
                                            {!! SPS\Form::label(__('message.experience'), 'experience', true) !!}
                                            {!! SPS\Form::input('experience', old('experience'), [
                                                'type' => 'number',
                                                'class' => 'form-control',
                                            ]) !!}
                                            {!! SPS\Form::error($errors, 'experience') !!}
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.job_type'), 'type', true) !!}
                                    @php
                                        $aOption = [
                                            'fulltime' => __('message.fulltime'),
                                            'partime' => __('message.parttime'),
                                            'remote' => __('message.remote'),
                                        ];
                                        $extra = ['class' => 'form-control form-select'];
                                        echo SPS\Form::select('type', $aOption, '', $extra);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.category'), 'category', true) !!}
                                    @php
                                        $aOption = [];
                                        foreach ($aCategory as $item) {
                                            $aOption[$item->id] = $item->name;
                                        }
                                        $extra = [
                                            'class' => 'form-control form-select',
                                            'onchange' => 'getSubCategory(this.value,\'sub_category_id\')',
                                        ];
                                        echo SPS\Form::select('category', $aOption, '', $extra);
                                    @endphp
                                    @if ($errors->has('category'))
                                        <div style="color:red">
                                            <p class="mb-0">{{ $errors->first('category') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.sub_category'), 'sub_category_id', true) !!}
                                    @php
                                        $aOption = [];
                                        foreach ($aSubCategory as $item) {
                                            $aOption[$item->id] = $item->name;
                                        }
                                        $extra = ['class' => 'form-control form-select'];
                                        echo SPS\Form::select('sub_category_id', $aOption, '', $extra);
                                    @endphp
                                    {!! SPS\Form::error($errors, 'sub_category_id') !!}
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.address'), 'address', true) !!}
                                    {!! SPS\Form::input('address', old('address'), ['class' => 'form-control']) !!}
                                    {!! SPS\Form::error($errors, 'address') !!}
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.role'), 'roles', true) !!}
                                    {!! SPS\Form::textarea('roles', old('roles'), ['class' => 'form-control']) !!}
                                    {!! SPS\Form::error($errors, 'roles') !!}
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.description'), 'description', true) !!}
                                    {!! SPS\Form::textarea('description', old('description'), ['class' => 'form-control']) !!}
                                    {!! SPS\Form::error($errors, 'description') !!}
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.number_of_vacancy'), 'number_of_vacancy', true) !!}
                                    {!! SPS\Form::input('number_of_vacancy', old('number_of_vacancy'), [
                                        'type' => 'number',
                                        'class' => 'form-control',
                                    ]) !!}
                                    {!! SPS\Form::error($errors, 'number_of_vacancy') !!}
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.gender'), 'gender', true) !!}
                                    @php
                                        $aOption = [
                                            'any' => 'Any',
                                            'male' => 'Male',
                                            'female' => 'Female',
                                        ];
                                        $extra = ['class' => 'form-control form-select'];
                                        echo SPS\Form::select('gender', $aOption, '', $extra);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.salary'), 'salary', true) !!}
                                    @php
                                        $aOption = [
                                            'negotiable' => 'Negotiable',
                                            '2000-5000' => '2000-5000',
                                            '5000-10000' => '5000-10000',
                                            '10000-20000' => '10000-20000',
                                            '50000-500000' => '50000-500000',
                                            '600000 plus' => '600000 plus',
                                        ];
                                        $extra = ['class' => 'form-control form-select'];
                                        echo SPS\Form::select('salary', $aOption, '', $extra);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.status'), 'status', true) !!}
                                    @php
                                        $aOption = [
                                            '1' => 'Live',
                                            '0' => 'Draft',
                                        ];
                                        $extra = ['class' => 'form-control form-select'];
                                        echo SPS\Form::select('status', $aOption, '', $extra);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    {!! SPS\Form::label(__('message.job_apply_last_date'), 'last_date', true) !!}
                                    {!! SPS\Form::input('last_date', old('last_date'), ['type' => 'date', 'class' => 'form-control']) !!}
                                    {!! SPS\Form::error($errors, 'last_date') !!}
                                </div>

                                <div class="form-group mt-3">
                                    <button class=" btn btn-dark" type="submit">{{ __('post_job') }}</button>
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
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
