<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\Category;
use App\Models\City;
use App\Models\Family;
use App\Models\Job;
use App\Models\JobExperience;
use App\Models\Profile;
use App\Models\State;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobSeekerController extends FrontendController
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, User $user)
    {
        updateProfileCompleteness();
        $data = $this->commonData($request);
        $data['model'] = $user->seekerDetails(Auth::user()->id);
        return view('frontend.job_seeker.dashboard', $data);
    }

    public function profile(Request $request, User $user)
    {
        $data = $this->commonData($request);
        $data['model'] = $user->seekerDetails(Auth::user()->id);
        return view('frontend.job_seeker.index', $data);
    }

    public function profileEdit(Request $request, User $user, State $state)
    {
        $data = $this->commonData($request);
        $model  = $user->seekerDetails(Auth::user()->id);
        $data['model'] =  $model;
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if ($model->state_id) {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        return view('frontend.job_seeker.personal_details.form', $data);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function profileUpdate(Request $request)
    {

        Profile::where('user_id', auth()->user()->id)->update([
            'address' => request('address'),
            'skills' => request('skills'),
            'bio' => request('bio'),
            'dob' => date('Y-m-d', strtotime(request('dob'))),
            'state_id' => request('state_id'),
            'city_id' => request('city_id'),
            'zip' => request('zip'),
            'disability' => request('disability'),
            'transport_facility' => request('transport_facility'),
            'physically_fit' => request('physically_fit'),
            'gender' => request('gender'),
            'profile_type' => request('profile_type'),
        ]);

        return redirect()->back()->with('success', 'Profile Info Updated Successfully.');
    }

    //Work Experience
    public function jobExperienceAdd(Request $request, $id = 0)
    {
        $data = $this->commonData($request);
        $model = JobExperience::find($id);
        $data['model'] =  $model;
        $data['id'] = $id;
        $data['aCategory'] = Category::get();
        $data['aSubCategory'] = [];
        if (!empty($model->category_id)) {
            $data['aSubCategory'] = SubCategory::where(['category_id' => $model->category_id])->get();
        }
        return view('frontend.job_seeker.job_experience.form', $data);
    }

    public function jobExperienceStore($id = 0)
    {

        $model = JobExperience::find($id);
        if (empty($model->id)) {
            $model = new JobExperience();
            $model->user_id = auth()->user()->id;
            $msg = 'Job Experience addedd successfully.';
        } else {
            $msg = 'Job Experience updaed successfully.';
        }
        $model->category_id = request('category_id');
        $model->sub_category_id = request('sub_category_id');
        $model->from_date = date('Y-m-d', strtotime(request('from_date')));
        $model->to_date = date('Y-m-d', strtotime(request('to_date')));
        $model->reason_for_change = request('reason_for_change');
        $model->shop_name = request('shop_name');
        $model->role = request('role');
        $model->save();

        return redirect()->back()->with('success', $msg);
    }

    //Family Background
    public function familiyAdd(Request $request, $id = 0)
    {
        $data = $this->commonData($request);
        $data['model'] = Family::find($id);
        $data['id'] = $id;
        return view('frontend.job_seeker.family.form', $data);
    }

    public function familiyStore($id = 0)
    {
        $user_id = auth()->user()->id;
        $model = Family::find($id);
        if (empty($model->id)) {
            $model = new Family();
            $model->user_id = $user_id;
            $msg = 'Family member addedd successfully.';
        } else {
            $msg = 'Family member updaed successfully.';
        }
        $model->name = request('name');
        $model->relation = request('relation');
        $model->living_with_you = request('living_with_you');
        $model->save();
        return redirect()->back()->with('success', $msg);
    }



    public function upload(Request $request)
    {
        $user_id = auth()->user()->id;
        $msg = [];
        try {
            $model = Profile::where('user_id', $user_id)->first();
            //cover letter
            if ($request->hasFile('cover_letter')) {
                $file = $request->file('cover_letter');
                $model->cover_letter = uploadMedia($file, 'cover_letter', $model->cover_letter);
                array_push($msg, 'Cover Letter');
            }

            //resume
            if ($request->hasFile('resume')) {
                $file = $request->file('resume');
                $model->resume = uploadMedia($file, 'resume', $model->resume);
                array_push($msg, 'Resume');
            }

            //photo
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $model->avatar = uploadMedia($file, 'profile-photo', $model->avatar);
                array_push($msg, 'Profile Photo');
            }
            $model->save();
            return redirect()->back()->with('success', implode(',', $msg) . ' Updated Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Something goes wrong while uploading file!');
        }
    }


    public function savedJobs(Request $request)
    {
        $data = $this->commonData($request);
        $data['jobs'] = Auth::user()->favorites;
        return view('frontend.home',  $data);
    }

    /**
     * Save Job in favorite table
     */
    public function saveJob($id)
    {
        $jobId = Job::find($id);
        $jobId->favorites()->attach(auth()->user()->id);
        return redirect()->back();
    }

    /**
     * Un Save Job in favorite table
     */
    public function unSaveJob($id)
    {
        $jobId = Job::find($id);
        $jobId->favorites()->detach(auth()->user()->id);
        return redirect()->back();
    }
}
