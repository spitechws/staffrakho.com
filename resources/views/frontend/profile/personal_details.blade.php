<div class="card">
    <div class="card-header">
        {{ __('message.personal_details') }}
    </div>
    <div class="card-body">
        <form action="{{ route('profile.create') }}" method="POST">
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
                {!! SPS\Form::label(__('message.mobile'), 'mobile', true) !!}
                @php
                    $value = SPS\Form::value('mobile', $model);
                    echo SPS\Form::input('mobile', $value, ['class' => 'form-control']);
                    echo SPS\Form::error($errors, 'mobile');
                @endphp
            </div>
            
            <div class="form-group">
                {!! SPS\Form::label(__('message.gender'), 'gender', true) !!}
                @php
                    $value = SPS\Form::value('gender', $model);
                    echo SPS\Form::radio('gender', 'male', __('message.male'), $value, ['id' => 'male']);
                    echo SPS\Form::radio('gender', 'female', __('message.female'), $value, ['id' => 'female']);
                @endphp
            
            </div>
            
            <div class="form-group">
                <label for="state_id">{{ __('message.state') }}:<span class="required">*</span></label>
                @php
                    $aOptions = [];
                    foreach ($aState as $item) {
                        $aOptions[$item->id] = $item->state_name;
                    }
                    $htmlOptions = [
                        'class' => 'form-control form-select',
                        'onchange' => "getCity(this.value,'city_id')",
                    ];
                    echo formDropdown('state_id', $aOptions, formValue($model, 'state_id'), $htmlOptions);
                @endphp
            </div>
            
            <div class="form-group mt-3">
                <label for="city_id">{{ __('message.city') }}:<span class="required">*</span></label>
                @php
                    $aOptions = [];
                    foreach ($aCity as $item) {
                        $aOptions[$item->id] = $item->city_name;
                    }
                    $htmlOptions = [
                        'class' => 'form-control form-select',
                    ];
                    echo formDropdown('city_id', $aOptions, formValue($model, 'city_id'), $htmlOptions);
                @endphp
            
            </div>
            
            <div class="form-group">
                {!! SPS\Form::label(__('message.address'), 'address', true) !!}
                @php
                    $value = SPS\Form::value('address', $model);
                    echo SPS\Form::input('address', $value, ['class' => 'form-control']);
                    echo SPS\Form::error($errors, 'address');
                @endphp
            </div>
            
            <div class="form-group">
                {!! SPS\Form::label(__('message.zip'), 'address', true) !!}
                @php
                    $value = SPS\Form::value('zip', $model);
                    echo SPS\Form::input('zip', $value, ['class' => 'form-control']);
                    echo SPS\Form::error($errors, 'zip');
                @endphp
            </div>
            
            <div class="form-group">
                {!! SPS\Form::label(__('message.skills'), 'skills') !!}
                @php
                    $value = SPS\Form::value('skills', $model);
                    echo SPS\Form::input('skills', $value, ['class' => 'form-control']);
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
                <button class="btn btn-success">{{ __('message.update') }}</button>
            </div>
            @if (Session::has('message'))
                <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                    <strong>Wow awesome !</strong> {{ Session::get('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="Close"></button>
                </div>
            @endif
        </form>
    </div>
</div>