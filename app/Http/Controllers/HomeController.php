<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Mail\ApplyJob;
use App\Mail\SendEmail;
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
use App\Services\NotificationHelper;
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
        $data['posts'] = Post::where('status', STATUS_ACTIVE)->get();
        $data['testimonial'] = Testimonial::where('status', 1)->get();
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
     * Job Search Result.
     */
    public function search(Request $request, Job $job)
    {
        $data = $this->commonData($request);
        $jobs = $job->search($request);
        //debug($data['jobs']);
        $data['jobs'] = $jobs['data'];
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
        $model = $user->employerDetails(['id' => $id]);
       // debug($model);
        $data = $this->commonData($request);
        $data['model'] = $model;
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
    public function jobDetails(Request $request, Job $jobModel, $job_slug, $id)
    {
        $job = $jobModel->jobDetails($id);
        if(isset($job->company)){
            $data = $this->commonData($request);
            $data['job_slug'] = $job_slug;
            $data['jobRecommendation'] = $jobModel->jobRecommendations($job);
            $data['job'] = $job;
            return view('frontend.jobs.show', $data);
        }else{
            return redirect()->back()->with('error','Job is not active or details are not complete');
        }

    }

    /**
     * Job apply method
     */
    public function apply(Request $request, $id)
    {
        if ($request->ajax()) {
            $job = Job::find($id);
            if (!empty($job->id)) {
                $job->users()->attach(Auth::user()->id);

                if (!empty(user()->email)) {
                    $data = [
                        'name' => user()->name,
                        'job_title' => $job->title,
                        'job_url' => url("/job/$job->slug/$job->id")
                    ];
                    Mail::to(user()->email)->send(new ApplyJob($data));
                }
                return $this->sendResponse('Job applied successfully.');
            } else {
                return $this->sendResponse('Job not exist');
            }
        }
    }


    public function employeeProfile(Request $request,Profile $profile, $user_id)
    {
        $data = $this->commonData($request);
        $model = $profile->employeeProfile($user_id);
        //debug($model);
        if (empty($model->id)) {
            return redirect()->route('employee.search')->with('error', 'Profile not exist');
        }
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

    public function category(Request $request, $id)
    {
        $data = $this->commonData($request);
        $data['jobs'] = Job::where('category_id', $id)->paginate(15);
        $data['category'] = Category::where('id', $id)->first();
        return view('frontend.jobs.jobs-category', $data);
    }

    public function accountDelete(Request $request, User $user)
    {
        if (!Auth::check()) {
            return response('Login is required to delete the account.', 401);
        }

        $currentUser = auth()->user();

        // Prevent admin/superadmin user deletion
        if ($currentUser->user_type == USER_TYPE_ADMIN) {
            return redirect()->back()->with('error', 'Admin or superadmin users cannot delete their account.');
        }

        $user->deleteUser($currentUser->id);
        Auth::logout();
        $request->session()->invalidate();
        session()->flush();
        $request->session()->regenerateToken();
        return response('Account deleted successfully.', 200);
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

    public function notifications(Request $request, Message $message)
    {
        $data = $this->commonData($request);
        $data['notifications'] = NotificationHelper::getNotifications();
        return view('frontend.notifications', $data);
    }

    public function messages(Request $request, Job $job)
    {
        $data = $this->commonData($request);
        $data['jobs'] = $job->search($request);
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        return view('frontend.messages', $data);
    }
}
