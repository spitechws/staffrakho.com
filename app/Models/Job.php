<?php

namespace App\Models;

use App\Models\Base\JobBase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class Job extends JobBase
{

    public static function employerApplicationsCount($user_id, $job_id = null)
    {
        if (!empty($job_id)) {
            //Count single job applications
            return Applications::where('job_id', $job_id)->count();
        } else {

            //Count all job applications for logged in user
            $jobs = Job::where('user_id', Auth::user()->id)->get();
            $count = 0;
            foreach ($jobs as $job) {
                $count += Applications::where('job_id', $job->id)->count();
            }
            return $count;
        }
    }

    public static function getMyJobCandidates($aWhere = [])
    {
        $jobs = Job::where($aWhere)->get();
        foreach ($jobs as $key => $value) {
            $jobs[$key]->candidates = Applications::where('job_id', $value->id)->get();
        }
        return $jobs;
    }

    public function getJobLocations()
    {
        return $this->belongsToMany(Job::class, 'favorites', 'job_id', 'user_id')->withTimestamps();
    }

    public function favorites()
    {
        return $this->belongsToMany(Job::class, 'favorites', 'job_id', 'user_id')->withTimestamps();
    }

    public function jobRecommendations($job)
    {
        $data = [];

        $jobBasedOnCategory = Job::latest()
            ->where('category_id', $job->category_id)
            ->whereDate('last_date', '>', date('y-m-d'))
            ->where('id', '!=', $job->id)
            ->where('status', 1)
            ->limit(5)
            ->get();

        array_push($data, $jobBasedOnCategory);

        $jobBasedOnCompany = Job::latest()
            ->where('company_id', $job->company_id)
            ->whereDate('last_date', '>', date('y-m-d'))
            ->where('id', '!=', $job->id)
            ->where('status', 1)
            ->limit(5)
            ->get();
        array_push($data, $jobBasedOnCompany);
        $jobBasedOnPosition = Job::latest()
            ->where('position', 'LIKE', '%' . $job->position . '%')
            ->where('status', 1)
            ->limit(5);

        array_push($data, $jobBasedOnCompany, $jobBasedOnCategory, $jobBasedOnPosition);

        $collection = collect($data);
        $unique = $collection->unique('id');
        return $unique->values()->first();
    }

    public function jobDetails($id)
    {
        $model = Job::with(['company'])->find($id);
        //check for already applied
        if (isJobSeeker() && !empty($model->id)) {
            $applied = Applications::where(['job_id' => $model->id])->first();
            $model->alreadyApplied = empty($applied->id);
        }
        return $model;
    }


    public function recentJobs($jobSeekerId = 0)
    {
        $jobsSelect = 'j.id,j.user_id,j.description,j.category_id,j.sub_category_id,j.position,j.roles,j.address,';
        $jobsSelect .= 'j.type,j.number_of_vacancy,j.gender,j.status,j.last_date,j.state_id,j.city_id,j.profile_type';

        $sql = "SELECT  $jobsSelect,c.logo as company_logo,c.cname as company_name,cat.name as category_name,scat.name as sub_category_name,sta.state_name,cit.city_name ";
        $sql .= " FROM jobs as j ";
        $sql .= " INNER JOIN companies as c on j.company_id=c.id ";
        $sql .= " INNER JOIN categories as cat on j.category_id=cat.id ";
        $sql .= " INNER JOIN state as sta on j.state_id=sta.id ";
        $sql .= " INNER JOIN city as cit on j.state_id=cit.id ";
        $sql .= " INNER JOIN sub_categories as scat on j.sub_category_id=scat.id ";
        $sql .= " where j.status = 1 order by id desc limit 10";

        $jobs = DB::select($sql);
        foreach ($jobs as $job) {
           
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return $jobs;
    }

    public function details($jobSeekerId,$aWhere = [])
    {
        $query = DB::table('jobs as j')
            ->select('j.*', 'c.logo as company_logo', 'c.cname as company_name', 'cat.name as category_name', 'scat.name as sub_category_name', 'sta.state_name', 'cit.city_name')
            ->join('companies as c', 'j.company_id', '=', 'c.id')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id')
            ->join('state as sta', 'j.state_id', '=', 'sta.id')
            ->join('city as cit', 'j.city_id', '=', 'cit.id')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id')
            ->where('j.status', 1);
        if (!empty($aWhere)) {
            $query->where($aWhere);
        }
        $job = $query->first();
        if (!empty($job)) {
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return $job;
    }

    public function search(Request $request, $jobSeekerId = 0)
    {
        $id = $request->get('id');
        $profile_type = $request->get('profile_type');
        $category_id = $request->get('category_id');
        $state_id = $request->get('state_id');
        $city_id = $request->get('city_id');
        $sub_category_id = $request->get('sub_category_id');
        $type = $request->get('type');
        $gender = $request->get('gender');
        $salary = $request->get('salary');
        $zip = $request->get('zip');
        $business_type = $request->get('business_type');
        $company_look = $request->get('company_look');

        // Start building the query
        $query = DB::table('jobs as j')
            ->select('j.*', 'c.logo as company_logo', 'c.cname as company_name','c.company_look','c.business_type', 'cat.name as category_name', 'scat.name as sub_category_name', 'sta.state_name', 'cit.city_name')
            ->join('companies as c', 'j.company_id', '=', 'c.id')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id')
            ->join('state as sta', 'j.state_id', '=', 'sta.id')
            ->join('city as cit', 'j.city_id', '=', 'cit.id')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id')
            ->where('j.status', 1);

       

        // Add conditions based on input parameters
        if (!empty($id)) {
            $query->where('j.id', $id);
        }
        if (!empty($zip)) {
            $query->where('c.zip', $zip);
        }
        if (!empty($business_type)) {
            $query->where('c.business_type', $business_type);
        }
        if (!empty($company_look)) { // Corrected from $zip to $company_look
            $query->where('c.company_look', $company_look);
        }
        if (!empty($type)) {
            $query->where('j.type', $type);
        }
        if (!empty($gender)) {
            $query->where('j.gender', $gender);
        }
        if (!empty($salary)) {
            $query->where('j.salary', $salary);
        }
        if (!empty($profile_type)) {
            $query->where('j.profile_type', $profile_type);
        }
        if (!empty($city_id)) {
            $query->where('j.city_id', $city_id);
        }
        if (!empty($state_id)) {
            $query->where('j.state_id', $state_id);
        }
        if (!empty($category_id)) {
            $query->where('j.category_id', $category_id);
        }
        if (!empty($sub_category_id)) {
            $query->where('j.sub_category_id', $sub_category_id);
        }
        $total = $query->count();

        // Paginate the results      
        $pagination = getPagination($request, $total);
        $jobs = $query->offset($pagination['offset'])->limit($pagination['page_size'])->get();
        foreach ($jobs as $job) {         
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return ['data' => $jobs, 'pagination' => $pagination];
    }

    public function deleteJob($jobId)
    {
        $model = self::find($jobId);
        if (!empty($model->id)) {
            Applications::where('job_id', $model->id)->delete();
            Favorite::where('job_id', $model->id)->delete();
            $model->delete();
        }
    }

    // Jobs applied by job seeker
    public function appliedJobs($jobSeekerId)
    {
        $jobsSelect = 'j.*';
        $sql = "SELECT  $jobsSelect,c.logo as company_logo,c.cname as company_name,cat.name as category_name,scat.name as sub_category_name,sta.state_name,cit.city_name ";
        $sql .= " FROM job_user as ju ";
        $sql .= " INNER JOIN jobs as j on ju.job_id=j.id ";
        $sql .= " INNER JOIN companies as c on j.company_id=c.id ";
        $sql .= " INNER JOIN categories as cat on j.category_id=cat.id ";
        $sql .= " INNER JOIN state as sta on j.state_id=sta.id ";
        $sql .= " INNER JOIN city as cit on j.state_id=cit.id ";
        $sql .= " INNER JOIN sub_categories as scat on j.sub_category_id=scat.id ";
        $sql .= " where j.status = 1";

        if (!empty($id)) {
            $sql .= " AND ju.user_id=" . $jobSeekerId;
        }
        $jobs =  DB::select($sql);
        foreach ($jobs as $job) {
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return $jobs;
    }

    private function prepareJobDetails(&$job, $jobSeekerId)
    {
        $applied = Applications::where(['job_id' => $job->id, 'user_id' => $jobSeekerId])->first();
        if (!empty($applied->id)) {
            $job->already_applied = 1;
        } else {
            $job->already_applied = 0;
        }
        $job->type_label = JOB_TYPE[$job->type] ?? "";
        $job->profile_type_label = PROFILE_TYPE[$job->profile_type] ?? "";
        $job->company_look_label = COMPANY_LOOK[$job->company_look] ?? "";
        $job->business_type_label = BUSINESS_TYPES[$job->business_type] ?? "";
        $job->gender_label = GENDER_ARRAY[$job->gender] ?? "";
        return $job;
    }
}
