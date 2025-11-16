<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

abstract class ApiController extends Controller
{
    protected $user;

    protected function sendSuccess(
        $message,
        $data = null,
        $pagination = null
    ): JsonResponse {
        $result = [
            'success' => true,
            'message' => $message,
            'pagination' => $pagination,
            'data' => $data
        ];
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
            sendOtpSms($mobile_email, $otp);
            $message = 'OTP successfully sent to your mobile number :' . $mobile_email;
        }
        return $message;
    }

    /**
     * Execute a callable with try-catch and return JsonResponse
     * Handles Throwable exceptions and returns error response
     */
    protected function executeWithErrorHandling(callable $callback): JsonResponse
    {
        try {
            return $callback();
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    /**
     * Execute a callable with try-catch and return default value on exception
     * Handles \Exception and returns default value (null by default)
     */
    protected function executeSafely(callable $callback, $default = null)
    {
        try {
            return $callback();
        } catch (\Exception $e) {
            return $default;
        }
    }
}
