<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Job;
use App\Models\Message;
use Illuminate\Http\Request;

class HomeController extends ApiController
{ 

    public function jobs(Request $request)
    {
        //$this->user = $request->user();
        $jobs = Job::get();
        return $this->successResponse($jobs, 'Jobs List');
    }
    
}
