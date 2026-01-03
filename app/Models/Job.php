<?php

namespace App\Models;

use App\Models\Base\JobBase;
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
            $jobs = Job::where('user_id', $user_id)->get();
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
        $query = DB::table('jobs as j')
            ->select(JOB_SELECT_FIELDS)
            ->join('companies as c', 'j.company_id', '=', 'c.id','left')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id','left')
            ->join('state as sta', 'j.state_id', '=', 'sta.id')
            ->join('city as cit', 'j.city_id', '=', 'cit.id','left')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id','left')
            ->where('j.status', '1')
            ->whereNull('j.deleted_at')
            ->orderBy('j.id', 'desc');

        $jobs = $query->get()->take(10);
        foreach ($jobs as $job) {           
            $this->prepareJobDetails($job,$jobSeekerId);
        }
        return $jobs;
    }

    public function details($jobSeekerId, $aWhere = [])
    {
        $query = DB::table('jobs as j')
            ->select(JOB_SELECT_FIELDS)
            ->join('companies as c', 'j.company_id', '=', 'c.id')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id')
            ->join('state as sta', 'j.state_id', '=', 'sta.id')
            ->join('city as cit', 'j.city_id', '=', 'cit.id')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id')
            ->where('j.status', 1)
            ->whereNull('j.deleted_at');
        if (!empty($aWhere)) {
            $query->where($aWhere);
        }
        $job = $query->first();
        if (!empty($job)) {
            $this->prepareJobDetails($job,$jobSeekerId);
        }
        return $job;
    }

    public function search(Request $request, $jobSeekerId = 0)
    {
        $id = $request->get('id');
        $profile_type = $request->get('profile_type');
        $experience = $request->get('experience');
        $village = $request->get('village');
        $sub_district = $request->get('sub_district');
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
        $type = $request->get('type');

        //sorting
        $sort_field = $request->get('sort_field', 'j.id');
        $sort_order = $request->get('sort_order', 'desc');

        // Start building the query
        $query = DB::table('jobs as j')
            ->select(JOB_SELECT_FIELDS)
            ->join('companies as c', 'j.company_id', '=', 'c.id','left')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id','left')
            ->join('state as sta', 'j.state_id', '=', 'sta.id','left')
            ->join('city as cit', 'j.city_id', '=', 'cit.id','left')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id','left')
            ->where('j.status', '1')
            ->whereNull('j.deleted_at')
            ->orderBy($sort_field, $sort_order);
        //dd($query->toSql());
        // Add conditions based on input parameters
        if (!empty($id)) {
            $query->where('j.id', $id);
        }
        if (!empty($type)) {
            $query->where('j.type', $type);
        }
        if (!empty($experience)) {
            $query->where('j.experience', $experience);
        }
        if (!empty($village)) {
            $query->where('j.village', $village);
        }
        
        if (!empty($sub_district)) {
            $query->where('j.sub_district', $sub_district);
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
            $this->prepareJobDetails($job,$jobSeekerId);
        }
        return ['data' => $jobs, 'pagination' => $pagination];
    }

    public function employerJobs(Request $request, $employerId = 0)
    {
        // Start building the query
        $query = DB::table('jobs as j')
            ->select(JOB_SELECT_FIELDS)
            ->leftJoin('companies as c', 'j.company_id', '=', 'c.id')
            ->leftJoin('categories as cat', 'j.category_id', '=', 'cat.id')
            ->leftJoin('state as sta', 'j.state_id', '=', 'sta.id')
            ->leftJoin('city as cit', 'j.city_id', '=', 'cit.id')
            ->leftJoin('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id')
            ->where('j.user_id', $employerId)
            ->whereNull('j.deleted_at')
            ->orderBy('j.id', 'desc');
        // debug($query->toSql());
        $jobs = $query->get();
        foreach ($jobs as $job) {
            $job->applicant_count = Applications::where(['job_id' => $job->id])->count();
            $this->prepareJobDetails($job);
        }
        return $jobs;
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

        $query = DB::table('job_user as ju')
            ->select(JOB_SELECT_FIELDS)
            ->join('jobs as j', 'ju.job_id', '=', 'j.id')
            ->join('companies as c', 'j.company_id', '=', 'c.id')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id')
            ->join('state as sta', 'j.state_id', '=', 'sta.id')
            ->join('city as cit', 'j.city_id', '=', 'cit.id')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id')
            ->where('j.status', 1)
            ->whereNull('j.deleted_at')
            ->where('ju.user_id', $jobSeekerId)
            ->orderBy('ju.id', 'desc');

        $jobs =  $query->get();
        foreach ($jobs as $job) {          
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return $jobs;
    }

    //visited jobs
    public function visitedJobs($jobSeekerId)
    {
        $query = DB::table('visited_jobs as vj')
            ->select(JOB_SELECT_FIELDS)
            ->join('jobs as j', 'vj.job_id', '=', 'j.id')
            ->join('companies as c', 'j.company_id', '=', 'c.id')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id')
            ->join('state as sta', 'j.state_id', '=', 'sta.id')
            ->join('city as cit', 'j.city_id', '=', 'cit.id')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id')
            ->where('j.status', 1)
            ->whereNull('j.deleted_at')
            ->where('vj.jobseeker_id', $jobSeekerId)
            ->orderBy('vj.id', 'desc');

        $jobs =  $query->get();
        foreach ($jobs as $job) {
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return $jobs;
    }


    public function favoriteJobs($jobSeekerId)
    {
        $query = DB::table('favorites as fj')
            ->select(JOB_SELECT_FIELDS)
            ->join('jobs as j', 'fj.job_id', '=', 'j.id','left')
            ->join('companies as c', 'j.company_id', '=', 'c.id','left')
            ->join('categories as cat', 'j.category_id', '=', 'cat.id','left')
            ->join('state as sta', 'j.state_id', '=', 'sta.id','left')
            ->join('city as cit', 'j.city_id', '=', 'cit.id','left')
            ->join('sub_categories as scat', 'j.sub_category_id', '=', 'scat.id','left')
            ->where('j.status', '1')
            ->whereNull('j.deleted_at')
            ->where('fj.user_id', $jobSeekerId)
            ->orderBy('fj.id', 'desc');

        $jobs =  $query->get();
        foreach ($jobs as $job) {
            $this->prepareJobDetails($job, $jobSeekerId);
        }
        return $jobs;
    }

    private function prepareJobDetails(&$job, $jobSeekerId = 0)
    {
        $job->already_applied = 0;
        $job->is_favorite = 0;
        if($jobSeekerId>0){
            $favorite = Favorite::where(['job_id' => $job->id, 'user_id' => $jobSeekerId])->first();
            if (!empty($favorite->id)) {
                $job->is_favorite = 1;
            }
            $applied = Applications::where(['job_id' => $job->id, 'user_id' => $jobSeekerId])->first();
            if (!empty($applied->id)) {
                $job->already_applied = 1;
            } 
        }        

        $job->created_at = convertDate($job->created_at);
        $job->type_label = JOB_TYPE[$job->type] ?? "";
        $job->experience_label = EXPERIENCE_ARRAY[$job->experience] ?? "";
        $job->salary_label = SALARY_RANGE[$job->salary] ?? "";
        $job->profile_type_label = PROFILE_TYPE[$job->profile_type] ?? "";
        $job->company_look_label = COMPANY_LOOK[$job->company_look] ?? "";
        $job->business_type_label = BUSINESS_TYPES[$job->business_type] ?? "";
        $job->gender_label = GENDER_ARRAY[$job->gender] ?? "";
        $job->required_education_label = EDUCATION_ARRAY[$job->required_education] ?? '';
        $job->job_duration_label = SHORT_TERM_JOB_DURATION[$job->job_duration] ?? "";
        return $job;
    }
}
