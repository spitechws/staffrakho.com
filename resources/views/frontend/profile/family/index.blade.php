<div class="card mb-3">
    <div class="card-header">
        {{ __('message.family_background') }}
        <span class="icon-plus link"
            onclick="loadCommonModal('{{ route('user.family.add', [0]) }}', '{{__('message.add_family_member')}}')">
        </span>
    </div>
    <div class="card-body">
           <table class="table-sm table-bordered full-width-table table-responsive-sm">
            <thead>
                <tr>
                    <th width="5%">{{ __('message.sn') }}</th>
                    <th>{{ __('message.name') }}</th>
                    <th>{{ __('message.relation') }}</th>
                    <th>{{ __('message.living_with_you') }}</th>
                    <th width="10%">{{ __('message.action') }}</th>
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
                        <td>{{ RELATIONS_ARRAY[$item->relation] }}</td>
                        <td>{{ $item->living_with_you }}</td>
                        <td class="action">
                            <span class="icon-pencil link"
                                onclick="loadCommonModal('{{ route('user.family.add', [$item->id]) }}', '{{__('message.edit_family_member')}}')">
                               </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>