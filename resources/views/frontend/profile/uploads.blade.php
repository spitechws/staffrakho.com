<div class="card mb-3">
    <div class="card-header">
        Uploads
    </div>

    <div class="card-body p-0 text-center">
        <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-4">
                    @if (!empty(Auth::user()->profile->avatar))
                        <img src="{{ asset('uploads/avatar') }}/{{ Auth::user()->profile->avatar }}"
                            style="width:100px; height:100px;border-radius:100px;object-fit: cover; margin:0px auto"
                            class="border  mb-3" alt="">
                    @else
                        <img src="https://i.pravatar.cc/150" style="width:100px;border-radius:100px; margin:0px auto"
                            class="border  mb-3" alt="">
                    @endif
                    <input type="hidden" name="avatar" value="avatar">
                    <input type="file" class="form-control" name="avatar">
                    <button class="btn btn-success w-100 mt-3">Update</button>

                    {{ formError($errors, 'logo') }}

                    {{ formMessage('logo') }}


                    @if (Session::has('avatar'))
                        <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                            {{ Session::get('avatar') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <input type="file" accept="application/pdf" class="form-control" name="resume">
                    <button class="btn btn-success w-100 mt-3">Update</button>
                    @if (Session::has('resume'))
                        <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                            <strong>Wow !</strong> {{ Session::get('resume') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    {{ formError($errors, 'resume') }}

                    {{ formMessage('resume') }}
                </div>

                <div class="col-md-4">
                    <input type="file" class="form-control,form-select" name="cover_letter">
                    <button class="btn btn-success w-100 mt-3">{{ __('message.update') }}</button>

                    @if (Session::has('coverletter'))
                        <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                            <strong>Wow !</strong> {{ Session::get('coverletter') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    {{ formError($errors, 'cover_letter') }}

                    {{ formMessage('cover_letter') }}
                </div>

            </div>
        </form>
    </div>
</div>
