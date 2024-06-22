<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Message;
use App\Services\ApiService;
use Illuminate\Http\Request;

class JobSeekerController extends ApiController
{ 

    public function profile(Request $request,ApiService $apiService)
    {
        $model = $apiService->jobSeekerProfile($request->user()->id);
        return $this->successResponse($model, 'User details');
    }

    public function notifications(Request $request, Message $message)
    {
        $this->user = $request->user();
        $data = $message->getUsersMessage($this->user->id);
        return $this->successResponse($data, 'Notifications');
    }
}
