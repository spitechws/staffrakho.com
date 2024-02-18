<div class="card mb-3">
    <div class="card-header">
       <div class="row">
        <div class="col-md-6 col-12">
            {{ __('message.family_background') }}
        </div>
        <div class="col-md-6 col-12 text-end">
            <button type="button" class="btn btn-primary"
                onclick="loadCommonModal('{{ route('user.family.add', [0]) }}', '{{__('message.add_family_member')}}')">+{{__('message.add')}}</button>
        </div>
       </div>
    </div>
    <div class="card-body">
           <table class="table-sm full-width-table table-responsive-sm">
            <thead>
                <tr>
                    <th>{{ __('message.sn') }}</th>
                    <th>{{ __('message.name') }}</th>
                    <th>{{ __('message.relation') }}</th>
                    <th>{{ __('message.living_with_you') }}</th>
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
                        <td>
                            <button type="button" class="btn btn-warning"
                                onclick="loadCommonModal('{{ route('user.family.add', [$item->id]) }}', '{{__('message.edit_family_member')}}')">
                                {{ __('message.edit') }}
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>