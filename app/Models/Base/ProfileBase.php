<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileBase extends Model
{
    use HasFactory;

    protected $guarded = [];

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
