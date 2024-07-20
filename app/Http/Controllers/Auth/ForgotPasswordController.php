<?php

namespace App\Http\Controllers\Auth;

use App\Custom\FrontendController;
use App\Models\User;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends FrontendController
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    // Send a reset link to the given user by mobile number.
    public function sendResetLinkEmail(Request $request)
    {
        $this->validate($request, ['mobile' => 'required|exists:users']);

        $user = User::where('mobile', $request->input('mobile'))->first();
        if ($user) {
           
            Password::broker()->sendResetLink(
                $request->only('mobile')
            );
            return redirect()->back()->with('status', trans('passwords.sent'));
        }

        return redirect()->back()->withErrors([
            'mobile' => trans('passwords.user'),
        ]);
    }
    
    public function showLinkRequestForm(Request $request)
    {
        $data = $this->commonData($request);
        return view('auth.forgot_password', $data);
    }
}
