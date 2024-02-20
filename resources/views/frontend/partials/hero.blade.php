<div id="app" class="site-blocks-cover overlay" style="background-image: url('external/images/hero_1.jpg');"
    data-aos="fade" data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12" data-aos="fade">
                <h1>{{ __('message.find_job') }}</h1>
                <form action="{{ route('alljobs') }}">
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <search-component></search-component>
                        </div>
                        <div class="col-md-3">
                            @php
                                $value = SPS\Form::value('category_id');
                                $aOption = ['' => '--Job Category--'];
                                foreach ($categories as $item) {
                                    $aOption[$item->id] = $item->name;
                                }
                                $extra = [
                                    'class' => 'form-control form-select',
                                ];
                                echo SPS\Form::select('category_id', $aOption, $value, $extra);
                            @endphp
                        </div>
                        <div class="col-md-3">
                            <input type="submit" class="btn btn-search btn-primary btn-block"
                                value={{ __('message.find') }}>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
