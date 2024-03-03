<?php

namespace App\Models\Base;


use Illuminate\Database\Eloquent\Model;

abstract class MessageBase extends Model
{

    protected $table = 'messages';

    protected $fillable = [
        'message',
        'group',
        'to',
        'created_at',
        'updated_at'
    ];

    
}
