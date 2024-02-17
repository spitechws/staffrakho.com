<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileBase extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'profiles';


    protected $fillable = [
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
        'disability',
        'transport_facility',
        'physically_fit',
    ];

    public function rules()
    {
        return [
            'address' => 'required',
            'gender' => 'required',
        ];
    }
    
}
