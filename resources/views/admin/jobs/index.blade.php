@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a></li>

                <li class="breadcrumb-item active" aria-current="page">Jobs</li>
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
                        <table id="usersTable" class="table table-striped table-borderless" style="width:100%">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Job Title</th>
                                    <th>Is Featured</th>
                                    <th>Created On</th>
                                    <th>Job Expiry Date</th>
                                    <th>Job Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>


                                <?php $i = 0; ?>
                                @foreach ($jobs as $job)
                                    <?php $i++; ?>


                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $job->title }}</td>
                                        <td>
                                            @if ($job->featured == '0')
                                                <a class="badge badge-lg badge-secondary text-white"
                                                    href="{{ route('adminJobFeatureToggle', [$job->id]) }}">{{ __('Make Featured') }}</a>
                                            @else
                                                <a class="badge badge-lg badge-success text-white"
                                                    href="{{ route('adminJobFeatureToggle', [$job->id]) }}">{{ __('Featured') }}</a>
                                            @endif

                                        </td>
                                        <td><span
                                                class="badge badge-lg badge-info text-white">{{ date('F d, Y', strtotime($job->crated_at)) }}</span>
                                        </td>

                                        <td> <span
                                                class="badge badge-lg badge-warning text-black">{{ date('F d, Y', strtotime($job->last_date)) }}</span>
                                        </td>

                                        <td style="width: 8%"> <span
                                                class="badge badge-lg badge-secondary text-white">{{ Str::ucfirst($job->type) }}</span>
                                        </td>

                                        <td>
                                            @if ($job->status == '0')
                                                <a class="badge badge-lg badge-danger text-white"
                                                    href="{{ route('adminJobToggle', [$job->id]) }}">{{ __('Draft') }}</a>
                                            @else
                                                <a class="badge badge-lg badge-success text-white"
                                                    href="{{ route('adminJobToggle', [$job->id]) }}">{{ __('Active') }}</a>
                                            @endif

                                        </td>
                                        <td style="width: 18%">
                                            <a class="btn btn-sm btn-secondary"
                                                href="{{ route('adminShow', [$job->id]) }}"><i
                                                    class="material-icons">remove_red_eye</i> </a>
                                            <a class="btn btn-sm btn-info" href="{{ route('adminEdit', [$job->id]) }}"><i
                                                    class="material-icons">edit</i></a>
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
