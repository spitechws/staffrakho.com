<?php

namespace App\Models\Base;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class ApplicationsBase extends Model
{

    protected $table = 'job_user';

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function job()
    {
        return $this->belongsTo(Job::class,'job_id','id');
    }
}
