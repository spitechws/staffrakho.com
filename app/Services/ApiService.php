<?php

namespace App\Services;

use App\Models\Family;
use App\Models\Job;
use App\Models\JobExperience;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Model;

class ApiService extends Model
{   

    public function jobDetails($id)
    {      
        $data = Job::with('company')->find($id);
        return $data;
    }

    public function jobSeekerProfile($userId)
    {      
        $aWhere = ['user_id'=>$userId];
        $model = Profile::with(['user'])->where($aWhere)->first();
        $model->family = Family::where($aWhere)->get();
        $model->jobExperience = JobExperience::with(['category'])->where($aWhere)->get();
        return $model;
    }
    
    
}
