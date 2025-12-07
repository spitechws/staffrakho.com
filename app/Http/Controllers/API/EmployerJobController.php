<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Applications;
use App\Models\Company;
use App\Models\Favorite;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployerJobController extends ApiController
{

    public function index(Request $request, Job $job)
    {
        $data = $job->employerJobs($request, $request->user()->id);
        return $this->sendSuccess('Job list', $data);
    }

    public function show(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $model = Job::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                return $this->sendSuccess('Job details', $model);
            } else {
                return $this->sendError('Job not found');
            }
        });
    }

    private function validateJob(Request $request)
    {
        return $request->validate([
            'title' => 'required',
            'category_id' => VALIDATE_ID,
            'sub_category_id' => VALIDATE_ID,          
            'address' => 'required',
            'type' => Rule::in(array_keys(JOB_TYPE)),
            'number_of_vacancy' => VALIDATE_ID,                  
            'last_date' => VALIDATE_OPTIONAL_DATE,
            'state_id' => VALIDATE_ID,
            'city_id' => VALIDATE_ID,
            'profile_type' => Rule::in(array_keys(PROFILE_TYPE))           
        ]);
    }

    private function saveJob(Job $model, Request $request, $user_id, $company_id = null)
    {
        $data = $request->only([
            'title',
            'description',          
            'category_id',
            'sub_category_id',          
            'address',
            'type',
            'experience',
            'number_of_vacancy',
            'gender',
            'salary',
            'status',
            'last_date',
            'state_id',
            'city_id',
            'profile_type',
            'pin_code',
            'required_education',
            'required_skills',
            'preferred_call_time',
            'phone',
            'email',
            'whatsapp',
            'direct_apply',
            'call_apply',
            'message_apply',
            'whatsapp_apply',
            'email_apply',
            'is_short_term_job',
            'job_duration',
            'village',
            'sub_district'
        ]);

        $data['slug'] = Str::slug($request->input('title'));
        $data['user_id'] = $user_id;
        if ($company_id !== null) {
            $data['company_id'] = $company_id;
        }

        // If a field may be null, you can default it here
        $data['is_short_term_job'] = $request->input('is_short_term_job', 0);

        $model->fill($data);

        return $model->save();
    }

    public function store(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $user_id = $request->user()->id;
            $company = Company::where('user_id', $user_id)->firstOrFail();

            $this->validateJob($request);

            $model = new Job();

            if ($this->saveJob($model, $request, $user_id, $company->id)) {
                updateProfileCompleteness();
                return $this->sendSuccess("Job posted successfully", $model);
            }

            return $this->sendError("Failed to post job");
        });
    }


    public function update(Request $request, string $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $user_id = $request->user()->id;

            $model = Job::where([
                'user_id' => $user_id,
                'id' => $id
            ])->first();

            if (!$model) {
                return $this->sendError('Job not found');
            }

            $this->validateJob($request);

            if ($this->saveJob($model, $request, $user_id)) {
                return $this->sendSuccess("Job updated successfully", $model);
            }

            return $this->sendError("Failed to update job");
        });
    }





    public function jobStatusUpdate(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $model = Job::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $model->status = $model->status == 1 ? 0 : 1;
                if ($model->save()) {
                    return $this->sendSuccess("Job status updated successfully", $model);
                }
            } else {
                return $this->sendError('Job not found');
            }
        });
    }

    public function destroy(Request $request, string $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            // Use withTrashed() to find job even if it's soft-deleted (since employerJobs shows all jobs)
            $model = Job::withTrashed()
                ->where(['user_id' => $request->user()->id, 'id' => $id])
                ->first();
            
            if (!empty($model->id)) {
                // Delete related records first
                Applications::where('job_id', $model->id)->delete();
                Favorite::where('job_id', $model->id)->delete();
                
                // Permanently delete the job (forceDelete to bypass soft deletes)
                $model->forceDelete();
                
                return $this->sendSuccess("Job deleted successfully");
            } else {
                return $this->sendError('Job not found');
            }
        });
    }
}
