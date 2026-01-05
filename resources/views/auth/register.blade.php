@extends('layouts.main')

@section('content')
    <div style="height:120px;"></div>
    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-6 col-12">
                    <div class="card">
                        <div class="card-header text-center">
                            <h3 class="mt-1">{{ __('message.job_seeker_register') }}</h3>
                        </div>

                        <div class="card-body">
                            {{ formMessage('message') }}
                            <form id="form1" method="POST" action="{{ route('jobseeker.register') }}">
                                @csrf

                                <input type="hidden" id="user_type" name="user_type" value="seeker">

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.name'), 'name', true) !!}
                                    @php
                                        $value = old('name');
                                        echo SPS\Form::input('name', $value, ['validate' => 'Required']);
                                        echo SPS\Form::error($errors, 'name');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.mobile'), 'mobile', true) !!}
                                    @php
                                        $value = old('mobile');
                                        echo SPS\Form::input('mobile', $value, ['validate' => 'Required|Mobile']);
                                        echo SPS\Form::error($errors, 'mobile');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.dob'), 'dob', true) !!}
                                    @php
                                        $value = old('dob');
                                        echo SPS\Form::input('dob', $value, [
                                            'validate' => 'Required',
                                            'type' => 'date',
                                        ]);
                                        echo SPS\Form::error($errors, 'dob');
                                    @endphp
                                </div>


                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.password'), 'password', true) !!}

                                    <div class="btn-tooltip d-flex">
                                        @php
                                            $value = old('password');
                                            echo SPS\Form::input('password', $value, [
                                                'validate' => 'Required',
                                                'type' => 'password',
                                                'id' => 'password-input',
                                                'placeholder' => 'Minimum 8 characters',
                                            ]);
                                            echo SPS\Form::error($errors, 'password');
                                        @endphp
                                    </div>
                                    <div class="input-group-append position-absolute">
                                        <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.confirm_password'), 'password_confirmation', true) !!}
                                    @php
                                        $value = old('password_confirmation');
                                        echo SPS\Form::input('password_confirmation', $value, [
                                            'validate' => 'Required',
                                            'type' => 'password',
                                        ]);
                                        echo SPS\Form::error($errors, 'password_confirmation');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.email'), 'email') !!}
                                    @php
                                        $value = old('email');
                                        echo SPS\Form::input('email', $value, [
                                            'type' => 'email',
                                        ]);
                                        echo SPS\Form::error($errors, 'email');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.gender'), 'gender') !!}
                                    @php
                                        $value = old('gender');
                                        $aOption = ['male' => 'Male', 'female' => 'Female'];
                                        echo SPS\Form::select('gender', $aOption, $value);
                                    @endphp
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6 col-12">
                                        <label for="state_id">{{ __('message.state') }}</label>
                                        @php
                                            $value = old('state_id');
                                            $aOptions = ['' => 'Select'];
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
                                    <div class="col-md-6 col-12">
                                        <label for="city_id">{{ __('message.city') }}</label>
                                        @php
                                            $value = old('city_id');
                                            $aOptions = ['' => 'Select'];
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

                                <div class="form-group text-center mt-3">
                                    <button type="button" class="btn btn-primary" onclick="formValidate('form1')">
                                        {{ __('message.register') }}
                                    </button>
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

    <script>
        document.getElementById('toggle-password').addEventListener('click', function() {
            var passwordInput = document.getElementById('password-input');
            var icon = document.querySelector('#toggle-password i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
@endsection
