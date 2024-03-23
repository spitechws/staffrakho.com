<?php

namespace App\Models;

use App\Models\Base\UserBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use stdClass;

class User extends UserBase
{
    public function counts()
    {
        $count = new stdClass;
        $user = self::where(['id' => Auth::user()->id])->first();
        if (isEmployer()) {
            $count->myJobs = Job::where('user_id', $user->id)->count();
            $count->applications = Job::jobApplicationsCount();
        }
        return $count;
    }

    public function employerDetails()
    {
        $model = self::where(['id' => Auth::user()->id])->first();
        if (!empty($model->company->id)) {
            $model->address = $model->company->address;
            $model->cname = $model->company->cname;
            $model->slug = $model->company->slug;
            $model->description = $model->company->description;
            $model->banner = $model->company->banner;
            $model->logo = $model->company->logo;
            $model->contact_no = $model->company->contact_no;
            $model->business_type = $model->company->business_type;
            $model->city_id = $model->company->city_id;
            $model->state_id = $model->company->state_id;
            $model->photo1 = $model->company->photo1;
            $model->photo2 = $model->company->photo2;
            $model->photo3 = $model->company->photo3;
            $model->photo4 = $model->company->photo4;
            $model->photo5 = $model->company->photo5;
            $model->photo6 = $model->company->photo6;
        }
        return $model;
    }

    public function seekerDetails($userId)
    {
        $model = self::with(['profile'])->where(['id' => $userId])->first();
        if ($model->profile) {
            $model->address = $model->profile->address;
            $model->gender = $model->profile->gender;
            $model->dob = $model->profile->dob;
            $model->bio = $model->profile->bio;
            $model->cover_letter = $model->profile->cover_letter;
            $model->resume = $model->profile->resume;
            $model->avatar = $model->profile->avatar;
            $model->skills = $model->profile->skills;
            $model->zip = $model->profile->zip;
            $model->state_id = $model->profile->state_id;
            $model->city_id = $model->profile->city_id;
            $model->disability = $model->profile->disability;
            $model->physically_fit = $model->profile->physically_fit;
            $model->transport_facility = $model->profile->transport_facility;
        }
        $model->family = Family::where('user_id', $userId)->get();
        $model->jobExperience = JobExperience::where('user_id', $userId)->get();
        return $model;
    }


    public function employeeSearch(Request $request, $isRecent = false)
    {
        $profileList = [];
        if ($isRecent) {
            $profileList = Profile::latest()->limit(15);
        } else {
            $profile_type = $request->get('profile_type');
            $category_id = $request->get('category_id');
            $sub_category_id = $request->get('sub_category_id');
            $city_id = $request->get('city_id');
            $aWhere = [];
            if (!empty($category_id) || !empty($sub_category_id)) {
                $profileList = Profile::searchByCategory($category_id, $sub_category_id);
            } else {
                if (!empty($profile_type)) {
                    $aWhere['profile_type'] = $profile_type;
                }
                if (!empty($city_id)) {
                    $aWhere['city_id'] = $city_id;
                }
                $profileList = Profile::where($aWhere)->paginate(FRONTEND_DEFAULT_PAGE_SIZE);
            }
        }
        return $profileList;
    }
}
