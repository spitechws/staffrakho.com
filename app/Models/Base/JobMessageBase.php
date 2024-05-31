<?php

namespace App\Models\Base;

use App\Models\Job;
use Illuminate\Database\Eloquent\Model;

abstract class JobMessageBase extends Model
{

    protected $table = 'job_message';


    public function job()
    {
        return $this->belongsTo(Job::class,'job_id','id');
    }
}
