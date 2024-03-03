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

    // Employer delete method
    public function employerDelete(Request $request)
    {
        $id = $request->get('id');
        $user = User::find($id);
        if (isset($user->id) && isset($user->company)) {
            $company = $user->company;
            //delete media
            deleteMedia($company->banner);
            deleteMedia($company->logo);
            deleteMedia($company->photo1);
            deleteMedia($company->photo2);
            deleteMedia($company->photo3);
            deleteMedia($company->photo4);
            deleteMedia($company->photo5);
            deleteMedia($company->photo6);

            $jobs = Job::where(['company_id' => $company->id])->get();
            foreach ($jobs as $job) {
                //delete job applications
                Applications::where(['job_id' => $job->job_id])->delete();

                //delete Favorite jobs
                Favorite::where(['job_id' => $job->job_id])->delete();

                //delete job
                $job->delete();
            }

            //delete company
            Company::where(['user_id' => $user->id])->delete();

            //delete user
            deleteMedia($user->photo);
            $user->delete();
        }
        return redirect(ROUTE_EMPLOYER)->with('success', 'Employer Deleted Successfully!');
    }
}
