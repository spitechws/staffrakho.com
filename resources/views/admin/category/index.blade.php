@extends('../admin/layouts.app')
@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('message.category') }}</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href={{ route('adminCatCreate') }} class="theme-primary-btn btn btn-primary">
                <i class="material-icons">add</i>&nbsp;{{ __('message.create_new_category') }}</a>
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
                                    <th>{{ __('message.sl') }}</th>
                                    <th>{{ __('message.category') }}</th>
                                    <th>{{ __('message.created_date') }}</th>
                                    <th>{{ __('message.status') }}</th>
                                    <th>{{ __('message.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Function to build a nested array structure
                                function buildTree($items, $parentId = null)
                                {
                                    $branch = [];
                                
                                    foreach ($items as $item) {
                                        if ($item['parent_id'] == $parentId) {
                                            $children = buildTree($items, $item['id']);
                                            if ($children) {
                                                $item['children'] = $children;
                                            }
                                            $branch[] = $item;
                                        }
                                    }
                                
                                    return $branch;
                                }
                                
                                // Build the tree structure
                                $tree = buildTree($categories);
                                // Function to recursively render the table rows
                                function renderRows($categories)
                                {
                                    foreach ($categories as $item) {
                                        echo '<tr>';
                                        echo "<td>{$item['id']}</td>";
                                        echo "<td>{$item['name']}</td>";
                                        echo "<td>{$item['name']}</td>";
                                        echo "<td>{$item['name']}</td>";
                                        echo '</tr>';
                                        if (!empty($item['children'])) {
                                            renderRows($item['children']);
                                        }
                                    }
                                }
                                
                                // Render the table rows
                                renderRows($tree);
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Users DataTable-->
@endsection
