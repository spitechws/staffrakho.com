@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('adminActivityLogs') }}">Activity Logs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Log Details</li>
            </ol>
        </nav>
    </div>
    <!--  Header BreadCrumb -->

    <!-- Activity Log Details -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card bg-white">
                <div class="card-header">
                    <h5>Activity Log Details</h5>
                    <a href="{{ route('adminActivityLogs') }}" class="btn btn-sm btn-secondary float-right">
                        <i class="material-icons">arrow_back</i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">ID</th>
                                    <td>{{ $activityLog->id }}</td>
                                </tr>
                                <tr>
                                    <th>User</th>
                                    <td>
                                        @if($activityLog->user_name)
                                            <strong>{{ $activityLog->user_name }}</strong><br>
                                            <small class="text-muted">{{ $activityLog->user_email }}</small>
                                        @else
                                            <span class="text-muted">Guest</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>User Type</th>
                                    <td>
                                        @if($activityLog->user_type)
                                            <span class="badge badge-lg badge-info text-white">{{ ucfirst($activityLog->user_type) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Module</th>
                                    <td>
                                        <span class="badge badge-lg badge-secondary text-white">{{ ucfirst($activityLog->module) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Action</th>
                                    <td>
                                        @if($activityLog->action == 'GET')
                                            <span class="badge badge-lg badge-primary text-white">{{ $activityLog->action }}</span>
                                        @elseif($activityLog->action == 'POST')
                                            <span class="badge badge-lg badge-success text-white">{{ $activityLog->action }}</span>
                                        @elseif($activityLog->action == 'PUT' || $activityLog->action == 'PATCH')
                                            <span class="badge badge-lg badge-warning text-black">{{ $activityLog->action }}</span>
                                        @elseif($activityLog->action == 'DELETE')
                                            <span class="badge badge-lg badge-danger text-white">{{ $activityLog->action }}</span>
                                        @else
                                            <span class="badge badge-lg badge-secondary text-white">{{ $activityLog->action }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Route</th>
                                    <td><code>{{ $activityLog->route }}</code></td>
                                </tr>
                                <tr>
                                    <th>Method</th>
                                    <td><code>{{ $activityLog->method }}</code></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Status Code</th>
                                    <td>
                                        @if($activityLog->status_code >= 200 && $activityLog->status_code < 300)
                                            <span class="badge badge-lg badge-success text-white">{{ $activityLog->status_code }}</span>
                                        @elseif($activityLog->status_code >= 300 && $activityLog->status_code < 400)
                                            <span class="badge badge-lg badge-info text-white">{{ $activityLog->status_code }}</span>
                                        @elseif($activityLog->status_code >= 400)
                                            <span class="badge badge-lg badge-danger text-white">{{ $activityLog->status_code }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>IP Address</th>
                                    <td><code>{{ $activityLog->ip_address }}</code></td>
                                </tr>
                                <tr>
                                    <th>User Agent</th>
                                    <td><small>{{ $activityLog->user_agent }}</small></td>
                                </tr>
                                <tr>
                                    <th>Response Message</th>
                                    <td>
                                        @if($activityLog->response_message)
                                            <span class="text-danger">{{ $activityLog->response_message }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ configDatetime($activityLog->created_at) }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ configDatetime($activityLog->updated_at) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($activityLog->request_data)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h6>Request Data</h6>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <pre class="mb-0" style="max-height: 400px; overflow-y: auto;">{{ json_encode($activityLog->request_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Activity Log Details -->
@endsection

