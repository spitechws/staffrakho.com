<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Mail\SendEmail;
use App\Models\Company;
use App\Models\Profile;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class WebController extends FrontendController
{

    public function index(Request $request)
    {
        return $this->loginRedirect();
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
                $action = 'jobseeker/register';
            }
        }
        setRoleCookie($role);
        return redirect($action); // 24 hrs
    }

    public function forgotPassword(Request $request)
    {

        $data = $this->commonData($request, 'forgot-password');
        if ($request->method() == 'POST') {
            $email = $request->email;
            $user = User::where('email', $email)->first();
            if (!empty($user->id)) {
                $request->validate(['email' => 'required|email']);
                $status = Password::sendResetLink(
                    $request->only('email')
                );
                return $status === Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
            } else {
                return redirect()->back()->with('error', 'This email id not registered with us');
            }
        }
        return view('auth.forgot_password', $data);
    }

    public function aboutUs(Request $request)
    {
        $data = $this->commonData($request, 'about-us');
        return view('frontend.cms', $data);
    }

    public function privacyPolicy(Request $request)
    {
        $data = $this->commonData($request, 'privacy-policy');
        return view('frontend.cms', $data);
    }

    public function serviceTermsConditions(Request $request)
    {
        $data = $this->commonData($request, 'service-terms-and-conditions');
        return view('frontend.cms', $data);
    }

    public function register(Request $request)
    {
        if (isJobSeeker()) {
            return redirect(RouteServiceProvider::JOB_SEEKER_HOME);
        }

        $data = $this->commonData($request);
        if ($request->method() == "POST") {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'mobile' => VALIDATE_MOBILE,
                'password' => VALIDATE_PASSWORD . '|confirmed',
            ]);

            //checking non empty unique email id
            $email = request('email');
            if (!empty($email)) {
                $exist = User::where(['email' => $email])->first();
                if ($exist) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'This email id is already registered, try login or register with another email id'
                    );
                }
            }

            //checking non empty unique mobile number
            $mobile = request('mobile');
            if (!empty($mobile)) {
                $exist = User::where(['mobile' => $mobile])->first();
                if ($exist) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'This mobile number is already registered, try login or register with another mobile number'
                    );
                }
            }


            $user = User::create([
                'name' => request('name'),
                'email' => request('email'),
                'mobile' => request('mobile'),
                'password' => Hash::make(request('password')),
                'user_type' => request('user_type'),
                'status' => '1',
            ]);
    
            Profile::create([
                'user_id' => $user->id,
                'gender' => request('gender'),
                'dob' => request('dob'),
            ]);
    
            return redirect()->back()->with(
                'message',
                'Account created successfully'
            );
        }
        setRoleCookie(USER_TYPE_SEEKER);
        return view('auth.register', $data);
    }


    public function employerRegister(Request $request)
    {
        if (isEmployer()) {
            return redirect(RouteServiceProvider::EMPLOYER_HOME);
        }

        $data = $this->commonData($request);
        if ($request->method() == "POST") {
            $request->validate([
                'name' => 'required',
                'mobile' => VALIDATE_MOBILE,
                'cname' => 'required|unique:companies,cname|max:50',
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'cname.required' => 'The Company name field is required.',
                'cname.unique' => 'The Company name has already been taken.',
                'cname.max' => 'The Company name must not be greater than :max characters.',
            ]);

            //checking non empty unique email id
            $email = request('email');
            if (!empty($email)) {
                $exist = User::where(['email' => $email])->first();
                if ($exist) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'This email id is already registered, try login or register with another email id'
                    );
                }
            }

            //checking non empty unique mobile number
            $mobile = request('mobile');
            if (!empty($mobile)) {
                $exist = User::where(['mobile' => $mobile])->first();
                if ($exist) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'This mobile number is already registered, try login or register with another mobile number'
                    );
                }
            }
            
            $user = User::create([
                'name' => request('name'),
                'email' => request('email'),
                'mobile' => request('mobile'),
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
            return redirect('/login')->with(
                'message',
                'Account registered successfully, Now you can login.'
            );
        }
        setRoleCookie(USER_TYPE_EMPLOYER);
        return view('auth.employer-register', $data);
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleLoginCallback()
    {
        try {
            $user_type = !empty($_COOKIE[COOKIE_USER_ROLE]) ? $_COOKIE[COOKIE_USER_ROLE] : USER_TYPE_SEEKER;
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('social_id', $googleUser->id)->orWhere('email', $googleUser->email)->first();
            if (empty($user->id)) {
                $user = User::create([
                    'user_type' => $user_type,
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'social_id' => $googleUser->id,
                    'social_type' => AUTH_TYPE_GOOGLE,
                    'password' => encrypt('my-google'),
                    'email_verified_at' => NOW(),
                ]);
                if ($user_type == USER_TYPE_EMPLOYER) {
                    //Create company for new employer
                    if (empty($user->company)) {
                        Company::create([
                            'user_id' => $user->id,
                            'cname' => $googleUser->name,
                            'slug' => Str::slug($googleUser->name),
                        ]);
                    }
                } else {
                    $profile = Profile::where(['user_id' => $user->id])->first();
                    if (empty($profile->id)) {
                        Profile::create([
                            'user_id' => $user->id,
                            'gender' => request('gender'),
                            'dob' => request('dob'),
                        ]);
                    }
                }
            }
            Auth::login($user, true);
            return redirect(RouteServiceProvider::LOCGIN_REDIRECT);
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }
}
