<?php

namespace App\Http\Controllers\Auth;

use App\Custom\FrontendController;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class RegisterController extends FrontendController
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::LOCGIN_REDIRECT;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        // Determine if input is email or mobile number
        $field = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $credentials = [
            $field => $request->email,
            'password' => $request->password
        ];
        return $this->guard()->attempt($credentials, $request->boolean('remember'));
    }


    public function showLoginForm(Request $request)
    {
        if (isEmployer()) {
            return redirect(RouteServiceProvider::EMPLOYER_HOME);
        } elseif (isJobSeeker()) {
            return redirect(RouteServiceProvider::JOB_SEEKER_HOME);
        } elseif (isAdmin()) {
            return redirect(RouteServiceProvider::ADMIN_HOME);
        } else {
            $data = $this->commonData($request);
            return view('auth.login', $data);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $this->guard()->logout();
        $request->session()->invalidate();
        session()->flush();
        $request->session()->regenerateToken();
        return redirect('/login'); // Redirect to the login page
    }
}
