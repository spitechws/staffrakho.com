<?php

namespace App\Models;

use App\Models\Base\UserBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use stdClass;

class User extends UserBase
{
    public function counts(array $aWhere)
    {
        $count = new stdClass;
        $user = self::where($aWhere)->first();
        if (isEmployer()) {
            $count->myJobs = Job::where('user_id', $user->id)->count();
            $count->applications = Job::employerApplicationsCount(Auth::user()->id);
        }
        return $count;
    }

    public function employerDetails($userId)
    {
        $aWhere = ['user_id' => $userId];
        $user = User::where(['user_type' => USER_TYPE_EMPLOYER])->first();
        $company = Company::with(['state','city'])->where($aWhere)->first();

        $data = new stdClass();

        //user
        $data->id = $user->id;
        $data->name = $user->name;
        $data->mobile = $user->mobile;
        $data->email = $user->email;
        $data->user_type = $user->user_type;
        $data->profile_completion_percent = $user->profile_completion_percent;

        //company
        $data->company_name = $company->cname;
        $data->address = $company->address;
        $data->logo = $company->logo;
        $data->banner = $company->banner;
        $data->description = $company->description;
        $data->city_id = $company->city_id;
        $data->city_name = $company->city->city_name;
        $data->zip = $company->zip;
        $data->business_type = BUSINESS_TYPES[$company->business_type]??'';
        $data->state_id = $company->state_id;
        $data->state_name = $company->state->state_name;
        $data->opening_days = $company->opening_days;
        $data->floor = $company->floor;
        $data->from_time = $company->from_time;
        $data->to_time = $company->to_time;
        $data->boys_from_time = $company->boys_from_time;
        $data->boys_to_time = $company->boys_to_time;
        $data->girls_from_time = $company->girls_from_time;
        $data->girls_to_time = $company->girls_to_time;
        $data->contact_no = $company->contact_no;
        $data->company_look = $company->company_look;
        $data->photo1 = $company->photo1;
        $data->photo2 = $company->photo2;
        $data->photo3 = $company->photo3;
        $data->photo4 = $company->photo4;
        $data->photo5 = $company->photo5;
        $data->photo6 = $company->photo6;
        return $data;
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
            $profileList = Profile::latest()->limit(15)->get();
        } else {
            $profile_type = $request->get('profile_type');
            $category_id = $request->get('category_id');
            $sub_category_id = $request->get('sub_category_id');
            $state_id = $request->get('state_id');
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
                if (!empty($state_id)) {
                    $aWhere['state_id'] = $state_id;
                }
                $profileList = Profile::where($aWhere)->paginate(FRONTEND_DEFAULT_PAGE_SIZE);
            }
        }
        return $profileList;
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        if (!empty($user->id)) {
            if ($user->user_type == USER_TYPE_SEEKER) {
                //delete job applications
                Applications::where(['user_id' => $user->id])->delete();

                //delete Favorite jobs
                Favorite::where(['user_id' => $user->id])->delete();

                $profile = Profile::where(['user_id' => $user->id])->first();
                if (!empty($profile->id)) {
                    deleteMedia($profile->avatar);
                    deleteMedia($profile->cover_letter);
                    deleteMedia($profile->resume);
                    $profile->delete();
                }
            } elseif ($user->user_type == USER_TYPE_EMPLOYER) {

                //delete Jobs and job applications
                $jobs = Job::where(['user_id' => $user->id])->get();
                foreach ($jobs as $job) {
                    Applications::where(['job_id' => $job->id])->delete();
                    Favorite::where(['job_id' => $job->id])->delete();
                    $job->delete();
                }

                //delete Company
                $company = Company::where(['user_id' => $user->id])->delete();
                if (!empty($company->id)) {
                    deleteMedia($company->logo);
                    deleteMedia($company->banner);
                    deleteMedia($company->photo1);
                    deleteMedia($company->photo2);
                    deleteMedia($company->photo3);
                    deleteMedia($company->photo4);
                    deleteMedia($company->photo5);
                    deleteMedia($company->photo6);
                    $company->delete();
                }
            }
            $user->delete();
        }
    }
}
