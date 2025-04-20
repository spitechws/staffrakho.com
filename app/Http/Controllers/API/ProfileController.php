<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\ShortlistedProfile;
use App\Models\User;
use App\Models\VisitedProfile;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Throwable;

class ProfileController extends ApiController
{

    public function index(Request $request, ApiService $apiService)
    {
        $data = $apiService->searchProfiles($request);
        return $this->sendSuccess('Jobseeker Profiles', $data['data'], $data['pagination']);
    }

    public function details(Request $request, ApiService $apiService, $job_seeker_id)
    {
        $data = $apiService->jobSeekerProfile($job_seeker_id, $request->user()->id);
        return $this->sendSuccess('Jobseeker Profiles', $data);
    }

    /**
     * Search candidate profiles
     */
    public function recentProfiles(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Jobseeker Recent Profiles', $model);
    }

    public function newProfiles(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('New Profiles', $model);
    }

    public function shortlistedProfiles(Request $request, ApiService $apiService)
    {
        $model = $apiService->shortlistedProfiles($request);
        return $this->sendSuccess('Shortlisted Profiles', $model);
    }

    public function shortlistedProfileAdd(Request $request)
    {
        try {
            $request->validate([
                'jobseeker_id' => VALIDATE_ID,
            ]);
            $model = new ShortlistedProfile();
            $model->employer_id = $request->user()->id;
            $model->jobseeker_id = $request->jobseeker_id;
            $model->save();
            return $this->sendSuccess('Profile shortlisted successfully', $model);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function shortlistedProfileDelete(Request $request, $id)
    {
        $aWhere = [
            'jobseeker_id' => $id,
            'employer_id' => $request->user()->id
        ];
        $model = ShortlistedProfile::where($aWhere)->first();
        if (!empty($model->id)) {
            $model->delete();
            return $this->sendSuccess('Shortlisted profile deleted successfully');
        } else {
            return $this->sendSuccess('Profile not found');
        }
    }

    public function visitedProfiles(Request $request, ApiService $apiService)
    {
        $model = $apiService->visitedProfiles($request);
        return $this->sendSuccess('Visited Profiles', $model);
    }

    public function visitedProfileAdd(Request $request)
    {
        try {
            $request->validate([
                'jobseeker_id' => VALIDATE_ID,
            ]);
            $employer = User::find($request->user()->id);
            if (empty($employer)) {
                return $this->sendError('Employer not found');
            }
            $jobseeker = User::find($request->jobseeker_id);
            if (empty($jobseeker)) {
                return $this->sendError('Jobseeker not found');
            }
            if ($employer->id == $jobseeker->id) {
                return $this->sendError('You cannot visit your own profile');
            }
            $model = VisitedProfile::firstOrCreate(
                [
                    'employer_id' => $request->user()->id,
                    'jobseeker_id' => $request->jobseeker_id
                ]
            );
            return $this->sendSuccess('Profile added to visited profile successfully', $model);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function visitedProfileDelete(Request $request, $id)
    {
        $aWhere = [
            'jobseeker_id' => $id,
            'employer_id' => $request->user()->id
        ];
        $model = VisitedProfile::where($aWhere)->first();
        if (!empty($model->id)) {
            $model->delete();
            return $this->sendSuccess('Visited profile deleted successfully');
        } else {
            return $this->sendSuccess('Profile not found');
        }
    }
}
