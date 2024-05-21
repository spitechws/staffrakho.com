@extends('admin.layouts.app')
@section('content')
    <div class="card bg-white">
        <div class="card-body mt-3 mb-3">
            <div class="geleral-settings">
                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-site-setting" data-toggle="tab"
                            href="#site-setting">{{ __('message.site_settings') }}</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#user-setting" role="tab"
                            aria-controls="profile" aria-selected="false">{{ __('message.user_settings') }}</a>
                    </li> --}}
                </ul>
                <div class="tab-content">
                    @include('admin.settings.site')
                    {{-- @include('admin.settings.user') --}}
                </div>
            </div>
        </div>
    </div>
@endsection
