@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="color: #fff;font-size: 2.5rem;">{{ __('message.jobs_by') }} :
                {{ $category->name }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{__('message.home')}}</a> <span class="sep"> <a
                        href="{{ route('search') }}">{{ __('message.jobs') }}</a>
                </span> <span><span class="sep m-0"> ></span> {{ __('message.category') }}</span></p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row mt-5 mb-5">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>All {{ $category->name }}&nbsp;{{ __('message.category_jobs') }}</h3>
                        </div>
                        <div class="card-body table-responsive">
                            @if (count($jobs) > 0)
                                <table class="table text-center" width="100%">
                                    <thead>
                                        <tr>
                                            <th scope="col">{{ __('message.sl') }}</th>
                                            <th scope="col">{{ __('message.logo') }}</th>
                                            <th scope="col">{{ __('message.title') }}</th>
                                            <th scope="col">{{ __('message.address') }}</th>
                                            <th scope="col">{{ __('message.job_type') }}</th>
                                            <th scope="col">{{ __('message.job_posted_at') }}</th>
                                            <th scope="col">{{ __('message.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 0; ?>
                                        @foreach ($jobs as $job)
                                            <?php $i++; ?>
                                            <tr>
                                                <th scope="row">{{ $i }}</th>
                                                <td>
                                                    {{ showImage($job?->company?->logo ?? '', ['class' => 'jobs-logo']) }}
                                                </td>
                                                <td width="25%">{{ $job->title }}</td>
                                                <td width="20%">
                                                    <i class="fas px-2 fa-map-marker-alt"></i>
                                                    {{ Str::limit($job->address, 20) }}
                                                </td>
                                                <td>
                                                    <i class="fas px-2 fa-business-time"></i>{{ Str::ucfirst($job->type) }}
                                                </td>
                                                <td><i class="far px-2 fa-clock"></i>
                                                    {{ $job->created_at->diffForHumans() }}</td>

                                                <td><a href="{{ route('job_details', [$job->slug, $job->id]) }}"><button
                                                            class="btn btn-success btn-sm">Apply</button></a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <h4 class="text-center">{{ __('message.no_category_job_posted_yet') }}.</h4>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-4">
                    {{ $jobs->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
