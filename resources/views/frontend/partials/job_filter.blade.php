<form id="search_form" action="{{ route('alljobs') }}">
    <div class="row mb-3">
        <div class="col-md-3 col-12">
            <search-component></search-component>
        </div>
        <div class="col-md-3 col-12 mb-3">
            @php
                $value = SPS\Form::value('skill_id');
                $aOption = ['' => 'All Skill'];
                foreach ($aSkill as $item) {
                    $aOption[$item->id] = $item->name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                    'onchange' => "formSubmit('search_form')",
                ];
                echo SPS\Form::select('skill_id', $aOption, $value, $extra);
            @endphp
        </div>
        <div class="col-md-3 col-12 mb-3">
            @php
                $value = SPS\Form::value('category_id');
                $aOption = ['' => 'All Category'];
                foreach ($categories as $item) {
                    $aOption[$item->id] = $item->name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                    'onchange' => "formSubmit('search_form')",
                ];
                echo SPS\Form::select('category_id', $aOption, $value, $extra);
            @endphp
        </div>
        <div class="col-md-3 col-12 mb-3">
            @php
                $value = SPS\Form::value('city_id');
                $aOption = ['' => 'All Location'];
                foreach ($citiesWithJobs as $item) {
                    $aOption[$item->id] = $item->city_name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                    'onchange' => "formSubmit('search_form')",
                ];
                echo SPS\Form::select('city_id', $aOption, $value, $extra);
            @endphp
        </div>
    </div>
</form>
