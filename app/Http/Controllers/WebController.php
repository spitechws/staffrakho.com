<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class WebController extends FrontendController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data = $this->commonData();
        $data['jobs'] = Job::latest()->limit(15)->where('status', 1)->get();
        $data['companies'] = Company::inRandomOrder()->take(12)->get();
        $data['posts'] = Post::where('status', 1)->get();
        $data['testimonial'] = Testimonial::where('status', 1)->get()->first();
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('welcome', $data);
    }

    public function aboutUs()
    {
        $data = $this->commonData('about-us');
        return view('cms', $data);
    }

    public function privacyPolicy()
    {
        $data = $this->commonData('privacy-policy');
        return view('cms', $data);
    }

    public function serviceTermsConditions()
    {
        $data = $this->commonData('service-terms-and-conditions');
        return view('cms', $data);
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

        if ($keyword || $type || $category_id)
        {
            $data['jobs'] = Job::where('title', 'LIKE', '%' . $keyword . '%')
                ->orWhere('position', 'like', '%' . $keyword . '%')
                ->orWhere('address', 'like', '%' . $keyword . '%')
                ->orWhere('type', $type)
                ->orWhere('category_id', $category_id)
                ->paginate(25);
        }
        else
        {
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

    public function employerRegister(Request $request)
    {
        $data = $this->commonData();
        if ($request->method() == "POST")
        {
            $request->validate([
                'email' => ['required', 'string', 'email'],
                'cname' => 'required|unique:companies,cname|max:50',
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'cname.required' => 'The Company name field is required.',
                'cname.unique' => 'The Company name has already been taken.',
                'cname.max' => 'The Company name must not be greater than :max characters.',
            ]);

            $user = User::where(['email' => request('email')])->first();
            if (empty($user))
            {
                $user = User::create([
                    'email' => request('email'),
                    'password' => Hash::make(request('password')),
                    'user_type' => User::USER_TYPE_EMPLOYER,
                    'status' => '1',
                ]);
                if (!empty($user->id))
                {
                    Company::create([
                        'user_id' => $user->id,
                        'cname' => request('cname'),
                        'slug' => Str::slug(request('cname')),
                    ]);
                    $user->sendEmailVerificationNotification();
                }
                return redirect()->back()->with(
                    'message',
                    'A verification link is sent to your email. Please follow the link to verify it.'
                );
            }
            else
            {
                return redirect()->back()->withInput()->withErrors(['error' => 'This email id is already registered']);
            }
        }
        return view('auth.employer-register', $data);
    }
}
