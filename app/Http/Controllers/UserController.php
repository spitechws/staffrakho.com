<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Family;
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
        $model  = $user->seekerDetails();
        $data['model'] = $model;
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if ($model->state_id) {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        return view('frontend.profile.index', $data);
    }

    //Work Experience
    public function workExperienceAdd($id=0)
    {
        $data['model'] = Family::find($id);
        $data['id'] = $id;
        return view('frontend.profile.work-experience.form', $data);
    }

    public function workExperienceStore(Request $request,$id=0)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'name' => 'required',
            'relation' => 'required',
            'living_with_you' => 'required',
        ]);

        $model = Family::find($id);
        if(empty($model->id)){
            $model= new Family();
            $model->user_id= $user_id;
            $msg='Family member addedd successfully.';
        }else{
            $msg='Family member updaed successfully.';
        }
        $model->name=request('name');
        $model->relation=request('relation');
        $model->living_with_you=request('living_with_you');
        $model->save();
        return redirect()->back()->with('success',$msg);
    }

    //Family Background
    public function familiyAdd($id=0)
    {
        $data['model'] = Family::find($id);
        $data['id'] = $id;
        return view('frontend.profile.family-form', $data);
    }

    public function familiyStore(Request $request,$id=0)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'name' => 'required',
            'relation' => 'required',
            'living_with_you' => 'required',
        ]);

        $model = Family::find($id);
        if(empty($model->id)){
            $model= new Family();
            $model->user_id= $user_id;
            $msg='Family member addedd successfully.';
        }else{
            $msg='Family member updaed successfully.';
        }
        $model->name=request('name');
        $model->relation=request('relation');
        $model->living_with_you=request('living_with_you');
        $model->save();
        return redirect()->back()->with('success',$msg);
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

    public function coverletter(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'cover_letter' => 'required|mimes:pdf|max:1024',
        ]);

        try {

            // Retrieve the old Cv filename
            $oldCv = Profile::where('user_id', $user_id)->value('cover_letter');

            // Delete the old Cv file
            if ($oldCv) {
                Storage::delete($oldCv);
            }

            $cover = $request->file('cover_letter')->store('public/files');
            Profile::where('user_id', $user_id)->update([
                'cover_letter' => $cover,
            ]);

            return redirect()->back()->with('success', 'Cover Letter Successfully Updated.');
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Something goes wrong while uploading file!');
        }
    }

    public function resume(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'resume' => 'required|mimes:pdf|max:1024',
        ]);

        try {

            // Retrieve the old resume filename
            $oldResume = Profile::where('user_id', $user_id)->value('resume');

            // Delete the old resume file
            if ($oldResume) {
                Storage::delete($oldResume);
            }

            $resume = $request->file('resume')->store('public/files');
            Profile::where('user_id', $user_id)->update([
                'resume' => $resume,
            ]);

            return redirect()->back()->with('success', 'Resume Successfully Updated.');
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Something goes wrong while uploading file!');
        }
    }

    public function avatar(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'avatar' => 'required|mimes:jpeg,jpg,png|max:1024',
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;

            // Retrieve the old avatar filename
            $oldAvatar = Profile::where('user_id', $user_id)->value('avatar');

            // Delete the old avatar file
            if (is_file(public_path('uploads/avatar/' . $oldAvatar))) {
                unlink(public_path('uploads/avatar/' . $oldAvatar));
            }

            $file->move('uploads/avatar/', $filename);

            Profile::where('user_id', $user_id)->update([
                'avatar' => $filename,
            ]);

            return redirect()->back()->with('success', 'Avatar updated...');
        }
    }

    public function savedJobs()
    {
        $jobs = Auth::user()->favorites;
        return view('home', compact('jobs'));
    }
}
