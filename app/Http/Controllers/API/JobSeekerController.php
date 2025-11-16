<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Http\Middleware\Employer;
use App\Mail\ApplyJob;
use App\Models\Favorite;
use App\Models\Job;
use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use App\Models\VisitedJobs;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;

class JobSeekerController extends ApiController
{

    public function dashboard(Request $request, ApiService $apiService)
    {
        $data = $apiService->dashboard($request->user()->id, USER_TYPE_SEEKER);
        return $this->sendSuccess('Dashboard', $data);
    }


    public function profile(Request $request, ApiService $apiService)
    {
        $model = $apiService->jobSeekerProfile($request->user()->id);
        return $this->sendSuccess('User details', $model);
    }

    public function notifications(Request $request, Message $message)
    {
        $this->user = $request->user();
        $data = $message->getUsersMessage($this->user->id);
        return $this->sendSuccess('Notifications', $data);
    }

    public function personalDetailsUpdate(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'gender' => 'required|' . Rule::in(array_keys(GENDER_ARRAY)),
                'zip' => VALIDATE_ZIP,
                'city_id' => VALIDATE_ID,
                'state_id' => VALIDATE_ID,
                'profile_type' => 'required|' . Rule::in(array_keys(PROFILE_TYPE)),
                'age_range' => 'required|' . Rule::in(array_keys(AGE_RANGE)),
                'marrital_status' => 'required|' . Rule::in(array_keys(MARRITAL_STATUS_ARRAY))
            ]);

            $user = $request->user();
            $user->update([
                'name' => request('name'),
            ]);
            $result = Profile::profileUpdate(['user_id' => $request->user()->id]);
            if ($result) {
                $profile = Profile::where('user_id', $request->user()->id)->first();
                return $this->sendSuccess("Personal details updated successfully", $profile);
            }
        });
    }

    public function photoUpdate(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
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
        });
    }

    public function resumeUpdate(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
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
        });
    }

    public function appliedJobs(Request $request, Job $job)
    {
        $model = $job->appliedJobs($request->user()->id);
        return $this->sendSuccess('Job List', $model);
    }

    public function applyJob(Request $request,)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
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
        });
    }

    //visited jobs
    public function visitedJobs(Request $request, Job $job)
    {
        $model = $job->visitedJobs($request->user()->id);
        return $this->sendSuccess('Visited jobs List', $model);
    }

    public function visitedJobAdd(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $userId = $request->user()->id;
            $request->validate([
                'job_id' => VALIDATE_ID
            ]);
            $job = Job::find($request->job_id);
            if (!empty($job->id)) {
                $exist = VisitedJobs::where(['jobseeker_id' => $userId, 'job_id' => $job->id])->first();
                if (empty($exist)) {
                    $model = new VisitedJobs();
                    $model->jobseeker_id = $userId;
                    $model->job_id = $job->id;
                    $model->save();
                }
                return $this->sendSuccess('Visited Job added successfully.');
            } else {
                return $this->sendError('Job not exist');
            }
        });
    }

    public function visitedJobDelete(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $model = VisitedJobs::find($id);
            if (!empty($model)) {
                $model->delete();
            }
            return $this->sendSuccess('Visited Job deleted successfully.');
        });
    }


    //favorite jobs
    public function favoriteJobs(Request $request, Job $job)
    {
        $model = $job->favoriteJobs($request->user()->id);
        return $this->sendSuccess('Favorite jobs List', $model);
    }

    public function favoriteJobAdd(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $userId = $request->user()->id;
            $request->validate([
                'job_id' => VALIDATE_ID
            ]);
            $job = Job::find($request->job_id);
            if (!empty($job->id)) {
                $exist = Favorite::where(['user_id' => $userId, 'job_id' => $job->id])->first();
                if (empty($exist)) {
                    $model = new Favorite();
                    $model->user_id = $userId;
                    $model->job_id = $job->id;
                    $model->save();
                }
                return $this->sendSuccess('Fvorite Job added successfully.');
            } else {
                return $this->sendError('Job not exist');
            }
        });
    }

    public function favoriteJobDelete(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $userId = $request->user()->id;
            $aWhere = ['job_id' => $id, 'user_id' => $userId];
            $deleted = Favorite::where($aWhere)->delete();
            if ($deleted) {
                return $this->sendSuccess('Fvorite job deleted successfully.');
            }
        });
    }
}
