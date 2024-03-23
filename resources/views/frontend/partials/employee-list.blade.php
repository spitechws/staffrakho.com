@if (!empty($aProfile))
    @foreach ($aProfile as $row)
        <div class="row rounded border mb-3">
            <div class="col-md-1">
                {{ showImage($row->user->photo) }}
            </div>
            <div class="col-md-8 pl-5">
                <span class="bold">{{ $row->user->name }}</span>
            </div>
            <div class="col-md-1">
                <a href="{{ route('employeeProfile', [$row->user_id]) }}"
                    class="btn btn-primary">{{ __('message.view_profile') }}</a>
            </div>
        </div>
    @endforeach
@else
    <div class="text-left">{{ __('message.no_candidate_found') }}</div>
@endif
