<?php

namespace App\Services;

use App\Models\Applications;
use App\Models\Base\UserBase;
use App\Models\Company;
use App\Models\Family;
use App\Models\Job;
use App\Models\JobExperience;
use App\Models\Profile;
use App\Models\ShortlistedProfile;
use App\Models\User;
use App\Models\VisitedProfile;
use Illuminate\Database\Eloquent\Model;
use stdClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiService extends Model
{

    public function dashboard($userId, $role)
    {
        $data = [];

        if ($role == USER_TYPE_SEEKER) {
            $data[] = [
                'key' => "applied_jobs",
                'label' => "Applied Jobs",
                'count' => (int)Applications::where(['user_id' => $userId])->count()
            ];
        } elseif ($role == USER_TYPE_EMPLOYER) {
            $data[] = [
                'key' => "job_posted",
                'label' => "Jobs Posted",
                'count' => (int)Job::where(['user_id' => $userId])->count()
            ];

            $data[] = [
                'key' => "application_received",
                'label' => "Applications Received",
                'count' => (int)Job::employerApplicationsCount($userId)
            ];

            $total = (int)User::where(['user_type' => USER_TYPE_SEEKER])->count();
            $visited = (int)VisitedProfile::where(['employer_id' => $userId])->count();
            $shortlisted = (int)ShortlistedProfile::where(['employer_id' => $userId])->count();

            $data[] = [
                'key' => "visited_profiles",
                'label' => "Visited Profiles",
                'count' => $visited
            ];

            $data[] = [
                'key' => "shortlisted_profiles",
                'label' => "Shortlisted Profiles",
                'count' => $shortlisted
            ];

            $data[] = [
                'key' => "new_profiles",
                'label' => "New Profiles",
                'count' => ($total - $visited)
            ];
        }
        return $data;
    }

    public function jobApplications($employerId = 0)
    {
        $data = [];
        $users = DB::table('jobs as j')
            ->leftJoin('job_user as ju', 'j.id', '=', 'ju.job_id')
            ->leftJoin('users as u', 'u.id', '=', 'ju.user_id')
            ->where('j.user_id', $employerId)
            ->select(['u.id', 'j.title'])
            ->get();
        foreach ($users as $row) {
            $temp = $this->jobSeekerProfile($row->id, 0);
            if (isValueNotEmpty($temp)) {
                $temp->job_title = $row->title;
                $data[] = $temp;
            }
        }
        return $data;
    }


    public function jobDetails($id)
    {
        $data = Job::with('company')->find($id);
        return $data;
    }

    public function recentProfiles(Request $request)
    {
        $employer = User::with('company')->where('id', $request->user()->id)->first();
        $query = DB::table('users as u')
            ->leftJoin('profiles as p', 'u.id', '=', 'p.user_id')
            ->where('u.user_type', USER_TYPE_SEEKER)
            ->where('p.experienced_business_type', $employer->company->business_type);

        if (!empty($employer->company->state_id) && !empty($employer->company->city_id)) {
            $query->orWhere(function ($query) use ($employer) {
                if (!empty($employer->company->state_id)) {
                    $query->where('p.state_id', $employer->company->state_id);
                }
                if (!empty($employer->company->city_id)) {
                    $query->where('p.city_id', $employer->company->city_id);
                }
            });
        }

        $users = $query->select(['u.id'])
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();
        $data = [];
        foreach ($users as $user) {
            $data[] = $this->jobSeekerProfile($user->id, $employer->id);
        }
        return $data;
    }

    public function shortlistedProfiles(Request $request)
    {
        $users = ShortlistedProfile::with(['jobseeker'])->where('employer_id', $request->user()->id)
            ->orderBy('updated_at', 'desc')
            ->get();
        $data = [];
        foreach ($users as $row) {
            if (isValueNotEmpty($row->jobseeker)) {
                $data[] = $this->jobSeekerProfile($row->jobseeker_id, $request->user()->id);
            }
        }
        return $data;
    }

    public function visitedProfiles(Request $request)
    {
        $users = VisitedProfile::with(['jobseeker'])->where('employer_id', $request->user()->id)
            ->orderBy('updated_at', 'desc')
            ->groupBy('jobseeker_id')
            ->get();
        $data = [];
        foreach ($users as $row) {
            if (isValueNotEmpty($row->jobseeker)) {
                $data[] = $this->jobSeekerProfile($row->jobseeker_id, $request->user()->id);
            }
        }
        return $data;
    }

    public function searchProfiles(Request $request)
    {

        //filter for category and subcategory from job experience table
        $selectedUserids = [];
        if (isValueNotEmpty($request->category_id) || isValueNotEmpty($request->sub_category_id)) {
            $query = JobExperience::select(['user_id']);
            if (isValueNotEmpty($request->category_id)) {
                $query->where('category_id', $request->category_id);
            }
            if (isValueNotEmpty($request->sub_category_id)) {
                $query->where('sub_category_id', $request->sub_category_id);
            }
            $query->groupBy('user_id');
            $userids = $query->get();

            foreach ($userids as $key => $row) {
                $selectedUserids[] = $row->user_id;
            }
        }
        
        dd($selectedUserids);

        // filter from profile table 
        $id = $request->get('id');
        $employerId = isValueNotEmpty($request->user()->id) ? $request->user()->id : 0;

        $select = ['users.name', 'users.mobile', 'users.email', 'profiles.*'];
        $query = User::select($select)
            ->join('profiles', 'users.id', '=', 'profiles.user_id');

        if (isValueNotEmpty($selectedUserids)) {
            $query->whereIn('users.id', $selectedUserids);
        }


        if (isValueNotEmpty($request->village)) {
            $query->where('profiles.village', 'like', '%' . $request->village . '%');
        }

        if (isValueNotEmpty($request->work_experience)) {
            $query->where('profiles.work_experience', $request->work_experience);
        }
        if (isValueNotEmpty($request->job_preference)) {
            $query->where('profiles.job_preference', $request->job_preference);
        }
        if (isValueNotEmpty($request->experienced_business_type)) {
            $query->where('profiles.experienced_business_type', $request->experienced_business_type);
        }
        if (isValueNotEmpty($request->salary_expectation)) {
            $query->where('profiles.salary_expectation', $request->salary_expectation);
        }
        if (isValueNotEmpty($request->mobile)) {
            $query->where('users.mobile', $request->mobile);
        }
        if (isValueNotEmpty($request->gender)) {
            $query->where('profiles.gender', $request->gender);
        }
        if (isValueNotEmpty($request->zip)) {
            $query->where('profiles.zip', $request->zip);
        }
        if (isValueNotEmpty($request->profile_type)) {
            $query->where('profiles.profile_type', $request->profile_type);
        }

        if (isValueNotEmpty($request->state_id)) {
            $query->where('profiles.state_id', $request->state_id);
        }
        if (isValueNotEmpty($request->city_id)) {
            $query->where('profiles.city_id', $request->city_id);
        }
        if (isValueNotEmpty($request->zip)) {
            $query->where('profiles.zip', $request->zip);
        }
        if (isValueNotEmpty($request->marrital_status)) {
            $query->where('profiles.marrital_status', $request->marrital_status);
        }
        if (isValueNotEmpty($request->job_looking_status)) {
            $query->where('profiles.job_looking_status', $request->job_looking_status);
        }

        $total = $query->count();
        if (isValueNotEmpty($id)) {
            $query->where('profiles.id', $id);
        }

        // Paginate the results      
        $pagination = getPagination($request, $total);
        $jobSeekers = $query->offset($pagination['offset'])->limit($pagination['page_size'])->get();
        $data = [];
        foreach ($jobSeekers as $seeker) {
            $data[] = $this->jobSeekerProfile($seeker->user_id, $employerId);
        }
        return ['pagination' => $pagination, 'data' => $data];
    }

    public function jobSeekerProfile($userId, $employerId = 0)
    {
        $aWhere = ['user_id' => $userId];
        $user = User::find($userId);
        $profile = Profile::where($aWhere)->first();
        $family = Family::list($aWhere);
        $workExperience = JobExperience::list($aWhere);

        if (isValueNotEmpty($profile)) {


            $data = new stdClass();

            //user
            $data->id = $user->id;
            $data->name = $user->name;
            $data->mobile = $user->mobile;
            $data->email = $user->email;

            //shortlisted
            $shortlisted = ShortlistedProfile::where(['jobseeker_id' => $userId, 'employer_id' => $employerId])->count();
            $data->is_shortlisted = $shortlisted > 0 ? 1 : 0;

            //profile
            $data->interested_for_short_term_jobs = $profile->interested_for_short_term_jobs;
            $data->job_looking_status = $profile->job_looking_status;
            $data->job_looking_status_label = $profile?->job_looking_status ? JOB_LOOKING_STATUS[$profile->job_looking_status] : '';
            $data->marrital_status = $profile->marrital_status;
            $data->age_range = $profile->age_range;
            $data->role = $profile?->role ?? '';
            $data->address = $profile?->address ?? '';
            $data->gender = $profile?->gender ?? '';
            $data->dob = $profile?->dob ? convertDate($profile?->dob) : '';
            $data->bio = $profile->bio ?? '';
            $data->skills = $profile->skills ?? '';
            $data->cover_letter = $profile->cover_letter ?? '';
            $data->avatar = $profile->avatar ?? '';
            $data->resume = $profile->resume ?? '';
            $data->zip = $profile->zip ?? '';
            $data->city_name = $profile->city->city_name ?? '';
            $data->state_name = $profile->state->state_name ?? '';
            $data->disability = $profile->disability ?? '';
            $data->transport_facility = $profile?->transport_facility ? TRANSPORT_FACILITY[$profile->transport_facility] : '';
            $data->physically_fit = $profile?->physically_fit ? PHYSICALLY_FIT[$profile->physically_fit] : '';
            $data->profile_type = isset(PROFILE_TYPE[$profile->profile_type]) ? PROFILE_TYPE[$profile->profile_type] : '';
            $data->gender_label = isset(GENDER_ARRAY[$profile->gender]) ? GENDER_ARRAY[$profile->gender] : '';
            $data->sub_district = $profile?->sub_district;
            $data->disability_details = $profile?->disability_details ?? '';
            $data->age_range_label = $profile?->age_range ? AGE_RANGE[$profile->age_range] : '';
            $data->village = $profile?->village;
            $data->marrital_status_label = $profile?->marrital_status ? MARRITAL_STATUS_ARRAY[$profile->marrital_status] : '';
            $data->work_experience_label = $profile?->work_experience ? EXPERIENCE_ARRAY[$profile->work_experience] : '';
            $data->salary_expectation_label = $profile?->salary_expectation ? SALARY_RANGE[$profile->salary_expectation] : '';
            $data->job_preference_label = $profile?->job_preference ? JOB_TYPE[$profile->job_preference] : '';
            $data->experienced_business_type_label = $profile?->experienced_business_type ? BUSINESS_TYPES[$profile->experienced_business_type] : '';
            //family
            $data->family = $family ?? [];
            //work experience
            $data->workExperience = $workExperience ?? [];
            return $data;
        } else {
            return null;
        }
    }

    public function employerDetails($userId)
    {
        $aWhere = ['user_id' => $userId];
        $user = User::where(['user_type' => USER_TYPE_EMPLOYER, 'id' => $userId])->first();
        $company = Company::with(['state', 'city', 'category', 'subCategory'])->where($aWhere)->first();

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
        $data->business_type = BUSINESS_TYPES[$company->business_type] ?? '';
        $data->state_id = $company->state_id;
        $data->state_name = $company->state->state_name;
        $data->opening_days = isValueNotEmpty($company->opening_days) ? unserialize($company->opening_days) : [];
        $data->floor = $company->floor;
        $data->from_time = $company->from_time;
        $data->to_time = $company->to_time;
        $data->boys_from_time = $company->boys_from_time;
        $data->boys_to_time = $company->boys_to_time;
        $data->girls_from_time = $company->girls_from_time;
        $data->girls_to_time = $company->girls_to_time;
        $data->contact_no = $company->contact_no;
        $data->company_look = $company->company_look;
        $data->company_look_label = COMPANY_LOOK[$company->company_look] ?? '';
        $data->photo1 = $company->photo1;
        $data->photo2 = $company->photo2;
        $data->photo3 = $company->photo3;
        $data->photo4 = $company->photo4;
        $data->photo5 = $company->photo5;
        $data->photo6 = $company->photo6;
        $data->village = $company->village;
        $data->category_id = $company->category_id;
        $data->category_name = $company->category->name;
        $data->sub_category_id = $company->sub_category_id;
        $data->sub_category_name = $company->subCategory->name;
        return $data;
    }
}
