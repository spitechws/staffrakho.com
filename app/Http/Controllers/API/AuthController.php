<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuthController extends ApiController
{

    public function soscialLogin(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => VALIDATE_EMAIL,
                'social_id' => 'required',
                'social_type' => 'required',
                'user_type'=> Rule::in([USER_TYPE_SEEKER,USER_TYPE_EMPLOYER])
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
                'name' => 'required|string|max:255',
                'mobile' => VALIDATE_MOBILE.'|unique:users',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => VALIDATE_PASSWORD,
                'user_type'=> Rule::in([USER_TYPE_SEEKER,USER_TYPE_EMPLOYER])
            ]);
            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' =>  $request->user_type,
            ]);
            $user->token = $user->createToken('api-token')->plainTextToken;

            return $this->successResponse($user, 'User registered successfully');
        } catch (Throwable $ex) {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'username' => 'required',
                'password' => VALIDATE_PASSWORD,
                'user_type'=> Rule::in([USER_TYPE_SEEKER,USER_TYPE_EMPLOYER])
            ]);

            $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
            $credentials=[
                $field => $request->username,
                'password' => $request->password,
                'user_type'=>$request->user_type
            ];
            if (Auth::attempt($credentials)) {
                $user = User::where(['mobile'=>$request->username])->first();
                $user->token = $user->createToken('api-token')->plainTextToken;
                return $this->successResponse($user, 'User login successfully');
            }
            return $this->errorResponse('Invalid credentials', Response::HTTP_UNAUTHORIZED);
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
}
