<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Message;
use Illuminate\Http\Request;

class JobSeekerController extends ApiController
{ 

    public function profile(Request $request)
    {
        $this->user = $request->user();
        return $this->successResponse($this->user, 'User details');
    }

    public function notifications(Request $request, Message $message)
    {
        $this->user = $request->user();
        $data = $message->getUsersMessage($this->user->id);
        return $this->successResponse($data, 'Notifications');
    }
}
