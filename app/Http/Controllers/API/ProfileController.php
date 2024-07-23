<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends ApiController
{

    public function index(Request $request, Profile $profile)
    {
        $data = $profile->searchProfiles($request);
        return $this->sendSuccess('Jobseeker Profiles', $data['jobs'],$data['pagination']);
    }

    public function details(Request $request, Profile $profile,$job_seeker_id)
    {
        $data = $profile->searchProfiles($request,$job_seeker_id);
        return $this->sendSuccess('Jobseeker Profiles', $data['jobs'],$data['pagination']);
    }

     /**
     * Search candidate profiles
     */
    public function recentProfiles(Request $request, Profile $profile)
    {
        $model = $profile->recentProfiles($request);
        return $this->sendSuccess('Jobseeker Recent Profiles', $model);
    }
    

}
