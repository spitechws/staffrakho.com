<?php

namespace App\Models;

use App\Mail\AppEmails;
use App\Models\Base\OtpBase;
use Illuminate\Support\Facades\Mail;

class Otp extends OtpBase
{
    public static function generateOTP($module, $mobile_email)
    {
        $otp = random_int(100000, 999999);
        $model = new Otp();
        $model->otp = $otp;
        $model->module = $module;
        $model->mobile_email = $mobile_email;
        $model->save();
        return $otp;
    }

    public static function verifyOTP($mobileEmail, $otp, $module = 'seeker')
    {
        $model = self::where(['mobile_email' => $mobileEmail, 'otp' => $otp, 'module' => $module])->first();
        return !empty($model->id);
    }

    public static function removeOTP($mobileEmail, $module = 'job_seeker')
    {
        self::where(['mobile_email' => $mobileEmail, 'module' => $module])->delete();
    }

    public static function sendEmailOTP($module, $email, $name, $subject = 'OTP for mobile update')
    {
        $param = [
            'subject' => $subject,
            'name' => $name,
            'otp' => self::generateOTP($module, $email),
            'url' => '/student/password-reset'
        ];
        Mail::to($email)->send(new AppEmails($param, 'otp'));
    }
}
