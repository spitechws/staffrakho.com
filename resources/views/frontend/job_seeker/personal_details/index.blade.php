<div class="card mb-3">
    <div class="card-header">
        {{ __('message.personal_details') }}
        <span class="icon-pencil link"
            onclick="loadCommonModal('{{ route('user.personal_details.edit') }}', '{{ __('message.personal_details_edit') }}')">
        </span>
    </div>
    <div class="card-body">
        <table class="table-borderless full-width-table table-responsive-sm">
            <tr>
                <th width="30%">{{ __('message.role') }}</th>
                <td width="*">{{ $model->role }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.mobile') }}</th>
                <td width="*">{{ SPS\Form::value('mobile', $model) }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.email') }}</th>
                <td width="*">{{ SPS\Form::value('email', $model) }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.name') }}</th>
                <td width="*">{{ SPS\Form::value('name', $model) }}</td>
            </tr>

            <tr>
                <th width="30%">{{ __('message.gender') }}</th>
                <td width="*">{{ ucwords(SPS\Form::value('gender', $model)) }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.age') }}</th>
                <td width="*">{{ getArrayValue(AGE_RANGE, $model->profile->age_range) }}</td>
            </tr>

            <tr>
                <th width="30%">{{ __('message.dob') }}</th>
                <td width="*">{{ configDate(SPS\Form::value('dob', $model)) }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.sub_district') }}</th>
                <td width="*">{{ $model->profile->sub_district }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.village') }}</th>
                <td width="*">{{ $model->profile->village }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.address') }}</th>
                <td width="*">
                    @php
                        $address = [$model->address, 'Pin-' . $model->zip];
                        if (!empty($model->profile->city->city_name)) {
                            array_push($address, $model->profile->city->city_name);
                        }
                        if (!empty($model->profile->state->state_name)) {
                            array_push($address, $model->profile->state->state_name);
                        }
                        echo implode(',', $address);
                    @endphp
            </tr>

            <tr>
                <th width="30%">{{ __('message.skills') }}</th>
                <td width="*">{{ $model->skills }}</td>
            </tr>

            <tr>
                <th width="30%">{{ __('message.transport_facility') }}</th>
                <td width="*">
                    {{ getArrayValue(TRANSPORT_FACILITY, $model?->profile?->transport_facility) }}
                </td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.physically_fit') }}</th>
                <td width="*">{{ getArrayValue(PHYSICALLY_FIT, $model?->profile?->physically_fit) }}</td>
            </tr>
            @if (isset($model->profile->profile_type))
                <tr>
                    <th width="30%">{{ __('message.profile_type') }}</th>
                    <td width="*">{{ getArrayValue(PROFILE_TYPE, $model?->profile?->profile_type, 'Any') }}</td>
                </tr>
            @endif

            <tr>
                <th width="30%">{{ __('message.disability') }}</th>
                <td width="*">{{ $model->disability }}
                    @if ($model->disability == 'Yes' && !empty($model->disability_details))
                        ({{ $model->disability_details }})
                    @endif

                </td>
            </tr>

            <tr>
                <th width="30%">{{ __('message.about') }}</th>
                <td width="*">{{ $model->bio }}</td>
            </tr>

        </table>
    </div>
</div>
