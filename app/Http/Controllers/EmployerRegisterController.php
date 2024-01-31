<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class EmployerRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function employerRegister(Request $request)
    {

        try
        {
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
            if (empty($user))
            {
                $user = User::create([
                    'email' => request('email'),
                    'password' => Hash::make(request('password')),
                    'user_type' => User::USER_TYPE_EMPLOYER,
                    'status' => '1',
                ]);
                if (!empty($user->id))
                {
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
            }
            else
            {
                return redirect()->back()->withInput()->withErrors(['error' => 'This email id is already registered']);
            }
        }
        catch (Throwable $e)
        {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
