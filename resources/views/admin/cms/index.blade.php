@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ __('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="{{ route('adminCMSCreate', [0]) }}" class="theme-primary-btn btn btn-primary"><i
                    class="material-icons">add</i>&nbsp;Create New</a>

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
                                    <th width="2%">SN</th>
                                    <th width="5%">Image</th>
                                    <th width="15%">Page Name</th>
                                    <th width="*">Title</th>
                                    <th width="10%">Device</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php $i = 0; ?>
                                @foreach ($aGrid as $row)
                                    <?php $i++; ?>
                                    <tr>
                                        <td>{{ $i }}</td>                                        
                                        <td>{{ showImage($row->image) }}</td>
                                        <td>{{ $row->page_name }}</td>
                                        <td>{{ $row->page_title }}</td>
                                        <td>{{ CMS_DEVICE[$row->device] }}</td>
                                        <td style="width: 18%">
                                            <a class="btn btn-sm btn-info" href="{{ route('adminCMSCreate', [$row->id]) }}">
                                                <i class="material-icons">edit</i></a>

                                            <button class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#cmsDelete-{{ $row->id }}" type="button"><i
                                                    class="material-icons">delete</i></button>

                                            <!-- Delete modal -->
                                            <div class="modal fade" id="cmsDelete-{{ $row->id }}"
                                                data-backdrop="static" data-keyboard="false" tabindex="-1"
                                                aria-labelledby="staticBackdropLabel-{{ $row->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-center"
                                                                id="staticBackdropLabel-{{ $row->id }}">
                                                                {{ $row->title }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <h4> {{ __('message.do_you_want_to_move_post_trash') }}?</h4>
                                                        </div>
                                                        <form action="{{ route('adminCMSDelete') }}" method="POST">
                                                            @csrf
                                                            <div class="modal-footer">
                                                                <input type="hidden" name="id"
                                                                    value="{{ $row->id }}">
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
