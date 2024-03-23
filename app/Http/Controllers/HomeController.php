<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Testimonial;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;

class HomeController extends FrontendController
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request,User $user)
    {
        $data = $this->commonData();
       
        $data['posts'] = Post::where('status', 1)->get();
        $data['testimonial'] = Testimonial::where('status', 1)->get()->first();

        if (isAdmin()) {
            return redirect()->to(RouteServiceProvider::ADMIN_HOME);
        } elseif (isEmployer()) {
            $data['recentProfiles'] = $user->recentProfiles();
            return view('frontend.find-employee', $data);
        } else {
            $data['jobs'] = Job::latest()->limit(15)->where('status', 1)->get();
            return view('frontend.find-jobs', $data);
        }
    }

    /**
     * Display Search Result.
     */
    public function search(Request $request)
    {
        $data = $this->commonData();
        $keyword = $request->get('keyword');
        $skill = $request->get('skill');
        $category_id = $request->get('category_id');
        $city_id = $request->get('city_id');

        $aWhere = [
            'status' => 1
        ];
        if (!empty($city_id)) {
            $aWhere['city_id'] = $city_id;
        }
        if (!empty($category_id)) {
            $aWhere['category_id'] = $category_id;
        }
        if (!empty($skill)) {
            $aWhere['skill'] = $skill;
        }
        if (!empty($keyword)) {
            $aWhere[] = ['title', 'LIKE', '%' . $keyword . '%'];
            $aWhere[] = ['position', 'LIKE', '%' . $keyword . '%'];
        }
        $data['jobs'] = Job::where($aWhere)->paginate(25);
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('frontend.search_jobs', $data);
    }

    public function employeeSearch(Request $request)
    {
        $data = $this->commonData();
        $profile_type = $request->get('profile_type');
        $category_id = $request->get('category_id');
        $city_id = $request->get('city_id');

        $aWhere = [];
        if (!empty($city_id)) {
            $aWhere['city_id'] = $city_id;
        }
        if (!empty($category_id)) {
            $aWhere['category_id'] = $category_id;
        }
        if (!empty($profile_type)) {
            $aWhere['profile_type'] = $profile_type;
        }
        $data['aProfile'] = Profile::where($aWhere)->paginate(25);
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('frontend.search_employee', $data);
    }


    /**
     * Display a listing of the resource.
     */
    public function companyProfile(User $user, $id)
    {
        $data = $this->commonData();
        $data['model'] = $user->employerDetails();
        return view('frontend.company.profile', $data);
    }

    /**
     * Compnay metod
     */
    public function company()
    {
        $data = $this->commonData();
        $data['companies'] = Company::latest()->paginate(12);
        return view('frontend.company.company', $data);
    }

    /**
     * Display the specified resource.
     */
    public function show($job_slug)
    {
        $data = $this->commonData();
        $data['job'] = Job::where(['slug' => $job_slug])->first();
        $data['jobRecommendation'] = $this->jobRecommendation($data['job']);
        return view('frontend.jobs.show', $data);
    }

    private function jobRecommendation($job)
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



    /**
     * Job apply method.
     */
    public function apply(Request $request, $id)
    {
        $jobId = Job::find($id);
        $jobId->users()->attach(Auth::user()->id);
        return redirect()->back()->with('message', 'Job applied Successfully.');
    }

    // Search Jobs in
    public function searchJobs(Request $request)
    {
        $keyword = $request->get('keyword');
        $jobs = Job::where('status', 1)
            ->orWhere([['position', 'like', '%' . $keyword . '%'], ['title', 'like', '%' . $keyword . '%']])
            ->get();
        return response()->json($jobs);
    }

    public function employeeProfile(User $user, $user_id)
    {
        $data = $this->commonData();
        $data['model'] = $user->seekerDetails($user_id);
        return view('frontend.employee_profile', $data);
    }
}
