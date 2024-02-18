<form action="{{ route('user.family.store',[$id]) }}" method="POST">
    @csrf
    <div class="form-group">
        {!! SPS\Form::label(__('message.name'), 'name', true) !!}
        @php
            $value = SPS\Form::value('name', $model);
            echo SPS\Form::input('name', $value, ['class' => 'form-control']);
            echo SPS\Form::error($errors, 'name');
        @endphp
    </div>   

    <div class="form-group">
        {!! SPS\Form::label(__('message.relation'), 'relation', true) !!}
        @php
            $value = SPS\Form::value('relation', $model);
            $aOption = RELATIONS_ARRAY;
            $extra = [
                'class' => 'form-control form-select',
                'validate' => 'Required',
            ];
            echo SPS\Form::select('relation', $aOption, $value, $extra);
            echo SPS\Form::error($errors, 'relation');
        @endphp
    </div>

    <div class="form-group">
        {!! SPS\Form::label(__('message.living_with_you'), 'living_with_you', true) !!}
        @php
            $value = SPS\Form::value('living_with_you', $model);
            echo SPS\Form::radio('living_with_you', 'Yes', __('message.yes'), $value, ['id' => 'yes']);
            echo SPS\Form::radio('living_with_you', 'No', __('message.no'), $value, ['id' => 'no']);
        @endphp

    </div>

    <div class="form-group mt-3">
        <button class="btn btn-success">{{ __('message.save') }}</button>
    </div>
</form>
