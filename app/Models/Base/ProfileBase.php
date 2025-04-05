<?php

namespace App\Models\Base;

use App\Models\City;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileBase extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'profiles';
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'role',
        'address',
        'user_id',
        'gender',
        'dob',
        'bio',
        'skills',
        'cover_letter',
        'avatar',
        'resume',
        'zip',
        'city_id',
        'state_id',
        'sub_district',
        'disability_details',
        'age_range',
        'village',
        'disability',
        'transport_facility',
        'physically_fit',
        'profile_type',
        'marrital_status',
        'job_looking_status',
        'interested_for_short_term_jobs',
        "work_experience",
        "salary_expectation",
        "job_preference",
        "experienced_business_type",
    ];

    public function rules()
    {
        return [
            'address' => 'required',
            'gender' => 'required',
        ];
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
