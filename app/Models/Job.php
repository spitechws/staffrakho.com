<?php

namespace App\Models;

use App\Models\Base\JobBase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Job extends JobBase
{
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function checkApplication()
    {
        return DB::table('job_user')->where('user_id', auth()->user()->id)->where('job_id', $this->id)->exists();
    }

    public function favorites()
    {
        return $this->belongsToMany(Job::class, 'favorites', 'job_id', 'user_id')->withTimestamps();
    }

    public function checkSaved()
    {
        return DB::table('favorites')->where('user_id', auth()->user()->id)->where('job_id', $this->id)->exists();
    }

    public static function jobApplicationsCount($job_id = null)
    {
        if (empty($job_id)) {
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
}
