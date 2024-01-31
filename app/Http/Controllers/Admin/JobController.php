<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Http\Requests\JobPostRequest;
use App\Models\Company;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends AdminController
{

    public function index()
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
}
