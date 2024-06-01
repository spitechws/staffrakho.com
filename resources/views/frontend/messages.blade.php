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

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-3">
            <div class="sidebar">
                <div class="sidebar-header">
                    <img src={{ asset('external/images/hero_2.jpg') }} alt="Profile Photo">
                    <div class="username">My Profile</div>
                </div>
                <div class="search-container">
                <input type="text" placeholder="Search Users">
            </div>

                <ul class="contact-list">
                    <li class="contact-item">
                        <img src={{ asset('external/images/hero_2.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Ramesh</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_1.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Mahesh</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_2.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Suresh</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_3.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Charan</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_1.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Rahul</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_2.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Akanksha</div>
                    </li>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_3.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Harshit</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_1.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Shubham</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_2.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Anjali</div>
                    </li>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/person_3.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Jane Smith</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/hero_2.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Jane Smith</div>
                    </li>
                    <li class="contact-item">
                        <img src={{ asset('external/images/hero_2.jpg') }} alt="Contact Photo">
                        <div class="contact-name">Jane Smith</div>
                    </li>

                </ul>
            </div>

        </div>
        <div class="col-md-9">
            <div class="chat-container">
                <div class="chat-header">
                    <img src= {{ asset('external/images/person_1.jpg') }} alt="Profile Photo">
                    <div class="username">Rahul</div>
                </div>
                <div class="chat-messages">
                    <div class="message received">
                        Hello! Are you interested in this job?
                        <div class="time">10:00 AM</div>
                    </div>
                    <div class="message sent">
                        Yes, I am! Please provide more details.
                        <div class="time">10:01 AM</div>
                    </div>
                    <div class="message received">
                        Yes, let's discuss the job type and responsibility!
                        <div class="time">10:02 AM</div>
                    </div>
                    <div class="message sent">
                        Yes, I am! Please provide more details.
                        <div class="time">10:01 AM</div>
                    </div>
                    <div class="message received">
                        Yes, let's discuss the job type and responsibility!
                        <div class="time">10:02 AM</div>
                    </div>
                    <div class="message sent">
                        Yes, I am! Please provide more details.
                        <div class="time">10:01 AM</div>
                    </div>
                    <div class="message received">
                        Yes, let's discuss the job type and responsibility!
                        <div class="time">10:02 AM</div>
                    </div>
                    <div class="message sent">
                        Yes, I am! Please provide more details.
                        <div class="time">10:01 AM</div>
                    </div>
                    <div class="message received">
                        Yes, let's discuss the job type and responsibility!
                        <div class="time">10:02 AM</div>
                    </div>



                </div>
                <div class="chat-input">
                    <input type="text" placeholder="Type a message">
                    <button>Send</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
