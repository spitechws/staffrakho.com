<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Services\ApiService;
use Illuminate\Http\Request;

class ProfileController extends ApiController
{

    public function index(Request $request, ApiService $apiService)
    {
        $data = $apiService->searchProfiles($request);     
        return $this->sendSuccess('Jobseeker Profiles', $data['data'],$data['pagination']);
    }

    public function details(ApiService $apiService,$job_seeker_id)
    {
        $data = $apiService->jobSeekerProfile($job_seeker_id);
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
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Shortlisted Profiles', $model);
    }

    public function shortlistedProfileAdd(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Shortlisted Profiles', $model);
    }

    public function shortlistedProfileDelete(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Shortlisted Profiles', $model);
    }

    public function visitedProfiles(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Visited Profiles', $model);
    }

    public function visitedProfileAdd(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Visited Profiles', $model);
    }

    public function visitedProfileDelete(Request $request, ApiService $apiService)
    {
        $model = $apiService->recentProfiles($request);
        return $this->sendSuccess('Visited Profiles', $model);
    }
    

}
