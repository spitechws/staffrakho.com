@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0" style="    color: #fff;
    font-size: 2.5rem;">Profile</h1>
            <p class="mb-0 unit-6"><a href="/">Home</a> <span class="sep"> > <a href="{{ route('alljobs') }}">Jobs</a>
                </span> <span><span class="sep m-0"> ></span> {{ formValue($model, 'cname') }}</span></p>
        </div>
    </div>

    <div class="site-section bg-light">

        <div class="container">
            <div class="row">

                <div class="col-md-8">
                    <div class="card bg-white">
                        <div class="card-header">
                            Update company profile
                        </div>
                        <div class="card-body">
                            <form action="{{ route('company.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="">Address<span class="required">*</span></label>
                                    <input type="text" class="form-control" name="address"
                                        value="{{ formValue($model, 'address') }}">
                                    {{ formError($errors, 'address') }}
                                </div>

                                <div class="form-group">
                                    <label for="business_type">Type of Business:<span class="required">*</span></label>
                                    @php
                                        $aOptions = [
                                            '1' => 'Distributer',
                                            '2' => 'Whole Seller',
                                            '3' => 'Retailer',
                                        ];
                                        $htmlOptions = [
                                            'class' => 'form-control form-select',
                                        ];
                                        echo formDropdown('business_type', $aOptions, formValue($model, 'business_type'), $htmlOptions);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    <label for="">Phone<span class="required">*</span></label>
                                    <input type="text" class="form-control" name="phone"
                                        value="{{ formValue($model, 'phone') }}">

                                    {{ formError($errors, 'phone') }}

                                </div>

                                <div class="form-group">
                                    <label for="state_id">State:<span class="required">*</span></label>
                                    @php
                                        foreach ($aState as $item) {
                                            $aOptions[$item->id] = $item->state_name;
                                        }
                                        $htmlOptions = [
                                            'class' => 'form-control form-select',
                                        ];
                                        echo formDropdown('state_id', $aOptions, formValue($model, 'state_id'), $htmlOptions);
                                    @endphp
                                </div>

                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <label for="city_id">City:<span class="required">*</span></label>
                                            @php
                                                foreach ($aCity as $item) {
                                                    $aOptions[$item->id] = $item->city_name;
                                                }
                                                $htmlOptions = [
                                                    'class' => 'form-control form-select',
                                                ];
                                                echo formDropdown('city_id', $aOptions, formValue($model, 'city_id'), $htmlOptions);
                                            @endphp
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <label for="zip">Zip Code<span class="required">*</span></label>
                                            <input type="text" class="form-control" name="zip"
                                                value="{{ formValue($model, 'zip') }}">
                                            {{ formError($errors, 'zip') }}

                                        </div>
                                    </div>

                                </div>
                                <div class="form-group mt-3">
                                    <label for="">Website</label>
                                    <input type="text" class="form-control" name="website"
                                        value="{{ formValue($model, 'website') }}">

                                    {{ formError($errors, 'website') }}


                                </div>

                                <div class="form-group mt-3">

                                    <label for="">Slogan</label>
                                    <input type="text" class="form-control" name="slogan" id="slogan"
                                        value="{{ formValue($model, 'slogan') }}">

                                    {{ formError($errors, 'slogan') }}


                                </div>


                                <div class="form-group mt-3">
                                    <label for="">Description<span class="required">*</span></label>
                                    <textarea name="description" id="description" style="height: 120px" class="form-control" cols="30" rows="10">
                                        {{ formValue($model, 'description') }}
                                    </textarea>
                                    {{ formError($errors, 'description') }}

                                </div>

                                <div class="form-group mt-3">
                                    <button class="btn btn-success">Update</button>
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
                </div>
                <div class="col-md-4">
                    <form action="{{ route('logo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-header  mb-3">
                                Company Logo
                            </div>
                            @if (!empty(Auth::user()->company->logo))
                                <img src="{{ asset('uploads/logo') }}/{{ Auth::user()->company->logo }}"
                                    style="width:100px; height:100px;border-radius:100px;object-fit: cover; margin:0px auto"
                                    class="border  mb-3" alt="">
                            @else
                                <img src="https://i.pravatar.cc/150"
                                    style="width:100px;border-radius:100px; margin:0px auto" class="border  mb-3"
                                    alt="">
                            @endif
                            <div class="card-body p-0 text-center">

                                <input type="file" class="form-control{{ $errors->has('logo') ? ' is-invalid' : '' }}"
                                    name="logo">
                                <button class="btn btn-success w-100 mt-3">Update</button>

                                @if ($errors->has('logo'))
                                    <div style="color:red">
                                        <p class="mb-0">{{ $errors->first('logo') }}</p>
                                    </div>
                                @endif


                                @if (Session::has('logo'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        {{ Session::get('logo') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </form>


                    <form action="{{ route('banner') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card mt-3">
                            <div class="card-header">
                                Upload Banner
                            </div>
                            <div class="card-body">
                                <div>
                                    @if (!empty(Auth::user()->company->banner))
                                        <img src="{{ asset('uploads/banner') }}/{{ Auth::user()->company->banner }}"
                                            style="width:100%;object-fit: cover; margin:0px auto" class="border  mb-3"
                                            alt="">
                                    @else
                                        <img src="{{ asset('cover/cover-photo.jpg') }}" style="max-width: 100%"
                                            alt="">
                                    @endif
                                </div>
                                <input type="file"
                                    class="form-control{{ $errors->has('banner') ? ' is-invalid' : '' }}" name="banner">
                                <button class="btn btn-success mt-3">Update</button>

                                @if (Session::has('banner'))
                                    <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                                        <strong>Wow !</strong> {{ Session::get('banner') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                @if ($errors->has('banner'))
                                    <div style="color:red">
                                        <p class="mb-0">{{ $errors->first('banner') }}</p>
                                    </div>
                                @endif


                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header">
                                Company info
                            </div>
                            <div class="card-body">
                                <p><strong class="badge bg-secondary badge-primary">Slogan: </strong>
                                    {{ formValue($model, 'slogan') }}</p>
                                <p>Company Name: <strong class="badge bg-secondary badge-primary">
                                        {{ formValue($model, 'cname') }}</p></strong></p>
                                <p>Company Address: <strong class="badge bg-secondary badge-primary">
                                        {{ formValue($model, 'address') }}</strong></p>
                                <p>Company Email: <strong class="badge bg-secondary badge-primary">
                                        {{ formValue($model, 'email') }}</strong></p>
                                <p>Company Phone: <strong class="badge bg-secondary badge-primary">
                                        {{ formValue($model, 'phone') }}</strong></p>
                                <p>Company website: <strong class="badge bg-secondary badge-primary "><a target="_blank"
                                            class="text-white" href="{{ formValue($model, 'website') }}">
                                            {{ formValue($model, 'website') }}</a> </strong></p>
                                <p>Company Jobs: <strong class="badge bg-secondary badge-primary "><a target="_blank"
                                            class="text-white" href="company/{{ formValue($model, 'slug') }}"> View
                                            jobs</a> </strong></p>
                                <p><strong class="badge bg-secondary badge-primary ">Company Description: </strong>
                                    {{ formValue($model, 'description') }}</p>

                            </div>
                        </div>
                    </form>



                </div>
            </div>
        </div>
    </div>
@endsection
