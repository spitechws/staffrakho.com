<?php

namespace App\Models;

use App\Models\Base\JobBase;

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
}
