<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Applications;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Job;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CandidateController extends AdminController
{

    // // Get All candidates
    public function index()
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

    /**
     *  Delete the single Candidate
     */
    public function candidateDelete(Request $request, string $id)
    {
        $user = User::find($id);
        if (isset($user->id)) {
            //delete job applications
            Applications::where(['user_id' => $user->id])->delete();

            //delete Favorite jobs
            Favorite::where(['user_id' => $user->id])->delete();

            //delete user
            deleteMedia($user->photo);
            $user->delete();
        }
        return redirect()->route('adminCandidates')->with('success', 'Candidate Deleted Successfully!');
    }
}
