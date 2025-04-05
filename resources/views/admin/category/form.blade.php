@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ __('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">
                    @if ($model->name)
                        Edit {{ $model->name }}
                    @else
                        Add
                    @endif
                </li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="/dashboard/category" class="theme-primary-btn btn btn-primary"><i
                    class="material-icons">arrow_back</i>&nbsp;{{ __('message.back') }}</a>

        </div>
    </div>
    <!--  Header BreadCrumb -->


    <div class="card bg-white">
        <div class="card-body mt-1 mb-5">

            <form action="{{ route('adminCategoryStore', [$model->id]) }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-group row">
                    <div class="col-md-2">Category</div>
                    <div class="col-md-4">
                        <input type="text" name="name" value="{{ $model->name }}"
                            class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}">
                        @if ($errors->has('name'))
                            <div style="color:red">
                                <p class="mb-0">{{ $errors->first('name') }}</p>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2"> {!! SPS\Form::label('Image', 'image', false) !!}</div>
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
                    <div class="col-md-4">
                        <button class="theme-primary-btn btn btn-success" type="submit">Save</button>

                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection
