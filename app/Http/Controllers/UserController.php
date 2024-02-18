<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Family;
use App\Models\JobExperience;
use App\Models\Profile;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(User $user, State $state)
    {
        $model  = $user->seekerDetails(Auth::user()->id);
        $data['model'] = $model;
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if ($model->state_id) {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        return view('frontend.profile.index', $data);
    }

    //Work Experience
    public function jobExperienceAdd($id = 0)
    {
        $data['model'] = Family::find($id);
        $data['id'] = $id;
        return view('frontend.profile.job_experience.form', $data);
    }

    public function jobExperienceStore(Request $request, JobExperience $model, $id = 0)
    {
        $request->validate($model->rules());
        $msg = $model->saveJobExperience(auth()->user()->id, $id);
        return redirect()->back()->with('success', $msg);
    }

    //Family Background
    public function familiyAdd($id = 0)
    {
        $data['model'] = Family::find($id);
        $data['id'] = $id;
        return view('frontend.profile.family.form', $data);
    }

    public function familiyStore(Request $request, $id = 0)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'name' => 'required',
            'relation' => 'required',
            'living_with_you' => 'required',
        ]);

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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'address' => 'required',
            'experience' => 'required',
            'bio' => 'required',
        ]);

        Profile::where('user_id', $user_id)->update([
            'address' => request('address'),
            'experience' => request('experience'),
            'bio' => request('bio'),

        ]);

        return redirect()->back()->with('success', 'Profile Info Successfully Updated.');
    }

    public function upload(Request $request)
    {
        $user_id = auth()->user()->id;
        $msg=[];
        try {
            $model = Profile::where('user_id', $user_id)->first();
            
            //cover letter
            if ($request->hasFile('cover_letter')) {
                $file = $request->file('cover_letter');
                $model->cover_letter = uploadMedia($file, 'cover_letter', $model->cover_letter);
                array_push($msg,'Cover Letter');
            }

            //resume
            if ($request->hasFile('resume')) {
                $file = $request->file('resume');
                $model->resume = uploadMedia($file, 'resume', $model->resume);
                array_push($msg,'Resume');
            }

            //photo
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $model->avatar = uploadMedia($file, 'profile-photo', $model->avatar);
                array_push($msg,'Profile Photo');
            }
            $model->save();
            return redirect()->back()->with('success', implode(',',$msg).' Updated Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Something goes wrong while uploading file!');
        }
    }


    public function savedJobs()
    {
        $jobs = Auth::user()->favorites;
        return view('home', compact('jobs'));
    }
}
