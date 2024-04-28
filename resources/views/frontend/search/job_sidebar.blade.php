<form id="search_form" action="{{ route('search') }}">
    <div class="mb-3">
        {!!SPS\Form::label(__('message.job_type'),'type')!!}
        @php
            $value = SPS\Form::value('type');
            $aOption = array_merge(['' => 'All'],JOB_TYPE);
            $extra = [
                'class' => 'form-control form-select',
            ];
            echo SPS\Form::select('type', $aOption, $value, $extra);
        @endphp
    </div>
    <div class="mb-3">
        {!!SPS\Form::label(__('message.skill'),'skill_id')!!}
        @php
            $value = SPS\Form::value('skill_id');
            $aOption = array_merge(['' => 'All'],PROFILE_TYPE);
            $extra = [
                'class' => 'form-control form-select',
            ];
            echo SPS\Form::select('skill_id', $aOption, $value, $extra);
        @endphp
    </div>
    <div class="col-md-3 col-12 mb-3">
        {!!SPS\Form::label(__('message.category'),'category_id')!!}
        @php
            $value = SPS\Form::value('category_id');
            $aOption = ['' => 'All'];
            foreach ($categories as $item) {
                $aOption[$item->id] = $item->name;
            }
            $extra = [
                'class' => 'form-control form-select',
                'onChange' => "getSubCategory(this.value,'sub_category_id')",
            ];
            echo SPS\Form::select('category_id', $aOption, $value, $extra);
        @endphp
    </div>
    <div class="mb-3">
        {!!SPS\Form::label(__('message.sub_category'),'sub_category_id')!!}
        @php
            $value = SPS\Form::value('sub_category_id');
            $aOption = ['' => 'All'];
            foreach ($aSubCategory as $item) {
                $aOption[$item->id] = $item->name;
            }
            $extra = [
                'class' => 'form-control form-select',
            ];
            echo SPS\Form::select('sub_category_id', $aOption, $value, $extra);
        @endphp
    </div>
    <div class="mb-3">
        {!!SPS\Form::label(__('message.state'),'state_id')!!}
        @php
            $value = SPS\Form::value('state_id');
            $aOption = ['' => 'State'];
            foreach ($stateWithJobs as $item) {
                $aOption[$item->id] = $item->state_name;
            }
            $extra = [
                'class' => 'form-control form-select',
                'onChange' => "getCity(this.value,'city_id')",
            ];
            echo SPS\Form::select('state_id', $aOption, $value, $extra);
        @endphp
    </div>
    <div class="mb-3">
        {!!SPS\Form::label(__('message.city'),'city_id')!!}
        @php
            $value = SPS\Form::value('city_id');
            $aOption = ['' => 'City'];
            foreach ($citiesWithJobs as $item) {
                $aOption[$item->id] = $item->city_name;
            }
            $extra = [
                'class' => 'form-control form-select',
            ];
            echo SPS\Form::select('city_id', $aOption, $value, $extra);
        @endphp
    </div>
    <div class="mb-3">
        <input class="btn btn-primary" type="button" name="search" value="Search"
            onclick="formSubmit('search_form')">
    </div>
</form>
