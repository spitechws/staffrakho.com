<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class EmployerController extends Controller
{

    // Get All Employers
    public function index()
    {
        $employers = User::latest()->where('user_type', 'employer')->get();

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

        return redirect('/dashboard/employers')->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    public function editEmployer($id)
    {
        $employer = User::findOrFail($id);
        $company = Company::where('user_id', $id)->get();

        return view('admin.employers.edit', compact('employer', 'company'));
    }

    /**
     * Update the single company
     */
    public function updateEmployer(Request $request, string $id)
    {
        $employer = User::findOrFail($id);

        $request->validate([
            'address' => 'required',
            'phone' => 'required',
            'cname' => 'required',
            'website' => 'required',
            'description' => 'required|min:100|max:4000',

        ]);

        Company::updateOrCreate(
            ['user_id' => $id],
            [
                'address' => request('address'),
                'phone' => request('phone'),
                'cname' => request('cname'),
                'website' => request('website'),
                'description' => request('description'),

            ]
        );

        $employer->update($request->all());

        return redirect()->back()->with('success', 'Info updated Successfully.');
    }

    // Employer delete method
    public function destroyEmployer(Request $request)
    {
        $id = $request->get('id');
        $employer = User::find($id);

        // Retrieve the old banner filename
        $oldBanner = Company::where('user_id', $id)->value('banner');

        // Delete the old banner file
        if (is_file(public_path('uploads/banner/' . $oldBanner)))
        {
            unlink(public_path('uploads/banner/' . $oldBanner));
        }

        // Retrieve the old logo filename
        $oldLogo = Company::where('user_id', $id)->value('logo');

        // Delete the old logo file
        if (is_file(public_path('uploads/logo/' . $oldLogo)))
        {
            unlink(public_path('uploads/logo/' . $oldLogo));
        }

        $employer->delete();

        return redirect('/dashboard/employers')->with('success', 'Employee Deleted Successfully!');
    }
}
