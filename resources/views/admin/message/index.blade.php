@extends('../admin/layouts.app')
@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Message</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href={{ route('adminMessageCreate', [0]) }} class="theme-primary-btn btn btn-primary">
                <i class="material-icons">add</i>&nbsp;Send New Message</a>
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
                                    <th width="*">Message Title</th>
                                    <th width="15%">Sent Date</th>
                                    <th width="10%">To</th>
                                    <th width="15%">Display Page</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($aGrid as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ getSubString($item->summary??'', 50) }}</td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                {{ $item->created_at->diffForHumans() }}
                                            </span>
                                        </td>
                                        <td>{{ $item->group }}</td>
                                        <td>{{ $item->page_display }}</td>
                                        <td>
                                            <a class="btn btn-sm btn-info"
                                                href="{{ route('adminMessageCreate', [$item->id]) }}">
                                                <i class="material-icons">edit</i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
