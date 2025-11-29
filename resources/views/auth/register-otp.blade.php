@extends('layouts.main')

@section('content')
    @php
        $userType = old('user_type');
    @endphp
    <div style="height:120px;"></div>
    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-6 col-12">
                    <div class="card">
                        <div class="card-header text-center">
                            @if ($userType == USER_TYPE_SEEKER)
                                <h3 class="mt-1">{{ __('message.job_seeker_register') }}</h3>
                            @elseif ($userType == USER_TYPE_EMPLOYER)
                                <h3 class="mt-1">{{ __('message.employer_register') }}</h3>
                            @endif
                        </div>

                        <div class="card-body">
                            {{ formMessage('message') }}
                            <form id="form1" method="POST" action="{{ route('user.register.otp.post') }}">
                                @csrf

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.mobile'), 'mobile', true) !!}
                                    @php
                                        $value = old('mobile');
                                        echo SPS\Form::input('mobile', $value, [
                                            'validate' => 'Required|Mobile',
                                            'readonly' => 'readonly',
                                        ]);
                                        echo SPS\Form::error($errors, 'mobile');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.name'), 'name', true) !!}
                                    @php
                                        $value = old('name');
                                        echo SPS\Form::input('name', $value, [
                                            'validate' => 'Required',
                                            'readonly' => 'readonly',
                                        ]);
                                        echo SPS\Form::error($errors, 'name');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.email'), 'email', true) !!}
                                    @php
                                        $value = old('email');
                                        echo SPS\Form::input('email', $value, [
                                            'validate' => 'Required',
                                            'readonly' => 'readonly',
                                        ]);
                                        echo SPS\Form::error($errors, 'email');
                                    @endphp
                                </div>


                                <input type="hidden" id="user_type" name="user_type" value="{{ $userType }}">

                                @if ($userType == USER_TYPE_SEEKER)
                                    <div class="form-group mb-3">
                                        {!! SPS\Form::label(__('message.gender'), 'gender', true) !!}
                                        @php
                                            $value = old('gender');
                                            echo SPS\Form::select('gender', GENDER_ARRAY, $value, [
                                                'validate' => 'Required',
                                                'readonly' => 'readonly',
                                            ]);
                                            echo SPS\Form::error($errors, 'gender');
                                        @endphp
                                    </div>

                                    <div class="form-group mb-3">
                                        {!! SPS\Form::label(__('message.dob'), 'dob', true) !!}
                                        @php
                                            $value = old('dob');
                                            echo SPS\Form::input('dob', $value, [
                                                'validate' => 'Required',
                                                'readonly' => 'readonly',
                                            ]);
                                            echo SPS\Form::error($errors, 'dob');
                                        @endphp
                                    </div>
                                @endif
                                @if ($userType == USER_TYPE_EMPLOYER)
                                    <div class="form-group mb-3">
                                        {!! SPS\Form::label(__('message.cname'), 'cname', true) !!}
                                        @php
                                            $value = old('cname');
                                            echo SPS\Form::input('cname', $value, [
                                                'validate' => 'Required',
                                                'readonly' => 'readonly',
                                            ]);
                                        @endphp
                                    </div>
                                @endif


                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.password'), 'password', true) !!}
                                    @php
                                        $value = old('password');
                                        echo SPS\Form::input('password', $value, [
                                            'validate' => 'Required',
                                            'readonly' => 'readonly',
                                        ]);
                                        echo SPS\Form::error($errors, 'password');
                                    @endphp
                                </div>

                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.password_confirmation'), 'password_confirmation', true) !!}
                                    @php
                                        $value = old('password_confirmation');
                                        echo SPS\Form::input('password_confirmation', $value, [
                                            'validate' => 'Required',
                                            'readonly' => 'readonly',
                                        ]);
                                        echo SPS\Form::error($errors, 'password_confirmation');
                                    @endphp
                                </div>



                                <div class="form-group mb-3">
                                    {!! SPS\Form::label(__('message.otp'), 'otp', true) !!}
                                    @php
                                        $value = old('otp');
                                        echo SPS\Form::input('otp', $value, ['validate' => 'Required']);
                                        echo SPS\Form::error($errors, 'otp');
                                    @endphp
                                </div>

                                <div class="form-group text-center mt-3">
                                    <button type="button" class="btn btn-primary" onclick="formValidate('form1')">
                                        {{ __('message.register') }}
                                    </button>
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
