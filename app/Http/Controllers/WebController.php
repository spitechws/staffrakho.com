<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\Company;
use App\Models\Profile;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Exceptions\AlreadyUsedException;
use App\Services\CompanyHelper;
use App\Services\UserHelper;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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
            return $this->executeWithErrorHandling(function () use ($request) {
                $request->validate(['email' => 'required|email']);
                $email = $request->email;
                $user = User::where('email', $email)->first();
                if (!empty($user->id)) {
                    $status = Password::sendResetLink(
                        $request->only('email')
                    );
                    return $status === Password::RESET_LINK_SENT
                        ? back()->with(['status' => __($status)])
                        : back()->withErrors(['email' => __($status)]);
                } else {
                    return redirect()->back()->with('error', 'This email id not registered with us');
                }
            });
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
        // Check if OTP was sent (via session success message or if otp field exists in request)
        $data['otp_sent'] = session()->has('success') || !empty($request->otp) || session()->has('otp_sent');
        
        // Add state data for registration form
        $state = new \App\Models\State();
        $data['aState'] = $state->indianStates();
        $data['aCity'] = []; // Cities will be loaded via AJAX when state is selected

        if ($request->method() == "POST") {
            return $this->executeWithErrorHandling(function () use ($request) {
                // Step 1 & 2: Validate and check existence
                $errors = array_merge(
                    UserHelper::validateJobSeekerRegistrationData($request),
                    UserHelper::checkJobSeekerExistence($request)
                );
                if (!empty($errors)) {
                    return redirect()->back()->withInput()->with('error', implode(', ', $errors));
                }
                if (empty($request->otp)) {
                    $message = UserHelper::requestUserOTP($request);
                    return redirect()->route('user.register.otp.get')->withInput()->with('success', $message);
                }
            });
        }

        setRoleCookie(USER_TYPE_SEEKER);
        return view('auth.register', $data);
    }

    /**
     * Handle OTP flow for job seeker and employer both registration
     */
    public function registerOtpVerification(Request $request)
    {
        if ($request->method() == "POST") {
            return $this->executeWithErrorHandling(function () use ($request) {
                $request->validate([
                    'otp' => 'required',
                ]);
                
                // Determine user type from request or session
                $userType = $request->user_type ?? (old('user_type') == 'employer' ? USER_TYPE_EMPLOYER : USER_TYPE_SEEKER);
                
                if ($userType == USER_TYPE_SEEKER) {
                    $result = UserHelper::verifyJobSeekerOTPAndRegister(
                        $request,
                        USER_TYPE_SEEKER,
                        function ($user) {
                            Auth::login($user, true);
                        }
                    );
                } else {
                    $result = UserHelper::verifyEmployerOTPAndRegister(
                        $request,
                        USER_TYPE_EMPLOYER,
                        function ($user) {
                            // Send email verification notification
                            try {
                                $user->sendEmailVerificationNotification();
                            } catch (Exception $e) {
                                Log::error($e->getMessage());
                            }
                        }
                    );
                }

                if (!$result['success']) {
                    return redirect()->back()->withInput()->with('error', $result['message']);
                }

                // Redirect based on user type
                if ($userType == USER_TYPE_SEEKER) {
                    return redirect(RouteServiceProvider::LOCGIN_REDIRECT);
                } else {
                    return redirect('/login')->with('message', $result['message']);
                }
            });
        }
        $data = $this->commonData($request);
        $data['otp_sent'] = session()->has('success') || !empty($request->otp) || session()->has('otp_sent');
        return view('auth.register-otp', $data);
    }

    public function employerRegister(Request $request)
    {
        if (isEmployer()) {
            return redirect(RouteServiceProvider::EMPLOYER_HOME);
        }

        $data = $this->commonData($request);
        
        // Add state data for registration form
        $state = new \App\Models\State();
        $data['aState'] = $state->indianStates();
        $data['aCity'] = []; // Cities will be loaded via AJAX when state is selected

        if ($request->method() == "POST") {
            return $this->executeWithErrorHandling(function () use ($request) {
                // Step 1 & 2: Validate and check existence
                $errors = array_merge(
                    UserHelper::validateEmployerRegistrationData($request),
                    UserHelper::checkEmployerExistence($request)
                );
                if (!empty($errors)) {
                    return redirect()->back()->withInput()->with('error', implode(', ', $errors));
                }
                
                if (empty($request->otp)) {
                    $message = UserHelper::requestUserOTP($request, USER_TYPE_EMPLOYER);
                    return redirect()->route('user.register.otp.get')->withInput()->with('success', $message);
                }
            });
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
