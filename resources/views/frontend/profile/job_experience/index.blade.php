<div class="card mb-3">
    <div class="card-header">
       <div class="row">
        <div class="col-md-6 col-12">
            {{ __('message.work_experience') }}
        </div>
        <div class="col-md-6 col-12 text-end">
            <button type="button" class="btn btn-primary"
                onclick="loadCommonModal('{{ route('user.job_experience.add', [0]) }}', '{{__('message.add_work_experience')}}')">+{{__('message.add')}}</button>
        </div>
       </div>
    </div>
    <div class="card-body">
        <table class="table-borderless full-width-table table-responsive-sm">
            <thead>
                <tr>
                    <th>{{ __('message.sn') }}</th>
                    <th>{{ __('message.job_category') }}</th>
                    <th>{{ __('message.job_sub_category') }}</th>
                    <th>{{ __('message.shop_name') }}</th>
                    <th>{{ __('message.reason_for_change') }}</th>
                    <th>{{ __('message.role') }}</th>
                    <th>{{ __('message.duration') }}</th>
                    <th>{{ __('message.action') }}</th>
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
                        <td>{{ $item->from_date }}-to-{{ $item->to_date }}</td>
                        <td>{{ $item->role }}</td>
                        <td>
                            <button type="button" class="btn btn-warning"
                                onclick="loadCommonModal('{{ route('user.job_experience.add', [$item->id]) }}', '{{__('message.edit_family_member')}}')">
                                {{ __('message.edit') }}
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>