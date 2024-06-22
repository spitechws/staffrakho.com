<?php

namespace App\Models\Base;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

abstract class CmsBase extends Model
{
    protected $table = 'cms';
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = [
        'page_title',
        'slug',
        'page_content',
    ];

    public function rules()
    {
        return [
            'page_title' => 'required',
            'slug' => 'required',
            'page_content' => 'required',
        ];
    }
}
