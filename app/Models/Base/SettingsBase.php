<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

abstract class SettingsBase extends Model
{
    protected $table = 'settings';


    protected $fillable = [
        'name',
        'value',
    ];

    public function rules()
    {
        return [
            'name' => 'required',
            'value' => 'required',
        ];
    }
}
