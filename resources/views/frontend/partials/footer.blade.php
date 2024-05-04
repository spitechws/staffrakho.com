<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h3 class="footer-heading mb-4 text-white">{{ __('message.about') }}</h3>
                {{ config('global.about') }}
                <p><a href="{{ route('about_us') }}"
                        class="btn btn-primary pill text-white px-4">{{ __('message.read_more') }}</a></p>
            </div>
            <div class="col-md-3">
                <h3 class="footer-heading mb-4 text-white">{{ __('message.quick_menu') }}</h3>
                <ul class="list-unstyled">
                    <li><a href="{{ route('about_us') }}">{{ __('message.about_us') }}</a></li>
                    <li><a href="{{ route('privacy_policy') }}">{{ __('message.privacy_policy') }}</a></li>
                    <li>
                        <a href="{{ route('service_terms_conditions') }}">
                            {{ __('message.service_terms_conditions') }}
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3 class="footer-heading mb-4 text-white">{{ __('message.categories') }}</h3>
                <ul class="list-unstyled">
                    @if (isEmployer())
                        @php
                            $categoryJobs = App\Models\Category::has('candidate')
                                ->limit(5)
                                ->where('status', 1)
                                ->orderBy('name', 'asc')
                                ->get();
                        @endphp
                        @foreach ($categoryJobs as $cat)
                            <li><a href="{{ route('employee.search', ['category_id' => $cat->id]) }}">
                                    {{ $cat->name }}({{ $cat->jobs->count() }})
                                </a></li>
                        @endforeach
                    @else
                        @php
                            $categoryJobs = App\Models\Category::has('jobs')
                                ->limit(5)
                                ->where('status', 1)
                                ->orderBy('name', 'asc')
                                ->get();
                        @endphp
                        @foreach ($categoryJobs as $cat)
                            <li><a href="{{ route('category.index', [$cat->id, $cat->slug]) }}">
                                    {{ $cat->name }}({{ $cat->jobs->count() }})
                                </a></li>
                        @endforeach
                    @endif

                </ul>
            </div>
            <div class="col-md-3">
                <div class="col-md-12">
                    <h3 class="footer-heading mb-4 text-white">{{ __('message.connect_with_us') }}</h3>
                </div>
                <div class="col-md-12">
                    <p>
                        <a href="{{ config('global.facebook') }}" class="pb-2 pr-2 pl-0"><span
                                class="icon-facebook"></span></a>
                        <a href="{{ config('global.linkedin') }}" class="p-2"><span
                                class="icon-linkedin"></span></a>
                        <a href="{{ config('global.instagram') }}" class="p-2"><span
                                class="icon-instagram"></span></a>
                        <a href="{{ config('global.youtube') }}" class="p-2"><span class="icon-youtube"></span></a>

                    </p>
                </div>
            </div>
        </div>
        <div class="row pt-5 mt-5 text-center">
            <div class="col-md-12">
                <p>
                    {{ __('message.copyright') }} &copy;
                    <script>
                        document.write(new Date().getFullYear());
                    </script> {{ __('message.all_rights_reserved') }}
                </p>
            </div>
        </div>
    </div>
</footer>
</div>

<!-- Common Modal always load its data using ajax call -->
@include('frontend.partials.modals')

<script src="{{ asset('external/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('external/js/jquery-migrate-3.0.1.min.js') }}"></script>
<script src="{{ asset('external/js/jquery-ui.js') }}"></script>
<script src="{{ asset('external/js/popper.min.js') }}"></script>
<script src="{{ asset('external/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('external/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('external/js/jquery.stellar.min.js') }}"></script>
<script src="{{ asset('external/js/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('external/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('external/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('external/js/aos.js') }}"></script>
<script src="{{ asset('external/js/mediaelement-and-player.min.js') }}"></script>
<script src="{{ asset('external/js/main.js') }}"></script>
<script>
    var BASE_URL = "{{ config('app.url') }}";
</script>
<script src="{{ asset('common/js/validations.js') }}"></script>
<script src="{{ asset('common/js/common.js') }}"></script>
<script src="{{ asset('external/js/frontend.js') }}"></script>

<script type="text/javascript">
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    })
    @if (SHOW_ADS)
        document.addEventListener('DOMContentLoaded', function() {
            $('#adsModal').modal('show');
        });
    @endif
</script>
</body>

</html>
