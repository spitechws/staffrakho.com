<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobExperienceBase extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'job_experience';


    protected $fillable = [
        'category_id',
        'user_id',
        'sub_category_id',
        'from_date',
        'to_date',
        'reason_for_change',
        'shop_name',
        'role',
    ];

    public function rules()
    {
        return [
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'user_id' => 'required',
            'from_date' => 'required',           
            'shop_name' => 'required',
            'role' => 'required',
        ];
    }
    
}
