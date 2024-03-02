@extends('layouts.main')

@section('content')

    <div style="height: 95px;"></div>
    <div class="unit-5 overlay" style="background-image: url({{ uploadedFileUrl($model->banner) }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ $model->cname }}</h1>
            <p class="mb-0 unit-6"><a href="/">{{ __('message.home') }}</a><span><span class="sep m-0"> ></span>
                    {{ __('message.company_details') }}</span></p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row">
                @if (isCompanyOwner($model->company->id))
                    <div class="col-md-12 col-12 text-end">
                        <a href="{{ route('company.create') }}" class="btn btn-sm btn-primary">
                            {{ __('message.edit') }}
                        </a>
                    </div>
                @endif
                <div class="col-md-12 col-12 mb-5">
                    <div class="p-4 bg-white">
                        <div class="d-flex align-items-center">
                            {{ showImage($model->logo, ['class' => 'company-logo border  mb-3']) }}
                            <h3 class="mx-4 mb-0">{{ $model->cname }}</h3>
                        </div>
                        <p class="mt-3">{{ $model->description }}</p>
                        <p><strong>{{ __('message.address') }}</strong>&nbsp;:&nbsp;{{ address($model->company, true) }}
                        </p>
                        @if (isset(BUSINESS_TYPES[$model->business_type]))
                            <p>
                                <strong>{{ __('message.type_of_business') }}</strong>
                                &nbsp;:&nbsp;{{ BUSINESS_TYPES[$model->business_type] }}
                            </p>
                        @endif
                        <p><strong>{{ __('message.opening_hours') }}</strong>&nbsp;:&nbsp;{{ getTime($model->company->from_time) }}
                            to {{ getTime($model->company->to_time) }}</p>
                        @if ($model->contact_no)
                            <p><strong>{{ __('message.contact_no') }}</strong>&nbsp;:&nbsp;{{ $model->contact_no }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            @if (count($model->company->jobs) > 0)
                <div class="row">

                    <div class="col-md-12 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                        <div class="p-4 bg-white">
                            <h3 class="mb-5 h3">{{ __('message.jobs') }}</h3>
                            <div class="rounded border jobs-wrap">
                                @foreach ($model->company->jobs as $job)
                                    <a href="{{ route('job.show', [$job->slug]) }}"
                                        class="job-item d-block d-md-flex align-items-center border-bottom {{ $job->type }}">
                                        <div class="company-logo blank-logo text-center text-md-left pl-3">
                                            {{ showImage($job->company->logo, ['class' => 'img-fluid mx-auto']) }}
                                        </div>
                                        <div class="job-details h-100">
                                            <div class="p-3 align-self-center">
                                                <h3>{{ $job->title }}</h3>
                                                <div class="d-block d-lg-flex">
                                                    <div class="mr-3"><span class="icon-suitcase mr-1"></span>
                                                        {{ $job->position }}</div>
                                                    <div class="mr-3"><span class="icon-room mr-1"></span>
                                                        {{ Str::limit($job->address, 20) }}</div>
                                                    <div><span class="icon-clock-o mr-1"></span>
                                                        {{ $job->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="job-category align-self-center">
                                            <div class="p-3">
                                                <span class="text-info p-2 rounded border border-info">
                                                    {{ __('message.apply_job') }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>





@endsection
