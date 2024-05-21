<?php

namespace App\Models\Base;


use Illuminate\Database\Eloquent\Model;

abstract class ChatBase extends Model
{

    protected $table = 'messages';

    protected $fillable = [
        'message',
        'from_id',
        'conversation_id',
        'to_id',
        'created_at',
        'updated_at'
    ];

    
}
