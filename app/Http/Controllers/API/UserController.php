<?php

namespace App\Http\Controllers\API;


use Illuminate\Http\Request;

class UserController extends ApiBaseController
{
    public function user(Request $request)
    {
        $user = $request->user();
        return $this->successResponse($user, 'User details');
    }
}
