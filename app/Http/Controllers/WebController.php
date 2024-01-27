<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::latest()->limit(15)->where('status', 1)->get();
        //dd($jobs);
        $companies = Company::inRandomOrder()->take(12)->get();
        $posts = Post::where('status', 1)->get();
        $testimonial = Testimonial::where('status', 1)->get()->first();
        $categories = Category::has('jobs')->where('status', 1)->get();
        return view('welcome', compact('jobs', 'companies', 'categories', 'posts', 'testimonial'));
    }

    /**
     * Display a listing of the resource.
     */
    public function companyProfile($id)
    {
        $data['company'] = Company::where('id', $id)->first();
        return view('frontend.company.index', $data);
    }

    /**
     * Compnay metod
     */
    public function company()
    {
        $companies = Company::latest()->paginate(12);

        return view('frontend.company.company', compact('companies'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $job = Job::find($id);
        $jobRecommendation = $this->jobRecommendation($job);
        return view('frontend.jobs.show', compact('job', 'jobRecommendation'));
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
        $title = $request->get('title');
        $type = $request->get('type');
        $category = $request->get('category_id');
        $address = $request->get('address');

        if ($title || $type || $category || $address)
        {
            $jobs = Job::where('title', 'LIKE', '%' . $title . '%')
                ->orWhere('type', $type)
                ->orWhere('category_id', $category)
                ->orWhere('address', $address)
                ->paginate(25);

            return view('frontend.jobs.alljobs', compact('jobs'));
        }
        else
        {
            $jobs = Job::latest()->paginate(25);
            return view('frontend.jobs.alljobs', compact('jobs'));
        }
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
        $users = Job::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('position', 'like', '%' . $keyword . '%')
            ->orWhere('address', 'like', '%' . $keyword . '%')
            ->get();

        return response()->json($users);
    }
}
