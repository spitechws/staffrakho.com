<div class="card mb-3">
    <div class="card-header">
        {{ __('message.personal_details') }}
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
        </table>
    </div>
</div>