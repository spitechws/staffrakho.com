<?php

namespace App\Models\Base;


use Illuminate\Database\Eloquent\Model;

class OtpBase extends Model
{    

    protected $table = 'otp';

    protected $fillable = [
        'table_name',
        'table_pk',
        'otp'
    ];
}
