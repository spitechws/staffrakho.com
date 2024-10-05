<?php

namespace App\Models\Base;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

abstract class SubCategoryBase extends Model
{
    protected $table = 'sub_categories';
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = [
        'name',
        'slug',
        'category_id',
    ];

    public function rules()
    {
        return [
            'name' => 'required',
            'slug' => 'required',
            'category_id' => 'required',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id')->withDefault(['name'=>'']);
    }
}
