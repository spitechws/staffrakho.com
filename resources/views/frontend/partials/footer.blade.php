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
                    @php
                        $categoryJobs = App\Models\Category::has('jobs')->limit(5)->where('status', 1)->orderBy('name', 'asc')->get();
                    @endphp
                    @foreach ($categoryJobs as $cat)
                        <li><a href="{{ route('category.index', [$cat->id, $cat->slug]) }}">
                                {{ $cat->name }}({{ $cat->jobs->count() }})
                            </a></li>
                    @endforeach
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
<div class="modal fade" id="commonModal" tabindex="-1" aria-labelledby="commonModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commonModalLabel">Modal Title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

            </div>
        </div>
    </div>
    </form>
</div>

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

<script type="text/javascript">
    function submitForm(formId) {
        document.getElementById(formId).submit();
    }

    function loadCommonModal(ajaxUrl, modalTitle) {
        var modelId = '#commonModal';
        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            success: function(response) {
                $(modelId + ' .modal-title').html(modalTitle);
                $(modelId + ' .modal-body').html(response);

                // Remove previous modal instance if exists
                $(modelId).data('bs.modal', null);

                // Create new modal instance
                // Create new modal instance with options
                var myModal = new bootstrap.Modal($(modelId)[0], {
                    keyboard: true,
                    focus: true,
                    backdrop: 'static'
                });

                // Show the modal
                myModal.show();
            }
        });
    }


    document.addEventListener('DOMContentLoaded', function() {
        var mediaElements = document.querySelectorAll('video, audio'),
            total = mediaElements.length;

        for (var i = 0; i < total; i++) {
            new MediaElementPlayer(mediaElements[i], {
                pluginPath: 'https://cdn.jsdelivr.net/npm/mediaelement@4.2.7/build/',
                shimScriptAccess: 'always',
                success: function() {
                    var target = document.body.querySelectorAll('.player'),
                        targetTotal = target.length;
                    for (var j = 0; j < targetTotal; j++) {
                        target[j].style.visibility = 'visible';
                    }
                }
            });
        }
    });
</script>
</body>

</html>
