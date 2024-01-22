@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ _('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">Edit : {{ $category->name }}</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="/dashboard/category" class="theme-primary-btn btn btn-primary"><i
                    class="material-icons">arrow_back</i>&nbsp;{{ _('message.back') }}</a>

        </div>
    </div>
    <!--  Header BreadCrumb -->


    <div class="card bg-white">
        <div class="card-body mt-1 mb-5">

            <form action="{{ route('adminCatUpdate', [$category->id]) }}" method="post">
                @csrf


                <div class="form-group row">
                    <div class="col-md-2">{{ _('message.parent') }}</div>
                    <div class="col-md-4">
                        @php
                            $parent_id = SPS\Form::value('parent_id', $category);
                            $aOption = [];
                            foreach ($aParent as $item) {
                                $aOption[$item->id] = $item->name;
                            }
                            echo SPS\Form::select('parent_id', $aOption, $parent_id, ['class' => 'form-control']);
                        @endphp
                    </div>
                </div>


                <div class="form-group row">
                    <div class="col-md-2">{{ _('message.category_name') }}</div>
                    <div class="col-md-4">
                        <input type="text" name="name" value="{{ $category->name }}"
                            class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}">
                        @if ($errors->has('name'))
                            <div style="color:red">
                                <p class="mb-0">{{ $errors->first('name') }}</p>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="form-group pt-2 row">
                    <div class="col-md-2"></div>
                    <div class="col-md-4">
                        <button class="theme-primary-btn btn btn-success"
                            type="submit">{{ _('message.update category') }}</button>

                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection
