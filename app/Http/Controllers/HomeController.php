<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Mail\SendJob;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Message;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Testimonial;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends FrontendController
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, User $user)
    {
        $data = $this->commonData($request);

        $data['posts'] = Post::where('status', 1)->get();
        $data['testimonial'] = Testimonial::where('status', 1)->get()->first();
        if (isAdmin()) {
            return redirect()->to(RouteServiceProvider::ADMIN_HOME);
        } elseif (isEmployer()) {
            $data['aProfile'] = $user->employeeSearch($request, true);
            return view('frontend.find_employee', $data);
        } else {
            $data['jobs'] = Job::latest()->limit(15)->where('status', 1)->get();
            return view('frontend.find_jobs', $data);
        }
    }

    /**
     * Display Search Result.
     */
    public function search(Request $request)
    {
        $data = $this->commonData($request);
        $keyword = $request->get('keyword');
        $skill = $request->get('skill');
        $category_id = $request->get('category_id');
        $state_id = $request->get('state_id');
        $city_id = $request->get('city_id');
        $sub_category_id = $request->get('sub_category_id');
        $type = $request->get('type');

        $aWhere = [
            'status' => 1
        ];
        if (!empty($city_id)) {
            $aWhere['city_id'] = $city_id;
        }
        if (!empty($state_id)) {
            $aWhere['state_id'] = $state_id;
        }
        if (!empty($category_id)) {
            $aWhere['category_id'] = $category_id;
        }
        if (!empty($sub_category_id)) {
            $aWhere['sub_category_id'] = $sub_category_id;
        }
        if (!empty($skill)) {
            $aWhere['skill'] = $skill;
        }
        if (!empty($type)) {
            $aWhere['type'] = $type;
        }
        if (!empty($keyword)) {
            $aWhere[] = ['title', 'LIKE', '%' . $keyword . '%'];
            $aWhere[] = ['position', 'LIKE', '%' . $keyword . '%'];
        }
        $data['jobs'] = Job::where($aWhere)->paginate(25);
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('frontend.search.job', $data);
    }

    public function employeeSearch(Request $request, User $user)
    {
        $data = $this->commonData($request);
        $data['aProfile'] = $user->employeeSearch($request);
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('frontend.search.employee', $data);
    }


    /**
     * Display a listing of the resource.
     */
    public function companyProfile(Request $request, User $user, $id)
    {
        $data = $this->commonData($request);
        $data['model'] = $user->employerDetails(['id' => $id]);
        return view('frontend.company.profile', $data);
    }

    /**
     * Compnay metod
     */
    public function company(Request $request)
    {
        $data = $this->commonData($request);
        $data['companies'] = Company::latest()->paginate(12);
        return view('frontend.company.company', $data);
    }

    /**
     * Display the specified resource.
     */
    public function jobDetails(Request $request, $job_slug, $id)
    {
        $data = $this->commonData($request);
        $data['job_slug'] = $job_slug;
        $job = Job::with(['company'])->find($id);
        if (empty($job->company)) {
            return redirect()->back()->with('error', DATA_MISSING);
        }
        $data['job'] = $job;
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

    public function employeeProfile(Request $request, $user_id)
    {
        $model = Profile::where(['user_id' => $user_id])->first();
        if (empty($model->id)) {
            return redirect()->route('employee.search')->with('error', 'Profile not exist');
        }
        $data = $this->commonData($request);
        $data['model'] = $model;
        return view('frontend.employee_profile', $data);
    }

    public function post(Request $request, $id)
    {
        $data = $this->commonData($request);
        $model = Post::where(['id' => $id, 'status' => 1])->first();
        if (empty($model->id)) {
            return redirect()->route('home')->with('error', 'Post not exist');
        }
        $data['model'] = $model;
        return view('frontend.post-details', $data);
    }

    public function category($id)
    {
        $data['jobs'] = Job::where('category_id', $id)->paginate(15);
        $data['category'] = Category::where('id', $id)->first();
        return view('frontend.jobs.jobs-category', $data);
    }

    public function accountDelete(Request $request, User $user)
    {
        if (isset(auth()->user()->id)) {
            $user->deleteUser(auth()->user()->id);
            Auth::logout();
            $request->session()->invalidate();
            session()->flush();
            $request->session()->regenerateToken();
            return redirect('/login');
        }
    }

    public function shareJob(Request $request)
    {

        $this->validate($request, [
            'friend_name' => 'required|string',
            'friend_email' => 'required|email',

        ]);

        $homeUrl = url('/');
        $jobId = $request->get('job_id');
        $jobSlug = $request->get('job_slug');
        $jobUrl = $homeUrl . '/' . 'job/' . $jobSlug . '/' . $jobId;

        $data = [
            'your_name' => Auth::user()->name,
            'your_email' => Auth::user()->email,
            'friend_name' => $request->get('friend_name'),
            'title' => $request->get('title'),
            'cname' => $request->get('cname'),
            'position' => $request->get('position'),
            'jobUrl' => $jobUrl,

        ];

        $emailTo = $request->get('friend_email');

        try {

            Mail::to($emailTo)->send(new SendJob($data));

            return redirect()->back()->with('jobmsg', 'Job sent Successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_msg', 'Something went wrong. Please try again later.');
        }
    }

    public function notifications(Message $message)
    {
        if (isEmployer()) {
            $data['notifications'] = $message->employerMessages();
        } else {
            $data['notifications'] = $message->jobseekerMessages();
        }
        $message->markMessageRead();
        return view('frontend.notifications', $data);
    }
}
