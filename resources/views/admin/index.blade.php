@extends('../admin/layouts.app')

@section('content')
    <!-- Dashboard Statistics Cards -->
    <div class="row">
        @if (count($users) > 0)
            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 mb-3">
                <div class="card text-white bg-info o-hidden h-100">
                    <div class="card-body pt-3 pb-3 d-flex align-items-center">
                        <div class="card-body-icon">
                            <i class="material-icons text-white" style="font-size: 2.5rem;">group</i>
                        </div>
                        <div class="ml-3">
                            <h4 class="mb-0">( {{ count($users) }} )</h4>
                            <small>Total Candidates</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (count($activeJobs) > 0)
            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 mb-3">
                <div class="card text-white bg-primary o-hidden h-100">
                    <div class="card-body pt-3 pb-3 d-flex align-items-center">
                        <div class="card-body-icon">
                            <i class="material-icons text-white" style="font-size: 2.5rem;">business_center</i>
                        </div>
                        <div class="ml-3">
                            <h4 class="mb-0">( {{ count($activeJobs) }} )</h4>
                            <small>Active Jobs</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (count($companies) > 0)
            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 mb-3">
                <div class="card text-white bg-danger o-hidden h-100">
                    <div class="card-body pt-3 pb-3 d-flex align-items-center">
                        <div class="card-body-icon">
                            <i class="material-icons text-white" style="font-size: 2.5rem;">business</i>
                        </div>
                        <div class="ml-3">
                            <h4 class="mb-0">( {{ count($companies) }} )</h4>
                            <small>Employers</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (count($featuredJobs) > 0)
            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 mb-3">
                <div class="card text-white bg-success o-hidden h-100">
                    <div class="card-body pt-3 pb-3 d-flex align-items-center">
                        <div class="card-body-icon">
                            <i class="material-icons text-white" style="font-size: 2.5rem;">favorite</i>
                        </div>
                        <div class="ml-3">
                            <h4 class="mb-0">( {{ count($featuredJobs) }} )</h4>
                            <small>Featured Jobs</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card text-white o-hidden h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body pt-3 pb-3 d-flex align-items-center">
                    <div class="card-body-icon">
                        <i class="material-icons text-white" style="font-size: 2.5rem;">person_pin</i>
                    </div>
                    <div class="ml-3">
                        <h4 class="mb-0">( {{ $activeUniqueUsers ?? 0 }} )</h4>
                        <small>Active Users</small>
                        <div><small class="text-white-50" style="font-size: 0.7rem;">This Month</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Dashboard Statistics Cards -->

    <div class="row mt-2">

        <div class="col-md-4">
            <div class="card">
                <div class="card-header py-2">Statistics Overview</div>
                <div class="card-body py-3">
                    <div class="chart-container" style="height: 250px;">
                        <canvas id="totalCount"></canvas>
                    </div>
                </div>
            </div>
        </div>

        @if (count($weeklyUsers) > 0)
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header py-2">{{ __('message.recent_candidates') }}</div>
                    <div class="card-body pt-2 pb-2 border-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Verified</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($weeklyUsers as $user)
                                        <tr>
                                            <td>{{ Str::limit($user->name, 20) }}</td>
                                            <td><small>{{ $user->created_at->diffForHumans() }}</small></td>
                                            <td>
                                                @if ($user->email_verified_at)
                                                    <i class="material-icons text-success" style="font-size: 18px;">check_circle</i>
                                                @else
                                                    <i class="material-icons text-danger" style="font-size: 18px;">close</i>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (count($weeklyEmployee) > 0)
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header py-2">Recent Employers</div>
                    <div class="card-body pt-2 pb-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Verified</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($weeklyEmployee as $user)
                                        @if (!empty($user->company->cname))
                                            <tr>
                                                <td>{{ Str::limit($user->company->cname, 20) }}</td>
                                                <td><small>{{ $user->created_at->diffForHumans() }}</small></td>
                                                <td>
                                                    @if ($user->email_verified_at)
                                                        <i class="material-icons text-success" style="font-size: 18px;">check_circle</i>
                                                    @else
                                                        <i class="material-icons text-danger" style="font-size: 18px;">close</i>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif





    </div>

    <div class="row mt-2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header py-2">Weekly Visitor Statistics</div>
                <div class="card-body py-3">
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="weekly-visitor"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--====== Chart.min js ======-->
    <script src="{{ asset('backend/assets/js/Chart.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/chartfunction.js') }}"></script>


    <script>
        // Fetch your data from the server
        const data = {
            employes: {{ $companies ? count($companies) : 0 }},
            users: {{ $users ? count($users) : 0 }},
            jobs: {{ $activeJobs ? count($activeJobs) : 0 }}
        };


        // Create the pie chart
        const ctx = document.getElementById('totalCount').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Employes', 'Users', 'Jobs'],
                datasets: [{
                    data: [data.employes, data.users, data.jobs],
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
                }]
            }
        });


        const weeklyVisitor = document.getElementById('weekly-visitor');

        new Chart(weeklyVisitor, {
            type: 'line',
            data: {
                labels: ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                datasets: [{
                    label: 'Weekly Visitor',
                    data: [3, 0, 3, 2, 4, 3, 2],
                    borderWidth: 1,
                    backgroundColor: ['#17a2b8', '#ffc107', '#28a745', '#dc3545', '#007bff', '#6c757d',
                        '#343a40'
                    ]
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>





@endsection
