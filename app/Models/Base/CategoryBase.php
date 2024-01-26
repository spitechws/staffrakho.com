<?php

namespace App\Models\Base;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

abstract class CategoryBase extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    public function rules()
    {
        return [
            'name' => 'required',
            'slug' => 'required',
            'status' => 'required',
        ];
    }

    public function subCategories()
    {
        return $this->hasMany(Category::class, 'category_id', 'id');
    }
}
