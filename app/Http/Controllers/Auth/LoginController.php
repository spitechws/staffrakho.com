<?php

namespace App\Http\Controllers\Auth;

use App\Custom\FrontendController;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends FrontendController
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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        $data = $this->commonData();
        return view('auth.login', $data);
    }

    public function logout(Request $request)
    {
        //google logout
        $user = Socialite::driver('google')->user();
        $user = User::where('social_id', $user->id)->orWhere('email', $user->email)->first();
        $user->revokeAccessToToken();


        $this->guard()->logout();
        $request->session()->invalidate();
        session()->flush();
        $request->session()->regenerateToken();
        return redirect('/login'); // Redirect to the login page
    }
}
