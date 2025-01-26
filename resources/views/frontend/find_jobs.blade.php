@include('frontend/partials.head')
@include('frontend/partials.nav')

<div class="site-blocks-cover overlay"
    style="background-image: url('{{ asset('external/images/hero_1.jpg') }}'); height: 250px;"
    data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row align-items-center" style="height: 250px">
            <div class="col-12 home-filter">
                <h1>{{ __('message.find_job') }}</h1>
                @include('frontend.partials.job_filter')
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
                <div class="col-lg-4 col-md-6 mb-4 col-12">
                    <div class="card">
                        <a href="{{ route('category.index', [$category->id, $category->slug]) }}">
                            <div class="card-header">
                                <div class="card-title">{{ $category->name }}</div>
                            </div>
                            <div class="card-body">
                                {{ showImage($category->image,['width'=>'100%', 'height'=>'100%']) }}
                            </div>
                        </a>
                    </div>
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
                @include('frontend.partials.job_list')
                <div class="col-md-12 text-center mt-5">
                    <a href="{{ route('search') }}" class="btn btn-primary rounded py-3 px-5">
                        <span class="icon-plus-circle"></span>{{ __('message.show_more_jobs') }}
                    </a>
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
                    <a href="{{ route('search') }}"
                        class="btn btn-outline-warning py-3 px-4">{{ __('message.find_job') }}</a>
                </p>

            </div>
        </div>
    </div>
</div>

@include('frontend/partials/why-choose-us')
@include('frontend/partials/blog')
@include('frontend/partials/footer')
