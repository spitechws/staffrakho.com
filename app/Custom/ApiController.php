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
        $data = [],
        $pagination = []
    ): JsonResponse {
        $data = $this->convertNullToEmptyString($data);
        $result = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];
        if (is_array($data)) {
            $result['pagination'] = $pagination;
        }
        return new JsonResponse($result, Response::HTTP_OK);
    }

    protected function convertNullToEmptyString($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->convertNullToEmptyString($value);
            }
        } elseif ($data == null) {
            $data = '';
        }

        return $data;
    }

    protected function sendError($message, $statusCode = Response::HTTP_OK): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
        ], $statusCode);
    }

    protected function sendEmailorOTP($mobile_email, $otp)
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

    protected function getApiUser(Request $request)
    {
        return User::where('user_type', $request->user_type)
            ->where(function ($query) use ($request) {
                $query->where('mobile', $request->username)
                    ->orWhere('email', $request->username);
            })
            ->first();
    }
}
