<?php

namespace App\Services;

use App\Models\User;

class UserHelper
{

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
}
