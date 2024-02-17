<div class="card mb-3">
    <div class="card-header">
       <div class="row">
        <div class="col-md-6 col-12">
            {{ __('message.work_experience') }}
        </div>
        <div class="col-md-6 col-12 text-end">
            <button type="button" class="btn btn-primary"
                onclick="loadCommonModal('{{ route('user.work_experience.add', [0]) }}', '{{__('message.add_work_experience')}}')">+{{__('message.add')}}</button>
        </div>
       </div>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <thead>
                <tr>
                    <th>{{ __('message.sn') }}</th>
                    <th>{{ __('message.job_category') }}</th>
                    <th>{{ __('message.job_sub_category') }}</th>
                    <th>{{ __('message.experience') }}</th>
                    <th>{{ __('message.shop_name') }}</th>
                    <th>{{ __('message.reason_for_change') }}</th>
                    <th>{{ __('message.salary') }}</th>
                    <th>{{ __('message.duration') }}</th>
                    <th>{{ __('message.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($model->family as $item)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->relation }}</td>
                        <td>{{ $item->living_with_you }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->name }}</td>
                        <td>
                            <button type="button" class="btn btn-warning"
                                onclick="loadCommonModal('{{ route('user.work_experience.add', [$item->id]) }}', '{{__('message.edit_family_member')}}')">
                                {{ __('message.edit') }}
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>