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

    public function employerDetails($aWhere)
    {
        return Company::where($aWhere)->first();
    }

    public function seekerDetails($userId)
    {
        $model = self::with(['profile'])->where(['id' => $userId])->first();
        if ($model->profile) {
            $model->role = $model->profile->role;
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

    /**
     * Override delete method to prevent admin user deletion
     */
    public function delete()
    {
        // Prevent admin user deletion at any cost
        if ($this->user_type == USER_TYPE_ADMIN) {
            throw new \Exception('Admin users cannot be deleted.');
        }
        
        return parent::delete();
    }

    /**
     * Override forceDelete method to prevent admin user deletion
     */
    public function forceDelete()
    {
        // Prevent admin user deletion at any cost
        if ($this->user_type == USER_TYPE_ADMIN) {
            throw new \Exception('Admin users cannot be deleted.');
        }
        
        return parent::forceDelete();
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        if (!empty($user->id)) {
            // Prevent admin user deletion at any cost
            if ($user->user_type == USER_TYPE_ADMIN) {
                throw new \Exception('Admin users cannot be deleted.');
            }
            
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
