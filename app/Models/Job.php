<?php

namespace App\Models;

use App\Models\Base\JobBase;
use Illuminate\Support\Facades\Auth;


class Job extends JobBase
{

    public static function jobApplicationsCount($job_id = null)
    {
        if (!empty($job_id)) {
            //Count single job applications
            return Applications::where('job_id', $job_id)->count();
        } else {

            //Count all job applications for logged in user
            $jobs = Job::where('user_id', Auth::user()->id)->get();
            $count = 0;
            foreach ($jobs as $job) {
                $count += Applications::where('job_id', $job->id)->count();
            }
            return $count;
        }
    }

    public static function getMyJobCandidates()
    {
        $jobs = Job::where('user_id', Auth::user()->id)->get();
        foreach ($jobs as $key => $value) {
            $jobs[$key]->candidates = Applications::where('job_id', $value->id)->get();
        }
        return $jobs;
    }

    public function getJobLocations()
    {
        return $this->belongsToMany(Job::class, 'favorites', 'job_id', 'user_id')->withTimestamps();
    }

    public function favorites()
    {
        return $this->belongsToMany(Job::class, 'favorites', 'job_id', 'user_id')->withTimestamps();
    }
}
