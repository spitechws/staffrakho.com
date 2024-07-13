<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

abstract class ApiController extends Controller
{
    protected $user;

    protected function sendSuccess(        
        $message,
        $data=[],
        $statusCode = Response::HTTP_OK
    ): JsonResponse {
        $result = [
            'success' => true,
            'message' => $message,
            'data' => $data
        ];
        return new JsonResponse($result, $statusCode);
    }

    protected function sendError($message, $statusCode = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
        ], $statusCode);
    }

    protected function sendEmailorOTP($mobile_email, $otp, $name = "Test")
    {
        $message = '';
        if (filter_var($mobile_email, FILTER_VALIDATE_EMAIL)) {
            $message = 'OTP successfully sent to your email id :' . $mobile_email;
        } else {
            if (App::environment('prod')) {
                SmsApi::getClient()->sendOTP($mobile_email, $otp);
            }
            $message = 'OTP successfully sent to your mobile number :' . $mobile_email;           
        }
        if (!App::environment('prod')) {
            $message .= ' OTP = ' . $otp;
        }
        return $message;
    }

    protected function getApiUser(Request $request){
       return User::where('user_type', $request->user_type)
        ->where(function ($query) use ($request) {
            $query->where('mobile', $request->username)
                ->orWhere('email', $request->username);
        })
        ->first();
    }
}
