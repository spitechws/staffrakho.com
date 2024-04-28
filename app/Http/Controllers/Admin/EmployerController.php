<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Applications;
use App\Models\Company;
use App\Models\Favorite;
use App\Models\Job;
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
        $user->deleteUser($id);
        return redirect(ROUTE_EMPLOYER)->with('success', 'Employer deleted successfully!');
    }
}
