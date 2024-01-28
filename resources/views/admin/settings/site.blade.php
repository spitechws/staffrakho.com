<div class="tab-pane fade show active" id="site-setting" role="tabpanel" aria-labelledby="tab-site-setting">
    <form method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group row">
            <div class="col-md-2 text-right">
                {!! SPS\Form::label(__('message.site_name'), 'site_name', true) !!}
            </div>
            <div class="col-md-4">
                @php
                    $value = config('global.site_name');
                    echo SPS\Form::input('site_name', $value, ['class' => 'form-control']);
                @endphp
                {!! SPS\Form::error($errors, 'site_name') !!}
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-2 text-right">
                {!! SPS\Form::label(__('message.about'), 'about', true) !!}
            </div>
            <div class="col-md-4">
                @php
                    $value = config('global.about');
                    echo SPS\Form::textarea('about', $value, ['class' => 'form-control']);
                @endphp
                {!! SPS\Form::error($errors, 'about') !!}
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-2 pt-5 text-right">{{ __('message.site_logo') }}</div>
            <div class="col-md-4">
                <div class="set_thumb">
                    <div id='settings-logo'>
                        {{ showImage(config('global.faviocn')) }}
                    </div>
                    <div class="fileUploadInput">
                        <input type="file" id="file-input-logo" />
                        <button class="input-file-btn">
                            <i class="material-icons"> cloud_upload</i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group pt-2 row">
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <button class="theme-primary-btn btn btn-success"
                    type="submit">{{ __('message.update settings') }}</button>
            </div>
        </div>
    </form>
</div>
