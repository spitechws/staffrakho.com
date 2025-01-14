<?php

namespace App\Services;

use App\Models\User;

class CommonHelper
{

    public static function generateUserToken(User $user)
    {
        // Create the token
        $tokenResult = $user->createToken('api-token');
        $token = $tokenResult->plainTextToken;

        // Set the token expiration
        $time = now()->addHours(24); // Token expires in 60 minutes
        $tokenResult->accessToken->expires_at =  $time; // Token expires in 60 minutes
        $tokenResult->accessToken->save();
        return $token;
    }
}
