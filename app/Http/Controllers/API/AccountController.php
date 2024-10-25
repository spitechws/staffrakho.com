<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;
use Throwable;

class AccountController extends ApiController
{
    public function mobileUpdateRequest(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $model = User::find($userId);
            $request->validate([
                'mobile' => VALIDATE_MOBILE
            ]);

            $aWhere = [
                'user_type' => $model->user_type,
                'mobile' => $request->mobile,
            ];
            $exist = User::where($aWhere)->first();
            if (!empty($exist->id) && $userId != $exist->id) {
                return $this->sendError('This mobile number is already registered with another user');
            }

            //send OTP           
            if ($model->mobile == $request->mobile) {
                return $this->sendError("This is your current mobile number, so please add new mobile number");
            }
            $otp = Otp::generateOTP($model->user_type, $request->mobile);
            $msg = $this->sendEmailorOTP($request->mobile, $otp);
            return $this->sendSuccess($msg);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function mobileUpdate(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $request->validate([
                'otp' => VALIDATE_OTP,
                'mobile' => VALIDATE_MOBILE
            ]);

            $model = User::find($userId);
            if (!empty($model->id)) {
                if (Otp::verifyOTP($request->mobile, $request->otp, $model->user_type)) {
                    Otp::removeOTP($request->mobile, $model->user_type);
                    $model->mobile = $request->mobile;
                    $model->save();
                    return $this->sendSuccess('Mobile number updated successfully');
                } else {
                    return $this->sendError(MESSAGE_OTP_EXPIRED);
                }
            } else {
                return $this->sendError('User not exist');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function emailUpdateRequest(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $model = User::find($userId);
            $request->validate([
                'email' => VALIDATE_EMAIL
            ]);

            $aWhere = [
                'user_type' => $model->user_type,
                'email' => $request->email,
            ];
            $exist = User::where($aWhere)->first();
            if (!empty($exist->id) && $userId != $exist->id) {
                return $this->sendError('This email id is already registered with another user');
            }

            //send OTP
            if ($model->email == $request->email) {
                return $this->sendError("This is your current email id, so please add new email id");
            }
            $otp = Otp::generateOTP($model->user_type, $request->email);
            $msg = $this->sendEmailorOTP($request->email, $otp);
            return $this->sendSuccess($msg);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function emailUpdate(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $request->validate([
                'otp' => VALIDATE_OTP,
                'email' => VALIDATE_EMAIL
            ]);

            $model = User::find($userId);
            if (!empty($model->id)) {
                if (Otp::verifyOTP($request->email, $request->otp, $model->user_type)) {
                    Otp::removeOTP($request->email, $model->user_type);
                    $model->email = $request->email;
                    $model->save();
                    return $this->sendSuccess('Email id updated successfully');
                } else {
                    return $this->sendError(MESSAGE_OTP_EXPIRED);
                }
            } else {
                return $this->sendError('User not exist');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function changePassword(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $request->validate([
                'current_password' => 'required',
                'password' => VALIDATE_PASSWORD . '|confirmed',
                'password_confirmation' => 'required'
            ]);

            $model = User::find($userId);
            if (!empty($model->id) && Hash::check($request->current_password, $model->password)) {
                $model->password = Hash::make($request->password);
                $model->save();
                return $this->sendSuccess('Password changed successfully');
            } else {
                return $this->sendError('Invalid current password');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
