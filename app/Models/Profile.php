<?php

namespace App\Models;

use App\Models\Base\ProfileBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Profile extends ProfileBase
{

    public static function searchByCategory($jobCategoryId = null, $subCategoryId = null)
    {
        $aWhere = [];
        if ($jobCategoryId) {
            $aWhere['category_id'] = $jobCategoryId;
        }
        if ($subCategoryId) {
            $aWhere['sub_category_id'] = $subCategoryId;
        }
        $uniqueUserIds = JobExperience::where($aWhere)
            ->distinct()
            ->pluck('user_id');
        if (!empty($uniqueUserIds)) {
            return Profile::whereIn('user_id', $uniqueUserIds)->paginate(FRONTEND_DEFAULT_PAGE_SIZE);
        } else {
            return [];
        }
    }

    public function employeeProfile($userId)
    {
        $aWhere = ['user_id' => $userId];
        $model = Profile::with(['user'])->where($aWhere)->first();
        $model->family = Family::where($aWhere)->get();
        $model->jobExperience = JobExperience::with(['category'])->where($aWhere)->get();
        return $model;
    }




    public function recentProfiles(Request $request)
    {
        $query = User::select('users.name', 'users.mobile', 'users.email', 'profiles.*')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.status', 1)
            ->orderBy('profiles.updated_at', 'desc')
            ->take(10);
        return $query->get();
    }

    public function details($jobSeekerId)
    {
        $query = User::select('users.name', 'users.mobile', 'users.email', 'profiles.*')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.status', 1)
            ->where('users.user_id', $jobSeekerId);
        return $query->first();
    }

    public static function profileUpdate($aWhere = [])
    {
        return Profile::where($aWhere)->update([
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
            'sub_district' => request('sub_district'),
            'disability_details' => request('disability_details'),
            'age_range' => request('age_range'),
            'village' => request('village'),
            'marrital_status' => request('marrital_status'),
            'job_looking_status' => request('job_looking_status'),
            'interested_for_short_term_jobs' => request('interested_for_short_term_jobs'),
            'work_experience' => request('work_experience'),
            'salary_expectation' => request('salary_expectation'),
            'job_preference' => request('job_preference'),
            'experienced_business_type' => request('experienced_business_type'),
        ]);
    }
}
