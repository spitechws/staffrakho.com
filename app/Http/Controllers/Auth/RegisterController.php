<?php

namespace App\Http\Controllers\Auth;

use App\Custom\FrontendController;
use App\Models\Profile;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends FrontendController
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'mobile' => VALIDATE_MOBILE . '|unique:users',
            'email' => VALIDATE_EMAIL . '|unique:users',
            'password' => VALIDATE_PASSWORD . '|confirmed',
        ]);
    }

    public function showRegistrationForm(Request $request)
    {
        $data = $this->commonData($request);
        setRoleCookie(USER_TYPE_SEEKER);
        return view('auth.register', $data);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return \App\Models\User
     */
    protected function create(Request  $request,array $data)
    {
        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['mobile'],
            'password' => Hash::make($data['password']),
            'user_type' => $data['user_type'],
            'status' => '1',
        ]);

        Profile::create([
            'user_id' => $user->id,
            'gender' => request('gender'),
            'dob' => request('dob'),
        ]);

        return $user;
    }
}
