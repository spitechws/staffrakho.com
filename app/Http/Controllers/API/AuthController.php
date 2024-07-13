<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Company;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;

class AuthController extends ApiController
{

    public function login(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'username' => 'required',
                'password' => VALIDATE_PASSWORD,
                'user_type' => Rule::in([USER_TYPE_SEEKER, USER_TYPE_EMPLOYER])
            ]);

            $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
            $credentials = [
                $field => $request->username,
                'password' => $request->password,
                'user_type' => $request->user_type
            ];
            if (Auth::attempt($credentials)) {
                $user = User::find(Auth::user()->id);
                $user->token = $user->createToken('api-token')->plainTextToken;
                return $this->successResponse($user, 'User login successfully');
            }
            return $this->errorResponse('Invalid credentials', Response::HTTP_UNAUTHORIZED);
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }


    public function soscialLogin(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => VALIDATE_EMAIL,
                'social_id' => 'required',
                'social_type' => 'required',
                'user_type' => Rule::in([USER_TYPE_SEEKER, USER_TYPE_EMPLOYER])
            ]);

            $user = User::where('email', $request->email)->first();
            if (empty($user->id)) {
                $user = new User();
                $user->user_type = $request->user_type;
            }
            $user->name = $request->name;
            $user->email = $request->email;
            $user->social_id = $request->social_id;
            $user->social_type = $request->social_type;
            $user->save();
            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->successResponse($user, 'User login successfully');
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function register(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => VALIDATE_NAME,
                'mobile' => VALIDATE_MOBILE,
                'password' => VALIDATE_PASSWORD,
                'gender' => Rule::in(array_keys(GENDER_ARRAY))
            ]);

            //validate new user mobile and email
            $result = $this->valiateNewUser($request->all());
            if (!$result[STATUS]) {
                return $this->errorResponse($result[MESSAGE]);
            }

            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' =>  USER_TYPE_SEEKER,
            ]);

            if (!empty($user->id)) {
                Profile::create([
                    'user_id' => $user->id,
                    'gender' => $request->gender,
                    'dob' => date('Y-m-d', strtotime($request->dob)),
                ]);
            }

            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->successResponse($user, 'User registered successfully');
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function employerRegister(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => VALIDATE_NAME,
                'cname' => 'required',
                'mobile' => VALIDATE_MOBILE,
                'password' => VALIDATE_PASSWORD,
            ]);

            //validate new user mobile and email
            $result = $this->valiateNewUser($request->all());
            if (!$result[STATUS]) {
                return $this->errorResponse($result[MESSAGE]);
            }

            //validate new company
            $result = $this->valiateNewCompany($request->all());
            if (!$result[STATUS]) {
                return $this->errorResponse($result[MESSAGE]);
            }

            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' =>  USER_TYPE_EMPLOYER,
            ]);

            if (!empty($user->id)) {
                Company::create([
                    'user_id' => $user->id,
                    'cname' => $request->cname,
                    'slug' => Str::slug($request->cname),
                ]);
                $user->sendEmailVerificationNotification();
            }

            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->successResponse($user, 'Employer registered successfully');
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->successResponse(null, 'User logout successfully');
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        try {

            $request->validate([
                'username' => 'required',
                'user_type' => 'required|' . Rule::in(API_USER_TYPE)
            ]);

            $result = $this->validateMobileOrEmail($request->username, 'username');
            if (!$result[STATUS]) {
                return $this->errorResponse($result[MESSAGE]);
            }

            $user = User::where('user_type', $request->user_type)
                ->where(function ($query) use ($request) {
                    $query->where('mobile', $request->username)
                        ->orWhere('email', $request->username);
                })
                ->first();
            if (!empty($user->id)) {
                if (!empty($user->email)) {
                    Password::sendResetLink(['email' => $user->email]);
                    return $this->successResponse(null, 'Password reset link sent to your email id');
                } else {
                    return $this->errorResponse('Email id is required to reset the password');
                }
            } else {
                return $this->errorResponse('This mobile number:' . $request->mobile . ' not registered with us');
            }
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }
}
