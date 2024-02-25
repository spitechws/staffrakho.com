<?php

namespace App\Models\Base;

use App\Models\Job;
use App\Models\State;
use Illuminate\Database\Eloquent\Model;

abstract class CityBase extends Model
{
    protected $table = 'city';

    protected $fillable = [
        'state_id',
        'city_name',
    ];

    public function rules()
    {
        return [
            'state_id' => 'required',
            'city_name' => 'required|max:50|unique:city,city_name,'.$this->id,
        ];
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id')->withDefault(['state_name' => '']);
    }
}
