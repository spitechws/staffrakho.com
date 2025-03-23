<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Company;
use App\Models\Job;
use Illuminate\Http\Request;
use Throwable;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployerJobController extends ApiController
{

    public function index(Request $request, Job $job)
    {
        $data = $job->employerJobs($request, $request->user()->id);
        return $this->sendSuccess('Job list', $data);
    }

    public function store(Request $request)
    {
        try {

            $user_id = $request->user()->id;
            $company = Company::where('user_id', $user_id)->first();
            $company_id = $company->id;

            $request->validate([
                'title' => 'required',
                'category_id' => VALIDATE_ID,
                'sub_category_id' => VALIDATE_ID,
                'position' => 'required',
                'address' => 'required',
                'type' => Rule::in(array_keys(JOB_TYPE)),
                'number_of_vacancy' => VALIDATE_ID,
                'gender' => Rule::in(array_keys(GENDER_ARRAY)),
                'status' => 'required',
                'last_date' => VALIDATE_DATE,
                'state_id' => VALIDATE_ID,
                'city_id' => VALIDATE_ID,
                'profile_type' => Rule::in(array_keys(PROFILE_TYPE)),
                'salary' => Rule::in(array_keys(SALARY_RANGE)),
                'required_education' => VALIDATE_ID,
                'required_skills' => 'required',
                'job_duration' => Rule::in(array_keys(SHORT_TERM_JOB_DURATION)),
            ]);

            $model = new Job();
            $model->user_id = $user_id;
            $model->company_id = $company_id;
            $model->title = request('title');
            $model->description = request('description');
            $model->roles = request('roles');
            $model->slug = Str::slug(request('title'));
            $model->category_id = request('category_id');
            $model->sub_category_id = request('sub_category_id');
            $model->position = request('position');
            $model->address = request('address');
            $model->type = request('type');
            $model->experience = request('experience');
            $model->number_of_vacancy = request('number_of_vacancy');
            $model->gender = request('gender');
            $model->salary = request('salary');
            $model->status = request('status');
            $model->last_date = request('last_date');
            $model->state_id = request('state_id');
            $model->city_id = request('city_id');
            $model->profile_type = request('profile_type');
            $model->pin_code = request('pin_code');
            $model->required_education = request('required_education');
            $model->required_skills = request('required_skills');
            $model->preferred_call_time = request('preferred_call_time');
            $model->phone = request('phone');
            $model->email = request('email');
            $model->whatsapp = request('whatsapp');
            $model->direct_apply = request('direct_apply');
            $model->call_apply = request('call_apply');
            $model->message_apply = request('message_apply');
            $model->whatsapp_apply = request('whatsapp_apply');
            $model->email_apply= request('email_apply');
            $model->is_short_term_job = request('is_short_term_job') ?? 0;
            $model->job_duration = request('job_duration');
            $model->village = request('village');
            $model->sub_district = request('sub_district');
            if ($model->save()) {
                updateProfileCompleteness();
                return $this->sendSuccess("Job posted successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $model = Job::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                return $this->sendSuccess('Job details', $model);
            } else {
                return $this->sendError('Job not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }


    public function update(Request $request, string $id)
    {
        try {

            $model = Job::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $request->validate([
                    'title' => 'required',
                    'category_id' => VALIDATE_ID,
                    'sub_category_id' => VALIDATE_ID,
                    'position' => 'required',
                    'address' => 'required',
                    'type' => Rule::in(array_keys(JOB_TYPE)),
                    'number_of_vacancy' => VALIDATE_ID,
                    'gender' => Rule::in(array_keys(GENDER_ARRAY)),
                    'status' => 'required',
                    'last_date' => VALIDATE_DATE,
                    'state_id' => VALIDATE_ID,
                    'city_id' => VALIDATE_ID,
                    'profile_type' => Rule::in(array_keys(PROFILE_TYPE)),
                    'salary' => Rule::in(array_keys(SALARY_RANGE))
                ]);

                $model->title = request('title');
                $model->description = request('description');
                $model->roles = request('roles');
                $model->slug = Str::slug(request('title'));
                $model->category_id = request('category_id');
                $model->sub_category_id = request('sub_category_id');
                $model->position = request('position');
                $model->address = request('address');
                $model->type = request('type');
                $model->experience = request('experience');
                $model->number_of_vacancy = request('number_of_vacancy');
                $model->gender = request('gender');
                $model->salary = request('salary');
                $model->status = request('status');
                $model->last_date = request('last_date');
                $model->state_id = request('state_id');
                $model->city_id = request('city_id');
                $model->profile_type = request('profile_type');
                $model->pin_code = request('pin_code');
                $model->required_education = request('required_education');
                $model->required_skills = request('required_skills');
                $model->preferred_call_time = request('preferred_call_time');
                $model->phone = request('phone');
                $model->email = request('email');
                $model->whatsapp = request('whatsapp');
                $model->direct_apply = request('direct_apply');
                $model->call_apply = request('call_apply');
                $model->message_apply = request('message_apply');
                $model->whatsapp_apply = request('whatsapp_apply');
                $model->email_apply = request('email_apply');
                $model->is_short_term_job = request('is_short_term_job') ?? 0;
                $model->job_duration = request('job_duration');
                $model->village = request('village');
                $model->sub_district = request('sub_district');
                if ($model->save()) {
                    return $this->sendSuccess("Job updated successfully", $model);
                }
            } else {
                return $this->sendError('Job not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function jobStatusUpdate(Request $request, $id)
    {
        try {
            $model = Job::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $model->status = $model->status == 1 ? 0 : 1;
                if ($model->save()) {
                    return $this->sendSuccess("Job status updated successfully", $model);
                }
            } else {
                return $this->sendError('Job not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function destroy(Request $request, string $id)
    {
        try {
            $model = Job::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $model->delete();
                return $this->sendSuccess("Job deleted successfully");
            } else {
                return $this->sendError('Job not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
