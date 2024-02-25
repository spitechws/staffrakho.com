@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">
                        <i class="material-icons">home</i>Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('message.candidates') }}</li>
            </ol>
        </nav>
        {{-- <div class="create-item">
            <a href="#" class="theme-secondary-btn btn btn-secondary">
                <i class="material-icons">import_export</i>&nbsp;{{ __('message.export_candidate') }}</a>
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
                                    <th>{{ __('message.sl') }}</th>
                                    <th>{{ __('message.candidate_name') }}</th>
                                    <th>{{ __('message.email_verified') }}</th>
                                    <th>{{ __('message.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php $i = 0; ?>
                                @foreach ($candidates as $candidate)
                                    <?php $i++; ?>
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $candidate->name }}</td>
                                        <td>
                                            @if ($candidate->email_verified_at)
                                                <i class="material-icons  alert-success">check_circle</i>
                                            @else
                                                <i class="material-icons  alert-danger">close</i>
                                            @endif

                                        </td>
                                        <td>
                                            @if ($candidate->status == '0')
                                                <a class="badge badge-lg badge-danger text-white"
                                                    href="{{ route('adminCanToggle', [$candidate->id]) }}">{{ __('Deactive') }}</a>
                                            @else
                                                <a class="badge badge-lg badge-success text-white"
                                                    href="{{ route('adminCanToggle', [$candidate->id]) }}">{{ __('Active') }}</a>
                                            @endif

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
