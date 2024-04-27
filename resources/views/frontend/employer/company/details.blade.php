<form id="photos_form" action="{{ route('company.photo.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div class="card mb-3">
        <div class="card-header">{{ __('message.logo_banner') }}</div>
        <div class="card-body p-0 text-center">

            <div class="row p-3">
                <div class="col-md-4 text-left">
                    <div>Logo</div>
                    {{ showImage($model->logo) }}
                    <input type="file" name="logo" accept="image/*" onchange="submitForm('photos_form')">
                </div>

                <div class="col-md-4 text-left">
                    <div>Banner</div>
                    {{ showImage($model->banner) }}
                    <input type="file" name="banner" accept="image/*" onchange="submitForm('photos_form')">
                </div>
            </div>
        </div>
    </div>
</form>

<div class="card bg-white mb-3">
    <div class="card-header">
        {{ __('message.company_profile') }}
    </div>
    <div class="card-body">
        {{ formMessage('message') }}
        <form name="form1" id="form1" action="{{ route('company.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6 col-12">
                    {!! SPS\Form::label(__('message.cname'), 'cname', true) !!}
                    @php
                        $value = SPS\Form::value('cname', $model);
                        echo SPS\Form::input('cname', $value, ['validate' => 'Required']);
                        echo SPS\Form::error($errors, 'cname');
                    @endphp
                </div>

                <div class="col-md-6 col-12">
                    {!! SPS\Form::label(__('message.contact_no'), 'contact_no', true) !!}
                    @php
                        $value = SPS\Form::value('contact_no', $model);
                        echo SPS\Form::input('contact_no', $value, ['validate' => 'Required']);
                        echo SPS\Form::error($errors, 'contact_no');
                    @endphp
                </div>
            </div>



            <div class="row mb-3">
                <div class="col-md-6 col-12">
                    {!! SPS\Form::label(__('message.type_of_business'), 'business_type', true) !!}
                    @php
                        $value = SPS\Form::value('business_type', $model);
                        $aOption = BUSINESS_TYPES;
                        $extra = [
                            'class' => 'form-control form-select',
                            'validate' => 'Required',
                        ];
                        echo SPS\Form::select('business_type', $aOption, $value, $extra);
                        echo SPS\Form::error($errors, 'business_type');
                    @endphp
                </div>

                <div class="col-md-6 col-12">
                    {!! SPS\Form::label(__('message.company_look'), 'company_look', true) !!}
                    @php
                        $value = SPS\Form::value('company_look', $model);
                        $aOption = COMPANY_LOOK;
                        $extra = [
                            'class' => 'form-control form-select',
                            'validate' => 'Required',
                        ];
                        echo SPS\Form::select('company_look', $aOption, $value, $extra);
                        echo SPS\Form::error($errors, 'company_look');
                    @endphp
                </div>
            </div>


            <div class="form-group">
                {!! SPS\Form::label(__('message.working_days'), 'working_days') !!}
                @php
                    $selectedValues = SPS\Form::value('working_days', $model);
                @endphp
                <div>
                    @php
                        $opening_days = unserialize($model->opening_days);
                    @endphp
                    @foreach (WORKING_DAYS as $value)
                        @php
                            $checked = is_array($opening_days) && in_array($value, $opening_days) ? 'checked' : '';
                        @endphp
                        <label for="ckb_{{ $value }}" class="mr-3">
                            <input id="ckb_{{ $value }}" name="opening_days[]" type="checkbox"
                                value="{{ $value }}" {{ $checked }}>{{ $value }}</label>
                    @endforeach
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12 text-primary">
                    {!! SPS\Form::label(__('message.opening_hours'), 'opening_hours') !!}
                </div>
                <div class="col-md-6 col-12">
                    {!! SPS\Form::label(__('message.from_time'), 'from_time', true) !!}
                    @php
                        $value = SPS\Form::value('from_time', $model);
                        echo SPS\Form::input('from_time', $value, ['validate' => 'Required', 'type' => 'time']);
                    @endphp
                </div>
                <div class="col-md-6 col-12">
                    {!! SPS\Form::label(__('message.to_time'), 'to_time', true) !!}
                    @php
                        $value = SPS\Form::value('to_time', $model);
                        echo SPS\Form::input('to_time', $value, ['validate' => 'Required', 'type' => 'time']);
                    @endphp
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-primary">
                    {!! SPS\Form::label(__('message.working_hours_boys'), 'working_hours_boys') !!}
                </div>
                <div class="col-md-6 col-12 mb-3">
                    {!! SPS\Form::label(__('message.from_time'), 'boys_from_time', true) !!}
                    @php
                        $value = SPS\Form::value('boys_from_time', $model);
                        echo SPS\Form::input('boys_from_time', $value, [
                            'validate' => 'Required',
                            'type' => 'time',
                        ]);
                    @endphp
                </div>
                <div class="col-md-6 col-12 mb-3">
                    {!! SPS\Form::label(__('message.to_time'), 'boys_to_time', true) !!}
                    @php
                        $value = SPS\Form::value('boys_to_time', $model);
                        echo SPS\Form::input('boys_to_time', $value, ['validate' => 'Required', 'type' => 'time']);
                    @endphp
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-primary">
                    {!! SPS\Form::label(__('message.working_hours_girls'), 'working_hours_girls') !!}
                </div>
                <div class="col-md-6 col-12 mb-3">
                    {!! SPS\Form::label(__('message.from_time'), 'girls_from_time', true) !!}
                    @php
                        $value = SPS\Form::value('girls_from_time', $model);
                        echo SPS\Form::input('girls_from_time', $value, ['validate' => 'Required', 'type' => 'time']);
                        echo SPS\Form::error($errors, 'girls_from_time');
                    @endphp
                </div>
                <div class="col-md-6 col-12 mb-3">
                    {!! SPS\Form::label(__('message.to_time'), 'girls_to_time', true) !!}
                    @php
                        $value = SPS\Form::value('girls_to_time', $model);
                        echo SPS\Form::input('girls_to_time', $value, ['validate' => 'Required', 'type' => 'time']);
                        echo SPS\Form::error($errors, 'girls_to_time');
                    @endphp
                </div>
            </div>

            <div class="form-group">
                <label for="state_id">{{ __('message.state') }}:<span class="required">*</span></label>
                @php
                    $value = SPS\Form::value('state_id', $model);
                    $aOptions = [''=>'-Select-'];
                    foreach ($aState as $item) {
                        $aOptions[$item->id] = $item->state_name;
                    }
                    $htmlOptions = [
                        'class' => 'form-control form-select',
                        'onchange' => "getCity(this.value,'city_id')",
                    ];
                    echo SPS\Form::select('state_id', $aOptions, $value, $htmlOptions);
                @endphp
            </div>

            <div class="form-group mt-3">
                <div class="row">
                    <div class="col-md-6 col-12">
                        <label for="city_id">{{ __('message.city') }}:<span class="required">*</span></label>
                        @php
                            $value = SPS\Form::value('city_id', $model);
                            $aOptions = [''=>'-Select-'];
                            foreach ($aCity as $item) {
                                $aOptions[$item->id] = $item->city_name;
                            }
                            $htmlOptions = [
                                'class' => 'form-control form-select',
                            ];
                            echo SPS\Form::select('city_id', $aOptions, $value, $htmlOptions);
                        @endphp
                    </div>
                    <div class="col-md-6 col-12">
                        {!! SPS\Form::label(__('message.zip'), 'zip', true) !!}
                        @php
                            $value = SPS\Form::value('zip', $model);
                            echo SPS\Form::input('zip', $value, ['validate' => 'Required']);
                            echo SPS\Form::error($errors, 'zip');
                        @endphp
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-12 mb-3">
                    {!! SPS\Form::label(__('message.floor'), 'floor', true) !!}
                    @php
                        $value = SPS\Form::value('floor', $model);
                        $aOption = FLOOR;
                        $extra = [
                            'class' => 'form-control form-select',
                            'validate' => 'Required',
                        ];
                        echo SPS\Form::select('floor', $aOption, $value, $extra);
                        echo SPS\Form::error($errors, 'floor');
                    @endphp
                </div>

                <div class="col-md-6 col-12 mb-3">
                    {!! SPS\Form::label(__('message.address'), 'address', true) !!}
                    @php
                        $value = SPS\Form::value('address', $model);
                        echo SPS\Form::input('address', $value, ['validate' => 'Required']);
                        echo SPS\Form::error($errors, 'address');
                    @endphp
                </div>
            </div>

            <div class="form-group">
                {!! SPS\Form::label(__('message.about_company'), 'description') !!}
                @php
                    $value = SPS\Form::value('description', $model);
                    echo SPS\Form::textarea('description', $value, ['rows' => 3]);
                    echo SPS\Form::error($errors, 'description');
                @endphp
            </div>

            <div class="form-group mt-3">
                <button class="btn btn-success" type="button"
                    onclick="formValidate('form1')">{{ __('message.update') }}</button>
            </div>
        </form>
    </div>
</div>
