@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a></li>

                <li class="breadcrumb-item active" aria-current="page">Add/Edit</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="{{ route('adminMessage') }}" class="theme-primary-btn btn btn-primary">
                <i class="material-icons">arrow_back</i>&nbsp;Back</a>
        </div>
    </div>
    <!--  Header BreadCrumb -->


    <div class="card bg-white">
        <div class="card-body mt-1 mb-5">

            <form action="{{ route('adminMessageStore', [isset($model->id) ? $model->id : 0]) }}" method="post">
                @csrf

                <div class="form-group row">
                    <div class="col-md-2">Category<span class="required">*</span></div>
                    <div class="col-md-6">
                        @php
                            $value = SPS\Form::value('category', $model);
                            echo SPS\Form::select('category', MESSAGE_GROUP, $value);
                            echo SPS\Form::error($errors, 'category');
                        @endphp
                    </div>
                </div>              


                <div class="form-group row">
                    <div class="col-md-2">Title<span class="required">*</span></div>
                    <div class="col-md-6">
                        @php
                            $value = SPS\Form::value('title', $model);
                            echo SPS\Form::input('title', $value);
                            echo SPS\Form::error($errors, 'title');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2">Message<span class="required">*</span></div>
                    <div class="col-md-6">
                        @php
                            $value = SPS\Form::value('message', $model);
                            echo SPS\Form::textarea('message', $value);
                            echo SPS\Form::error($errors, 'message', ['validate' => 'Required', 'rows' => '10']);
                        @endphp
                    </div>
                </div>               

                <div class="form-group pt-2 row">
                    <div class="col-md-2"></div>
                    <div class="col-md-6">
                        <button class="theme-primary-btn btn btn-success" type="submit">Send Message</button>
                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection
