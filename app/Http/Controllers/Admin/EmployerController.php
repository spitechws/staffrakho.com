<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\User;
use Illuminate\Http\Request;

class EmployerController extends AdminController
{

    // Get All Employers
    public function index()
    {
        $employers = User::latest()->where('user_type', USER_TYPE_EMPLOYER)->get();

        return view('admin.employers.index', compact('employers'));
    }

    /**
     *  employer active/deactive method
     */
    public function employerToggle($id)
    {
        $employer = User::find($id);
        $employer->status = !$employer->status;
        $employer->save();

        return redirect(ROUTE_EMPLOYER)->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    // Employer delete
    public function employerDelete(Request $request, User $user)
    {
        $id = $request->get('id');
        $userToDelete = User::find($id);
        if (empty($userToDelete->id)) {
            return redirect(ROUTE_EMPLOYER)->with('error', 'User not found.');
        }
        
        // Prevent admin user deletion
        if ($userToDelete->user_type == USER_TYPE_ADMIN) {
            return redirect(ROUTE_EMPLOYER)->with('error', 'Admin users cannot be deleted.');
        }
        
        $user->deleteUser($id);
        return redirect(ROUTE_EMPLOYER)->with('success', 'Employer deleted successfully!');
    }
}
