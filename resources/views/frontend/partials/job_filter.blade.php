<form id="search_form" action="{{ route('search') }}">
    <div class="row mb-3">
        <div class="col-md-2 col-12 mb-3">
            @php
                $value = SPS\Form::value('skill_id');
                $aOption = array_merge(PROFILE_TYPE);
                $extra = [
                    'class' => 'form-control form-select',
                ];
                echo SPS\Form::select('skill_id', $aOption, $value, $extra);
            @endphp
        </div>
        <div class="col-md-3 col-12 mb-3">
            @php
                $value = SPS\Form::value('category_id');
                $aOption = ['' => 'Category'];
                foreach ($categories as $item) {
                    $aOption[$item->id] = $item->name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                    'onChange'=>"getSubCategory(this.value,'sub_category_id')"
                ];
                echo SPS\Form::select('category_id', $aOption, $value, $extra);
            @endphp
        </div>
        <div class="col-md-2 col-12 mb-3">
            @php
                $value = SPS\Form::value('sub_category_id');
                $aOption = ['' => 'Sub Category'];
                foreach ($aSubCategory as $item) {
                    $aOption[$item->id] = $item->name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                ];
                echo SPS\Form::select('sub_category_id', $aOption, $value, $extra);
            @endphp
        </div>
        <div class="col-md-2 col-12 mb-3">
            @php
                $value = SPS\Form::value('state_id');
                $aOption = ['' => 'State'];
                foreach ($stateWithJobs as $item) {
                    $aOption[$item->id] = $item->state_name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                    'onChange'=>"getCity(this.value,'city_id')"
                ];
                echo SPS\Form::select('state_id', $aOption, $value, $extra);
            @endphp
        </div>
        <div class="col-md-2 col-12 mb-3">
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
        <div class="col-md-1 col-12 mb-3">
            <input class="btn btn-primary" type="button" name="search" value="Search"
                onclick="formSubmit('search_form')">
        </div>
    </div>
</form>
