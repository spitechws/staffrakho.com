<div class="site-section block-15">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mx-auto text-center mb-5 section-heading">
                <h2>{{ __('message.recent_blog') }}</h2>
            </div>
        </div>

        <div class="nonloop-block-15 owl-carousel">
            @foreach ($posts as $post)
                <div class="media-with-text">
                    <div class="img-border-sm mb-4">
                        <a href="{{ route('adminPostRead', [$post->id, $post->slug]) }}" class="image-play">
                            {{ showImage($post->post_thumbnail) }}
                        </a>
                    </div>
                    <h2 class="heading mb-0 h5">
                        <a href="{{ route('adminPostRead', [$post->id, $post->slug]) }}">{{ $post->title }}</a>
                    </h2>
                    <span class="mb-3 d-block post-date">{{ __('message.date') }}:
                        {{ $post->created_at->diffForHumans() }}</span>
                    <div>
                        {!! Str::limit($post->description, 120) !!}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
