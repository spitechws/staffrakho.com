@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ __('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">Create New</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="/dashboard/cms" class="theme-primary-btn btn btn-primary"><i
                    class="material-icons">arrow_back</i>&nbsp;Back</a>

        </div>
    </div>
    <!--  Header BreadCrumb -->


    <div class="card bg-white">
        <div class="card-body mt-5 mb-5">

            <form action="{{ route('adminCMSStore', [$model->id ?? 0]) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Page Name', 'page_name', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('page_name', $model);
                            echo SPS\Form::input('page_name', $value,['readonly'=>'readonly']);
                            echo SPS\Form::error($errors, 'page_name');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Title', 'page_title', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('page_title', $model);
                            echo SPS\Form::input('page_title', $value);
                            echo SPS\Form::error($errors, 'page_title');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Device', 'device', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('device', $model);
                            $aOption = CMS_DEVICE;                           
                            echo SPS\Form::select('device', $aOption, $value);
                            echo SPS\Form::error($errors, 'device');
                        @endphp
                    </div>
                </div>


                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Description', 'page_content', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('page_content', $model);
                            echo SPS\Form::textarea('page_content', $value);
                            echo SPS\Form::error($errors, 'page_content');
                        @endphp
                        {{ fullCkeditor('page_content', '100%', '500') }}
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Image', 'image',false) !!}</div>
                    <div class="col-md-3">
                        @php
                            $value = SPS\Form::value('image', $model);
                            echo SPS\Form::input('image', $value, ['type' => 'file']);
                            echo SPS\Form::error($errors, 'image');
                        @endphp
                    </div>
                    @if (!empty($model->image))
                        <div class="col-md-3">
                            {{ showImage($model->image) }}
                        </div>
                    @endif
                </div>               

                <div class="form-group pt-2 row">
                    <div class="col-md-2"></div>
                    <div class="col-md-7">
                        <button class="theme-primary-btn btn btn-success" type="submit">Save</button>

                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection
