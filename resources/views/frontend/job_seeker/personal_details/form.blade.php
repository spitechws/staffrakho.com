<form id="personal_details_form" action="{{ route('user.personal_details.update') }}" method="POST">
    @csrf

    <div class="row mb-3">
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.name'), 'name', true) !!}
            @php
                $value = SPS\Form::value('name', $model);
                echo SPS\Form::input('name', $value, ['validate' => 'Required']);
                echo SPS\Form::error($errors, 'name');
            @endphp
        </div>
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.dob'), 'dob', true) !!}
            @php
                $value = SPS\Form::value('dob', $model);
                echo SPS\Form::input('dob', $value, ['type' => 'date', 'validate' => 'Required']);
                echo SPS\Form::error($errors, 'dob');
            @endphp
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.role'), 'role', true) !!}
            @php
                $value = SPS\Form::value('role', $model);
                echo SPS\Form::input('role', $value);
                echo SPS\Form::error($errors, 'role');
            @endphp
        </div>
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.gender'), 'gender', true) !!}
            @php
                $value = SPS\Form::value('gender', $model);
                $aOption = [
                    'male' => 'Male',
                    'female' => 'Female',
                ];
                $extra = ['class' => 'form-control form-select'];
                echo SPS\Form::select('gender', $aOption, $value, $extra);
            @endphp
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.age'), 'age_range', true) !!}
            @php
                $value = SPS\Form::value('age_range', $model->age_range);
                $extra = ['class' => 'form-control form-select'];
                echo SPS\Form::select('age_range', AGE_RANGE, $value, $extra);
            @endphp
        </div>
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.marrital_status'), 'marrital_status', true) !!}
            @php
                $value = SPS\Form::value('marrital_status', $model->marrital_status);
                $extra = ['class' => 'form-control form-select'];
                echo SPS\Form::select('marrital_status', MARRITAL_STATUS_ARRAY, $value, $extra);
            @endphp
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 col-12">
            <label for="state_id">{{ __('message.state') }}:<span class="required">*</span></label>
            @php
                $aOptions = ['' => 'Select'];
                foreach ($aState as $item) {
                    $aOptions[$item->id] = $item->state_name;
                }
                $htmlOptions = [
                    'class' => 'form-control form-select',
                    'onchange' => "getCity(this.value,'city_id')",
                    'validate' => 'Required',
                ];
                $value = SPS\Form::value('state_id', $model);
                echo SPS\Form::select('state_id', $aOptions, $value, $htmlOptions);
            @endphp
        </div>
        <div class="col-md-6 col-12">
            <label for="city_id">{{ __('message.city') }}:<span class="required">*</span></label>
            @php
                $aOptions = [];
                foreach ($aCity as $item) {
                    $aOptions[$item->id] = $item->city_name;
                }
                $htmlOptions = [
                    'class' => 'form-control form-select',
                    'validate' => 'Required',
                ];
                $value = SPS\Form::value('city_id', $model);
                echo SPS\Form::select('city_id', $aOptions, $value, $htmlOptions);
            @endphp
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.sub_district'), 'sub_district') !!}
            @php
                $value = SPS\Form::value('sub_district', $model->profile);
                echo SPS\Form::input('sub_district', $value);
                echo SPS\Form::error($errors, 'sub_district');
            @endphp
        </div>
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.village'), 'village', true) !!}
            @php
                $value = SPS\Form::value('village', $model->profile);
                echo SPS\Form::input('village', $value);
                echo SPS\Form::error($errors, 'village');
            @endphp
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.address'), 'address', true) !!}
            @php
                $value = SPS\Form::value('address', $model);
                echo SPS\Form::input('address', $value, ['validate' => 'Required']);
                echo SPS\Form::error($errors, 'address');
            @endphp
        </div>
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.zip'), 'zip', true) !!}
            @php
                $value = SPS\Form::value('zip', $model);
                echo SPS\Form::input('zip', $value, ['validate' => 'Required', 'type' => 'number']);
                echo SPS\Form::error($errors, 'zip');
            @endphp
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.transport_facility'), 'transport_facility', true) !!}
            @php
                $value = SPS\Form::value('transport_facility', $model);
                $aOption = TRANSPORT_FACILITY;
                $extra = [
                    'class' => 'form-control form-select',
                    'validate' => 'Required',
                ];
                echo SPS\Form::select('transport_facility', $aOption, $value, $extra);
                echo SPS\Form::error($errors, 'transport_facility');
            @endphp
        </div>
        <div class="col-md-6 col-12">
            {!! SPS\Form::label(__('message.physically_fit'), 'physically_fit', true) !!}
            @php
                $value = SPS\Form::value('physically_fit', $model);
                $aOption = PHYSICALLY_FIT;
                $extra = [
                    'class' => 'form-control form-select',
                    'validate' => 'Required',
                ];
                echo SPS\Form::select('physically_fit', $aOption, $value, $extra);
                echo SPS\Form::error($errors, 'physically_fit');
            @endphp
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4 col-12">
            {!! SPS\Form::label(__('message.disability'), 'disability') !!}
            @php
                $value = SPS\Form::value('disability', $model);
                $aOption = YES_NO_ARRAY;
                $extra = [
                    'class' => 'form-control form-select',
                    'validate' => 'Required',
                    'onChange' => 'showDisabilityDetails(this.value)',
                ];
                echo SPS\Form::select('disability', $aOption, $value, $extra);
                echo SPS\Form::error($errors, 'disability');
            @endphp
        </div>
        <div class="col-md-4 col-12 {{ $model->profile->disability == 'No' ? 'hide' : '' }}" id="disabilityDetails">
            {!! SPS\Form::label(__('message.disability_details'), 'disability_details') !!}
            @php
                $value = SPS\Form::value('disability_details', $model->profile);
                echo SPS\Form::input('disability_details', $value);
                echo SPS\Form::error($errors, 'disability_details');
            @endphp
        </div>
        <div class="col-md-4 col-12">
            {!! SPS\Form::label(__('message.profile_type'), 'profile_type', true) !!}
            @php

                $value = SPS\Form::value('profile_type', $model->profile);
                $aOption = PROFILE_TYPE;
                $extra = [
                    'class' => 'form-control form-select',
                    'validate' => 'Required',
                ];
                echo SPS\Form::select('profile_type', $aOption, $value, $extra);
                echo SPS\Form::error($errors, 'profile_type');
            @endphp
        </div>
    </div>

    <div class="form-group">
        {!! SPS\Form::label(__('message.skills'), 'skills') !!}
        @php
            $value = SPS\Form::value('skills', $model);
            echo SPS\Form::input('skills', $value);
            echo SPS\Form::error($errors, 'skills');
        @endphp
    </div>
    <div class="form-group">
        {!! SPS\Form::label(__('message.about'), 'bio') !!}
        @php
            $value = SPS\Form::value('bio', $model);
            echo SPS\Form::textarea('bio', $value, ['class' => 'form-control']);
            echo SPS\Form::error($errors, 'bio');
        @endphp
    </div>

    <div class="form-group mt-3">
        <button type="button" onclick="formValidate('personal_details_form')"
            class="btn btn-success">{{ __('message.update') }}</button>
    </div>

</form>

<script>
    function showDisabilityDetails(choice) {
        if (choice == 'Yes') {
            $('#disabilityDetails').removeClass('hide');
        } else if (choice == 'No') {
            $('#disabilityDetails').addClass('hide');
        }
    }
</script>
