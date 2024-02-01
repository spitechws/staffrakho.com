<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    const ROLE_ADMIN = 'admin';
    const ROLE_SEEKER = 'seeker';
    const ROLE_EMPLOYER = 'employer';

    protected $guarded = [];
}
