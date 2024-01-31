<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use Illuminate\Http\Request;

class UserController extends ApiController
{
    public function user(Request $request)
    {
        $user = $request->user();

        return $this->successResponse($user, 'User details');
    }
}
