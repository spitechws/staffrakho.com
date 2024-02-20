<form id="search_form" action="{{ route('alljobs') }}">
    <div class="row mb-3">
        <div class="col-md-3 col-12">
            <search-component></search-component>
        </div>
        <div class="col-md-3  col-12">
            @php
                $value = SPS\Form::value('category_id');
                $aOption = ['' => 'Job Category'];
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
        <div class="col-md-3 col-12">
            @php
                $value = SPS\Form::value('category_id');
                $aOption = ['' => 'Skill'];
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
        <div class="col-md-3 col-12">
            @php
                $value = SPS\Form::value('category_id');
                $aOption = ['' => 'Location'];
                foreach ($categories as $item) {
                    $aOption[$item->id] = $item->name;
                }
                $extra = [
                    'class' => 'form-control form-select',
                    'onchange'=>"formSubmit('search_form')"
                ];
                echo SPS\Form::select('category_id', $aOption, $value, $extra);
            @endphp
        </div>
    </div>
</form>
