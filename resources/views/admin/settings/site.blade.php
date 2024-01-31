<div class="tab-pane fade show active" id="site-setting" role="tabpanel" aria-labelledby="tab-site-setting">
    <form method="post" enctype="multipart/form-data">
        @csrf

        @foreach (SETTINGS as $key => $value)
            <div class="form-group row">
                <div class="col-md-3 text-right">
                    {!! SPS\Form::label(__('message.' . $key), $key, true) !!}
                </div>
                <div class="col-md-6">
                    @php
                        $value = config('global.' . $key);
                        echo SPS\Form::input($key, $value, ['class' => 'form-control']);
                    @endphp
                    {!! SPS\Form::error($errors, $key) !!}
                </div>
            </div>
        @endforeach
        <div class="form-group pt-2 row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <button class="theme-primary-btn btn btn-success"
                    type="submit">{{ __('message.update settings') }}</button>
            </div>
        </div>
    </form>
</div>
