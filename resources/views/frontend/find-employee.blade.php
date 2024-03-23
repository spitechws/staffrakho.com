@include('frontend/partials.head')
@include('frontend/partials.nav')

<div id="app" class="site-blocks-cover overlay" style="background-image: url('external/images/hero_1.jpg');"
    data-aos="fade" data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12" data-aos="fade">
                <h1>{{ __('message.find_employee') }}</h1>
                @include('frontend.partials.employee_filter')
            </div>
        </div>
    </div>
</div>

<div class="site-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                <h2 class="mb-5 h3">{{ __('message.recent_profiles') }}</h2>
                <div class="rounded border jobs-wrap">
                    @foreach ($recentProfiles as $row)
                        <div class="row">
                            <div class="col-md-1">
                                {{ showImage($row->photo) }}
                            </div>
                            <div class="col-md-8 pl-5">
                                <span class="bold">{{ $row->name }}</span>
                            </div>
                            <div class="col-md-1">
                                <a href="{{ route('employeeProfile', [$row->id]) }}" class="btn btn-primary">{{__('message.view_profile')}}</a>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="col-md-12 text-center mt-5">
                    <a href="{{ route('employee.search') }}" class="btn btn-primary rounded py-3 px-5"><span
                            class="icon-plus-circle"></span>{{ __('message.show_more_profiles') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@include('frontend/partials.testimonial')
@include('frontend/partials/why-choose-us')
@include('frontend/partials/blog')
@include('frontend/partials/footer')
