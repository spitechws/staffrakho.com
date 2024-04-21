<form id="photos_form" action="{{ route('company.photo.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div class="card mb-3">
        <div class="card-header">{{ __('message.logo_banner') }}</div>
        <div class="card-body p-0 text-center">

            <div class="row p-3">
                <div class="col-md-4 text-left">
                    <div>Logo</div>
                    {{ showImage($model->logo) }}
                    <input type="file" name="logo" accept="image/*" onchange="submitForm('photos_form')">
                </div>

                <div class="col-md-4 text-left">
                    <div>Banner</div>
                    {{ showImage($model->banner) }}
                    <input type="file" name="banner" accept="image/*" onchange="submitForm('photos_form')">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">{{ __('message.interior_photos') }}</div>
        <div class="card-body p-0 text-center">
            <div class="row p-3">
                <div class="col-md-4 text-left">
                    <div>Photo1</div>
                    {{ showImage($model->photo1) }}
                    <input type="file" name="photo1" accept="image/*" onchange="submitForm('photos_form')">
                </div>

                <div class="col-md-4 text-left">
                    <div>Photo2</div>
                    {{ showImage($model->photo2) }}
                    <input type="file" name="photo2" accept="image/*" onchange="submitForm('photos_form')">
                </div>

                <div class="col-md-4 text-left">
                    <div>Photo3</div>
                    {{ showImage($model->photo3) }}
                    <input type="file" name="photo3" accept="image/*" onchange="submitForm('photos_form')">
                </div>
            </div>

        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">{{ __('message.exterior_photos') }}</div>
        <div class="card-body p-0 text-center">

            <div class="row p-3">
                <div class="col-md-4 text-left">
                    <div>Photo1</div>
                    {{ showImage($model->photo4) }}
                    <input type="file" name="photo4" accept="image/*" onchange="submitForm('photos_form')">
                </div>

                <div class="col-md-4 text-left">
                    <div>Photo2</div>
                    {{ showImage($model->photo5) }}
                    <input type="file" name="photo5" accept="image/*" onchange="submitForm('photos_form')">
                </div>

                <div class="col-md-4 text-left">
                    <div>Photo3</div>
                    {{ showImage($model->photo6) }}
                    <input type="file" name="photo6" accept="image/*" onchange="submitForm('photos_form')">
                </div>
            </div>
        </div>
    </div>

</form>
