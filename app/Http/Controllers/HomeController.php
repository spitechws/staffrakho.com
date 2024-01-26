<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use Illuminate\Support\Facades\Auth;

class HomeController extends FrontendController
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $adminRole = Auth::user()->roles()->pluck('name');
        if ($adminRole->contains('admin'))
        {
            return redirect()->to('/dashboard')->with('success', 'Admin Logged in Successfully.');
        }

        if (Auth::user()->user_type == 'employer')
        {
            return redirect()->to('/company/create');
        }

        $jobs = Auth::user()->favorites;

        return view('home', compact('jobs'));
    }
}
