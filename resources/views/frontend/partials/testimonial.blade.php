
@if (!empty($testimonial->id) && !empty($testimonial->user))
<div class="site-section" data-aos="fade">
    <div class="container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <h2 class="message-testimony">{{ __('message.testimonies') }}</h2>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-5 mb-md-0">
                            <div class="img-border">
                                <a href="https://vimeo.com/28959265" class="popup-vimeo image-play">
                                    <span class="icon-wrap">
                                        <span class="icon icon-play"></span>
                                    </span>
                                    <img src="external/images/hero_2.jpg" alt="Image" class="img-fluid rounded">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-5 ml-auto">
                            <div class="text-left mb-5 section-heading">

                            </div>
                            <p class="mb-4 h5 font-italic lineheight1-5">&ldquo;{{ $testimonial->content }}&rdquo;</p>
                            <p>&mdash; <strong class="text-black font-weight-bold">{{ $testimonial->user->name }}</strong>,
                                {{ $testimonial->user->user_type }}</p>
                            <p><a href="https://vimeo.com/{{ $testimonial->video_id }}" class="popup-vimeo text-uppercase">Watch
                                    Video <span class="icon-arrow-right small"></span></a></p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-5 mb-md-0">
                            <div class="img-border">
                                <a href="https://vimeo.com/28959265" class="popup-vimeo image-play">
                                    <span class="icon-wrap">
                                        <span class="icon icon-play"></span>
                                    </span>
                                    <img src="external/images/hero_2.jpg" alt="Image" class="img-fluid rounded">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-5 ml-auto">
                        <div class="text-left mb-5 section-heading">
                            </div>
                            <p class="mb-4 h5 font-italic lineheight1-5">&ldquo;{{ $testimonial->content }}&rdquo;</p>
                            <p>&mdash; <strong class="text-black font-weight-bold">{{ $testimonial->user->name }}</strong>,
                                {{ $testimonial->user->user_type }}</p>
                            <p><a href="https://vimeo.com/{{ $testimonial->video_id }}" class="popup-vimeo text-uppercase">Watch
                                    Video <span class="icon-arrow-right small"></span></a></p>
                        </div>
                    </div>
                </div>

            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div>


@endif
