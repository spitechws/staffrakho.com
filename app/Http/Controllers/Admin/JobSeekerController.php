<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\User;
use Illuminate\Http\Request;

class JobSeekerController extends AdminController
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
     *  Delete Job seeker
     */
    public function candidateDelete(User $user, string $id)
    {
        $userToDelete = User::find($id);
        if (empty($userToDelete->id)) {
            return redirect()->route('adminCandidates')->with('error', 'User not found.');
        }
        
        // Prevent admin user deletion
        if ($userToDelete->user_type == USER_TYPE_ADMIN) {
            return redirect()->route('adminCandidates')->with('error', 'Admin users cannot be deleted.');
        }
        
        $user->deleteUser($id);
        return redirect()->route('adminCandidates')->with('success', 'Job seeker deleted successfully!');
    }

   
}
