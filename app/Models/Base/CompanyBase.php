<?php

namespace App\Models\Base;

use App\Custom\BaseModel;
use App\Models\Category;
use App\Models\City;
use App\Models\Job;
use App\Models\State;
use App\Models\SubCategory;

class CompanyBase extends BaseModel
{

    protected $table = 'companies';
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = [
        'cname',
        'user_id',
        'slug',
        'address',
        'logo',
        'banner',
        'description',
        'city_id',
        'zip',
        'business_type',
        'state_id',
        'opening_days',
        'floor',
        'from_time',
        'to_time',
        'boys_from_time',
        'boys_to_time',
        'girls_from_time',
        'girls_to_time',
        'contact_no',
        'company_look',
        'photo1',
        'photo2',
        'photo3',
        'photo4',
        'photo5',
        'photo6',
        'village',
        'category_id',
        'sub_category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id')->withDefault(['name' => '']);
    }

     public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id')->withDefault(['name' => '']);
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id')->withDefault(['city_name' => '']);
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id')->withDefault(['state_name' => '']);
    }


    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
