<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\Category;
use App\Models\City;
use App\Models\Company;
use App\Models\Job;
use App\Models\State;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class EmployerController extends FrontendController
{

    public function index(Request $request, User $user)
    {
        $data = $this->commonData($request);
        $data['count'] = $user->counts(['id'=>Auth::user()->id]);
        $data['title'] = 'Dashboard';
        return view('frontend.employer.index', $data);
    }

    public function subscriptions(Request $request)
    {
        $data = $this->commonData($request);
        $data['title'] = 'My Subscriptions';
        return view('frontend.employer.subscriptions', $data);
    }

    public function profile(User $user)
    {
        $user = $user->employerDetails(['user_id' => Auth::user()->id]);
        return redirect()->route('companyProfile', [$user->id, $user->slug]);
    }

    public function logo(Request $request)
    {
        $user_id = auth()->user()->id;
        $msg = [];
        try {
            $model = Company::where('user_id', $user_id)->first();
            //logo
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $model->logo = uploadMedia($file, 'company', $model->logo);
                array_push($msg, 'Logo');
            }

            //banner
            if ($request->hasFile('banner')) {
                $file = $request->file('banner');
                $model->banner = uploadMedia($file, 'company', $model->banner);
                array_push($msg, 'Banner');
            }
            $model->save();
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Something goes wrong while uploading file!');
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function company(Request $request, User $user, State $state)
    {
        updateProfileCompleteness();
        $data = $this->commonData($request);
        $model  = $user->employerDetails(['user_id' => Auth::user()->id]);
        if (empty($model->id)) {
            return redirect()->back()->with('error', 'Company not exist.');
        }
        if ($request->method() == 'POST') {
            try {
                $request->validate([
                    'cname' => 'required',
                    'address' => 'required',
                    'city_id' => 'required',
                    'zip' => 'required',
                    'business_type' => 'required',
                    'state_id' => 'required',
                    'floor' => 'required',
                    'from_time' => 'required',
                    'to_time' => 'required',
                    'boys_from_time' => 'required',
                    'boys_to_time' => 'required',
                    'girls_from_time' => 'required',
                    'girls_to_time' => 'required',
                    'contact_no' => 'required',
                    'company_look' => 'required',
                ]);               
                $model->address = $request->input('address');
                $model->description = $request->input('description');
                $model->city_id = $request->input('city_id');
                $model->zip = $request->input('zip');
                $model->business_type = $request->input('business_type');
                $model->state_id = $request->input('state_id');
                $model->opening_days = serialize($request->input('opening_days'));
                $model->floor = $request->input('floor');
                $model->from_time = $request->input('from_time');
                $model->to_time = $request->input('to_time');
                $model->boys_from_time = $request->input('boys_from_time');
                $model->boys_to_time = $request->input('boys_to_time');
                $model->girls_from_time = $request->input('girls_from_time');
                $model->girls_to_time = $request->input('girls_to_time');
                $model->contact_no = $request->input('contact_no');
                $model->company_look = $request->input('company_look');
                $model->save();
                updateProfileCompleteness();
                return redirect()->back()->with('success', 'Company details updated successfully.');
            } catch (Throwable $e) {
                return redirect()->back()->with('error', $e->getMessage())->withInput();
            }
        }

        $data['model'] = $model;
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if ($model->state_id) {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        return view('frontend.employer.company.create', $data);
    }

    /**
     * Single company all jobs
     */
    public function jobs(Request $request)
    {
        $data = $this->commonData($request);
        $data['jobs'] = Job::where('user_id', auth()->user()->id)->get();
        return view('frontend.employer.jobs.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function jobManage(Request $request, State $state, $id = 0)
    {
        $data = $this->commonData($request);
        $model = Job::find($id);
        $category_id = \SPS\Form::value('category_id', $model);
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if (!empty($model->state_id)) {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        $data['aCategory'] = Category::all();
        $data['model'] = $model;
        $data['aSubCategory'] = SubCategory::where('category_id', $category_id)->get();
        if (!empty($model->id)) {
            $data['page_title'] = __('message.update_job');
            $data['button_action'] = __('message.update');
        } else {
            $data['page_title'] = __('message.create_new_job');
            $data['button_action'] = __('message.create');
        }
        return view('frontend.employer.jobs.form', $data);
    }


    /**
     * Store a newly created job
     */
    public function jobStore(Request $request, $id = 0)
    {
        $user_id = auth()->user()->id;
        $company = Company::where('user_id', $user_id)->first();
        $company_id = $company->id;

        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'position' => 'required',
            'address' => 'required',
            'type' => 'required',
            'number_of_vacancy' => 'required',
            'gender' => 'required',
            'status' => 'required',
            'last_date' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
        ]);


        $model = Job::where(['user_id' => $user_id, 'company_id' => $company_id, 'id' => $id])->first();
        $msg = 'Job updated Successfully.';
        if (empty($model)) {
            $model = new Job();
            $model->user_id = $user_id;
            $model->company_id = $company_id;
            $msg = 'Job posted Successfully.';
        }
        $model->title = request('title');
        $model->description = request('description');
        $model->roles = request('roles');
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
        $model->state_id = request('state_id');
        $model->city_id = request('city_id');
        $model->profile_type = request('profile_type');
        $model->save();
        return redirect()->route('myjobs')->with('success', $msg);
    }


    // Job applicant method
    public function applicant(Request $request, Job $job)
    {
        $data = $this->commonData($request);
        $data['jobs'] = $job->getMyJobCandidates(['user_id'=>Auth::user()->id]);
        return view('frontend.employer.applicants', $data);
    }

    // Job active/deactive
    public function jobToggle($id)
    {
        $jobtoggle = Job::find($id);
        $jobtoggle->status = !$jobtoggle->status;
        $jobtoggle->save();
        return redirect()->route('myjobs')->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    // Job Deleted
    public function deleteJob(Job $job, string $id)
    {
        $job->deleteJob($id);
        return redirect('/jobs/create')->with('success', 'Job deleted Successfully!');
    }

    public function photoUpload(Request $request)
    {
        $user_id = auth()->user()->id;
        try {
            $model = Company::where(['user_id' => $user_id])->first();
           
            if ($request->hasFile('photo1')) {
                $file = $request->file('photo1');
                $model->photo1 = uploadMedia($file, 'company', $model->photo1);
            }
            if ($request->hasFile('photo2')) {
                $file = $request->file('photo2');
                $model->photo2 = uploadMedia($file, 'company', $model->photo2);
            }
            if ($request->hasFile('photo3')) {
                $file = $request->file('photo3');
                $model->photo3 = uploadMedia($file, 'company', $model->photo3);
            }
            if ($request->hasFile('photo4')) {
                $file = $request->file('photo4');
                $model->photo4 = uploadMedia($file, 'company', $model->photo4);
            }
            if ($request->hasFile('photo5')) {
                $file = $request->file('photo5');
                $model->photo5 = uploadMedia($file, 'company', $model->photo5);
            }
            if ($request->hasFile('photo6')) {
                $file = $request->file('photo6');
                $model->photo6 = uploadMedia($file, 'company', $model->photo6);
            }

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $model->logo = uploadMedia($file, 'company', $model->logo);
            }
            if ($request->hasFile('banner')) {
                $file = $request->file('banner');
                $model->banner = uploadMedia($file, 'company', $model->banner);
            }
            $model->save();
            return redirect()->back()->with('success', 'Photo updated successfully');
        } catch (Throwable $e) {
            dd($e->getMessage());
        }
    }
}
