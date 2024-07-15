<?php

namespace App\Services;

use App\Models\Family;
use App\Models\Job;
use App\Models\JobExperience;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class ApiService extends Model
{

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
        $data->name = $user->name;
        $data->mobile = $user->mobile;
        $data->email = $user->email;
        $data->avatar = $profile->avatar ?? '';
        $data->resume = $profile->resume ?? '';
        $data->dob = $profile->dob ?? '';
        $data->family = $family ?? [];
        $data->workExperience = $workExperience ?? [];
        return $data;
    }
}
