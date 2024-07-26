<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Profile;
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
    

}
