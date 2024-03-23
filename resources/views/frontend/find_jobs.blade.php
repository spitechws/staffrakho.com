@include('frontend/partials.head')
@include('frontend/partials.nav')

<div class="site-blocks-cover overlay" style="background-image: url('{{asset('external/images/hero_1.jpg')}}');"
   data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 home-filter">
                <h1>{{ __('message.find_employee') }}</h1>
                @include('frontend.partials.employee_filter')
            </div>
        </div>
    </div>
</div>

<div class="site-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mx-auto text-center mb-5 section-heading">
                <h2 class="mb-5">{{ __('message.popular_categories') }}</h2>
            </div>
        </div>
        <div class="row">
            @foreach ($categories as $category)
                <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a href="{{ route('category.index', [$category->id, $category->slug]) }}" class="h-100 feature-item">
                        <span class="d-block icon  mb-3 text-primary"></span>
                        <h2>{{ $category->name }}</h2>
                        <span class="counting">{{ $category->jobs->count() }}</span>
                    </a>
                </div>
            @endforeach

        </div>

    </div>
</div>


<div class="site-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-5 mb-md-0">
                <h2 class="mb-5 h3">{{ __('message.recent_jobs') }}</h2>
                <div class="rounded border jobs-wrap">
                    @foreach ($jobs as $job)
                        <a href="{{ route('job.show', [$job->slug]) }}"
                            class="job-item d-block d-md-flex align-items-center  border-bottom {{ $job->type }}">
                            <div class="company-logo blank-logo text-center text-md-left pl-3">
                                {{ showImage($job->company->logo, ['class' => 'img-fluid mx-auto']) }}
                            </div>
                            <div class="job-details h-100">
                                <div class="p-3 align-self-center">
                                    <h3>{{ $job->title }}</h3>
                                    <div class="d-block d-lg-flex">
                                        <div class="mr-3"><span class="icon-suitcase mr-1"></span>
                                            {{ Str::limit($job->position, 20) }}</div>
                                        <div class="mr-3"><span class="icon-room mr-1"></span>
                                            {{ Str::limit($job->address, 20) }}</div>
                                        <div><span class="icon-inr mr-1"></span> {{ $job->salary }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="job-category align-self-center">
                                <div class="p-3">
                                    <span
                                        class=" p-2 rounded border

                    @if ($job->type == 'fulltime') text-info  border-info
                    @elseif($job->type == 'freelance')
                    text-warning   border-warning
                    @elseif($job->type == 'partime')
                    text-danger   border-danger

                    @elseif($job->type == 'remote')
                    text-dark   border-dark @endif

                    ">{{ Str::ucfirst($job->type) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach

                </div>

                <div class="col-md-12 text-center mt-5">
                    <a href="{{ route('search') }}" class="btn btn-primary rounded py-3 px-5"><span
                            class="icon-plus-circle"></span>{{ __('message.show_more_jobs') }}</a>
                </div>
            </div>

        </div>
    </div>
</div>

@include('frontend/partials.testimonial')

<div class="site-blocks-cover overlay inner-page" style="background-image: url('external/images/hero_1.jpg');"
   data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-6 text-center">
                <h1 class="h3 mb-0">{{ __('message.your_dream_job') }}</h1>
                <p class="h3 text-white mb-5">{{ __('message.is_waiting_for_you') }}</p>
                <p>
                    <a href="/register" class="btn btn-outline-warning py-3 px-4">{{ __('message.job_seeker') }}</a>                 
                </p>

            </div>
        </div>
    </div>
</div>

@include('frontend/partials/why-choose-us')
@include('frontend/partials/blog')
@include('frontend/partials/footer')
