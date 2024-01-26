<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Company;
use App\Models\Job;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['employer', 'verified'], ['except' => ['index', 'company']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $data['company'] = Company::where('id', $id)->first();
        //debug($data['company']);
        return view('frontend.company.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(User $user, State $state)
    {
        $model  = $user->employerDetails();
        $data['model'] = $model;
        $data['aState'] = $state->indianStates();
        $data['aCity'] = [];
        if ($model->state_id)
        {
            $data['aCity'] = City::where(['state_id' => $model->state_id])->get();
        }
        return view('frontend.company.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'address' => 'required|min:20|max:450',
            'phone' => 'required|digits:10',
            'website' => 'required',
            'slogan' => 'required|min:10|max:100',
            'description' => 'required|min:100|max:4000',
            'city_id' => 'required',
            'zip' => 'required',
            'business_type' => 'required',
            'state_id' => 'required',

        ]);

        Company::where('user_id', $user_id)->update([
            'address' => request('address'),
            'phone' => request('phone'),
            'website' => request('website'),
            'slogan' => request('slogan'),
            'description' => request('description'),
            'city_id' => request('city_id'),
            'zip' => request('zip'),
            'business_type' => request('business_type'),
            'state_id' => request('state_id'),

        ]);

        return redirect()->back()->with('success', 'Company Info Successfully Updated.');
    }

    public function logo(Request $request)
    {
        $request->validate([
            'logo' => 'required|mimes:jpeg,jpg,png|max:1024',
        ]);

        if ($request->hasfile('logo'))
        {
            $model = Company::where('user_id', auth()->user()->id)->first();
            $file = $request->file('logo');
            $model->logo = uploadMedia($file, 'employer', $model->logo);
            $model->save();

            return redirect()->back()->with('logo', 'Logo updated...');
        }
    }

    public function banner(Request $request)
    {
        $request->validate([
            'banner' => 'required|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($request->hasfile('banner'))
        {
            $model = Company::where('user_id', auth()->user()->id)->first();
            $file = $request->file('banner');
            $model->banner = uploadMedia($file, 'employer', $model->banner);
            $model->save();

            return redirect()->back()->with('banner', 'Logo updated...');
        }
    }

    /**
     * Compnay metod
     */
    public function company()
    {
        $companies = Company::latest()->paginate(12);

        return view('frontend.company.company', compact('companies'));
    }
}
