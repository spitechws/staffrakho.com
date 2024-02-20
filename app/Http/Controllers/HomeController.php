<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Testimonial;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;

class HomeController extends FrontendController
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->commonData();
        if (isAdmin()) {
            return redirect()->to(RouteServiceProvider::ADMIN_HOME);
        } elseif (isEmployer()) {
            $data['jobs'] = Job::latest()->limit(15)->where('status', 1)->get();
            $data['companies'] = Company::inRandomOrder()->take(12)->get();
            $data['posts'] = Post::where('status', 1)->get();
            $data['testimonial'] = Testimonial::where('status', 1)->get()->first();
            $data['categories'] = Category::has('jobs')->where('status', 1)->get();
            return view('find-employee', $data);
        } else {
            $data['jobs'] = Job::latest()->limit(15)->where('status', 1)->get();
            $data['companies'] = Company::inRandomOrder()->take(12)->get();
            $data['posts'] = Post::where('status', 1)->get();
            $data['testimonial'] = Testimonial::where('status', 1)->get()->first();
            $data['categories'] = Category::has('jobs')->where('status', 1)->get();
            return view('find-jobs', $data);
        }
    }

    public function loginRedirect()
    {
        if (isAdmin()) {
            return redirect()->to(RouteServiceProvider::ADMIN_HOME);
        } elseif (isEmployer()) {
            return redirect()->to(RouteServiceProvider::EMPLOYER_HOME);
        } elseif (isJobSeeker()) {
            return redirect()->to(RouteServiceProvider::JOB_SEEKER_HOME);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function companyProfile($id)
    {
        $data = $this->commonData();
        $data['company'] = Company::where('id', $id)->first();
        return view('frontend.company.index', $data);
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
    public function show($id)
    {
        $data = $this->commonData();
        $data['job'] = Job::find($id);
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
     * Display All jobs.
     */
    public function allJobs(Request $request)
    {
        $data = $this->commonData();
        $keyword = $request->get('keyword');
        $type = $request->get('type');
        $category_id = $request->get('category_id');

        if ($keyword || $type || $category_id) {
            $data['jobs'] = Job::where('title', 'LIKE', '%' . $keyword . '%')
                ->orWhere('position', 'like', '%' . $keyword . '%')
                ->orWhere('address', 'like', '%' . $keyword . '%')
                ->orWhere('type', $type)
                ->orWhere('category_id', $category_id)
                ->paginate(25);
        } else {
            $data['jobs'] = Job::latest()->paginate(25);
        }
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('frontend.jobs.alljobs', $data);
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
        $jobs = Job::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('position', 'like', '%' . $keyword . '%')
            ->orWhere('address', 'like', '%' . $keyword . '%')
            ->get();
        return response()->json($jobs);
    }
}
