<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Json;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuthController extends ApiBaseController
{
    public function register(Request $request): JsonResponse
    {
        try
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'mobile' => 'required|string|max:10',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);
            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' => User::USER_TYPE_SEEKER,
            ]);
            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->successResponse($user, 'User registered successfully');
        }
        catch (Throwable $ex)
        {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function login(Request $request): JsonResponse
    {
        try
        {
            $request->validate([
                'mobile' => 'required|string|max:10',
                'password' => 'required|string',
            ]);

            if (Auth::attempt(['mobile' => $request->mobile, 'password' => $request->password]))
            {
                $user = User::where('mobile', $request->mobile)->first();
                $user->token = $user->createToken('api-token')->plainTextToken;
                return $this->successResponse($user, 'User login successfully');
            }
            return $this->errorResponse('Invalid credentials', Response::HTTP_UNAUTHORIZED);
        }
        catch (Throwable $ex)
        {
            return $this->errorResponse($ex->getMessage());
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try
        {
            $request->user()->currentAccessToken()->delete();
            return $this->successResponse(null, 'User logout successfully');
        }
        catch (Throwable $ex)
        {
            return $this->errorResponse($ex->getMessage());
        }
    }
}
