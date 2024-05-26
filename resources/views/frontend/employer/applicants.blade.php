@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="    color: #fff;
    font-size: 2.5rem;">{{ __('message.applicants') }}</h1>
            <p class="mb-0 unit-6"><a href="/">Home</a> <span class="sep"> <a href="#">
                        <td>{{ __('message.company') }}</td>
                    </a> </span>
                <span><span class="sep m-0"> ></span> {{ Auth::user()->company->cname }}</span>
            </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    @if (count($jobs) > 0)
                        <div class="card">
                            @foreach ($jobs as $job)
                                <div class="card-header">{{ __('message.job_title') }}: <a
                                        href="{{ route('job_details', [$job->slug, $job->id]) }}">{{ $job->title }}</a>
                                </div>

                                @php
                                    $i = 0;
                                @endphp
                                @foreach ($job->candidates as $candidate)
                                    @php
                                        $i++;
                                        $user = $candidate->user;
                                    @endphp
                                    <div class="card-body">
                                        <table class="table text-center">
                                            <thead>
                                                <tr>
                                                    <th scope="col"> {{ __('message.sn') }}:</th>
                                                    <th scope="col">{{ __('message.name') }}:</th>
                                                    <th scope="col">{{ __('message.email') }}:</th>
                                                    <th scope="col">{{ __('message.gender') }}:</th>
                                                    <th scope="col">{{ __('message.bio') }}</th>
                                                    <th scope="col">{{ __('message.cover_letter') }}</th>
                                                    <th scope="col">{{ __('message.resume') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ $i }}</td>
                                                    <td>{{ $user->name }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->profile->gender }}</td>

                                                    <td>{{ $user->profile->bio }}</td>

                                                    @if ($user->profile->cover_letter)
                                                        <td><a class="badge badge-secondary" target="_blank"
                                                                href="{{ download($user->profile->cover_letter) }}">{{ __('message.download') }}</a>
                                                        </td>
                                                    @else
                                                        <td>{{ __('message.not_found') }}</td>
                                                    @endif

                                                    @if ($user->profile->resume)
                                                        <td><a class="badge badge-secondary" target="_blank"
                                                                href="{{ download($user->profile->resume) }}">{{ __('message.download') }}</a>
                                                        </td>
                                                    @else
                                                        <td>{{ __('message.not_found') }}</td>
                                                    @endif

                                                </tr>


                                            </tbody>
                                        </table>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    @else
                        <h3 class="text-center">No applicants apply your yet.</h3>
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection
