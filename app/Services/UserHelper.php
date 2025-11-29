<?php

namespace App\Services;

use App\Models\User;
use App\Services\CompanyHelper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserHelper
{
    private const ALREADY_USED_MESSAGE = ' is already used';

    public static function findUserByTypeAndUsername($userType, $username)
    {
        return User::where('user_type', $userType)
            ->where(function ($query) use ($username) {
                $query->where('mobile', $username)
                    ->orWhere('email', $username);
            })
            ->first();
    }

    public static function checkUserExist($userType, $username)
    {
        return !is_null(self::findUserByTypeAndUsername($userType, $username));
    }

    public static function getApiUser($userType, $username)
    {
        return self::findUserByTypeAndUsername($userType, $username);
    }

    /**
     * Validate job seeker registration data
     */
    public static function validateJobSeekerRegistrationData(Request $request): array
    {
        $request->validate([
            'name' => VALIDATE_NAME,
            'mobile' => VALIDATE_MOBILE,
            'password' => VALIDATE_PASSWORD,
            'gender' => Rule::in(array_keys(GENDER_ARRAY))
        ]);

        return [];
    }

    /**
     * Check if job seeker user already exists
     */
    public static function checkJobSeekerExistence(Request $request): array
    {
        $errors = [];

        // Check user existence by mobile
        $result = UserHelper::checkUserExist(USER_TYPE_SEEKER, $request->mobile);
        if ($result) {
            $errors[] = 'This mobile number: ' . $request->mobile . self::ALREADY_USED_MESSAGE;
        }

        // Check user existence by email if provided
        if (!empty($request->email)) {
            $result = UserHelper::checkUserExist(USER_TYPE_SEEKER, $request->email);
            if ($result) {
                $errors[] = 'This email id: ' . $request->email . self::ALREADY_USED_MESSAGE;
            }
        }

        return $errors;
    }

    /**
     * Validate employer registration data
     */
    public static function validateEmployerRegistrationData(Request $request): array
    {
        $request->validate([
            'name' => VALIDATE_NAME,
            'cname' => 'required',
            'mobile' => VALIDATE_MOBILE,
            'password' => VALIDATE_PASSWORD,
        ]);

        return [];
    }

    /**
     * Check if employer user or company already exists
     */
    public static function checkEmployerExistence(Request $request): array
    {
        $errors = [];

        // Check user existence by mobile
        $result = UserHelper::checkUserExist(USER_TYPE_EMPLOYER, $request->mobile);
        if ($result) {
            $errors[] = 'This mobile number: ' . $request->mobile . self::ALREADY_USED_MESSAGE;
        }

        // Check user existence by email if provided
        if (!empty($request->email)) {
            $result = UserHelper::checkUserExist(USER_TYPE_EMPLOYER, $request->email);
            if ($result) {
                $errors[] = 'This email id: ' . $request->email . self::ALREADY_USED_MESSAGE;
            }
        }

        // Check company existence
        $result = CompanyHelper::checkCompanyExist($request->cname);
        if ($result) {
            $errors[] = 'This company name: ' . $request->cname . self::ALREADY_USED_MESSAGE;
        }

        return $errors;
    }
}
