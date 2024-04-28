<?php

namespace App\Models\Base;

use App\Models\Job;
use Illuminate\Database\Eloquent\Model;

abstract class StateBase extends Model
{
    protected $table = 'state';

    protected $fillable = [
        'country_id',
        'state_name',
    ];

    public function rules()
    {
        return [
            'country_id' => 'required',
            'state_name' => 'required|max:50|unique:state,state_name,'.$this->id,
        ];
    }
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}
