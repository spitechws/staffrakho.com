<?php

namespace App\Services;

use App\Models\Applications;
use App\Models\Family;
use App\Models\Job;
use App\Models\JobExperience;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class ApiService extends Model
{

    public function jobSeekerDashboard($userId)
    {
        $data = [];
        $temp = new stdClass();
        $temp->label = "Applied Jobs";
        $temp->count = Applications::where(['user_id' => $userId])->count();
        $data[] = $temp;
        return $data;
    }


    public function employerDashboard($userId)
    {
        $data = [];
             
        $data[] =[
            'label'=>"Jobs",
            'count'=>(int)Job::where(['user_id' => $userId])->count()
        ];
        $data[] =[
            'label'=>"Applications",
            'count'=>(int)Job::employerApplicationsCount($userId)
        ];        
        return $data;
    }

    public function jobDetails($id)
    {
        $data = Job::with('company')->find($id);
        return $data;
    }

    public function jobSeekerProfile($userId)
    {
        $aWhere = ['user_id' => $userId];
        $user = User::find($userId);
        $profile = Profile::where($aWhere)->first();
        $family = Family::list($aWhere);
        $workExperience = JobExperience::list($aWhere);

        $data = new stdClass();
        //user
        $data->id = $user->id;
        $data->name = $user->name;
        $data->mobile = $user->mobile;
        $data->email = $user->email;
        //profile
        $data->address = $profile->address ?? '';
        $data->gender = $profile->gender ?? '';
        $data->dob = $profile->dob ?? '';
        $data->bio = $profile->bio ?? '';
        $data->skills = $profile->skills ?? '';
        $data->cover_letter = $profile->cover_letter ?? '';
        $data->avatar = $profile->avatar ?? '';
        $data->resume = $profile->resume ?? '';
        $data->zip = $profile->zip ?? '';
        $data->city_name = $profile->city->city_name ?? '';
        $data->state_name = $profile->state->state_name ?? '';
        $data->disability = $profile->disability ?? '';
        $data->transport_facility = $profile->transport_facility ? TRANSPORT_FACILITY[$profile->transport_facility] : '';
        $data->physically_fit = $profile->physically_fit ? PHYSICALLY_FIT[$profile->physically_fit] : '';
        $data->profile_type = $profile->profile_type ? PROFILE_TYPE[$profile->profile_type] : '';
        //family
        $data->family = $family ?? [];
        //work experience
        $data->workExperience = $workExperience ?? [];
        return $data;
    }
}
