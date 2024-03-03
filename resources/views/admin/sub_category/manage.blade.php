@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ __('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">Add/Edit</li>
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

            <form action="{{ route('adminSubCategoryStore', [isset($model->id)?$model->id:0]) }}" method="post">
                @csrf

                <div class="form-group row">
                    <div class="col-md-2">{{ __('message.category_name') }}<span class="required">*</span></div>
                    <div class="col-md-4">
                        @php
                            $value = SPS\Form::value('category_id', $model);
                            $aOption=[];
                            foreach ($aCategory as $item) {
                                $aOption[$item->id]=$item->name;
                            }
                            echo SPS\Form::select('category_id', $aOption, $value);
                            echo SPS\Form::error($errors, 'category_id');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2">{{ __('message.sub_category_name') }}<span class="required">*</span></div>
                    <div class="col-md-4">
                        @php
                            $value = SPS\Form::value('name', $model);
                            echo SPS\Form::input('name',$value);
                            echo SPS\Form::error($errors, 'name',['validate'=>'Required']);
                        @endphp
                    </div>
                </div>

                <div class="form-group pt-2 row">
                    <div class="col-md-2"></div>
                    <div class="col-md-4">
                        <button class="theme-primary-btn btn btn-success"
                            type="submit">{{ __('message.save') }}</button>

                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection
