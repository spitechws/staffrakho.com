<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Mail\ApplyJob;
use App\Models\Job;
use App\Models\Message;
use App\Models\Profile;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class MessageController extends ApiController
{

    public function channel(Request $request, ApiService $apiService)
    {
        $model = $apiService->jobSeekerProfile($request->user()->id);
        return $this->sendSuccess('channel list', $model);
    }

    public function message(Request $request, ApiService $apiService)
    {
        $model = $apiService->jobSeekerProfile($request->user()->id);
        return $this->sendSuccess('channel list', $model);
    }

    public function messageAdd(Request $request)
    {
        try {

            $from_id = $request->user()->id;
            $to_id = $request->to_id;
            $channel_id = $request->channel_id;

            $request->validate([
                'to_id' => 'required',
                'message' => 'required',
                'channel_id' => 'required',
            ]);

            //$model = new

            $result = Profile::where('user_id', $request->user()->id)->update([
                'role' => request('role'),
                'address' => request('address'),
                'skills' => request('skills'),
                'bio' => request('bio'),
                'dob' => date('Y-m-d', strtotime(request('dob'))),
                'state_id' => request('state_id'),
                'city_id' => request('city_id'),
                'zip' => request('zip'),
                'disability' => request('disability'),
                'transport_facility' => request('transport_facility'),
                'physically_fit' => request('physically_fit'),
                'gender' => request('gender'),
                'profile_type' => request('profile_type'),
            ]);
            if ($result) {
                return $this->sendSuccess("Personal details updated successfully");
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function photoUpdate(Request $request)
    {
        try {
            $model = Profile::where('user_id', $request->user()->id)->first();
            $request->validate([
                'avatar' => VALIDATE_PHOTO
            ]);

            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $model->avatar = uploadMedia($file, 'profile-photo', $model->avatar);
            }
            if ($model->save()) {
                return $this->sendSuccess("Profile photo updated successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function resumeUpdate(Request $request)
    {
        try {
            $model = Profile::where('user_id', $request->user()->id)->first();
            $request->validate([
                'resume' => VALIDATE_RESUME
            ]);

            if ($request->hasFile('resume')) {
                $file = $request->file('resume');
                $model->resume = uploadMedia($file, 'profile-photo', $model->resume);
            }
            if ($model->save()) {
                return $this->sendSuccess("Resume updated successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function appliedJobs(Request $request, Job $job)
    {
        $model = $job->appliedJobs($request->user()->id);
        return $this->sendSuccess('Job List', $model);
    }

    public function applyJob(Request $request,)
    {
        try {
            $request->validate([
                'job_id' => VALIDATE_ID
            ]);
            $job = Job::find($request->job_id);
            if (!empty($job->id)) {
                $job->users()->attach($request->user()->id);
                if (!empty(user()->email)) {
                    $data = [
                        'name' => user()->name,
                        'job_title' => $job->title,
                        'job_url' => url("/job/$job->slug/$job->id")
                    ];
                    Mail::to(user()->email)->send(new ApplyJob($data));
                }
                return $this->sendSuccess('Job applied successfully.');
            } else {
                return $this->sendError('Job not exist');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
