<form id="job_experience_form" name="job_experience_form" action="{{ route('user.job_experience.store', [$id]) }}" method="POST">
    @csrf
    <div class="form-group">
        {!! SPS\Form::label(__('message.job_category'), 'category_id', true) !!}
        @php
            $value = SPS\Form::value('category_id', $model);
            $aOption = [''=>'-Select-'];
            foreach ($aCategory as $item) {
                $aOption[$item->id] = $item->name;
            }
            $extra = [
                'onchange'=>"getSubCategory(this.value,'sub_category_id')",
                'class' => 'form-control form-select',
                'validate' => 'Required',
            ];
            echo SPS\Form::select('category_id', $aOption, $value, $extra);
            echo SPS\Form::error($errors, 'category_id');
        @endphp
    </div>

    <div class="form-group">
        {!! SPS\Form::label(__('message.job_sub_category'), 'sub_category_id', true) !!}
        @php
            $value = SPS\Form::value('sub_category_id', $model);
            $aOption = [];
            foreach ($aSubCategory as $item) {
                $aOption[$item->id] = $item->name;
            }
            $extra = [
                'class' => 'form-control form-select',
                'validate' => 'Required',
            ];
            echo SPS\Form::select('sub_category_id', $aOption, $value, $extra);
            echo SPS\Form::error($errors, 'sub_category_id');
        @endphp
    </div>

    <div class="form-group">
        {!! SPS\Form::label(__('message.shop_name'), 'shop_name', true) !!}
        @php
            $value = SPS\Form::value('shop_name', $model);
            echo SPS\Form::input('shop_name', $value, ['validate' => 'Required']);
            echo SPS\Form::error($errors, 'shop_name');
        @endphp
    </div>

    <div class="form-group">
        {!! SPS\Form::label(__('message.reason_for_change'), 'reason_for_change', true) !!}
        @php
            $value = SPS\Form::value('reason_for_change', $model);
            echo SPS\Form::input('reason_for_change', $value, ['validate' => 'Required']);
            echo SPS\Form::error($errors, 'reason_for_change');
        @endphp
    </div>

    <div class="form-group">
        {!! SPS\Form::label(__('message.role'), 'role', true) !!}
        @php
            $value = SPS\Form::value('role', $model);
            echo SPS\Form::input('role', $value, ['validate' => 'Required']);
            echo SPS\Form::error($errors, 'role');
        @endphp
    </div>

    <div class="row">
        <div class="col-md-6">
            {!! SPS\Form::label(__('message.from_date'), 'from_date', true) !!}
            @php
                $value = SPS\Form::value('from_date', $model);
                echo SPS\Form::input('from_date', $value, ['validate' => 'Required','type'=>'date']);
                echo SPS\Form::error($errors, 'from_date');
            @endphp
        </div>
        <div class="col-md-6">
            {!! SPS\Form::label(__('message.to_date'), 'to_date') !!}
            @php
                $value = SPS\Form::value('to_date', $model);
                echo SPS\Form::input('to_date', $value, ['class' => 'form-control','type'=>'date']);
                echo SPS\Form::error($errors, 'to_date');
            @endphp
        </div>
    </div>

    <div class="form-group mt-3">
        <button class="btn btn-success" type="button" onclick="formValidate('job_experience_form')">{{ __('message.save') }}</button>
    </div>
</form>
