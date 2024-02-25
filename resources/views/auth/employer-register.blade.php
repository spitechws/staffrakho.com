@extends('layouts.main')

@section('content')
    <div style="height: 120px;"></div>
    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                {{ formMessage('message') }}
                <div class="col-md-8 col-12">
                    <div class="card">
                        <div class="card-header text-center">
                            <h3 class="mt-1">{{ __('message.employer_register') }}</h3>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('employer.register') }}">
                                @csrf

                                <input type="hidden" id="user_type" name="user_type" value="employer">

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.cname'), 'cname', true) !!}
                                    @php
                                        $value = SPS\Form::value('cname');
                                        echo SPS\Form::input('cname', $value, ['validate' => 'Requried']);
                                        echo SPS\Form::error($errors, 'cname');
                                    @endphp
                                </div>

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.name'), 'name', true) !!}
                                    @php
                                        $value = SPS\Form::value('name');
                                        echo SPS\Form::input('name', $value, ['validate' => 'Requried']);
                                        echo SPS\Form::error($errors, 'name');
                                    @endphp
                                </div>

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.mobile'), 'mobile', true) !!}
                                    @php
                                        $value = SPS\Form::value('mobile');
                                        echo SPS\Form::input('mobile', $value, ['validate' => 'Requried']);
                                        echo SPS\Form::error($errors, 'mobile');
                                    @endphp
                                </div>

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.email'), 'email', true) !!}
                                    @php
                                        $value = SPS\Form::value('email');
                                        echo SPS\Form::input('email', $value, ['validate' => 'Requried', 'type' => 'email']);
                                        echo SPS\Form::error($errors, 'email');
                                    @endphp
                                </div>

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.password'), 'password', true) !!}
                                    @php
                                        $value = SPS\Form::value('password');
                                        echo SPS\Form::input('password', $value, ['validate' => 'Requried', 'type' => 'password']);
                                        echo SPS\Form::error($errors, 'password');
                                    @endphp
                                </div>

                                <div class="form-group">
                                    {!! SPS\Form::label(__('message.password_confirmation'), 'password_confirmation', true) !!}
                                    @php
                                        $value = SPS\Form::value('password_confirmation');
                                        echo SPS\Form::input('password_confirmation', $value, ['validate' => 'Requried', 'type' => 'password']);
                                        echo SPS\Form::error($errors, 'password_confirmation');
                                    @endphp
                                </div>


                                <div class="row">
                                    <div class="col-md-6 col-12 mb-10">
                                        <button type="button" class="btn btn-primary" onclick="formValidate('form1')">
                                            {{ __('message.register') }}
                                        </button>
                                    </div>
                                    <div class="col-md-6 col-12 mb-10 text-end">
                                        <a href="{{ route('google_login') }}" class="g-login-btn">
                                            <img src="{{ asset('external/images/g-1.png') }}"
                                                alt="{{ config('app.name') }}">
                                            {{ __('message.google_signup') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-12 text-center mt-3">
                                    {{ __('message.already_have_account') }}
                                    <a href="/login">{{ __('message.login_here') }}</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
