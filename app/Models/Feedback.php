<?php

namespace App\Models;

use App\Custom\BaseModel;

class Feedback extends BaseModel
{
    protected $table = 'feedback';

    protected $fillable = [
        'user_id',
        'feedback',
        'image'
    ];

    public function rules()
    {
        return [
            'feedback' => 'required',
            'image' => VALIDATE_PHOTO,
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
