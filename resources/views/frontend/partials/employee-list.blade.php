@foreach ($aProfiles as $row)
    <div class="row rounded border">
        <div class="col-md-1">
            {{ showImage($row->photo) }}
        </div>
        <div class="col-md-8 pl-5">
            <span class="bold">{{ $row->name }}</span>
        </div>
        <div class="col-md-1">
            <a href="{{ route('employeeProfile', [$row->id]) }}"
                class="btn btn-primary">{{ __('message.view_profile') }}</a>
        </div>
    </div>
@endforeach
