<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Job;
use App\Services\ApiService;
use Illuminate\Http\Request;

class HomeController extends ApiController
{ 

    public function jobs(Request $request)
    {        
        $jobs = Job::get();
        return $this->successResponse($jobs, 'Jobs List');
    }

    public function jobDetails(Request $request,ApiService $apiService,$id)
    {      
        $job = $apiService->jobDetails($id);
        return $this->successResponse($job, 'Job Details');
    }
    
}
