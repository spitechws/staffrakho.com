<div class="card mb-3">
    <div class="card-header">
        Uploads
    </div>

    <div class="card-body p-0 text-center">
        <form id="form1" action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-4">
                    <label for="avatar">Profile Photo Upload</label>
                    <input type="file" class="form-control" name="avatar" accept="image/*"
                        onchange="submitForm('form1')">
                </div>
                <div class="col-md-4">
                    <label for="resume">Resume Update
                        @if (!empty($model->resume))
                            <a href="{{ download($model->resume) }}">Download</a>
                        @endif
                    </label>
                    <input type="file" accept="application/pdf" class="form-control" name="resume"
                        onchange="submitForm('form1')">
                </div>

                <div class="col-md-4">
                    <label for="cover_letter">Cover Letter Update
                        @if (!empty($model->resume))
                            <a href="{{ download($model->cover_letter) }}">Download</a>
                        @endif
                    </label>
                    <input type="file" class="form-control" name="cover_letter" accept="application/pdf"
                        onchange="submitForm('form1')">
                </div>
            </div>
        </form>
    </div>
</div>
