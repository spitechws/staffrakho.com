<?php

namespace App\Models\Base;

use App\Models\Applications;
use App\Models\City;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

abstract class JobBase extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $table = 'jobs';
    protected $guarded = [];
    protected $hidden = ['created_at', 'updated_at','deleted_at'];
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category_id',
        'sub_category_id',
        'position',
        'roles',
        'address',
        'type',
        'number_of_vacancy',
        'gender',
        'status',
        'last_date',
        'state_id',
        'city_id',
        'profile_type',
        'is_short_term_job',
        'job_duration',
        'sub_district',
        'village'
    ];

    public function rules()
    {
        return [
            'user_id' => 'required',
            'title' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'position' => 'required',
            'address' => 'required',
            'type' => 'required',
            'number_of_vacancy' => 'required',
            'gender' => 'required',
            'status' => 'required',
            'last_date' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id')->withDefault(['name'=>'']);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }   


    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function checkSaved()
    {
        return DB::table('favorites')->where('user_id', auth()->user()->id)->where('job_id', $this->id)->exists();
    }
}
