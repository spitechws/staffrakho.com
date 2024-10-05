<?php

namespace App\Models\Base;

use App\Models\City;
use App\Models\Company;
use App\Models\Job;
use App\Models\Profile;
use App\Models\Role;
use App\Models\State;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

abstract class UserBase extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'password',
        'user_type',
        'status',
        'social_id',
        'social_type',
        'profile_completion_percent',
        'is_profile_completed'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'created_at', 'updated_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class, 'id', 'user_id');
    }

    public function company()
    {
        return $this->hasOne(Company::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Job::class, 'favorites', 'user_id', 'job_id')->withTimestamps();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}
