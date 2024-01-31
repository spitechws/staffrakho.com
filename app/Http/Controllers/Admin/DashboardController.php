<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Http\Requests\JobPostRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Settings;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SPS\Form;

class DashboardController extends AdminController
{
    public function index()
    {

        $data['jobs'] = Job::all();
        $data['companies'] = Company::all();
        $data['featuredJobs'] = Job::where('featured', 1)->get();
        $data['activeJobs'] = Job::where('status', 1)->get();
        $data['users'] = User::where('user_type', 'seeker')->get();
        $data['weeklyUsers'] = User::latest()->where('user_type', 'seeker')->limit(4)->get();
        $data['weeklyEmployee'] = User::latest()->where('user_type', 'employer')->limit(4)->get();
        return view('admin.index', $data);
    }

    // Get all Admin list
    public function adminlist()
    {
        $users = User::latest()->get();

        return view('admin.profile.index', compact('users'));
    }

    public function getAllJobs()
    {
        $jobs = Job::latest()->get();

        return view('admin.jobs.index', compact('jobs'));
    }

    // Job create
    public function create()
    {

        return view('admin.jobs.create');
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);

        return view('admin.jobs.edit', compact('job'));
    }

    public function show($id)
    {
        $job = Job::findOrFail($id);

        return view('admin.jobs.show', compact('job'));
    }

    /**
     * Update the single job
     */
    public function update(Request $request, string $id)
    {
        $job = Job::findOrFail($id);

        $job->update($request->all());

        return redirect()->back()->with('success', 'Job updated Successfully.');
    }

    /**
     *  Job in Featured table
     */
    public function jobFetureToggle($id)
    {
        $job = Job::find($id);
        $job->featured = !$job->featured;
        $job->save();

        return redirect(ROUTE_JOBS)->with('success', 'Featured Updated Successfully!');
    }

    /**
     *  Job in live/Draft
     */
    public function jobToggle($id)
    {
        $job = Job::find($id);
        $job->status = !$job->status;
        $job->save();

        return redirect(ROUTE_JOBS)->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function jobStore(JobPostRequest $request)
    {
        $company_id = request('company_id');
        $company = Company::findOrFail($company_id);
        $user_id = $company->user_id;

        Job::create([
            'user_id' => $user_id,
            'company_id' => $company_id,
            'title' => request('title'),
            'slug' => Str::slug(request('title')),
            'description' => request('description'),
            'roles' => request('roles'),
            'category_id' => request('category'),
            'position' => request('position'),
            'address' => request('address'),
            'type' => request('type'),
            'experience' => request('experience'),
            'number_of_vacancy' => request('number_of_vacancy'),
            'gender' => request('gender'),
            'salary' => request('salary'),
            'last_date' => request('last_date'),
        ]);

        return redirect()->back()->with('success', 'Job posted Successfully.');
    }

    // Job Trash method
    public function jobTrash()
    {
        $jobs = Job::onlyTrashed()->get();

        return view('admin.jobs.trash', compact('jobs'));
    }

    // Job Restore method
    public function jobRestore($id)
    {
        Job::onlyTrashed()->where('id', $id)->restore();

        return redirect(ROUTE_JOBS)->with('success', 'Job restored Successfully!');
    }

    /**
     *  Delete the single job
     */
    public function destroy(Request $request)
    {
        $id = $request->get('id');
        $jobTrash = Job::find($id);
        $jobTrash->delete();

        return redirect(ROUTE_JOBS)->with('success', 'Job Trash Successfully!');
    }

    // Job Delete permanantly method
    public function jobDeletePermanantly(Request $request)
    {

        $id = $request->get('id');
        Job::onlyTrashed()->where('id', $id)->forceDelete();

        return redirect(ROUTE_JOBS)->with('success', 'Job Deleted Permanantly!');
    }

    // Get All Employers
    public function getEmployers()
    {
        $employers = User::latest()->where('user_type', 'employer')->get();

        return view('admin.employers.index', compact('employers'));
    }

    /**
     *  employer active/deactive method
     */
    public function employerToggle($id)
    {
        $employer = User::find($id);
        $employer->status = !$employer->status;
        $employer->save();

        return redirect(ROUTE_EMPLOYER)->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    public function editEmployer($id)
    {
        $employer = User::findOrFail($id);
        $company = Company::where('user_id', $id)->get();

        return view('admin.employers.edit', compact('employer', 'company'));
    }

    /**
     * Update the single company
     */
    public function updateEmployer(Request $request, string $id)
    {
        $employer = User::findOrFail($id);

        $request->validate([
            'address' => 'required',
            'phone' => 'required',
            'cname' => 'required',
            'website' => 'required',
            'description' => 'required|min:100|max:4000',

        ]);

        Company::updateOrCreate(
            ['user_id' => $id],
            [
                'address' => request('address'),
                'phone' => request('phone'),
                'cname' => request('cname'),
                'website' => request('website'),
                'description' => request('description'),

            ]
        );

        $employer->update($request->all());

        return redirect()->back()->with('success', 'Info updated Successfully.');
    }

    // Employer delete method
    public function destroyEmployer(Request $request)
    {
        $id = $request->get('id');
        $employer = User::find($id);

        // Retrieve the old banner filename
        $oldBanner = Company::where('user_id', $id)->value('banner');

        // Delete the old banner file
        if (is_file(public_path('uploads/banner/' . $oldBanner)))
        {
            unlink(public_path('uploads/banner/' . $oldBanner));
        }

        // Retrieve the old logo filename
        $oldLogo = Company::where('user_id', $id)->value('logo');

        // Delete the old logo file
        if (is_file(public_path('uploads/logo/' . $oldLogo)))
        {
            unlink(public_path('uploads/logo/' . $oldLogo));
        }

        $employer->delete();

        return redirect(ROUTE_EMPLOYER)->with('success', 'Employee Deleted Successfully!');
    }

    // // Get All candidates
    public function getAllCatedidates()
    {
        $candidates = User::latest()->where('user_type', 'seeker')->get();

        return view('admin.candidates.index', compact('candidates'));
    }

    /**
     *  Candidate active/deactive method
     */
    public function candidateToggle($id)
    {
        $candidate = User::find($id);
        $candidate->status = !$candidate->status;
        $candidate->save();

        return redirect('/dashboard/candidates')->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    public function editCandidate($id)
    {
        $candidate = User::findOrFail($id);
        $profile = Profile::where('user_id', $id)->get();
        return view('admin.candidates.edit', compact('candidate', 'profile'));
    }

    /**
     * Update the single candidate
     */
    public function updateCandidate(Request $request, string $id)
    {
        $candidate = User::findOrFail($id);

        $request->validate([
            'address' => 'required|min:20|max:255',
            'phone' => 'required|digits:11',
            'experience' => 'required|min:10|max:255',
            'bio' => 'required|min:30|max:450',
        ]);

        Profile::updateOrCreate(
            ['user_id' => $id],
            [
                'address' => request('address'),
                'phone' => request('phone'),
                'gender' => request('gender'),
                'dob' => request('dob'),
                'experience' => request('experience'),
                'bio' => request('bio'),
            ]
        );
        $candidate->update($request->all());
        return redirect()->back()->with('success', 'Info updated Successfully.');
    }

    /**
     *  Delete the single Candidate
     */
    public function destroyCandidate(Request $request, string $id)
    {

        User::find($id)->delete();
        return redirect('/dashboard/candidates')->with('success', 'Candidate Deleted Successfully!');
    }

    // Post Create method
    public function postCreate()
    {
        return view('admin.posts.create');
    }

    // Post Store
    public function postStore(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:4|unique:posts',
            'description' => 'required',
            'post_thumbnail' => 'required|mimes:jpeg,jpg,png|max:1024',
        ]);

        if ($request->hasFile('post_thumbnail'))
        {
            $file = $request->file('post_thumbnail');
            $path = $file->store('uploads', 'public');
            Post::create([
                'title' => $title = $request->get('title'),
                'slug' => Str::slug($title),
                'description' => $request->get('description'),
                'category_id' => $request->get('category_id'),
                'post_thumbnail' => $path,
                'status' => $request->get('status'),
            ]);
        }

        return redirect(ROUTE_POST)->with('success', 'Post created Successfully!');
    }

    // Setting method
    public function settings(Request $request, Settings $model)
    {
        if ($request->method() == 'POST')
        {
            $model->saveSettings($request->all());
            return redirect('dashboard/settings')->with('success', 'Settings updated Successfully!');
        }
        $data['page_title'] = 'Settings';
        return view('admin.settings.index', $data);
    }
}
