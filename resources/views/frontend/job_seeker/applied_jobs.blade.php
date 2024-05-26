@extends('layouts.main')

@section('content')
    <div style="height: 94px;"></div>

    <div class="unit-5 overlay" style="background-image: url({{ asset('external/images/hero_2.jpg') }});">
        <div class="container text-center">
            <h1 class="mb-0 page-title">{{ __('message.applied_jobs') }}</h1>
            <p class="mb-0 unit-6"><a href="/"> {{ __('message.home') }}</a> <span class="sep"> >
                    {{ __('message.applied_jobs') }}</span> </p>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <table class="table table-bordered">
                        <tbody>
                            <th>{{ __('message.sn') }}</th>
                            <th>{{ __('message.company') }}</th>
                            <th>{{ __('message.job_title') }}</th>
                            <th>{{ __('message.applied_date') }}</th>
                        </tbody>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($aJobs as $row)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $row->job->company->cname }}</td>
                                    <td><a href="{{ route('job_details', [$row->job->slug, $row->job->id]) }}">
                                            {{ $row->job->title }}</a></td>
                                    <td>{{ configDate($row->updated_at) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
