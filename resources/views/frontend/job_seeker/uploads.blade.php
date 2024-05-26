<div class="card mb-3">
    <div class="card-header">{{__('message.uploads')}}</div>
    <div class="card-body p-0 text-center">
        <form id="form1" action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row p-3">
                <div class="col-md-4 text-left">
                    <label for="avatar">{{__('message.profile_photo')}}</label>
                    <input type="file" name="avatar" accept="image/*" onchange="submitForm('form1')">
                </div>
                <div class="col-md-4 text-left">
                    <label for="resume">{{ __('message.resume_update') }}
                        @if (!empty($model->resume))
                            <a href="{{ download($model->resume) }}">{{ __('message.download') }}</a>
                        @endif
                    </label>
                    <input type="file" accept="application/pdf" name="resume" onchange="submitForm('form1')">
                </div>

                {{-- <div class="col-md-4 text-left">
                    <label for="cover_letter">{{ __('message.cover_letter_update') }}
                        @if (!empty($model->resume))
                            <a href="{{ download($model->cover_letter) }}">{{ __('message.download') }}</a>
                        @endif
                    </label>
                    <input type="file" name="cover_letter" accept="application/pdf" onchange="submitForm('form1')">
                </div> --}}
            </div>
        </form>
    </div>
</div>
