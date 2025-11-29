<form id="search_form" action="{{ route('search') }}">

    <div class="mb-3">
        {!! SPS\Form::label(__('message.job_type'), 'type') !!}
        @php
            $value = SPS\Form::value('type');
            $aOption = array_merge(['' => 'All'], JOB_TYPE);
            echo SPS\Form::select('type', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.skills'), 'skill_id') !!}
        @php
            $value = SPS\Form::value('skill_id');
            $aOption = array_merge(['' => 'All'], PROFILE_TYPE);
            echo SPS\Form::select('skill_id', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.category'), 'category_id') !!}
        @php
            $value = SPS\Form::value('category_id');
            $aOption = ['' => 'All'];
            foreach ($categories as $item) {
                $aOption[$item->id] = $item->name;
            }
            $extra = [
                'onChange' => "getSubCategory(this.value,'sub_category_id')",
            ];
            echo SPS\Form::select('category_id', $aOption, $value, $extra);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.sub_category'), 'sub_category_id') !!}
        @php
            $value = SPS\Form::value('sub_category_id');
            $aOption = ['' => 'All'];
            foreach ($aSubCategory as $item) {
                $aOption[$item->id] = $item->name;
            }
            echo SPS\Form::select('sub_category_id', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.state'), 'state_id') !!}
        @php
            $value = SPS\Form::value('state_id');
            $aOption = ['' => 'All'];
            foreach ($stateWithJobs as $item) {
                $aOption[$item->id] = $item->state_name;
            }
            $extra = [
                'onChange' => "getCity(this.value,'city_id')",
            ];
            echo SPS\Form::select('state_id', $aOption, $value, $extra);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.city'), 'city_id') !!}
        @php
            $value = SPS\Form::value('city_id');
            $aOption = ['' => 'All'];
            foreach ($citiesWithJobs as $item) {
                $aOption[$item->id] = $item->city_name;
            }
            echo SPS\Form::select('city_id', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.zip'), 'zip') !!}
        @php
            $value = SPS\Form::value('zip');
            echo SPS\Form::input('zip', $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.gender'), 'gender') !!}
        @php
            $value = SPS\Form::value('gender');
            $aOption = array_merge(['' => 'All'], GENDER_ARRAY);
            echo SPS\Form::select('gender', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.company_look'), 'company_look') !!}
        @php
            $value = SPS\Form::value('company_look');
            $aOption = array_merge(['' => 'All'], COMPANY_LOOK);
            echo SPS\Form::select('company_look', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        {!! SPS\Form::label(__('message.type_of_business'), 'business_type') !!}
        @php
            $value = SPS\Form::value('business_type');
            $businessTypes = BUSINESS_TYPES;
            krsort($businessTypes);
            $aOption = array_merge(['' => 'All'], $businessTypes);
            echo SPS\Form::select('business_type', $aOption, $value);
        @endphp
    </div>   

    <div class="mb-3">
        {!! SPS\Form::label(__('message.year_of_experience'), 'experience') !!}
        @php
            $value = SPS\Form::value('experience');
            $aOption = array_merge(['' => 'All'], EXPERIENCE_ARRAY);
            echo SPS\Form::select('experience', $aOption, $value);
        @endphp
    </div>

    <div class="mb-3">
        <input class="btn btn-primary" type="button" name="search" value="Search" onclick="formSubmit('search_form')">
        <a href="{{route('search')}}" class="btn btn-danger">Reset</a>
    </div>

</form>
