@extends('../admin/layouts.app')
@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('message.sub_category') }}</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href={{ route('adminSubCategoryCreate',[0]) }} class="theme-primary-btn btn btn-primary">
                <i class="material-icons">add</i>&nbsp;{{ __('message.create_new_sub_category') }}</a>
        </div>
    </div>
    <!--  Header BreadCrumb -->

    <!-- Users DataTable-->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card bg-white">
                <div class="card-body mt-3">
                    <div class="table-responsive">
                        <table id="usersTable" class="table table-striped table-borderless" style="width:100%">
                            <thead>
                                <tr>
                                    <th width="2%">{{ __('message.sl') }}</th>
                                    <th width="15%">{{ __('message.category') }}</th>
                                    <th width="*">{{ __('message.sub_category_name') }}</th>
                                    <th width="15%">{{ __('message.created_date') }}</th>                               
                                    <th width="10%">{{ __('message.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($aGrid as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item->category->name }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                {{ $item->created_at->diffForHumans() }}
                                            </span>
                                        </td>                                       
                                        <td>
                                            <a class="btn btn-sm btn-info"
                                                href="{{ route('adminSubCategoryCreate', [$item->id]) }}">
                                                <i class="material-icons">edit</i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#categoryDelete-{{ $item->id }}" type="button">
                                                <i class="material-icons">delete</i></button>

                                            <!-- Delete modal -->
                                            <div class="modal fade" id="categoryDelete-{{ $item->id }}"
                                                data-backdrop="static" data-keyboard="false" tabindex="-1"
                                                aria-labelledby="staticBackdropLabel-{{ $item->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-center"
                                                                id="staticBackdropLabel-{{ $item->id }}">Name:
                                                                {{ $item->name }}
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <h4> Do you want delete Sub Category?</h4>
                                                        </div>
                                                        <form action="{{ route('adminSubCategoryDelete', [$item->id]) }}"
                                                            method="POST">
                                                            @csrf
                                                            <div class="modal-footer">
                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">{{ __('message.cancel') }}</button>
                                                                <button type="submit"
                                                                    class="btn btn-danger">{{ __('message.delete') }}</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Users DataTable-->
@endsection
