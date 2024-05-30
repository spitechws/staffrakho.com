@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ __('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">Create New Post</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="/dashboard/post" class="theme-primary-btn btn btn-primary"><i
                    class="material-icons">arrow_back</i>&nbsp;Back to Posts</a>

        </div>
    </div>
    <!--  Header BreadCrumb -->


    <div class="card bg-white">
        <div class="card-body mt-5 mb-5">

            <form action="{{ route('adminPostStore', [$model->id ?? 0]) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Title', 'title', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('title', $model);
                            echo SPS\Form::input('title', $value);
                            echo SPS\Form::error($errors, 'title');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Category', 'category_id', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('category_id', $model);
                            $aOption = ['' => '-Select-'];
                            foreach ($aCategory as $row) {
                                $aOption[$row->id] = $row->name;
                            }
                            echo SPS\Form::select('category_id', $aOption, $value);
                            echo SPS\Form::error($errors, 'category_id');
                        @endphp
                    </div>
                </div>


                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Description', 'description', true) !!}</div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('description', $model);
                            echo SPS\Form::textarea('description', $value);
                            echo SPS\Form::error($errors, 'description');
                        @endphp
                        {{ fullCkeditor('description', '100%', '500') }}
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Thumbnail', 'post_thumbnail', true) !!}</div>
                    <div class="col-md-3">
                        @php
                            $value = SPS\Form::value('post_thumbnail', $model);
                            echo SPS\Form::input('post_thumbnail', $value, ['type' => 'file']);
                            echo SPS\Form::error($errors, 'post_thumbnail');
                        @endphp
                    </div>
                    @if (!empty($model->post_thumbnail))
                        <div class="col-md-3">
                            {{ showImage($model->post_thumbnail) }}
                        </div>
                    @endif
                </div>

                <div class="form-group row">
                    <div class="col-md-2">
                        {!! SPS\Form::label('Status', 'status', true) !!}
                    </div>
                    <div class="col-md-7">
                        @php
                            $value = SPS\Form::value('status', $model);
                            echo SPS\Form::select('status', STATUS_, $value);
                            echo SPS\Form::error($errors, 'status');
                        @endphp
                    </div>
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
