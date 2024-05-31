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
        $jobs = Job::get();
        return $this->successResponse($jobs, 'Jobs List');
    }

    public function jobDetails(Request $request,$id)
    {      
        $job = Job::find($id);
        return $this->successResponse($job, 'Job Details');
    }
    
}
