<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use Illuminate\Support\Facades\Auth;

class HomeController extends FrontendController
{

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }


    public function index()
    {
        $adminRole = Auth::user()->roles()->pluck('name');
        if ($adminRole->contains('admin'))
        {
            return redirect()->to('/dashboard')->with('success', 'Admin Logged in Successfully.');
        }
        elseif (Auth::user()->user_type == 'employer')
        {
            return redirect()->to('/company/create');
        }
        else
        {
            return redirect()->to('/user/profile');
        }
    }
}
