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
use Illuminate\Support\Str;

class EmployerController extends Controller
{

    public function index(User $user)
    {
        $data['count']=$user->counts();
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
        $user = $user->employerDetails();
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
    public function companyCreate(User $user, State $state)
    {
        $model  = $user->employerDetails();
        $data['model'] = $model;
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if ($model->state_id) {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        return view('frontend.employer.company.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function companyStore(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'address' => 'required|min:20|max:450',
            'description' => 'required|min:100|max:4000',
            'city_id' => 'required',
            'zip' => 'required',
            'business_type' => 'required',
            'state_id' => 'required',
            'opening_days' => 'required',
            'opening_hours' => 'required',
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

        Company::where('user_id', $user_id)->update([
            'address' => request('address'),
            'description' => request('description'),
            'city_id' => request('city_id'),
            'zip' => request('zip'),
            'business_type' => request('business_type'),
            'state_id' => request('state_id'),
            'opening_days' => request('opening_days'),
            'opening_hours' => request('opening_hours'),
            'floor' => request('floor'),
            'from_time' => request('from_time'),
            'to_time' => request('to_time'),
            'boys_from_time' => request('boys_from_time'),
            'boys_to_time' => request('boys_to_time'),
            'girls_from_time' => request('girls_from_time'),
            'girls_to_time' => request('girls_to_time'),
            'contact_no' => request('contact_no'),
            'company_look' => request('company_look'),

        ]);

        return redirect()->back()->with('success', 'Company Info Successfully Updated.');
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
    public function jobManage($id = 0)
    {
        $model = Job::find($id);
        $category_id = \SPS\Form::value('category_id', $model);
        $data['aCategory'] = Category::all();
        $data['aContentInfo'] = $model;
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
        if (empty($model)) {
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
        return redirect(ROUTE_MY_JOBS)->with('success', STATUS_UPDATED_SUCCESSFULLY);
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
