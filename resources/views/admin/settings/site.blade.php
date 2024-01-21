<div class="tab-pane fade show active" id="site-setting" role="tabpanel" aria-labelledby="tab-site-setting">
    <form action="">
        <div class="form-group row">
            <div class="col-md-2 text-right">{{ __('message.site_name') }}</div>
            <div class="col-md-4">
                <input id="name" type="text" placeholder="App Name" class="form-control" name="name"
                    value="" autofocus="">
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-2 pt-5 text-right">{{ __('message.upload Website Logo') }}</div>
            <div class="col-md-4">
                <div class="set_thumb">

                    <div id='settings-logo'>
                        <img id="preview-thumb"
                            align='middle'src="{{ asset('backend/assets/images/icons/favicon.png') }}" alt="your image"
                            title='' />
                    </div>
                    <div class="fileUploadInput">
                        <input type="file" id="file-input-logo" />
                        <button class="input-file-btn"><i class="material-icons"> cloud_upload
                            </i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group pt-2 row">
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <button class="theme-primary-btn btn btn-success"
                    type="button">{{ __('message.update settings') }}</button>
            </div>
        </div>



    </form>
</div>
