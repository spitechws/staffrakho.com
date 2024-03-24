<?php

namespace App\Http\Controllers;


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

class EmployerController extends Controller
{

    public function index(User $user)
    {
        $data['count'] = $user->counts();
        $data['title'] = 'Dashboard';
        return view('frontend.employer.index', $data);
    }

    public function subscriptions()
    {
        $data['title'] = 'My Subscriptions';
        return view('frontend.employer.subscriptions', $data);
    }

    public function profile(User $user)
    {
        $user = $user->employerDetails(['id' => Auth::user()->id]);
        return redirect()->route('companyProfile', [$user->company->id, $user->company->slug]);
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
    public function companyCreate(Request $request, User $user, State $state)
    {

        $model  = $user->employerDetails(['id' => Auth::user()->id]);
        if ($request->method() == 'POST') {
            try {
                $request->validate([
                    'cname' => 'required',
                    'address' => 'required',
                    'description' => 'required',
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
                $company = Company::find($model->company->id);
                $company->address = $request->input('address');
                $company->description = $request->input('description');
                $company->city_id = $request->input('city_id');
                $company->zip = $request->input('zip');
                $company->business_type = $request->input('business_type');
                $company->state_id = $request->input('state_id');
                $company->opening_days = $request->input('opening_days');
                $company->floor = $request->input('floor');
                $company->from_time = $request->input('from_time');
                $company->to_time = $request->input('to_time');
                $company->boys_from_time = $request->input('boys_from_time');
                $company->boys_to_time = $request->input('boys_to_time');
                $company->girls_from_time = $request->input('girls_from_time');
                $company->girls_to_time = $request->input('girls_to_time');
                $company->contact_no = $request->input('contact_no');
                $company->company_look = $request->input('company_look');
                $company->save();
                return redirect()->back()->with('success', 'Company Info Successfully Updated.');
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
    public function jobs()
    {
        $jobs = Job::where('user_id', auth()->user()->id)->get();
        return view('frontend.employer.jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function jobManage(State $state, $id = 0)
    {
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
        $model->save();
        return redirect()->route('myjobs')->with('success', $msg);
    }


    // Job applicant method
    public function applicant()
    {
        $applicants = Job::has('users')->where('user_id', auth()->user()->id)->get();
        return view('frontend.employer.applicants', compact('applicants'));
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
    public function deleteJob(Request $request, string $id)
    {
        $jobDel = Job::find($id);
        $jobDel->delete();
        return redirect('/jobs/create')->with('success', 'Job Deleted Successfully!');
    }

    public function upload(Request $request)
    {
        $user_id = auth()->user()->id;
        try {
            $model = Company::where(['user_id' => $user_id])->first();
            for ($i = 1; $i <= 6; $i++) {
                $key = 'photo' . $i;
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $model->$key = uploadMedia($file, 'company', $model->$key);
                }
            }
            $model->save();
            return redirect()->back()->with('success', 'done');
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Something goes wrong while uploading file!');
        }
    }
}
