<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\Company;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class WebController extends FrontendController
{

    public function index(Request $request)
    {
        setcookie(COOKIE_USER_ROLE, null, -1); // 24 hrs
        return view('welcome');
    }

    public function switchRole(Request $request, $role)
    {
        $action = !empty($request->get('action')) ? $request->get('action') : 'login';
        if ($role == USER_TYPE_EMPLOYER) {
            $role =  USER_TYPE_EMPLOYER;
        } else {
            $role =  USER_TYPE_SEEKER;
        }
        if ($action != 'login') {
            if ($role == USER_TYPE_EMPLOYER) {
                $action = 'employer/register';
            } else {
                $action = 'register';
            }
        }
        setcookie(COOKIE_USER_ROLE, $role, time() + 24 * 3600, '/'); // 24 hrs
        return redirect($action); // 24 hrs
    }

    public function aboutUs()
    {
        $data = $this->commonData('about-us');
        return view('cms', $data);
    }

    public function privacyPolicy()
    {
        $data = $this->commonData('privacy-policy');
        return view('cms', $data);
    }

    public function serviceTermsConditions()
    {
        $data = $this->commonData('service-terms-and-conditions');
        return view('cms', $data);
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
                    'user_type' => USER_TYPE_EMPLOYER,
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

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleLoginCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            $finduser = User::where('social_id', $user->id)->orWhere('email', $user->email)->first();
            if ($finduser) {
                Auth::login($finduser, true);
                return redirect(RouteServiceProvider::HOME);
            } else {
                $user_type = !empty($_COOKIE[COOKIE_USER_ROLE]) ? $_COOKIE[COOKIE_USER_ROLE] : USER_TYPE_SEEKER;
                $newUser = User::create([
                    'user_type' => $user_type,
                    'name' => $user->name,
                    'email' => $user->email,
                    'social_id' => $user->id,
                    'social_type' => AUTH_TYPE_GOOGLE,
                    'password' => encrypt('my-google')
                ]);
                Auth::login($newUser, true);
                return redirect(RouteServiceProvider::HOME);
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }
}
