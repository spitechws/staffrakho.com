@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Activity Logs</li>
            </ol>
        </nav>
    </div>
    <!--  Header BreadCrumb -->

    <!-- Filters -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card bg-white">
                <div class="card-header">
                    <h5>Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('adminActivityLogs') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Module</label>
                                    <select name="module" class="form-control">
                                        <option value="">All Modules</option>
                                        @foreach($modules as $module)
                                            <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                                                {{ ucfirst($module) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>User Type</label>
                                    <select name="user_type" class="form-control">
                                        <option value="">All User Types</option>
                                        @foreach($userTypes as $type)
                                            <option value="{{ $type }}" {{ request('user_type') == $type ? 'selected' : '' }}>
                                                {{ ucfirst($type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Action</label>
                                    <select name="action" class="form-control">
                                        <option value="">All Actions</option>
                                        @foreach($actions as $action)
                                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                                {{ $action }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date To</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>User Search</label>
                                    <input type="text" name="user_search" class="form-control" placeholder="Name or Email" value="{{ request('user_search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Route Search</label>
                                    <input type="text" name="route_search" class="form-control" placeholder="Route name" value="{{ request('route_search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                        <a href="{{ route('adminActivityLogs') }}" class="btn btn-secondary">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Logs DataTable-->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card bg-white">
                <div class="card-body mt-3">
                    <div class="table-responsive">
                        <table id="activityLogsTable" class="table table-striped table-borderless" style="width:100%">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>User</th>
                                    <th>User Type</th>
                                    <th>Module</th>
                                    <th>Action</th>
                                    <th>Route</th>
                                    <th>IP Address</th>
                                    <th>Status</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = ($activityLogs->currentPage() - 1) * $activityLogs->perPage(); ?>
                                @foreach ($activityLogs as $log)
                                    <?php $i++; ?>
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>
                                            @if($log->user_name)
                                                <strong>{{ $log->user_name }}</strong><br>
                                                <small class="text-muted">{{ $log->user_email }}</small>
                                            @else
                                                <span class="text-muted">Guest</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->user_type)
                                                <span class="badge badge-lg badge-info text-white">{{ ucfirst($log->user_type) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-lg badge-secondary text-white">{{ ucfirst($log->module) }}</span>
                                        </td>
                                        <td>
                                            @if($log->action == 'GET')
                                                <span class="badge badge-lg badge-primary text-white">{{ $log->action }}</span>
                                            @elseif($log->action == 'POST')
                                                <span class="badge badge-lg badge-success text-white">{{ $log->action }}</span>
                                            @elseif($log->action == 'PUT' || $log->action == 'PATCH')
                                                <span class="badge badge-lg badge-warning text-black">{{ $log->action }}</span>
                                            @elseif($log->action == 'DELETE')
                                                <span class="badge badge-lg badge-danger text-white">{{ $log->action }}</span>
                                            @else
                                                <span class="badge badge-lg badge-secondary text-white">{{ $log->action }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ Str::limit($log->route, 40) }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $log->ip_address }}</small>
                                        </td>
                                        <td>
                                            @if($log->status_code >= 200 && $log->status_code < 300)
                                                <span class="badge badge-lg badge-success text-white">{{ $log->status_code }}</span>
                                            @elseif($log->status_code >= 300 && $log->status_code < 400)
                                                <span class="badge badge-lg badge-info text-white">{{ $log->status_code }}</span>
                                            @elseif($log->status_code >= 400)
                                                <span class="badge badge-lg badge-danger text-white">{{ $log->status_code }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ configDatetime($log->created_at) }}</small>
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-info" href="{{ route('adminActivityLogShow', $log->id) }}" title="View Details">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $activityLogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Activity Logs DataTable-->
@endsection

