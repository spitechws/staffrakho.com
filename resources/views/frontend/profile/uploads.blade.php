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
                    <input type="file" class="form-control" name="avatar" accept="image/*">
                </div>
                <div class="col-md-4">
                    <input type="file" accept="application/pdf" class="form-control" name="resume">
                </div>

                <div class="col-md-4">
                    <input type="file" class="form-control" name="cover_letter" accept="application/pdf">
                </div>
                <div class="col-md-12">
                    <button class="btn btn-success w-100 mt-3">{{ __('message.update') }}</button>
                   
                </div>
            </div>
        </form>
    </div>
</div>
