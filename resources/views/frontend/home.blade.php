@extends('layouts.main')

@section('content')
<div style="height: 94px;"></div>

<div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
  <div class="container text-center">
    <h1 class="mb-0" style="    color: #fff;
    font-size: 2.5rem;">{{__('message.job_title')}}</h1>
    <p class="mb-0 unit-6"><a href="/"> {{ __('message.home') }}</a> <span class="sep"> > <a href="{{ route('search') }}">{{__('message.jobs')}}</a> </span> <span><span class="sep m-0"> ></span>{{__('message.save_jobs')}}</span></p>
  </div>
</div>

<div class="site-section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                @if (Auth::user()->user_type=='seeker')
                    @foreach ($jobs as $job)
                        <div class="card mb-3">
                            <div class="card-header"><h5>{{__('message.job_title')}}: {{ $job->title }}</h5></div>

                            <div class="card-body">
                                <small class="badge bg-secondary badge-primary mb-2">{{__('message.job_title')}}: {{ $job->position }}</small>
                                <p>{{__('message.description')}}: {{ $job->description }}</p>
                            </div>
                            <div class="card-footer">
                                <span><a href="{{ route('job.show', [$job->slug,$job->id]) }}" class="btn-sm btn btn-primary">{{__('message.view_job')}}</a></span>
                                <span class="float-end">{{__('message.last_date')}} : {{ $job->last_date }}</span>
                            </div>
                        </div>
                    @endforeach

                @endif
            </div>
        </div>
    </div>
</div>
@endsection
