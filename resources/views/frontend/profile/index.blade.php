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
                    <div class="card">
                        <div class="card-header">
                            {{ __('message.update_your_profile') }}
                        </div>
                        <div class="card-body">
                            <form action="{{ route('profile.create') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="">{{ __('message.address') }}:<span
                                            class="required">*</span></label>
                                    <input type="text" class="form-control" name="address"
                                        value="{{ formValue($model, 'address') }}">
                                    {{ formError($errors, 'address') }}
                                </div>


                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.name'),'name',true) !!}
                                    @php
                                        $value= SPS\Form::value('name',$model);
                                        echo SPS\Form::input('name',$value,['class'=>'form-control']);
                                        echo SPS\Form::error($errors, 'name');
                                    @endphp
                                </div>

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.mobile'),'mobile',true) !!}
                                    @php
                                        $value= SPS\Form::value('mobile',$model);
                                        echo SPS\Form::input('mobile',$value,['class'=>'form-control']);
                                        echo SPS\Form::error($errors, 'mobile');
                                    @endphp
                                </div>

                                
                                <div class="form-group mt-3">

                                    <label for="">{{ __('message.experience') }}:<span
                                            class="required">*</span></label>
                                    <input type="text" class="form-control" name="experience"
                                        value="{{ formValue($model, 'experience') }}">
                                    {{ formError($errors, 'experience') }}
                                </div>
                                <div class="form-group mt-3">

                                    <label for="">{{ __('message.about') }}:<span class="required">*</span></label>
                                    <textarea name="bio" id="" style="height: 120px" class="form-control" cols="30" rows="10">{{ formValue($model, 'bio') }}</textarea>
                                    {{ formError($errors, 'bio') }}

                                </div>
                                <div class="form-group mt-3">
                                    <button class="btn btn-success">{{ __('message.update') }}</button>
                                </div>
                                @if (Session::has('message'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        <strong>Wow awesome !</strong> {{ Session::get('message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif




                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <form action="{{ route('avatar') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-header  mb-3">
                                Avatar
                            </div>
                            @if (!empty(Auth::user()->profile->avatar))
                                <img src="{{ asset('uploads/avatar') }}/{{ Auth::user()->profile->avatar }}"
                                    style="width:100px; height:100px;border-radius:100px;object-fit: cover; margin:0px auto"
                                    class="border  mb-3" alt="">
                            @else
                                <img src="https://i.pravatar.cc/150"
                                    style="width:100px;border-radius:100px; margin:0px auto" class="border  mb-3"
                                    alt="">
                            @endif
                            <div class="card-body p-0 text-center">
                                <input type="hidden" name="avatar" value="avatar">
                                <input type="file" class="form-control" name="avatar">
                                <button class="btn btn-success w-100 mt-3">Update</button>

                                {{ formError($errors, 'logo') }}

                                {{ formMessage('logo') }}


                                @if (Session::has('avatar'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        {{ Session::get('avatar') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </form>
                    <form action="{{ route('resume') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card mt-3">
                            <div class="card-header">
                                Update Resume
                            </div>
                            <div class="card-body">

                                <input type="file" accept="application/pdf" class="form-control" name="resume">
                                <button class="btn btn-success w-100 mt-3">Update</button>
                                @if (Session::has('resume'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        <strong>Wow !</strong> {{ Session::get('resume') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                {{ formError($errors, 'resume') }}

                                {{ formMessage('resume') }}

                            </div>
                        </div>
                    </form>
                    <form action="{{ route('cover.letter') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card mt-3">
                            <div class="card-header">
                                Update Cover letter
                            </div>
                            <div class="card-body">
                                <input type="file" class="form-control,form-select" name="cover_letter">
                                <button class="btn btn-success w-100 mt-3">{{ __('message.update') }}</button>

                                @if (Session::has('coverletter'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        <strong>Wow !</strong> {{ Session::get('coverletter') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                {{ formError($errors, 'cover_letter') }}

                                {{ formMessage('cover_letter') }}

                            </div>
                        </div>
                    </form>
                    <div class="card mt-3">
                        <div class="card-header">
                            Your info
                        </div>
                        <div class="card-body">
                            <p>Name: <strong
                                    class="badge bg-secondary badge-primary">{{ formValue($model, 'name') }}</strong></p>
                            <p>Email: <strong
                                    class="badge bg-secondary badge-primary">{{ formValue($model, 'email') }}</strong>
                            </p>
                            <p>Phone number: <strong
                                    class="badge bg-secondary badge-primary">{{ formValue($model, 'phone') }} </strong>
                            </p>
                            <p>Address: <strong class="badge bg-secondary badge-primary">
                                    {{ formValue($model, 'address') }}</strong> </p>
                            <p>Gender: <strong class="badge bg-secondary badge-primary">
                                    {{ formValue($model, 'gender') }}</strong> </p>
                            <p> <strong class="badge bg-secondary badge-primary">Experience:</strong>
                                {{ formValue($model, 'experience') }} </p>
                            <p><strong class="badge bg-secondary badge-primary"> Bio: </strong>
                                {{ formValue($model, 'bio') }} </p>
                            <p>Member On: <strong class="badge bg-secondary badge-primary">
                                    {{ date('F d Y', strtotime(formValue($model, 'created_at'))) }}</strong> </p>

                            @if (!empty(Auth::user()->profile->cover_letter))
                                <p>Download cover_letter: <strong class="badge bg-info badge-primary"><a
                                            class="text-white" target="_blank"
                                            href="{{ url('storage/' . formValue($model, 'cover_letter')) }}"> Cover
                                            letter</a></strong></p>
                            @endif
                            @if (!empty(Auth::user()->profile->resume))
                                <p>Download resume: <strong class="badge bg-info badge-primary"><a
                                            class="text-white"target="_blank"
                                            href="{{ url('storage/' . formValue($model, 'resume')) }}"> Resume</a>
                                    </strong></p>
                            @endif

                        </div>
                    </div>




                </div>
            </div>
        </div>
    </div>
@endsection
