<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Role;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;

class WebController extends FrontendController
{

    public function index(Request $request)
    {
        Cookie::make(ROLE_COOKIE, null, -1);
        return view('welcome');
    }

    public function switchRole(Request $request, $role)
    {
        $action = !empty($request->get('action')) ? $request->get('action') : 'login';
        if ($role == Role::ROLE_EMPLOYER) {
            $role =  Role::ROLE_EMPLOYER;
        } else {
            $role =  Role::ROLE_SEEKER;
        }
        $minutes = 24 * 60; // 24 hour  
        if ($action != 'login') {
            if ($role == Role::ROLE_EMPLOYER) {
                $action = 'register';
            } else {
                $action = 'employer/register';
            }
        }
        return redirect($action)->withCookie(Cookie::make(ROLE_COOKIE, $role, $minutes));
    }

    public function employerRegister(Request $request)
    {
        $data = $this->commonData();
        if ($request->method() == "POST") {
            $request->validate([
                'email' => ['required', 'string', 'email'],
                'cname' => 'required|unique:companies,cname|max:50',
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'cname.required' => 'The Company name field is required.',
                'cname.unique' => 'The Company name has already been taken.',
                'cname.max' => 'The Company name must not be greater than :max characters.',
            ]);

            $user = User::where(['email' => request('email')])->first();
            if (empty($user)) {
                $user = User::create([
                    'email' => request('email'),
                    'password' => Hash::make(request('password')),
                    'user_type' => User::USER_TYPE_EMPLOYER,
                    'status' => '1',
                ]);
                if (!empty($user->id)) {
                    Company::create([
                        'user_id' => $user->id,
                        'cname' => request('cname'),
                        'slug' => Str::slug(request('cname')),
                    ]);
                    $user->sendEmailVerificationNotification();
                }
                return redirect()->back()->with(
                    'message',
                    'A verification link is sent to your email. Please follow the link to verify it.'
                );
            } else {
                return redirect()->back()->withInput()->withErrors(['error' => 'This email id is already registered']);
            }
        }
        return view('auth.employer-register', $data);
    }
}
