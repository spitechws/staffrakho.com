<div class="card mb-3">
    <div class="card-header">
        {{ __('message.work_experience') }}
        <span class="icon-plus link"
            onclick="loadCommonModal('{{ route('user.job_experience.add', [0]) }}', '{{ __('message.add_work_experience') }}')">
        </span>
    </div>
    <div class="card-body">
        <table class="table-sm table-bordered full-width-table table-responsive-sm">
            <thead>
                <tr>
                    <th width="5%">{{ __('message.sn') }}</th>
                    <th>{{ __('message.job_category') }}</th>
                    <th>{{ __('message.job_sub_category') }}</th>
                    <th>{{ __('message.shop_name') }}</th>
                    <th>{{ __('message.reason_for_change') }}</th>
                    <th>{{ __('message.role') }}</th>
                    <th>{{ __('message.duration') }}</th>
                    <th width="10%">{{ __('message.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($model->jobExperience as $item)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->subCategory->name }}</td>
                        <td>{{ $item->shop_name }}</td>
                        <td>{{ $item->reason_for_change }}</td>
                        <td>{{ $item->role }}</td>
                        <td>{{ configDate($item->from_date) }}-to-{{ configDate($item->to_date) }}</td>
                        <td class="action">
                            <span class="icon-pencil link"
                                onclick="loadCommonModal('{{ route('user.job_experience.add', [$item->id]) }}', '{{ __('message.edit_family_member') }}')">
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
