<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Company;
use App\Models\Job;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends AdminController
{
    public function index()
    {

        $data['jobs'] = Job::all();
        $data['companies'] = Company::all();
        $data['featuredJobs'] = Job::where('featured', 1)->get();
        $data['activeJobs'] = Job::where('status', 1)->get();
        $data['users'] = User::where('user_type', 'seeker')->get();
        $data['weeklyUsers'] = User::latest()->where('user_type', 'seeker')->limit(4)->get();
        $data['weeklyEmployee'] = User::latest()->where('user_type', 'employer')->limit(4)->get();
        return view('admin.index', $data);
    }

    // Get all Admin list
    public function adminlist()
    {
        $users = User::latest()->get();

        return view('admin.profile.index', compact('users'));
    }


    // Setting method
    public function settings(Request $request, Settings $model)
    {
        if ($request->method() == 'POST') {
            $model->saveSettings($request->all());
            return redirect('dashboard/settings')->with('success', 'Settings updated Successfully!');
        }
        $data['page_title'] = 'Settings';
        return view('admin.settings.index', $data);
    }

    //ajax call
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        $deletedIds = [];
        $skippedIds = [];
        
        foreach ($ids as $id) {
            $user = User::where('user_type', $request->user_type)->where('id', $id)->first();
            if (!empty($user)) {
                // Prevent admin user deletion
                if ($user->user_type == USER_TYPE_ADMIN) {
                    $skippedIds[] = $id;
                    continue;
                }
                $user->deleteUser($id);
                $deletedIds[] = $id;
            }
        }
        
        $message = 'Users deleted successfully.';
        if (!empty($skippedIds)) {
            $message .= ' Admin users cannot be deleted and were skipped.';
        }
        
        return response()->json([
            'message' => $message,
            'deleted_ids' => $deletedIds,
            'skipped_ids' => $skippedIds
        ]);
    }
}

