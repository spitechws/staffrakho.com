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
        {{-- <div class="create-item">
            <a href="#" class="theme-primary-btn btn btn-primary"><i class="material-icons">add</i>&nbsp;Create new
                employers</a>
            <a href="#" class="theme-secondary-btn btn btn-secondary"><i
                    class="material-icons">import_export</i>&nbsp;Export employers</a>          

        </div> --}}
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
                                    <th>SL</th>
                                    <th>{{ __('message.company_name') }}</th>
                                    <th>{{ __('message.email_verified') }}</th>
                                    <th>{{ __('message.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0; ?>
                                @foreach ($employers as $employer)
                                    <?php $i++; ?>
                                    @if (!empty($employer->company))
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $employer->company->cname }}</td>
                                            <td>
                                                @if ($employer->email_verified_at)
                                                    <i class="material-icons  alert-success">check_circle</i>
                                                @else
                                                    <i class="material-icons  alert-danger">close</i>
                                                @endif

                                            </td>
                                            <td>
                                                @if ($employer->status == '0')
                                                    <a class="badge badge-lg badge-danger text-white"
                                                        href="{{ route('employerToggle', [$employer->id]) }}">{{ __('Deactive') }}</a>
                                                @else
                                                    <a class="badge badge-lg badge-success text-white"
                                                        href="{{ route('employerToggle', [$employer->id]) }}">{{ __('Active') }}</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Users DataTable-->
@endsection
