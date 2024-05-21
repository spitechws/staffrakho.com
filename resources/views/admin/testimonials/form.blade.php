@extends('../admin/layouts.app')

@section('content')
    <!--  Header BreadCrumb -->
    <div class="content-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                            class="material-icons">home</i>{{ __('message.home') }}</a></li>

                <li class="breadcrumb-item active" aria-current="page">{{ __('message.create_new_testimonial') }}</li>
            </ol>
        </nav>
        <div class="create-item">
            <a href="/dashboard/testimonials" class="theme-primary-btn btn btn-primary"><i
                    class="material-icons">arrow_back</i>&nbsp;Back to testimonial</a>


        </div>
    </div>
    <!--  Header BreadCrumb -->


    <div class="card bg-white">
        <div class="card-body mt-5 mb-5">

            <form action="{{ route('testimonial.manage', [$model->id??0]) }}" method="POST">
                @csrf

                <div class="form-group row">
                    <div class="col-md-2">{!! SPS\Form::label('User', 'user_id', true) !!}</div>
                    <div class="col-md-4">
                        @php
                            $value = SPS\Form::value('user_id', $model);
                            $aOptions = [];
                            foreach ($aUser as $row) {
                                $aOptions[$row->id] = $row->name . ' - ' . $row->email;
                            }
                            echo SPS\Form::select('user_id', $aOptions, $value);
                            echo SPS\Form::error($errors, 'user_id');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2">{!! SPS\Form::label('Message', 'content', true) !!}</div>
                    <div class="col-md-4">
                        @php
                            $value = SPS\Form::value('content', $model);
                            echo SPS\Form::textarea('content', $value);
                            echo SPS\Form::error($errors, 'content');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2">{!! SPS\Form::label('Vimeo video id', 'video_id', true) !!}</div>
                    <div class="col-md-4">
                        @php
                            $value = SPS\Form::value('video_id', $model);
                            echo SPS\Form::input('video_id', $value);
                            echo SPS\Form::error($errors, 'video_id');
                        @endphp
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-2">{!! SPS\Form::label('Status', 'status', true) !!}</div>
                    <div class="col-md-4">
                        @php
                            $value = SPS\Form::value('status', $model);
                            $aOptions = [
                                '1' => 'Live',
                                '0' => 'Draft',
                            ];
                            echo SPS\Form::select('status', $aOptions, $value);
                            echo SPS\Form::error($errors, 'status');
                        @endphp
                    </div>
                </div>

                <div class="form-group pt-2 row">
                    <div class="col-md-2"></div>
                    <div class="col-md-4">
                        <button class="theme-primary-btn btn btn-success" type="submit">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
