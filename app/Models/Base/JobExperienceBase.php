<?php

namespace App\Models\Base;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Model;

class JobExperienceBase extends Model
{  

    protected $table = 'job_experience';
    protected $hidden = ['created_at', 'updated_at'];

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

    public function category(){
        return $this->belongsTo(Category::class,'category_id','id')->withDefault(['name'=>'']);
    }

    public function subCategory(){
        return $this->belongsTo(SubCategory::class,'sub_category_id','id')->withDefault(['name'=>'']);
    }
    
}
