<?php

namespace App\Models;

use App\Models\Base\UserBase;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;

class User extends UserBase
{

    public function employerDetails()
    {
        $model = self::where(['id' => Auth::user()->id])->first();
        if (!empty($model->company->id))
        {
            $model->address = $model->company->address;
            $model->phone = $model->company->phone;
            $model->website = $model->company->website;
            $model->cname = $model->company->cname;
            $model->slug = $model->company->slug;
            $model->description = $model->company->description;
            $model->slogan = $model->company->slogan;
            $model->banner = $model->company->banner;
            $model->logo = $model->company->logo;
            $model->business_type = $model->company->business_type;
            $model->city_id = $model->company->city_id;
            $model->state_id = $model->company->state_id;
            $model->zip = $model->company->zip;
        }
        //dd($model->company->id);
        return  $model;
    }

    public function seekerDetails()
    {
        $model = self::where(['id' => Auth::user()->id])->first();
        $model->address = '';
        $model->phone = '';
        if ($model->profile)
        {
            $model->address = $model->profile->address;
            $model->phone = $model->profile->phone;
            $model->gender = $model->profile->gender;
            $model->dob = $model->profile->dob;
            $model->bio = $model->profile->bio;
            $model->cover_letter = $model->profile->cover_letter;
            $model->resume = $model->profile->resume;
            $model->avatar = $model->profile->avatar;
            $model->experience = $model->profile->experience;
        }
        return  $model;
    }
}
