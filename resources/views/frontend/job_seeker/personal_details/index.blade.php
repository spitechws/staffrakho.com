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
                <th width="30%">{{ __('message.dob') }}</th>
                <td width="*">{{ configDate(SPS\Form::value('dob', $model)) }}</td>
            </tr>        
            <tr>
                <th width="30%">{{ __('message.address') }}</th>
                <td width="*">{{  $model->address }}, Pin-{{  $model->zip }}, {{ SPS\Form::value('city_name',$model->profile->city) }}, {{ SPS\Form::value('state_name', $model->profile->state) }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.about') }}</th>
                <td width="*">{{  $model->bio }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.skills') }}</th>
                <td width="*">{{  $model->skills }}</td>
            </tr>
          
            <tr>
                <th width="30%">{{ __('message.transport_facility') }}</th>
                <td width="*">{{  TRANSPORT_FACILITY[$model->transport_facility] }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.physically_fit') }}</th>
                <td width="*">{{  PHYSICALLY_FIT[$model->physically_fit] }}</td>
            </tr>
            <tr>
                <th width="30%">{{ __('message.any_disability') }}</th>
                <td width="*">{{  $model->disability }}</td>
            </tr>
           
        </table>
    </div>
</div>