@extends('../admin/layouts.app')
@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a></li>

                <li class="breadcrumb-item active" aria-current="page">Employers</li>
            </ol>
        </nav>

    </div>
    <!--  Header BreadCrumb -->

    <!-- Users DataTable-->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card bg-white">
                <div class="card-body mt-3">
                    <div class="table-responsive">
                        <table id="employerTable" class="data-table table table-striped table-borderless"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <td width="2%"><input type="checkbox" vlaue="all" id="selectAll" /></td>
                                    <th width="25%">Company</th>
                                    <th width="10%">Name</th>
                                    <th width="15%">Email</th>
                                    <th width="15%">Mobile</th>
                                    <th width="10%">Email Verified</th>
                                    <th width="10%">Status</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0; ?>
                                @foreach ($employers as $item)
                                    <?php $i++; ?>
                                    @if (!empty($item->company))
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td><input type="checkbox" class="rowCheckbox" value="{{ $item->id }}" />
                                            </td>
                                            <td>{{ $item->company->cname }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->email }}</td>
                                            <td>{{ $item->mobile }}</td>
                                            <td>
                                                @if ($item->email_verified_at)
                                                    <i class="material-icons  alert-success">check_circle</i>
                                                @else
                                                    <i class="material-icons  alert-danger">close</i>
                                                @endif

                                            </td>
                                            <td>
                                                @if ($item->status == '0')
                                                    <a class="badge badge-lg badge-danger text-white"
                                                        href="{{ route('employerToggle', [$item->id]) }}">{{ __('Deactive') }}</a>
                                                @else
                                                    <a class="badge badge-lg badge-success text-white"
                                                        href="{{ route('employerToggle', [$item->id]) }}">{{ __('Active') }}</a>
                                                @endif
                                            </td>
                                            <td>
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
                                                                <h4> Do you want to delete Employer?</h4>
                                                            </div>
                                                            <form action="{{ route('adminEmployerDelete', [$item->id]) }}"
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
                                    @endif
                                @endforeach
                        </table>
                        <div class="table-bottom-actions">
                            <select id="bulkAction" class="form-select">
                                <option value="">Bulk Actions</option>
                                <option value="delete">Delete Selected</option>
                            </select>
                            <button id="applyAction" class="btn btn-sm btn-danger">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Users DataTable-->
@endsection
