@foreach ($jobs as $job)    
        <div class="rounded border jobs-wrap mb-2">
            <a href="{{ route('job_details', [$job->slug, $job->id]) }}"
                class="job-item d-block d-md-flex align-items-center border-bottom {{ $job->type }}">
                <div class="company-logo blank-logo text-center text-md-left pl-3 d-flex align-items-center justify-content-center">
                    {{ showImage($job->company->logo, ['class' => 'img-fluid mx-auto']) }}
                </div>
                <div class="job-details h-100">
                    <div class="p-3 align-self-center">
                        <h3>{{ $job->title }}</h3>
                        <div class="d-block d-lg-flex">
                            <div class="mr-3"><span class="icon-suitcase mr-1"></span>
                                {{ Str::limit($job->position, 20) }}</div>
                            <div class="mr-3"><span class="icon-room mr-1"></span>
                                {{ Str::limit($job->address, 20) }}</div>
                            <div><span class="icon-inr mr-1"></span> {{ isset(SALARY_RANGE[$job->salary])?SALARY_RANGE[$job->salary]:SALARY_RANGE[0] }}</div>
                        </div>
                    </div>
                </div>
                <div class="job-category align-self-center">
                    <div class="p-3">
                        <span
                            class=" p-2 rounded border

@if ($job->type == 'fulltime') text-info  border-info
@elseif($job->type == 'freelance')
text-warning   border-warning
@elseif($job->type == 'partime')
text-danger   border-danger

@elseif($job->type == 'remote')
text-dark   border-dark @endif

">{{ Str::ucfirst($job->type) }}</span>
                    </div>
                </div>
            </a>
        </div>
@endforeach
