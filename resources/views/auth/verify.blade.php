@extends('layouts.main')

@section('content')
<div style="height: 94px;"></div>


<div class="site-section bg-light">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('message.verify_Your_Email_Address') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('message.a_fresh_verification_link _has_been_sent_to your_email_address.') }}
                        </div>
                    @endif

                    {{ __('message.before_proceeding,_please_check_your _email _for_a_verification_link.') }}
                    {{ __('message.if_you_did_not_receive_the_email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('message.click_here_to_request_another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
