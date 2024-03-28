@if ($aProfile->isNotEmpty())
    @foreach ($aProfile as $row)
        <div class="row rounded border mb-3">
            <div class="col-md-1 pt-3 pb-3">
                {{ showImage($row->user->photo) }}
            </div>
            <div class="col-md-8 pl-5 d-flex align-items-center ">
                <div class="d-flex justify-content-start flex-column"><span class="bold">{{ ucwords($row->user->name) }}</span>
                <span>{{ $row->skills }}</span></div>
                @if (isset($model->city_id))
                    <span>{{ $row->city->city_name }},{{ $row->city->state->state_name }}</span><br />
                @endif
            </div>
            <div class="col-md-3 d-flex align-items-center justify-content-end">
                <a href="{{ route('employeeProfile', [$row->user_id]) }}"
                    class="btn btn-primary">{{ __('message.view_profile') }}</a>
            </div>
        </div>
    @endforeach
@else
    <div class="text-left">{{ __('message.no_candidate_found') }}</div>
@endif
