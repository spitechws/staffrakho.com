<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobPostRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function __construct()
    {
        $this->middleware(
            ['employer', 'verified'],
            ['except' => ['category']]
        );
    }


    /**
     * Show the form for creating a new resource.
     */
    public function manage($id = 0)
    {
        $model = Job::find($id);
        $category_id = \SPS\Form::value('category_id', $model);
        $data['aCategory'] = Category::all();
        $data['aContentInfo'] = $model;
        $data['aSubCategory'] = SubCategory::where('category_id', $category_id)->get();
        if (!empty($model->id))
        {
            $data['page_title'] = __('message.update_job');
            $data['button_action'] = __('message.update');
        }
        else
        {
            $data['page_title'] = __('message.create_new_job');
            $data['button_action'] = __('message.create');
        }
        return view('frontend.jobs.form', $data);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function save(Request $request, $id = 0)
    {
        $user_id = auth()->user()->id;
        $company = Company::where('user_id', $user_id)->first();
        $company_id = $company->id;

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'position' => 'required',
            'address' => 'required',
            'type' => 'required',
            'number_of_vacancy' => 'required',
            'gender' => 'required',
            'status' => 'required',
            'last_date' => 'required',
        ]);


        $model = Job::where(['user_id' => $user_id, 'company_id' => $company_id, 'id' => $id])->first();
        $msg = 'Job updated Successfully.';
        if (empty($model))
        {
            $model = new Job();
            $model->user_id = $user_id;
            $model->company_id = $company_id;
            $msg = 'Job posted Successfully.';
        }
        $model->title = request('title');
        $model->description = request('description');
        $model->slug = Str::slug(request('title'));
        $model->category_id = request('category_id');
        $model->sub_category_id = request('sub_category_id');
        $model->position = request('position');
        $model->address = request('address');
        $model->type = request('type');
        $model->experience = request('experience');
        $model->number_of_vacancy = request('number_of_vacancy');
        $model->gender = request('gender');
        $model->salary = request('salary');
        $model->status = request('status');
        $model->last_date = request('last_date');
        $model->save();
        return redirect(ROUTE_MY_JOBS)->with('success', $msg);
    }

    /**
     * Single company all jobs
     */
    public function myjob()
    {
        $jobs = Job::where('user_id', auth()->user()->id)->get();
        return view('frontend.jobs.myjobs', compact('jobs'));
    }




    // Job applicant method
    public function applicant()
    {
        $applicants = Job::has('users')->where('user_id', auth()->user()->id)->get();
        return view('frontend.jobs.applicants', compact('applicants'));
    }

    // Job active/deactive
    public function jobToggle($id)
    {
        $jobtoggle = Job::find($id);
        $jobtoggle->status = !$jobtoggle->status;
        $jobtoggle->save();
        return redirect(ROUTE_MY_JOBS)->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    // Job Deleted
    public function deleteJob(Request $request, string $id)
    {
        $jobDel = Job::find($id);
        $jobDel->delete();
        return redirect('/jobs/create')->with('success', 'Job Deleted Successfully!');
    }
}
