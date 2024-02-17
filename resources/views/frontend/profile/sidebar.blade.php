<form action="{{ route('avatar') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header  mb-3">
            Avatar
        </div>
        @if (!empty(Auth::user()->profile->avatar))
            <img src="{{ asset('uploads/avatar') }}/{{ Auth::user()->profile->avatar }}"
                style="width:100px; height:100px;border-radius:100px;object-fit: cover; margin:0px auto"
                class="border  mb-3" alt="">
        @else
            <img src="https://i.pravatar.cc/150" style="width:100px;border-radius:100px; margin:0px auto"
                class="border  mb-3" alt="">
        @endif
        <div class="card-body p-0 text-center">
            <input type="hidden" name="avatar" value="avatar">
            <input type="file" class="form-control" name="avatar">
            <button class="btn btn-success w-100 mt-3">Update</button>

            {{ formError($errors, 'logo') }}

            {{ formMessage('logo') }}


            @if (Session::has('avatar'))
                <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                    {{ Session::get('avatar') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

        </div>
    </div>

</form>
<form action="{{ route('resume') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card mt-3">
        <div class="card-header">
            Update Resume
        </div>
        <div class="card-body">

            <input type="file" accept="application/pdf" class="form-control" name="resume">
            <button class="btn btn-success w-100 mt-3">Update</button>
            @if (Session::has('resume'))
                <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                    <strong>Wow !</strong> {{ Session::get('resume') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{ formError($errors, 'resume') }}

            {{ formMessage('resume') }}

        </div>
    </div>
</form>
<form action="{{ route('cover.letter') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card mt-3">
        <div class="card-header">
            Update Cover letter
        </div>
        <div class="card-body">
            <input type="file" class="form-control,form-select" name="cover_letter">
            <button class="btn btn-success w-100 mt-3">{{ __('message.update') }}</button>

            @if (Session::has('coverletter'))
                <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                    <strong>Wow !</strong> {{ Session::get('coverletter') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{ formError($errors, 'cover_letter') }}

            {{ formMessage('cover_letter') }}

        </div>
    </div>
</form>
<div class="card mt-3">
    <div class="card-header">
        {{ __('message.your_info') }}
    </div>
    <div class="card-body">
        <p>{{ __('message.name') }}: <strong
                class="badge bg-secondary badge-primary">{{ formValue($model, 'name') }}</strong></p>
        <p>{{ __('message.email') }}: <strong
                class="badge bg-secondary badge-primary">{{ formValue($model, 'email') }}</strong>
        </p>
        <p>{{ __('message.mobile') }}: <strong
                class="badge bg-secondary badge-primary">{{ formValue($model, 'phone') }} </strong>
        </p>
        <p>{{ __('message.address') }}: <strong class="badge bg-secondary badge-primary">
                {{ formValue($model, 'address') }}</strong> </p>
        <p>{{ __('message.gender') }}: <strong class="badge bg-secondary badge-primary">
                {{ formValue($model, 'gender') }}</strong> </p>
        <p> <strong class="badge bg-secondary badge-primary">{{ __('message.skills') }}:</strong>
            {{ formValue($model, 'experience') }} </p>
        <p><strong class="badge bg-secondary badge-primary"> {{ __('message.bio') }}: </strong>
            {{ formValue($model, 'bio') }} </p>
        <p>{{ __('message.member_on') }}: <strong class="badge bg-secondary badge-primary">
                {{ date('F d Y', strtotime(formValue($model, 'created_at'))) }}</strong> </p>

        @if (!empty(Auth::user()->profile->cover_letter))
            <p>{{ __('message.download_cover_letter') }}: <strong class="badge bg-info badge-primary"><a
                        class="text-white" target="_blank"
                        href="{{ url('storage/' . formValue($model, 'cover_letter')) }}">
                        {{ __('message.cover_letter') }}</a>
                </strong></p>
        @endif
        @if (!empty(Auth::user()->profile->resume))
            <p>{{ __('message.download_resume') }}:
                <strong class="badge bg-info badge-primary"><a class="text-white"target="_blank"
                        href="{{ url('storage/' . formValue($model, 'resume')) }}">{{ __('message.resume') }}</a>
                </strong>
            </p>
        @endif

    </div>
</div>
