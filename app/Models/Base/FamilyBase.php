<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyBase extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'family';
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'name',
        'user_id',
        'relation',
        'living_with_you'
    ];

    public function rules()
    {
        return [
            'name' => 'required',
            'user_id' => 'required',
            'relation' => 'required',
            'living_with_you' => 'required',
        ];
    }
}
