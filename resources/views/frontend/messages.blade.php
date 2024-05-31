@extends('layouts.main')

@section('content')
<div style="height:94px;"></div>
<div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
    <div class="container text-center">
        <h1 class="mb-0 page-title">{{ __('message.messages') }}</h1>
        <p class="mb-0 unit-6">
            <a href="{{ route('home') }}">{{ __('message.home') }}</a>
            <span class="sep m-0"> ></span> {{ __('message.all_messages') }}</span>

        </p>
    </div>
</div>

<div class="site-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-5 mb-md-0">
                <div class="chat-container">
                    <div class="chat-header">
                        <img src={{ asset('external/images/hero_2.jpg') }} alt="Profile Photo">
                        <div class="username">User Name</div>
                    </div>
                    <div class="chat-messages">
                        <div class="message received">Hello! are you interested in this Job?</div>
                        <div class="message sent">Yes, I am! Please provide more details.</div>
                        <div class="message received">Yes, lets discuss the job type and responsibility!</div>
                    </div>
                    <div class="chat-input">
                        <input type="text" placeholder="Type a message">
                        <button>Send</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
